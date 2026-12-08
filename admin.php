<?php
session_start();
include 'db.php';

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

date_default_timezone_set('Asia/Kolkata');
$user_name = $_SESSION['name'] ?? 'Admin';
$message = "";
$error = "";

// --- Handle Approval ---
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    $stmt = $conn->prepare("UPDATE notes SET status='approved' WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $message = "Document published successfully to the hub!";
    }
}

// --- Handle Rejection ---
if(isset($_GET['reject'])){
    $id = intval($_GET['reject']);
    $stmt = $conn->prepare("UPDATE notes SET status='rejected' WHERE id=?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        $message = "Resource rejected and removed from queue.";
    }
}

// --- Handle Role Change ---
if(isset($_POST['update_role'])){
    $target_user_id = intval($_POST['user_id']);
    $new_role = $_POST['role'];
    if($target_user_id === intval($_SESSION['user_id'])) {
        $error = 'Self-modification of admin roles is restricted.';
    } else {
        $update_role_stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
        $update_role_stmt->bind_param("si", $new_role, $target_user_id);
        if($update_role_stmt->execute()) $message = 'Access level updated.';
        else $error = 'Failed to update access.';
    }
}

// --- Dynamic Greeting Logic ---
$hour = date('H');
if ($hour < 12) { $greet = "Good Morning"; $sub = "Ready to organize the curriculum?"; }
elseif ($hour < 17) { $greet = "Good Afternoon"; $sub = "The learning hub is active!"; }
else { $greet = "Good Evening"; $sub = "Let's review the day's progress."; }

