<?php
require_once '../includes/config.php';

$pageTitle = 'Admin Dashboard';
$adminScript = true;

// Get stats for dashboard using models
$moviesCount = $movieModel->getMovieCount();
$moodsCount = $moodModel->getMoodCount();

// Get recent movies with all necessary data
// getFeaturedMovies now returns primary_genre and genres_list
$recentMovies = $movieModel->getFeaturedMovies(5);

$isAdminPage = true;
require_once '../includes/header.php';
?>


<div class="admin-container">
    <!-- Dashboard Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="dashboard-title">Admin Dashboard</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/admin/movies.php" class="btn btn-main">
                <i class="fas fa-film me-1"></i> Manage Movies
            </a>
            <a href="moods.php" class="btn btn-alt">
                <i class="fas fa-smile me-1"></i> Manage Moods
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div>
                    <p class="stat-label">Total Movies</p>
                    <h3 class="stat-value"><?php echo $moviesCount; ?></h3>
                </div>
                <i class="fas fa-film stat-icon"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card violet">
                <div>
                    <p class="stat-label">Total Moods</p>
                    <h3 class="stat-value"><?php echo $moodsCount; ?></h3>
                </div>
                <i class="fas fa-smile stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- Recently Added Movies -->
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0">Recently Added Movies</h6>
            <a href="<?php echo BASE_URL; ?>/admin/movies.php" class="btn btn-small">View All</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Poster</th>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Mood</th>
                            <th>Year</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentMovies)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-film fa-3x text-muted mb-2"></i>
                                <p class="text-muted">No movies found. Add your first movie!</p>
                                <a href="<?php echo BASE_URL; ?>/admin/movies.php" class="btn btn-main">
                                    <i class="fas fa-plus me-1"></i> Add Movie
                                </a>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($recentMovies as $movie): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($movie['poster_url'])): ?>
                                        <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" 
                                            alt="<?php echo htmlspecialchars($movie['title']); ?>" 
                                            class="poster-img">
                                    <?php else: ?>
                                        <div class="poster-placeholder">
                                            <i class="fas fa-film text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($movie['title']); ?></td>
                                <td><span class="badge bg-danger"><?php echo htmlspecialchars($movie['primary_genre'] ?? 'N/A'); ?></span></td>
                                <td><span class="badge bg-info"><?php echo (!empty($movie['emoji']) ? $movie['emoji'] . ' ' : '') . htmlspecialchars($movie['mood_name'] ?? 'None'); ?></span></td>
                                <td><span class="badge bg-dark"><?php echo htmlspecialchars($movie['release_year'] ?? 'N/A'); ?></span></td>
                                <td><span class="text-muted"><?php echo htmlspecialchars($movie['duration'] ?? 'N/A'); ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

