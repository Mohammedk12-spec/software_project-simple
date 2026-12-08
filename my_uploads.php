<?php
session_start();
include 'db.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'] ?? 'Student';
$role = $_SESSION['role'] ?? 'user';

// Fetch user's uploaded notes
$result = mysqli_query($conn, "SELECT * FROM notes WHERE user_id=$user_id ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Uploads | EduPortal</title>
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
            content: "\f093"; /* Upload icon */
            font-family: "Font Awesome 6 Free"; font-weight: 900;
            position: absolute; right: -20px; bottom: -20px;
            font-size: 15rem; opacity: 0.1; transform: rotate(-15deg);
        }

        /* --- Upload Cards --- */
        .upload-card {
            background: white; border-radius: 24px; padding: 30px;
            border: 1px solid #e2e8f0;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%; display: flex; flex-direction: column;
        }

        .upload-card:hover {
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

        .status-badge {
            display: inline-block;
            font-size: 0.7rem; font-weight: 800;
            padding: 6px 14px; border-radius: 50px;
            text-transform: uppercase;
            width: fit-content;
            margin-bottom: 15px;
        }

        .status-approved {
            background: #dcfce7; color: #166534;
        }

        .status-pending {
            background: #fef3c7; color: #92400e;
        }

        .status-rejected {
            background: #fee2e2; color: #991b1b;
        }

        .card-meta {
            display: flex;
            gap: 20px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            font-size: 0.9rem;
            color: #64748b;
        }

        .card-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-action {
            background: var(--edu-primary);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-top: auto;
        }

        .btn-action:hover {
            background: #4f46e5;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-delete {
            background: #fee2e2;
            color: #991b1b;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            margin-left: 10px;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #fecaca;
            color: #7f1d1d;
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
        <a href="categories.php" class="nav-link"><i class="fa-solid fa-layer-group"></i> Subjects</a>
        <a href="my_uploads.php" class="nav-link active"><i class="fa-solid fa-cloud-arrow-up"></i> My Uploads</a>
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
            <h5 class="fw-bold mb-0">My Uploads</h5>
            <p class="text-muted small mb-0">Track and manage all your shared materials</p>
        </div>
        
        <a href="upload.php" class="btn btn-primary rounded-pill px-4 fw-bold">
            <i class="fa-solid fa-plus me-2"></i> Upload New
        </a>
    </header>

    <section class="hero-banner animate__animated animate__fadeIn">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-3">Your Shared Materials</h1>
                <p class="lead opacity-75 mb-0">View the status of all materials you've uploaded and shared with the community.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="fa-solid fa-cloud-arrow-up fa-8x opacity-25"></i>
            </div>
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Upload History</h4>
            <span class="text-muted small fw-bold"><?php echo mysqli_num_rows($result); ?> Total Uploads</span>
        </div>

        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
                        <div class="upload-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="file-icon">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </div>
                                <span class="status-badge status-<?php echo $row['status']; ?>">
                                    <?php echo ucfirst($row['status']); ?>
                                </span>
                            </div>
                            
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($row['subject']); ?></p>
                            
                            <div class="card-meta">
                                <span>
                                    <i class="fa-solid fa-book"></i>
                                    Sem <?php echo $row['semester']; ?>
                                </span>
                                <span>
                                    <i class="fa-solid fa-download"></i>
                                    <?php echo $row['downloads']; ?> Downloads
                                </span>
                            </div>

                            <div class="mt-auto pt-3">
                                <?php if($row['status'] === 'pending'): ?>
                                    <p class="text-muted small mb-3"><i class="fa-solid fa-hourglass-half me-1"></i> Awaiting Admin Review</p>
                                <?php elseif($row['status'] === 'rejected'): ?>
                                    <p class="text-danger small mb-3"><i class="fa-solid fa-circle-exclamation me-1"></i> Upload Was Rejected</p>
                                <?php else: ?>
                                    <p class="text-success small mb-3"><i class="fa-solid fa-circle-check me-1"></i> Published and Live</p>
                                <?php endif; ?>
                                
                                <div>
                                    <button type="button" class="btn-action" data-bs-toggle="modal" data-bs-target="#detailsModal<?php echo $row['id']; ?>">
                                        View Details
                                    </button>
                                    <button type="button" class="btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Modal -->
                    <div class="modal fade" id="detailsModal<?php echo $row['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 rounded-4">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold">Upload Details</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Title:</strong> <?php echo htmlspecialchars($row['title']); ?></p>
                                    <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>
                                    <p><strong>Semester:</strong> <?php echo $row['semester']; ?></p>
                                    <p><strong>Status:</strong> <span class="status-badge status-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></p>
                                    <p><strong>Downloads:</strong> <?php echo $row['downloads']; ?></p>
                                    <p><strong>Uploaded:</strong> <?php echo date('M d, Y', strtotime($row['created_at'] ?? 'now')); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <div class="bg-white rounded-5 p-5 shadow-sm d-inline-block">
                        <i class="fa-regular fa-folder-open fa-3x text-light mb-3"></i>
                        <p class="text-muted mb-3">You haven't uploaded any materials yet.</p>
                        <a href="upload.php" class="btn btn-primary rounded-pill px-4">
                            <i class="fa-solid fa-plus me-2"></i> Upload Your First Material
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(id) {
    if(confirm('Are you sure you want to delete this upload?')) {
        window.location.href = 'delete_upload.php?id=' + id;
    }
}
</script>
</body>
</html>
