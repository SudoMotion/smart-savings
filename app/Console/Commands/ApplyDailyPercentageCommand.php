<?php

namespace App\Console\Commands;

use App\Enums\UserType;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApplyDailyPercentageCommand extends Command
{
    protected $signature = 'wallet:apply-daily-percentage';

    protected $description = 'Add (balance × percentage%) to each eligible user\'s main wallet once every 24 hours';

    public function handle(): int
    {
        $processed = 0;
        $totalAdded = 0.0;

        User::query()
            ->where('percentage', '>', 0)
            ->where('user_type', '!=', UserType::Disable->value)
            ->chunkById(100, function ($users) use (&$processed, &$totalAdded) {
                /** @var User $user */
                foreach ($users as $user) {
                    $wallet = $user->ensureWallet();
                    $balance = (float) $wallet->balance;

                    if ($balance <= 0) {
                        continue;
                    }

                    $percentage = (float) $user->percentage;
                    $earning = round($balance * $percentage / 100, 2);

                    if ($earning <= 0) {
                        continue;
                    }

                    DB::transaction(function () use ($wallet, $earning) {
                        $wallet->lockForUpdate();
                        $wallet->increment('balance', $earning);
                    });

                    $totalAdded += $earning;
                    $processed++;
                }
            });

        $summary = "Daily percentage applied: {$processed} user(s), total \${$totalAdded} added.";
        $this->info($summary);
        Log::info($summary);

        return self::SUCCESS;
    }
}
