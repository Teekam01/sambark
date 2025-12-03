<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invitation Error</title>
    <style>
        body {
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .error-box {
            background: white;
            padding: 40px 50px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 450px;
            width: 100%;
        }

        h2 {
            margin-bottom: 12px;
            color: #dc3545;
        }

        p {
            margin-bottom: 25px;
            color: #444;
            font-size: 15px;
        }

        a {
            background: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="error-box">
        <h2>Invitation Link Invalid ⚠️</h2>
        <p><?php echo e($message ?? 'This invitation link is invalid, expired, or already used.'); ?></p>
    </div>

</body>

</html><?php /**PATH D:\xampp\htdocs\Sambark\resources\views/admin/company/error.blade.php ENDPATH**/ ?>