<!DOCTYPE html>
<html>

<body>
    <p>Hello,</p>

    <p>You have been invited to join <strong>{{ $companyName }}</strong>.</p>

    <p>Click the button below to accept the invitation:</p>

    <p>
        <a href="{{ $inviteLink }}"
            style="padding: 10px 18px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">
            Accept Invitation
        </a>
    </p>

    <p>Or open this link manually:</p>
    <p>{{ $inviteLink }}</p>

    <br>
    <p>Thanks & Regards,</p>
    <p>{{ $companyName }} Team</p>
</body>

</html>
