<?php

namespace App\Console\Commands;

use App\Enums\InviteStatus;
use App\Models\Invite;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:delete-expired-invites')]
#[Description('Delete invitations which have been expired or accepted.')]
class DeleteExpiredInvites extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $BATCH_SIZE = 1_000;
        $SLEEP_TIME = 100_000;

        do {
            $deleted = Invite::query()
                ->where(function ($query) {
                    $query->where('expires_at', '<=', now())
                        ->orWhere('status', InviteStatus::ACCEPTED);
                })
                ->limit($BATCH_SIZE)
                ->delete();

            // 0.1s
            usleep($SLEEP_TIME);
        } while ($deleted > 0);

        return Command::SUCCESS;
    }
}
