<?php
require_once '../includes/config.php';

$pageTitle = 'Manage Movies';
$adminScript = true; // This will ensure admin.js is loaded

// Get all movies with mood info using Movie Model
$movies = $movieModel->getAllMovies();

// Get all moods for dropdown using Mood Model
$moods = $moodModel->getAllMoods();

// Get all genres for dropdown using Movie Model
$genres = $movieModel->getAllGenres();

$isAdminPage = true;
require_once '../includes/header.php';
?>

<div class="admin-container">
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h5 m-0">Manage Movies</h2>
            <button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#addMovieModal">
                <i class="fas fa-plus me-1"></i> Add New Movie
            </button>
        </div>
        <div class="card-body">
            <div id="messageContainer"></div>
            
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Poster</th>
                            <th>Title</th>
                            <th>Genre</th>
                            <th>Mood</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movies as $movie): ?>
                        <tr id="movie-<?php echo $movie['movie_id']; ?>">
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
                            <td>
                                <span class="badge bg-danger"><?php echo htmlspecialchars($movie['genres'] ?? 'Unknown'); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-info"><?php echo htmlspecialchars($movie['mood_name'] ?? 'None'); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-dark"><?php echo htmlspecialchars($movie['release_year'] ?? 'N/A'); ?></span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary edit-movie" 
                                        data-bs-toggle="modal" data-bs-target="#editMovieModal"
                                        data-movie-id="<?php echo $movie['movie_id']; ?>"
                                        data-title="<?php echo htmlspecialchars($movie['title'] ?? ''); ?>"
                                        data-genre="<?php echo htmlspecialchars($movie['genres'] ?? 'Unknown'); ?>"
                                        data-mood-id="<?php echo $movie['mood_id'] ?? ''; ?>"
                                        data-description="<?php echo htmlspecialchars($movie['description'] ?? ''); ?>"
                                        data-poster-url="<?php echo htmlspecialchars($movie['poster_url'] ?? ''); ?>"
                                        data-trailer-link="<?php echo htmlspecialchars($movie['trailer_link'] ?? ''); ?>"
                                        data-release-year="<?php echo $movie['release_year'] ?? ''; ?>"
                                        data-duration="<?php echo htmlspecialchars($movie['duration'] ?? ''); ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <!-- DELETE FORM: Wrapped delete button in its own form for AJAX submission -->
                                <form class="d-inline delete-movie-form">
                                    <input type="hidden" name="movie_id" value="<?php echo $movie['movie_id']; ?>">
                                    <button type="submit" name="delete_movie" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Add Movie Modal -->
