<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invitation Accepted</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f5f7;
        }

        .invite-success-card {
            max-width: 480px;
            margin: 60px auto;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            padding: 30px 28px;
            text-align: center;
        }

        .invite-success-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            background: rgba(34, 197, 94, 0.1);
            font-size: 34px;
        }

        .invite-title {
            font-size: 1.45rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #111827;
        }

        .invite-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
            margin-bottom: 18px;
        }

        .invite-meta {
            font-size: 0.9rem;
            color: #4b5563;
            background: #f9fafb;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 22px;
        }

        .invite-btn-primary {
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 500;
        }

        .invite-footer-note {
            margin-top: 14px;
            font-size: 0.8rem;
            color: #9ca3af;
        }
    </style>
</head>

<body>
    <div class="invite-success-card">
        <div class="invite-success-icon">
            ✓
        </div>

        <h1 class="invite-title">Invitation Accepted Successfully</h1>

        <p class="invite-subtitle">Your invitation has been verified and accepted.</p>


        
        <p>You can also login directly using the following credentials:</p>

        <p><strong>Login Email:</strong> <?php echo e($loginEmail ?? $email); ?></p>
        <p><strong>Temporary Password:</strong> <?php echo e($password); ?></p>





        <div class="invite-meta">
            <?php if(!empty($companyName)): ?>
            <div><strong>Company:</strong> <?php echo e($companyName); ?></div>
            <?php endif; ?>

            <?php if(!empty($email)): ?>
            <div><strong>Email:</strong> <?php echo e($email); ?></div>
            <?php endif; ?>
        </div>

        
        <a href="<?php echo e(route('login')); ?>" class="btn btn-primary invite-btn-primary">
            Continue to Login
        </a>

        <div class="invite-footer-note">
            If you already have an account, simply log in to continue.
        </div>
    </div>
</body>

</html><?php /**PATH D:\xampp\htdocs\Sambark\resources\views/admin/company/success.blade.php ENDPATH**/ ?>