<x-mail::message>
# New contact inquiry

A visitor sent a message through the {{ $companyName }} website.

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $inquiry->name }} |
| **Phone** | {{ $inquiry->phone }} |
| **Email** | {{ $inquiry->email ?: '—' }} |
| **Subject** | {{ $inquiry->subject }} |
| **Received** | {{ $inquiry->created_at->timezone(config('app.timezone'))->format('d M Y, h:i A') }} |
</x-mail::table>

**Message**

{{ $inquiry->message }}

<x-mail::button :url="$url">
View in admin panel
</x-mail::button>
</x-mail::message>
