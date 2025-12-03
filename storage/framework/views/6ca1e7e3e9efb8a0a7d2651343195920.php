<!DOCTYPE html>
<html>

<body>
    <p>Hello,</p>

    <p>You have been invited to join <strong><?php echo e($companyName); ?></strong>.</p>

    <p>Click the button below to accept the invitation:</p>

    <p>
        <a href="<?php echo e($inviteLink); ?>"
            style="padding: 10px 18px; background:#007bff; color:white; text-decoration:none; border-radius:5px;">
            Accept Invitation
        </a>
    </p>

    <p>Or open this link manually:</p>
    <p><?php echo e($inviteLink); ?></p>

    <br>
    <p>Thanks & Regards,</p>
    <p><?php echo e($companyName); ?> Team</p>
</body>

</html>
<?php /**PATH D:\xampp8.2\htdocs\Sam\app\resources\views/admin/emails/invitation.blade.php ENDPATH**/ ?>