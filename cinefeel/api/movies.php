<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$action = $_POST['action'] ?? '';

if ($action === 'get_movies') {
    try {
        $stmt = $pdo->query("
    SELECT
        m.movie_id,
        m.title,
        m.description,
        m.poster_url,
        m.trailer_link,
        m.release_year,
        m.duration,
        GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres
    FROM movies m
    LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
    LEFT JOIN genres g ON mg.genre_id = g.genre_id
    GROUP BY m.movie_id
    ORDER BY m.title
");
$movies = $stmt->fetchAll(PDO::FETCH_ASSOC);

        jsonResponse(['success' => true, 'movies' => $movies]);
    } catch (PDOException $e) {
        jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
    }
}


switch ($action) {
    case 'add_movie':
        $title = sanitize($_POST['title']);
        $genreName = sanitize($_POST['genre']); // Get genre name
        $moodId = (int)($_POST['mood_id'] ?? 0);
        $description = sanitize($_POST['description']);
        $posterUrl = sanitize($_POST['poster_url']);
        $trailerLink = sanitize($_POST['trailer_link']);
        $releaseYear = (int)($_POST['release_year'] ?? 0);
        $duration = sanitize($_POST['duration']);

        if (empty($title) || empty($genreName) || empty($releaseYear)) {
            jsonResponse(['success' => false, 'message' => 'Title, genre, and release year are required.'], 400);
        }

        try {
            // Get genre ID or add new genre
            $genreId = $movieModel->getGenreIdByName($genreName);
                if (!$genreId) {
                    // Genre does not exist, and we don't allow adding new ones via this interface
                    jsonResponse(['success' => false, 'message' => 'Invalid genre. Please select an existing genre from the list.'], 400);
                }

            if ($movieModel->addMovie($title, $genreId, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration)) {
                $lastInsertId = $pdo->lastInsertId();
                $newMovie = $movieModel->getMovieById($lastInsertId);
                jsonResponse(['success' => true, 'message' => 'Movie added successfully!', 'movie' => $newMovie]);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to add movie.'], 500);
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    case 'update_movie':
        $movieId = (int)($_POST['movie_id'] ?? 0);
        $title = sanitize($_POST['title']);
        $genreName = sanitize($_POST['genre']); // Get genre name
        $moodId = (int)($_POST['mood_id'] ?? 0);
        $description = sanitize($_POST['description']);
        $posterUrl = sanitize($_POST['poster_url']);
        $trailerLink = sanitize($_POST['trailer_link']);
        $releaseYear = (int)($_POST['release_year'] ?? 0);
        $duration = sanitize($_POST['duration']);

        if ($movieId <= 0 || empty($title) || empty($genreName) || empty($releaseYear)) {
            jsonResponse(['success' => false, 'message' => 'Invalid data provided.'], 400);
        }

        try {
            // Get genre ID or add new genre
            $genreId = $movieModel->getGenreIdByName($genreName);
                if (!$genreId) {
                    // Genre does not exist, and we don't allow adding new ones via this interface
                    jsonResponse(['success' => false, 'message' => 'Invalid genre. Please select an existing genre from the list.'], 400);
                }

            if ($movieModel->updateMovie($movieId, $title, $genreId, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration)) {
                $updatedMovie = $movieModel->getMovieById($movieId);
                jsonResponse(['success' => true, 'message' => 'Movie updated successfully!', 'movie' => $updatedMovie]);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to update movie.'], 500);
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    case 'delete_movie':
        $movieId = (int)($_POST['movie_id'] ?? 0);

        if ($movieId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid movie ID.'], 400);
        }

        try {
            if ($movieModel->deleteMovie($movieId)) {
                jsonResponse(['success' => true, 'message' => 'Movie deleted successfully!']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to delete movie.'], 500);
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
        break;
}
