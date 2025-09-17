<?php
require_once 'includes/config.php';

if (!isset($_POST['mood_id'])) {
    redirect('mood-selection.php');
}

$moodId = (int)$_POST['mood_id'];

// Get mood info using Mood Model
$mood = $moodModel->getMoodById($moodId);

if (!$mood) {
    redirect('mood-selection.php');
}

$pageTitle = "Movies for {$mood['mood_name']} Mood";

// Get movies for this mood using Movie Model
// getMoviesByMood now returns primary_genre and genres_list
$movies = $movieModel->getMoviesByMood($moodId);

require_once 'includes/header.php';
?>

<div class="mb-4">
    <h1>Movies for your <span class="text-primary"><?php echo htmlspecialchars($mood['mood_name']); ?></span> mood</h1>
    <p class="lead"><?php echo htmlspecialchars($mood['description']); ?></p>
    <a href="mood-selection.php" class="btn btn-outline-secondary">Choose a different mood</a>
</div>

<?php if (empty($movies)): ?>
    <div class="alert alert-info">
        No movies found for this mood. Please check back later or try a different mood.
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
        <?php foreach ($movies as $movie): ?>
            <div class="col">
                <div class="card h-100 movie-card">
                    <img src="<?php echo htmlspecialchars($movie['poster_url']) ?: 'assets/images/default-poster.jpg'; ?>"
                         class="card-img-top"
                         alt="<?php echo htmlspecialchars($movie['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($movie['title']); ?></h5>
                        <p class="card-text text-muted">
                            <?php echo htmlspecialchars($movie['primary_genre'] ?? 'N/A'); ?> •
                            <?php echo htmlspecialchars($movie['release_year']); ?>
                        </p>
                        <p class="card-text"><?php echo htmlspecialchars(substr($movie['description'], 0, 100) . '...'); ?></p>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="<?php echo htmlspecialchars($movie['trailer_link']); ?>"
                               target="_blank"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-play"></i> Trailer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
