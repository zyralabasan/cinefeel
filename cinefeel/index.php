<?php
require_once 'includes/config.php';

$pageTitle = 'Discover Movies for Your Mood';

// Get featured movies (random selection) using Movie Model
$featuredMovies = $movieModel->getFeaturedMovies();

// Get all moods using Mood Model
$moods = $moodModel->getAllMoods();

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section py-5 mb-5">
    <div class="container-fluid min-vh-100 d-flex justify-content-center align-items-center">
        <div class="col-lg-8">
            <div class="hero-content p-5 rounded shadow-lg text-center">
                <h1 class="display-3 fw-bold mb-5">Find the Perfect Movie for Your Mood</h1>
                <p class="lead fs-4 mb-5">
                    CineFeel analyzes your current emotions and recommends movies 
                    that perfectly match how you're feeling right now. 🎬✨
                </p>
                <a href="mood-selection.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill mt-4">
                    <i class="fas fa-smile me-2"></i> Get Recommendations
                </a>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <?php displayMessage(); ?>

    <!-- How It Works Section -->
    <section class="mb-5">
        <h2 class="text-center mb-5">How CineFeel Works</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-success text-white rounded-circle p-3 mb-3 mx-auto">
                            <i class="fas fa-user-plus fs-4"></i>
                        </div>
                        <h4 class="mb-3">1. Explore Freely</h4>
                        <p class="text-muted mb-0">No login needed! Dive straight into movie recommendations.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-success text-white rounded-circle p-3 mb-3 mx-auto">
                            <i class="fas fa-smile-beam fs-4"></i>
                        </div>
                        <h4 class="mb-3">2. Select Your Mood</h4>
                        <p class="text-muted mb-0">Tell us how you're feeling with our simple mood selector featuring fun emojis.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm hover-effect">
                    <div class="card-body text-center p-4">
                        <div class="icon-circle bg-success text-white rounded-circle p-3 mb-3 mx-auto">
                            <i class="fas fa-film fs-4"></i>
                        </div>
                        <h4 class="mb-3">3. Enjoy Movies</h4>
                        <p class="text-muted mb-0">Get curated movie recommendations perfectly tailored to your current mood.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Moods Section -->
    <?php if (!empty($moods)): ?>
    <section class="mb-5">
        <h2 class="text-center mb-5">Moods We Recognize</h2>
        <div class="row g-3">
            <?php foreach ($moods as $mood): ?>
            <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                <div class="card text-center p-3 h-100 border-0 shadow-sm hover-effect">
                    <span class="emoji-display fs-1 mb-2"><?php echo $mood['emoji']; ?></span>
                    <h5 class="mb-1"><?php echo htmlspecialchars($mood['mood_name']); ?></h5>
                    <small class="text-muted"><?php echo htmlspecialchars($mood['description']); ?></small>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Testimonials + Call to Action -->
    <section class="mb-5 py-5 rounded-3 text-white" style="background: linear-gradient(135deg, #0f172a, #1e3a8a);">
        <div class="container">
            <h2 class="text-center mb-5">What Our Visitors Say</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm bg-transparent text-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="/cinefeel/assets/images/allen.jpg" class="rounded-circle me-3" width="50" height="50" alt="User">
                                <div>
                                    <h5 class="mb-0">Allen Nepomuceno</h5>
                                    <div class="text-warning small">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mb-0">"CineFeel always knows exactly what I'm in the mood for. Found so many hidden gems!"</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm bg-transparent text-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="/cinefeel/assets/images/jck.jpg" class="rounded-circle me-3" width="50" height="50" alt="User">
                                <div>
                                    <h5 class="mb-0">Jerick Labasan</h5>
                                    <div class="text-warning small">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mb-0">"No more endless scrolling. I get perfect recommendations in seconds."</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm bg-transparent text-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <img src="/cinefeel/assets/images/mau.jpg" class="rounded-circle me-3" width="50" height="50" alt="User">
                                <div>
                                    <h5 class="mb-0">Maureen Shaine</h5>
                                    <div class="text-warning small">
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i><i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </div>
                            <p class="mb-0">"The mood selection is so fun and accurate. Never watched so many great movies!"</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Call to Action -->
            <div class="text-center mt-5">
                <h2 class="mb-4">Ready to Find Your Perfect Movie Match?</h2>
                <p class="lead mb-4">Start exploring movies that fit your mood right now!</p>
                <a href="mood-selection.php" class="btn btn-success btn-lg px-5 py-3 rounded-pill">
                    <i class="fas fa-play me-2"></i> Get Started Now
                </a>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>

