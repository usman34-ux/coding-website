<h2>Thanks for reaching out, {{ $contact->name }}</h2>
<p>We received your message and will respond shortly.</p>
<p><strong>Your message:</strong></p>
<p>{{ $contact->message }}</p>
<p>Regards,<br>{{ config('app.name') }}</p>
