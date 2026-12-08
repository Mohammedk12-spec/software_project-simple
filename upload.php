<?php
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$message = "";
$messageType = "";

if(isset($_POST['upload'])){
    $title = trim($_POST['title']);
    $subject = trim($_POST['subject']);
    $semester = trim($_POST['semester']);
    $user_id = $_SESSION['user_id'];

    $file = $_FILES['file'];
    $filename = time() . "_" . str_replace(' ', '_', $file['name']);
    $destination = "uploads/" . $filename;

    $allowed = ['pdf','doc','docx'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if(in_array($ext, $allowed)){
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }

        if(move_uploaded_file($file['tmp_name'], $destination)){
            // Status defaults to 'pending' for admin moderation
            $stmt = $conn->prepare("INSERT INTO notes (user_id, title, subject, semester, file_path, status) VALUES (?,?,?,?,?,'pending')");
            $stmt->bind_param("issss", $user_id, $title, $subject, $semester, $destination);
            $stmt->execute();

            $message = "<strong>Excellent!</strong> Your material is uploaded and pending verification by the academic team.";
            $messageType = "success";
        } else {
            $message = "<strong>Error!</strong> Could not move the document to the server.";
            $messageType = "danger";
        }
    } else {
        $message = "<strong>Format Blocked!</strong> Please only upload PDF or Word documents.";
        $messageType = "warning";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Materials | EduPortal</title>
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
            background-image: 
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.05) 0, transparent 50%), 
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.05) 0, transparent 50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .upload-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 35px;
            padding: 3.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2e8f0;
            width: 100%;
            max-width: 650px;
        }

        .header-icon {
            width: 70px;
            height: 70px;
            background: rgba(99, 102, 241, 0.1);
            color: var(--edu-primary);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border: 2px solid #f1f5f9;
            padding: 14px 18px;
            border-radius: 16px;
            background: #f8fafc;
            transition: 0.3s;
            font-weight: 500;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--edu-primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        /* Modern Styled File Input */
        .file-upload-wrapper {
            position: relative;
            background: #eef2ff;
            border: 2px dashed #c7d2fe;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            transition: 0.3s;
        }

        .file-upload-wrapper:hover {
            background: #e0e7ff;
            border-color: var(--edu-primary);
        }

        .btn-upload {
            background: linear-gradient(135deg, var(--edu-primary) 0%, var(--edu-secondary) 100%);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-weight: 700;
            width: 100%;
            margin-top: 1.5rem;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
        }

        .btn-upload:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.3);
            color: white;
        }

        .alert {
            border: none;
            border-radius: 18px;
            padding: 18px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="upload-card animate__animated animate__fadeInUp">
    <div class="header-icon">
        <i class="fa-solid fa-file-arrow-up"></i>
    </div>
    
    <div class="text-center mb-5">
        <h3 class="fw-bold mb-1 text-dark">Contribution Portal</h3>
        <p class="text-muted small">Expand the Knowledge Hub by sharing your study materials</p>
    </div>

    <?php if ($message != ""): ?>
        <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fa-solid fa-circle-info me-2"></i> <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-md-12 mb-4">
                <label class="form-label">Material Title</label>
                <input type="text" name="title" class="form-control" placeholder="e.g. Organic Chemistry Part 2" required>
            </div>
            
            <div class="col-md-6 mb-4">
                <label class="form-label">Subject Category</label>
                <input type="text" name="subject" class="form-control" placeholder="e.g. Science" required>
            </div>

            <div class="col-md-6 mb-4">
                <label class="form-label">Semester</label>
                <select name="semester" class="form-select" required>
                    <option value="" disabled selected>Select Sem</option>
                    <?php for($i=1; $i<=8; $i++): ?>
                        <option value="<?php echo $i; ?>">Semester <?php echo $i; ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Document Attachment</label>
            <div class="file-upload-wrapper">
                <input type="file" name="file" class="form-control" style="opacity: 0; position: absolute; left: 0; top: 0; height: 100%; width: 100%; cursor: pointer;" required onchange="updateFileName(this)">
                <div id="file-label">
                    <i class="fa-regular fa-file-pdf fa-2x mb-2 text-primary"></i>
                    <p class="mb-0 small fw-bold text-dark">Click to browse or drag & drop</p>
                    <small class="text-muted">PDF, DOCX accepted (Max 10MB)</small>
                </div>
            </div>
        </div>

        <button type="submit" name="upload" class="btn-upload">
            Submit for Approval <i class="fa-solid fa-paper-plane ms-2 small"></i>
        </button>

        <div class="text-center mt-4">
            <a href="index.php" class="text-decoration-none small text-muted fw-bold">
                <i class="fa-solid fa-circle-left me-1"></i> Return to Hub
            </a>
        </div>
    </form>
</div>

<script>
    function updateFileName(input) {
        const label = document.getElementById('file-label');
        if (input.files && input.files.length > 0) {
            label.innerHTML = `
                <i class="fa-solid fa-file-circle-check fa-2x mb-2 text-success"></i>
                <p class="mb-0 small fw-bold text-dark">${input.files[0].name}</p>
                <small class="text-success">File selected successfully</small>
            `;
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>