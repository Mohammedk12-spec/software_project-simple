<?php
include 'db.php';

$success = false;
$error_message = '';

if(isset($_POST['register'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $raw_password = trim($_POST['password']);

    // PASSWORD LENGTH CHECK
    if(strlen($raw_password) < 6){
        $error_message = "Password must be at least 6 characters.";
    }

    if(empty($error_message)){
        $password = password_hash($raw_password, PASSWORD_DEFAULT);

        // Check if email already exists
        $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if($result->num_rows > 0){
            $error_message = "This email is already registered. Please try logging in.";
        } else {
            // Default role is 'user' (student)
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $name, $email, $password);
            
            if($stmt->execute()){
                $success = true;
            } else {
                $error_message = "Registration failed. Please try again.";
            }
            $stmt->close();
        }
        $check_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Student Account | EduStream</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --edu-primary: #6366f1;
            --edu-success: #10b981;
            --student-bg: #f8fafc;
        }

        body {
            background-color: var(--student-bg);
            background-image: 
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.08) 0, transparent 50%), 
                radial-gradient(at 0% 100%, rgba(168, 85, 247, 0.08) 0, transparent 50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid #e2e8f0;
            padding: 3.5rem 3rem;
            border-radius: 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 520px;
        }

        .brand-icon {
            width: 65px; height: 65px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--edu-primary);
            border-radius: 20px;
            display: flex;
            align-items: center; justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
        }

        .form-label {
            font-weight: 700; font-size: 0.75rem;
            color: #64748b; text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 8px;
        }

        .input-group {
            background: #f1f5f9;
            border-radius: 16px;
            border: 2px solid transparent;
            transition: 0.3s;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: var(--edu-primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .input-group-text { background: transparent; border: none; color: #94a3b8; padding-left: 20px; }

        .form-control {
            background: transparent; border: none; padding: 14px 15px;
            font-weight: 500; font-size: 0.95rem;
        }

        .form-control:focus { background: transparent; box-shadow: none; }

        .btn-register {
            background: var(--edu-primary);
            color: white; border: none; padding: 16px;
            border-radius: 16px; font-weight: 700;
            width: 100%; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 15px 25px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .strength-meter {
            height: 6px; width: 100%;
            background: #e2e8f0; border-radius: 10px;
            margin-top: 10px; overflow: hidden;
        }

        .strength-bar {
            height: 100%; width: 0%;
            transition: 0.5s ease;
        }

        .success-state { text-align: center; }
        .success-icon { font-size: 4.5rem; color: var(--edu-success); margin-bottom: 1.5rem; }

        @media (max-width: 480px) {
            .register-card { padding: 2.5rem 1.5rem; }
        }
    </style>
</head>
<body>

<div class="register-card animate__animated animate__fadeIn">
    <?php if ($success): ?>
        <div class="success-state animate__animated animate__zoomIn">
            <div class="success-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <h2 class="fw-bold text-dark">Ready to Learn!</h2>
            <p class="text-muted mb-4">Your student account has been created. Welcome to the EduStream family.</p>
            <a href="login.php" class="btn btn-register">Proceed to Student Portal</a>
        </div>
    <?php else: ?>
        <div class="text-center mb-5">
            <div class="brand-icon">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">Create Account</h3>
            <p class="text-muted small">Begin your learning journey today</p>
        </div>

        <?php if ($error_message): ?>
            <div class="alert alert-danger border-0 rounded-4 small py-3 animate__animated animate__shakeX">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-user"></i></span>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Student Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="name@email.com" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                    <input type="password" name="password" id="password_input" class="form-control" placeholder="Min. 6 characters" required onkeyup="checkStrength(this.value)">
                </div>
                <div class="strength-meter">
                    <div class="strength-bar" id="bar"></div>
                </div>
                <small class="text-muted mt-1 d-block" style="font-size: 0.7rem;" id="strength_text">Choose a secure password</small>
            </div>

            <button type="submit" name="register" class="btn btn-register">
                Create Student Account <i class="fa-solid fa-graduation-cap ms-2"></i>
            </button>
        </form>

        <div class="text-center mt-4 pt-2">
            <p class="small text-muted">Already a student? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--edu-primary);">Login here</a></p>
        </div>
    <?php endif; ?>
</div>

<script>
    function checkStrength(password) {
        let bar = document.getElementById("bar");
        let text = document.getElementById("strength_text");
        let strength = 0;
        
        if (password.length >= 6) strength += 40;
        if (password.match(/[A-Z]/)) strength += 20;
        if (password.match(/[0-9]/)) strength += 20;
        if (password.match(/[^A-Za-z0-9]/)) strength += 20;

        bar.style.width = strength + "%";
        
        if (strength <= 40) {
            bar.style.backgroundColor = "#ef4444";
            text.innerText = "Weak password";
        } else if (strength <= 80) {
            bar.style.backgroundColor = "#f59e0b";
            text.innerText = "Getting better...";
        } else {
            bar.style.backgroundColor = "#10b981";
            text.innerText = "Strong password!";
        }
    }
</script>

</body>
</html>