// Fetch Data
$pending_result = mysqli_query($conn, "SELECT n.*, u.name as uploader FROM notes n JOIN users u ON n.user_id = u.id WHERE n.status='pending' ORDER BY n.id DESC");
$users_result = mysqli_query($conn, "SELECT id, name, email, role FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | EduPortal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --admin-primary: #6366f1;
            --admin-dark: #0f172a;
            --bg-light: #f8fafc;
        }

        body { background-color: var(--bg-light); font-family: 'Plus Jakarta Sans', sans-serif; color: #334155; }

        /* Navigation */
        .admin-nav { background: white; border-bottom: 1px solid #e2e8f0; padding: 1rem 2rem; position: sticky; top: 0; z-index: 1000; }
        .brand-logo { font-weight: 800; color: var(--admin-primary); text-decoration: none; font-size: 1.2rem; }

        /* Dashboard Header */
        .dashboard-header { background: white; padding: 30px; border-radius: 24px; border: 1px solid #e2e8f0; margin: 30px 0; box-shadow: 0 4px 10px rgba(0,0,0,0.02); }
        
        /* Stats Cards */
        .stat-pill { background: #f1f5f9; border-radius: 12px; padding: 15px 25px; border: 1px solid #e2e8f0; }
        .stat-value { font-size: 1.5rem; font-weight: 800; color: var(--admin-primary); }

        /* Data Cards */
        .data-card { background: white; border-radius: 28px; border: 1px solid #e2e8f0; padding: 35px; box-shadow: 0 15px 35px rgba(0,0,0,0.03); margin-bottom: 40px; }
        
        .table thead th { background: #fcfdfe; color: #94a3b8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 1.5px solid #f1f5f9; }
        .table tbody td { padding: 18px 15px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .user-avatar { width: 40px; height: 40px; background: #eef2ff; color: var(--admin-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; }

        .btn-approve { background: #10b981; color: white; border: none; border-radius: 10px; padding: 8px 18px; font-weight: 700; transition: 0.3s; }
        .btn-approve:hover { background: #059669; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3); }

        .role-badge { font-size: 0.7rem; font-weight: 800; padding: 5px 12px; border-radius: 50px; }
        .bg-admin { background: #eef2ff; color: var(--admin-primary); }
        .bg-student { background: #f1f5f9; color: #64748b; }

        .alert-fancy { border: none; border-radius: 16px; padding: 18px; font-weight: 600; }
    </style>
</head>
<body>

<nav class="admin-nav d-flex justify-content-between align-items-center">
    <a href="index.php" class="brand-logo"><i class="fa-solid fa-shield-halved me-2"></i>EduPortal Admin</a>
    <div class="d-flex align-items-center gap-3">
        <a href="index.php" class="btn btn-light btn-sm rounded-pill px-3 fw-bold">Live Hub</a>
        <a href="logout.php" class="btn btn-danger btn-sm rounded-pill px-3 fw-bold">Sign Out</a>
    </div>
</nav>

<div class="container pb-5">
    <div class="dashboard-header animate__animated animate__fadeInDown">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold mb-1"><?php echo $greet; ?>, Admin <?php echo htmlspecialchars($user_name); ?>! 👋</h3>
                <p class="text-muted mb-0"><?php echo $sub; ?></p>
            </div>
            <div class="col-md-4 d-flex justify-content-end gap-3 d-none d-md-flex">
                <div class="stat-pill text-center">
                    <div class="stat-value"><?php echo mysqli_num_rows($pending_result); ?></div>
                    <div class="text-muted small fw-bold">Pending</div>
                </div>
                <div class="stat-pill text-center">
                    <div class="stat-value"><?php echo mysqli_num_rows($users_result); ?></div>
                    <div class="text-muted small fw-bold">Learners</div>
                </div>
            </div>
        </div>
    </div>

    <?php if($message): ?>
        <div class="alert alert-success alert-fancy animate__animated animate__headShake shadow-sm mb-4">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="data-card animate__animated animate__fadeInUp">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-file-signature text-primary me-2"></i>Content Approval Queue</h5>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Resource Details</th>
                        <th>Academic Field</th>
                        <th>Submitted By</th>
                        <th class="text-end">Verification</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($pending_result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($pending_result)): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['title']); ?></div>
                                    <small class="text-muted">Ref: #KB-<?php echo $row['id']; ?></small>
                                </td>
                                <td><span class="badge bg-light text-dark border fw-bold"><?php echo htmlspecialchars($row['subject']); ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar"><?php echo strtoupper(substr($row['uploader'], 0, 1)); ?></div>
                                        <span class="small fw-bold"><?php echo htmlspecialchars($row['uploader']); ?></span>
                                    </div>
                                </td>
                                <td class="text-end">
                                    <a href="admin.php?approve=<?php echo $row['id']; ?>" class="btn btn-approve shadow-sm me-2">Approve & Publish</a>
                                    <a href="admin.php?reject=<?php echo $row['id']; ?>" class="btn btn-danger shadow-sm" style="padding: 8px 18px; border-radius: 10px; font-weight: 700;" onclick="return confirm('Are you sure you want to reject this resource?');">Reject</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-center py-5 opacity-50">No documents awaiting review.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="data-card animate__animated animate__fadeInUp animate__delay-1s">
        <h5 class="fw-bold mb-4"><i class="fa-solid fa-users-gear text-primary me-2"></i>User Access Control</h5>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Learner Info</th>
                        <th>Role</th>
                        <th class="text-end">Assign Authority</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user_row = mysqli_fetch_assoc($users_result)): ?>
                        <tr>
                            <td>
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($user_row['name']); ?></div>
                                <div class="text-muted small"><?php echo htmlspecialchars($user_row['email']); ?></div>
                            </td>
                            <td>
                                <span class="role-badge <?php echo $user_row['role'] === 'admin' ? 'bg-admin' : 'bg-student'; ?>">
                                    <?php echo strtoupper($user_row['role']); ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <form method="POST" class="d-inline-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?php echo $user_row['id']; ?>">
                                    <select name="role" class="form-select form-select-sm rounded-pill" style="width: 120px;">
                                        <option value="user" <?php echo $user_row['role'] === 'user' ? 'selected' : ''; ?>>Student</option>
                                        <option value="admin" <?php echo $user_row['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <button type="submit" name="update_role" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>