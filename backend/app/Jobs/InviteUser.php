<?php

namespace App\Jobs;

use App\Enums\InviteStatus;
use App\Mail\InvitationMail;
use App\Models\Invite;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class InviteUser implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Invite $invite
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->invite->email)
            ->send(new InvitationMail($this->invite));

        $this->invite->update([
            'status' => InviteStatus::SENT,
        ]);
    }
}
