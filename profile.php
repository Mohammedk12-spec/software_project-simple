<?php
session_start();
include 'db.php';

// CHECK LOGIN
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// UPDATE PROFILE
if(isset($_POST['update_profile'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    $check = $conn->prepare("SELECT id FROM users WHERE email=? AND id != ?");
    $check->bind_param("si", $email, $user_id);
    $check->execute();
    $check_result = $check->get_result();

    if($check_result->num_rows > 0){
        $error = "Email already exists.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $email, $user_id);
        if($stmt->execute()){
            $_SESSION['name'] = $name;
            $success = "Profile updated successfully.";
        } else {
            $error = "Failed to update profile.";
        }
    }
}

// CHANGE PASSWORD
if(isset($_POST['change_password'])){
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if(strlen($new_password) < 6){
        $error = "Password must be at least 6 characters.";
    } elseif($new_password != $confirm_password){
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_password = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $update_password->bind_param("si", $hashed_password, $user_id);
        if($update_password->execute()){
            $success = "Password changed successfully.";
        } else {
            $error = "Password update failed.";
        }
    }
}

// GET USER DATA
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | EduPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --edu-primary: #6366f1;
            --edu-secondary: #a855f7;
            --bg-light: #f8fafc;
            --card-border: #e2e8f0;
        }

        body {
            background-color: var(--bg-light);
            background-image: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0px, transparent 50%), 
                              radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.05) 0px, transparent 50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1e293b;
        }

        .settings-container {
            max-width: 850px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .settings-card {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--card-border);
            padding: 40px;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.04);
            margin-bottom: 30px;
        }

        .header-title {
            font-weight: 800;
            letter-spacing: -1px;
            color: #0f172a;
        }

        .section-label {
            font-weight: 700;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }

        .section-label i { margin-right: 10px; color: var(--edu-primary); }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 1.5px solid var(--card-border);
            background-color: #fcfdfe;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--edu-primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background-color: #fff;
        }

        .form-control[readonly] {
            background-color: #f1f5f9;
            cursor: not-allowed;
            opacity: 0.8;
        }

        .btn-update {
            background: var(--edu-primary);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-update:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .btn-password {
            background: #1e293b;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-password:hover {
            background: #0f172a;
            color: white;
        }

        .alert {
            border-radius: 16px;
            border: none;
            font-weight: 600;
            padding: 16px 20px;
        }

        .profile-badge {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--edu-primary), var(--edu-secondary));
            color: white;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .back-btn {
            text-decoration: none;
            color: #64748b;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-btn:hover { color: var(--edu-primary); }
    </style>
</head>
<body>

<div class="settings-container animate__animated animate__fadeIn">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="index.php" class="back-btn"><i class="fa-solid fa-arrow-left me-2"></i>Dashboard</a>
        <h3 class="header-title mb-0">Account Settings</h3>
        <div style="width: 80px;"></div> </div>

    <?php if($success != ""): ?>
        <div class="alert alert-success animate__animated animate__slideInDown shadow-sm">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if($error != ""): ?>
        <div class="alert alert-danger animate__animated animate__shakeX shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <div class="settings-card">
        <div class="profile-badge">
            <?php echo strtoupper(substr($user['name'], 0, 1)); ?>
        </div>
        
        <div class="section-label">
            <i class="fa-solid fa-user-circle"></i> Profile Information
        </div>

        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Student Role</label>
                    <input type="text" class="form-control" value="<?php echo ucfirst(htmlspecialchars($user['role'])); ?>" readonly>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <button type="submit" name="update_profile" class="btn btn-update">
                Save Changes <i class="fa-solid fa-check ms-2"></i>
            </button>
        </form>
    </div>

    <div class="settings-card">
        <div class="section-label">
            <i class="fa-solid fa-shield-halved"></i> Security & Password
        </div>

        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Re-type password" required>
                </div>
            </div>

            <button type="submit" name="change_password" class="btn btn-password">
                Update Security <i class="fa-solid fa-lock ms-2"></i>
            </button>
        </form>
    </div>

    <div class="text-center">
        <p class="text-muted small">Need to delete your account? Please contact our <a href="support.php" class="text-decoration-none fw-bold">Academic Support Team</a>.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>