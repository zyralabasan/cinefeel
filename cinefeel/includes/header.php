<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineFeel - <?php echo $pageTitle ?? 'Movie Recommendations Based on Mood'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/cinefeel/assets/css/style.css">
    <link rel="icon" href="/cinefeel/assets/images/logo.jpg">
    <?php if (isset($isAdminPage) && $isAdminPage): ?>
    <link rel="stylesheet" href="/cinefeel/assets/css/admin.css">
    <?php endif; ?>
    <!-- jQuery CDN -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>const API_BASE_URL = "<?php echo API_BASE; ?>";</script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/cinefeel/index.php">
                <img src="/cinefeel/assets/images/logo2.jpg" alt="CineFeel Logo" height="40" class="me-2">
                CineFeel<?php echo isset($isAdminPage) ? ' Admin' : ''; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if (isset($isAdminPage) && $isAdminPage): ?>
                        <!-- Admin Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="/cinefeel/admin/index.php"><i class="fas fa-tachometer-alt me-1"></i> Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/cinefeel/admin/movies.php"><i class="fas fa-film me-1"></i> Movies</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/cinefeel/admin/moods.php"><i class="fas fa-smile me-1"></i> Moods</a>
                        </li>
                    <?php else: ?>
                        <!-- Public Navigation -->
                        <li class="nav-item">
                            <a class="nav-link" href="/cinefeel/index.php">Home</a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <!-- Admin Panel Button and Login Button -->
                <?php if (!isset($isAdminPage) || !$isAdminPage): ?>
                <div class="navbar-nav ms-auto">
                    <div class="nav-item">
                        <button id="adminPanelBtn" class="btn btn-outline-light me-2" onclick="toggleLoginButton()">
                            <i class="fas fa-cog me-1"></i> Admin Panel
                        </button>
                        <a id="loginBtn" href="/cinefeel/admin/login.php" class="btn btn-primary d-none">
                            <i class="fas fa-sign-in-alt me-1"></i> Login
                        </a>
                    </div>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </nav>

    <main class="container my-4">
