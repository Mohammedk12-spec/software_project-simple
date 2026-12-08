<?php
session_start();
include 'db.php';

$message = "";
$error = "";

if (isset($_POST['reset_password'])) {
    $email = trim($_POST['email']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        $error = "We couldn't find an account with that email.";
    } elseif ($new_password != $confirm_password) {
        $error = "Passwords do not match.";
    } 
    elseif (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $update->bind_param("ss", $hashed_password, $email);

        if ($update->execute()) {
            $message = "Password updated! Redirecting to login...";
            // Refresh to login after 0 second
            header("refresh:0;url=login.php");
        } else {
            $error = "An internal error occurred. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Reset | HealthPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4361ee, #4cc9f0);
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            background-color: #f1f5f9;
            background-image: 
                radial-gradient(at 0% 0%, rgba(67, 97, 238, 0.1) 0px, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(76, 201, 240, 0.1) 0px, transparent 50%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
        }

        .reset-card {
            width: 440px;
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .icon-header {
            width: 70px;
            height: 70px;
            background: #eef2ff;
            color: #4361ee;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 20px;
        }

        h2 {
            color: #1e293b;
            font-weight: 800;
            text-align: center;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 8px;
        }

        .input-group-text {
            background: white;
            border-right: none;
            color: #94a3b8;
            border-radius: 12px 0 0 12px;
            padding-left: 15px;
        }

        .form-control {
            border-left: none;
            border-radius: 0 12px 12px 0;
            padding: 12px 15px;
            font-size: 0.95rem;
            border-color: #dee2e6;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #dee2e6;
        }

        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #4361ee;
            background-color: #fff;
        }

        .btn-reset {
            background: var(--primary-gradient);
            border: none;
            border-radius: 14px;
            padding: 14px;
            font-weight: 700;
            color: white;
            transition: 0.3s;
            margin-top: 10px;
            width: 100%;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(67, 97, 238, 0.3);
            opacity: 0.95;
            color: white;
        }

        .alert {
            border-radius: 12px;
            font-size: 0.85rem;
            font-weight: 500;
            border: none;
        }

        .back-link {
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #4361ee;
        }
    </style>
</head>
<body>

<div class="reset-card">
    <div class="icon-header">
        <i class="fa-solid fa-shield-halved"></i>
    </div>
    
    <h2>Reset Password</h2>
    <p class="text-center text-muted small mb-4">Enter your details to secure your account</p>

    <?php if($message != ""): ?>
        <div class="alert alert-success d-flex align-items-center">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if($error != ""): ?>
        <div class="alert alert-danger d-flex align-items-center">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">New Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="new_password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Confirm New Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock-open"></i></span>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="reset_password" class="btn btn-reset">
            Update Password
        </button>
    </form>

    <div class="text-center mt-4">
        <a href="login.php" class="back-link">
            <i class="fa-solid fa-arrow-left-long me-2"></i>Back to Login
        </a>
    </div>
</div>

</body>
</html>