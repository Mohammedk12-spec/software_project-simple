<?php
session_start();
include 'db.php';

$error = "";

if(isset($_POST['login'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name']; 
        header("Location: index.php");
        exit();
    } else {
        $error = "Incorrect email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | EduStream Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --edu-primary: #6366f1;
            --edu-secondary: #a855f7;
            --student-bg: #f8fafc;
        }

        body {
            background-color: var(--student-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-wrapper {
            display: flex;
            width: 1000px;
            max-width: 95%;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        }

        /* Left Side: Student/Learning Banner */
        .login-banner {
            background: linear-gradient(135deg, var(--edu-primary), var(--edu-secondary));
            width: 45%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .login-banner h2 { font-weight: 800; font-size: 2.2rem; }
        .login-banner p { opacity: 0.9; font-size: 1rem; line-height: 1.6; }

        .floating-icons i {
            position: absolute;
            opacity: 0.1;
            animation: float 6s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* Right Side: Form */
        .login-form-area {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 60px; height: 60px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--edu-primary);
            border-radius: 15px;
            display: flex;
            align-items: center; justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 700; font-size: 0.85rem;
            color: #475569; margin-bottom: 8px;
        }

        .input-group {
            background: #f1f5f9;
            border: 2px solid transparent;
            border-radius: 14px;
            overflow: hidden;
            transition: 0.3s;
        }

        .input-group:focus-within {
            border-color: var(--edu-primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .input-group-text {
            background: transparent; border: none; color: #94a3b8;
        }

        .form-control {
            background: transparent; border: none; padding: 14px 10px;
            font-weight: 500;
        }

        .form-control:focus { background: transparent; box-shadow: none; }

        .btn-edu {
            background: var(--edu-primary);
            color: white; border: none; padding: 16px;
            border-radius: 14px; font-weight: 700;
            width: 100%; transition: 0.3s;
            margin-top: 20px;
        }

        .btn-edu:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .alert-edu {
            background: #fff1f2; border: 1px solid #ffe4e6;
            color: #e11d48; border-radius: 12px; font-size: 0.9rem;
        }

        @media (max-width: 850px) {
            .login-banner { display: none; }
            .login-wrapper { width: 450px; }
        }
    </style>
</head>
<body>

<div class="login-wrapper animate__animated animate__zoomIn">
    <div class="login-banner">
        <div class="floating-icons">
            <i class="fa-solid fa-book" style="top: 10%; left: 10%; font-size: 3rem;"></i>
            <i class="fa-solid fa-graduation-cap" style="bottom: 15%; right: 15%; font-size: 4rem;"></i>
            <i class="fa-solid fa-pencil" style="top: 50%; right: 5%; font-size: 2rem;"></i>
        </div>
        
        <i class="fa-solid fa-lightbulb mb-4" style="font-size: 3.5rem;"></i>
        <h2>Empower Your Future.</h2>
        <p class="mt-3">Log in to access your courses, track your learning progress, and connect with your mentors.</p>
        
        <div class="mt-auto">
            <small>© 2026 Project Teddy Learning Platform</small>
        </div>
    </div>

    <div class="login-form-area">
        <div class="brand-icon">
            <i class="fa-solid fa-user-graduate"></i>
        </div>
        
        <h3 class="fw-bold text-dark mb-1">Student Login</h3>
        <p class="text-muted small mb-4">Welcome back! Please enter your credentials.</p>

        <?php if ($error != ""): ?>
            <div class="alert alert-edu animate__animated animate__shakeX">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">E-MAIL ADDRESS</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="student@edu.com" required>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label">PASSWORD</label>
                    <a href="forgot_password.php" class="text-decoration-none small fw-bold" style="color: var(--edu-primary);">Forgot?</a>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <span class="input-group-text pe-3" style="cursor: pointer;" onclick="togglePassword()">
                        <i class="fa-regular fa-eye-slash" id="toggleIcon"></i>
                    </span>
                </div>
            </div>

            <button type="submit" name="login" class="btn-edu">
                Start Learning <i class="fa-solid fa-rocket ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4 text-muted small">
            Don't have an account? <a href="register.php" class="fw-bold text-decoration-none" style="color: var(--edu-secondary);">Create One</a>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordField = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");
        if (passwordField.type === "password") {
            passwordField.type = "text";
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        } else {
            passwordField.type = "password";
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        }
    }
</script>

</body>
</html>