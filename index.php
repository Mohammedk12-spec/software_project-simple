<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = 'Student';
$role = $_SESSION['role'] ?? 'user';

if ($user_id) {
    $stmt = $conn->prepare("SELECT name, role FROM users WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user_data = $user_result->fetch_assoc();
    if ($user_data) {
        $user_name = trim($user_data['name']);
        $role = $user_data['role'] ?? $role;
    }
    $stmt->close();
}

$hour = (int) date('G');
if ($hour >= 5 && $hour < 12) {
    $time_greeting = 'Good Morning';
} elseif ($hour >= 12 && $hour < 18) {
    $time_greeting = 'Good Afternoon';
} else {
    $time_greeting = 'Good Evening';
}

$safe_user_name = htmlspecialchars($user_name);
if ($user_id) {
    if ($role === 'admin') {
        $greeting_title = "Welcome back, $safe_user_name!";
        $greeting_subtext = 'Ready to manage notes, approve uploads, and keep the community learning?';
    } else {
        $greeting_title = "$time_greeting, $safe_user_name!";
        $greeting_subtext = 'Ready to expand your knowledge today?';
    }
} else {
    $greeting_title = 'Welcome!';
    $greeting_subtext = 'Sign in to start sharing and discovering notes.';
}

// Check if subject filter is applied
$filtered_subject = null;
if (isset($_GET['subject'])) {
    $filtered_subject = trim($_GET['subject']);
}

// Fetch approved notes with optional subject filter
if ($filtered_subject) {
    $stmt = $conn->prepare("SELECT * FROM notes WHERE status='approved' AND subject=? ORDER BY id DESC");
    $stmt->bind_param("s", $filtered_subject);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = mysqli_query($conn, "SELECT * FROM notes WHERE status='approved' ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knowledge Hub | Project Teddy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --edu-primary: #6366f1;
            --edu-secondary: #a855f7;
            --bg-light: #f8fafc;
            --text-dark: #0f172a;
            --sidebar-width: 280px;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            margin: 0;
            display: flex;
        }

        /* --- Sidebar Navigation --- */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: white;
            position: fixed;
            left: 0; top: 0;
            padding: 30px 20px;
            border-right: 1px solid #e2e8f0;
            z-index: 1000;
        }

        .nav-link {
            display: flex; align-items: center; padding: 14px 18px;
            border-radius: 14px; color: #64748b; font-weight: 600;
            text-decoration: none; transition: 0.3s; margin-bottom: 10px;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(99, 102, 241, 0.1);
            color: var(--edu-primary);
        }

        .nav-link i { margin-right: 15px; font-size: 1.2rem; }

        /* --- Main Content --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
        }

        .top-bar {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 40px;
        }

        /* --- Hero Section --- */
        .hero-banner {
            background: linear-gradient(135deg, var(--edu-primary), var(--edu-secondary));
            border-radius: 30px;
            padding: 60px;
            color: white;
            margin-bottom: 50px;
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2);
            position: relative;
            overflow: hidden;
        }

        .hero-banner::after {
            content: "\f19d"; /* Graduation cap icon */
            font-family: "Font Awesome 6 Free"; font-weight: 900;
            position: absolute; right: -20px; bottom: -20px;
            font-size: 15rem; opacity: 0.1; transform: rotate(-15deg);
        }

        /* --- Resource Cards --- */
        .note-card {
            background: white; border-radius: 24px; padding: 30px;
            border: 1px solid #e2e8f0;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%; display: flex; flex-direction: column;
        }

        .note-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border-color: var(--edu-primary);
        }

        .file-icon {
            width: 50px; height: 50px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--edu-primary);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; margin-bottom: 20px;
        }

        .semester-tag {
            background: #f1f5f9; color: #64748b;
            font-size: 0.7rem; font-weight: 800;
            padding: 6px 14px; border-radius: 50px;
            text-transform: uppercase;
        }

        .btn-download {
            background: var(--edu-primary); color: white;
            border-radius: 14px; padding: 12px;
            font-weight: 700; width: 100%;
            transition: 0.3s; text-decoration: none;
            display: block; text-align: center;
        }

        .btn-download:hover {
            background: #4f46e5; box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
            color: white;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; padding: 20px; }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="mb-5 px-3">
        <h3 class="fw-bold" style="color: var(--edu-primary);"><i class="fa-solid fa-graduation-cap me-2"></i>EduPortal</h3>
    </div>
    
    <nav>
        <a href="index.php" class="nav-link active"><i class="fa-solid fa-house"></i> Home</a>
        <a href="categories.php" class="nav-link"><i class="fa-solid fa-layer-group"></i> Subjects</a>
        <a href="my_uploads.php" class="nav-link"><i class="fa-solid fa-cloud-arrow-up"></i> My Uploads</a>
        <?php if($role == 'admin'): ?>
            <a href="admin.php" class="nav-link"><i class="fa-solid fa-shield-halved"></i> Admin Panel</a>
        <?php endif; ?>
        <hr class="my-4">
        <a href="profile.php" class="nav-link"><i class="fa-solid fa-circle-user"></i> Profile</a>
        <a href="logout.php" class="nav-link text-danger"><i class="fa-solid fa-power-off"></i> Logout</a>
    </nav>
</aside>

<main class="main-content">
    <header class="top-bar">
        <div>
            <h5 class="fw-bold mb-0"><?php echo $greeting_title; ?></h5>
            <p class="text-muted small mb-0"><?php echo $greeting_subtext; ?></p>
        </div>
        
        <?php if($user_id): ?>
            <a href="upload.php" class="btn btn-primary rounded-pill px-4 fw-bold">
                <i class="fa-solid fa-plus me-2"></i> Share Material
            </a>
        <?php else: ?>
            <a href="login.php" class="btn btn-primary rounded-pill px-4 fw-bold">Sign In</a>
        <?php endif; ?>
    </header>

    <section class="hero-banner animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-3">Accelerate Your Learning.</h1>
                <p class="lead opacity-75 mb-0">Join our community of students sharing verified notes, previous papers, and study guides.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fa-solid fa-book-open-reader fa-8x opacity-25"></i>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold mb-0"><?php echo $filtered_subject ? htmlspecialchars($filtered_subject) . ' Materials' : 'Recent Uploads'; ?></h4>
                <?php if($filtered_subject): ?>
                    <a href="index.php" class="btn btn-sm btn-light rounded-pill px-3">
                        <i class="fa-solid fa-times me-1"></i> Clear Filter
                    </a>
                <?php endif; ?>
            </div>
            <span class="text-muted small fw-bold"><?php echo mysqli_num_rows($result); ?> Resources Available</span>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
                        <div class="note-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="file-icon">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <span class="semester-tag">Sem <?php echo $row['semester']; ?></span>
                            </div>
                            
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p class="text-muted small mb-4"><?php echo htmlspecialchars($row['subject']); ?></p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted small"><i class="fa-solid fa-eye me-1"></i> 124 Views</span>
                                    <span class="text-muted small"><i class="fa-solid fa-download me-1"></i> <?php echo $row['downloads']; ?></span>
                                </div>
                                <a href="download.php?id=<?php echo $row['id']; ?>" class="btn-download">
                                    Get Material <i class="fa-solid fa-arrow-down-long ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="bg-white rounded-5 p-5 shadow-sm d-inline-block">
                        <i class="fa-regular fa-folder-open fa-3x text-light mb-3"></i>
                        <p class="text-muted mb-0"><?php echo $filtered_subject ? 'No materials found for this subject.' : 'No approved resources available right now.'; ?></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>