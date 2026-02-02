<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>New Contact Message</title>
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">

    <div style="background-color: #000; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="color: #CCFF00; margin: 0; font-size: 24px;">New Message Received</h1>
    </div>

    <div
        style="background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px;">
        <p style="margin-bottom: 20px;">Hi Admin,</p>
        <p>You have received a new message from your website contact form.</p>

        <div style="background-color: #fff; padding: 20px; border-left: 4px solid #CCFF00; margin: 20px 0;">
            <p style="margin: 5px 0;"><strong>Name:</strong> {{ $data['name'] }}</p>
            <p style="margin: 5px 0;"><strong>Email:</strong> <a
                    href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></p>
            <p style="margin: 5px 0;"><strong>Subject:</strong> {{ $data['subject'] ?? 'No Subject' }}</p>
            <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">
            <p style="margin: 5px 0;"><strong>Message:</strong></p>
            <p style="white-space: pre-wrap; margin-top: 5px;">{{ $data['message'] }}</p>
        </div>

        <p style="font-size: 12px; color: #888; margin-top: 30px; text-align: center;">
            This email was sent automatically from {{ config('app.name') }}.
        </p>
    </div>

</body>

</html>