<div class="modal fade" id="addMovieModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="addMovieForm"> <!-- Removed method="POST" as it's handled by AJAX -->
                <div class="modal-header">
                    <h5 class="modal-title">Add New Movie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre *</label>
                                <input type="text" class="form-control" id="genre" name="genre" list="genres" required>
                                <datalist id="genres">
                                    <?php foreach ($genres as $genre): ?>
                                        <option value="<?php echo htmlspecialchars($genre['genre_name']); ?>">
                                    <?php endforeach; ?>
                                </datalist>
                            </div>
                            <div class="mb-3">
                                <label for="mood_id" class="form-label">Mood</label>
                                <select class="form-select" id="mood_id" name="mood_id">
                                    <option value="">Select Mood (Optional)</option>
                                    <?php foreach ($moods as $mood): ?>
                                        <option value="<?php echo $mood['mood_id']; ?>">
                                            <?php echo htmlspecialchars($mood['mood_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="release_year" class="form-label">Release Year *</label>
                                <input type="number" class="form-control" id="release_year" name="release_year" 
                                    min="1900" max="<?php echo date('Y') + 5; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="duration" class="form-label">Duration</label>
                                <input type="text" class="form-control" id="duration" name="duration" 
                                    placeholder="e.g., 2h 15m">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="poster_url" class="form-label">Poster URL</label>
                                <input type="url" class="form-control" id="poster_url" name="poster_url">
                                <div class="form-text">Leave blank to use default poster</div>
                            </div>
                            <div class="mb-3">
                                <label for="trailer_link" class="form-label">Trailer Link</label>
                                <input type="url" class="form-control" id="trailer_link" name="trailer_link">
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Movie Modal -->
<div class="modal fade" id="editMovieModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editMovieForm"> <!-- Removed method="POST" as it's handled by AJAX -->
                <input type="hidden" name="movie_id" id="edit_movie_id">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Movie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_title" class="form-label">Title *</label>
                                <input type="text" class="form-control" id="edit_title" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_genre" class="form-label">Genre *</label>
                                <input type="text" class="form-control" id="edit_genre" name="genre" list="genres" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_mood_id" class="form-label">Mood</label>
                                <select class="form-select" id="edit_mood_id" name="mood_id">
                                    <option value="">Select Mood (Optional)</option>
                                    <?php foreach ($moods as $mood): ?>
                                        <option value="<?php echo $mood['mood_id']; ?>">
                                            <?php echo htmlspecialchars($mood['mood_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_release_year" class="form-label">Release Year *</label>
                                <input type="number" class="form-control" id="edit_release_year" name="release_year" 
                                    min="1900" max="<?php echo date('Y') + 5; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_duration" class="form-label">Duration</label>
                                <input type="text" class="form-control" id="edit_duration" name="duration">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_poster_url" class="form-label">Poster URL</label>
                                <input type="url" class="form-control" id="edit_poster_url" name="poster_url">
                            </div>
                            <div class="mb-3">
                                <label for="edit_trailer_link" class="form-label">Trailer Link</label>
                                <input type="url" class="form-control" id="edit_trailer_link" name="trailer_link">
                            </div>
                            <div class="mb-3">
                                <label for="edit_description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_description" name="description" rows="5"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Function to show messages
    function showMessage(message, type) {
        $('#messageContainer').html(
            '<div class="alert alert-' + type + ' alert-dismissible fade show">' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
            message +
            '</div>'
        );
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            $('#messageContainer .alert').alert('close');
        }, 5000);
    }

    // Add Movie Form
    $('#addMovieForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '../../api/movies.php',
            type: 'POST',
            data: $(this).serialize() + '&action=add_movie',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    $('#addMovieModal').modal('hide');
                    $('#addMovieForm')[0].reset();
                    // Reload to see changes
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                showMessage('Error: ' + error, 'danger');
            }
        });
    });

    // Edit Movie Modal
    // This event listener is for when the modal is about to be shown
    $('#editMovieModal').on('show.bs.modal', function(event) {
        const button = $(event.relatedTarget); // Button that triggered the modal
        const modal = $(this);
        
        // Extract info from data-* attributes
        modal.find('#edit_movie_id').val(button.data('movie-id'));
        modal.find('#edit_title').val(button.data('title'));
        modal.find('#edit_genre').val(button.data('genre'));
        modal.find('#edit_mood_id').val(button.data('mood-id'));
        modal.find('#edit_description').val(button.data('description'));
        modal.find('#edit_poster_url').val(button.data('poster-url'));
        modal.find('#edit_trailer_link').val(button.data('trailer-link'));
        modal.find('#edit_release_year').val(button.data('release-year'));
        modal.find('#edit_duration').val(button.data('duration'));
    });

    // Update Movie Form
    $('#editMovieForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '../../api/movies.php',
            type: 'POST',
            data: $(this).serialize() + '&action=update_movie',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    $('#editMovieModal').modal('hide');
                    // Reload to see changes
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                showMessage('Error: ' + error, 'danger');
            }
        });
    });

    // Delete Movie
    // Changed from .on('click') to .on('submit') for the form
    $(document).on('submit', '.delete-movie-form', function(e) {
        e.preventDefault(); // Prevent default form submission
        
        if (!confirm('Are you sure you want to delete this movie?')) {
            return; // If user cancels, do nothing
        }
        
        const formData = $(this).serialize(); // Get form data (movie_id)
        const row = $(this).closest('tr'); // Get the table row to remove it later
        
        $.ajax({
            url: '../../api/movies.php',
            type: 'POST',
            data: formData + '&action=delete_movie', // Add action parameter
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    showMessage(response.message, 'success');
                    // Remove the row from the table with a fade effect
                    row.fadeOut(300, function() {
                        $(this).remove();
                    });
                } else {
                    showMessage(response.message, 'danger');
                }
            },
            error: function(xhr, status, error) {
                showMessage('Error: ' + error, 'danger');
            }
        });
    });
});
</script>


<?php require_once '../includes/footer.php'; ?>
