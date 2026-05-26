<?php

namespace App\Mail;

use App\Enums\UserRole;
use App\Models\Invite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Invite $invitation
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $organizationName = $this->invitation->organization?->name;
        $appName = config('app.name');

        $subject = match ($this->invitation->role) {
            UserRole::ADMIN =>
            "You've been invited to join {$appName} as an Administrator",

            UserRole::SUPPORT_AGENT =>
            "You've been invited to join {$appName} as a Support Agent",

            UserRole::CLIENT =>
            $organizationName
                ? "You've been invited to join {$organizationName} on {$appName}"
                : "You've been invited to join {$appName}",
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $roleDescription = match ($this->invitation->role) {
            UserRole::ADMIN =>
            'You will be able to manage users, organizations, tickets, and platform settings.',

            UserRole::SUPPORT_AGENT =>
            'You will be able to manage support tickets and communicate with clients.',

            UserRole::CLIENT =>
            'You will be able to create support tickets and track requests for your organization.',
        };

        return new Content(
            markdown: 'emails.invitations.invite',
            with: [
                'inviterName' => $this->invitation->invitedBy->name,
                'organizationName' => $this->invitation->organization?->name,
                'roleLabel' => match ($this->invitation->role) {
                    UserRole::ADMIN => 'Administrator',
                    UserRole::SUPPORT_AGENT => 'Support Agent',
                    UserRole::CLIENT => 'Client',
                },
                'roleDescription' => $roleDescription,
                'personalMessage' => $this->invitation->message ?: null,
                'inviteUrl' => rtrim(config('app.frontend_url'), '/') .
                    '/accept-invite/' .
                    $this->invitation->token,
                'expiresAt' => $this->invitation->expires_at?->format('F j, Y'),
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
