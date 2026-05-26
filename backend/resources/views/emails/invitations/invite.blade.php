<x-mail::message>
# You've been invited to join {{ config('app.name') }}

{{ $inviterName }} has invited you to join {{ config('app.name') }}.

@if($organizationName)
**Organization:** {{ $organizationName }}
@endif

**Role:** {{ $roleLabel }}

{{ $roleDescription }}

@if($personalMessage)
<x-mail::panel>
{{ $inviterName }} included a personal message:

{{ $personalMessage }}
</x-mail::panel>
@endif

<x-mail::button :url="$inviteUrl">
Accept Invitation
</x-mail::button>

This invitation expires on **{{ $expiresAt }}**.

If the button above does not work, copy and paste this URL into your browser:

{{ $inviteUrl }}

<x-mail::panel>
If you were not expecting this invitation, you can safely ignore this email.
</x-mail::panel>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
