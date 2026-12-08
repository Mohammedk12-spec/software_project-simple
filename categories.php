<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['name'] ?? 'Student';
$role = $_SESSION['role'] ?? 'user';

// Fetch unique subjects from notes with counts
$subjects_result = mysqli_query($conn, "SELECT subject, COUNT(*) as count FROM notes WHERE status='approved' GROUP BY subject ORDER BY subject ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects | EduPortal</title>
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
            content: "\f02d"; /* Book icon */
            font-family: "Font Awesome 6 Free"; font-weight: 900;
            position: absolute; right: -20px; bottom: -20px;
            font-size: 15rem; opacity: 0.1; transform: rotate(-15deg);
        }

        /* --- Subject Cards --- */
        .subject-card {
            background: white; border-radius: 24px; padding: 30px;
            border: 1px solid #e2e8f0;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-align: center;
            display: flex; flex-direction: column; justify-content: center;
            height: 100%;
        }

        .subject-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border-color: var(--edu-primary);
        }

        .subject-icon {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, var(--edu-primary), var(--edu-secondary));
            color: white;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; margin: 0 auto 20px;
        }

        .subject-name {
            font-size: 1.2rem; font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
        }

        .subject-count {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 20px;
        }

        .btn-explore {
            background: var(--edu-primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-explore:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3);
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
        <a href="index.php" class="nav-link"><i class="fa-solid fa-house"></i> Home</a>
        <a href="categories.php" class="nav-link active"><i class="fa-solid fa-layer-group"></i> Subjects</a>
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
            <h5 class="fw-bold mb-0">Browse Subjects</h5>
            <p class="text-muted small mb-0">Explore our comprehensive collection of study materials</p>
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
                <h1 class="display-5 fw-bold mb-3">All Subjects</h1>
                <p class="lead opacity-75 mb-0">Organize your learning by subject. Find notes, papers, and guides for every topic.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fa-solid fa-folder-open fa-8x opacity-25"></i>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Available Subjects</h4>
            <span class="text-muted small fw-bold"><?php echo mysqli_num_rows($subjects_result); ?> Subjects</span>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($subjects_result) > 0): ?>
                <?php while($subject_row = mysqli_fetch_assoc($subjects_result)): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 animate__animated animate__fadeInUp">
                        <div class="subject-card">
                            <div class="subject-icon">
                                <i class="fa-solid fa-book"></i>
                            </div>
                            <div class="subject-name"><?php echo htmlspecialchars($subject_row['subject']); ?></div>
                            <div class="subject-count">
                                <i class="fa-solid fa-file-pdf me-1"></i>
                                <?php echo $subject_row['count']; ?> Material<?php echo $subject_row['count'] != 1 ? 's' : ''; ?>
                            </div>
                            <a href="index.php?subject=<?php echo urlencode($subject_row['subject']); ?>" class="btn-explore">
                                View Materials <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="bg-white rounded-5 p-5 shadow-sm d-inline-block">
                        <i class="fa-regular fa-folder-open fa-3x text-light mb-3"></i>
                        <p class="text-muted mb-0">No subjects available yet.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
