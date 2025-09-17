<?php

class Movie {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAllMovies() {
        // Fetch movies along with their primary genre (for display simplicity)
        // If a movie has multiple genres, this will pick one (e.g., the first one alphabetically)
        // For full multi-genre display, you'd fetch all genres for each movie and concatenate them.
        $stmt = $this->pdo->query("
        SELECT
            m.movie_id, m.title, m.description, m.poster_url, m.trailer_link, 
            m.release_year, m.duration, m.mood_id, mo.mood_name, mo.emoji,
            GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres
        FROM movies m
        LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
        LEFT JOIN genres g ON mg.genre_id = g.genre_id
        LEFT JOIN moods mo ON m.mood_id = mo.mood_id
        GROUP BY m.movie_id
        ORDER BY m.title
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMovieById($movieId) {
        $stmt = $this->pdo->prepare("
            SELECT
                m.*,
                md.mood_name,
                md.emoji,
                GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres_list,
                (SELECT g2.genre_id FROM movie_genres mg2 JOIN genres g2 ON mg2.genre_id = g2.genre_id WHERE mg2.movie_id = m.movie_id ORDER BY g2.genre_name LIMIT 1) AS primary_genre_id
            FROM movies m
            LEFT JOIN moods md ON m.mood_id = md.mood_id
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id
            WHERE m.movie_id = ?
            GROUP BY m.movie_id
        ");
        $stmt->execute([$movieId]);
        return $stmt->fetch();
    }

    public function getMoviesByMood($moodId) {
        $stmt = $this->pdo->prepare("
            SELECT
                m.*,
                md.mood_name,
                md.emoji,
                GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres_list,
                (SELECT g2.genre_name FROM movie_genres mg2 JOIN genres g2 ON mg2.genre_id = g2.genre_id WHERE mg2.movie_id = m.movie_id ORDER BY g2.genre_name LIMIT 1) AS primary_genre
            FROM movies m
            LEFT JOIN moods md ON m.mood_id = md.mood_id
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id
            WHERE m.mood_id = ?
            GROUP BY m.movie_id
            ORDER BY m.title
        ");
        $stmt->execute([$moodId]);
        return $stmt->fetchAll();
    }

    public function getFeaturedMovies($limit = 8) {
        $stmt = $this->pdo->query("
            SELECT
                m.*,
                md.mood_name,
                md.emoji,
                GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres_list,
                (SELECT g2.genre_name FROM movie_genres mg2 JOIN genres g2 ON mg2.genre_id = g2.genre_id WHERE mg2.movie_id = m.movie_id ORDER BY g2.genre_name LIMIT 1) AS primary_genre
            FROM movies m
            JOIN moods md ON m.mood_id = md.mood_id
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id
            GROUP BY m.movie_id
            ORDER BY RAND() LIMIT {$limit}
        ");
        return $stmt->fetchAll();
    }

    public function getRecentMovies($limit = 5) {
        $stmt = $this->pdo->query("
            SELECT
                m.title,
                m.release_year,
                m.duration,
                m.poster_url,
                md.mood_name,
                md.emoji,
                GROUP_CONCAT(g.genre_name ORDER BY g.genre_name SEPARATOR ', ') AS genres_list,
                (SELECT g2.genre_name FROM movie_genres mg2 JOIN genres g2 ON mg2.genre_id = g2.genre_id WHERE mg2.movie_id = m.movie_id ORDER BY g2.genre_name LIMIT 1) AS primary_genre
            FROM movies m
            LEFT JOIN moods md ON m.mood_id = md.mood_id
            LEFT JOIN movie_genres mg ON m.movie_id = mg.movie_id
            LEFT JOIN genres g ON mg.genre_id = g.genre_id
            GROUP BY m.movie_id
            ORDER BY m.movie_id DESC LIMIT {$limit}
        ");
        return $stmt->fetchAll();
    }

    public function getMovieCount() {
        return $this->pdo->query("SELECT COUNT(*) FROM movies")->fetchColumn();
    }

    // Modified to accept genre_id instead of genre name
    public function addMovie($title, $genreId, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration) {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("INSERT INTO movies (title, mood_id, description, poster_url, trailer_link, release_year, duration) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration]);
            $movieId = $this->pdo->lastInsertId();
            // Insert into movie_genres table
            if ($genreId > 0) { // Ensure a genre is selected
                $stmt = $this->pdo->prepare("INSERT INTO movie_genres (movie_id, genre_id) VALUES (?, ?)");
                $stmt->execute([$movieId, $genreId]);
            }
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error adding movie: " . $e->getMessage()); // Log the error
            return false;
        }
    }

    // Modified to accept genre_id instead of genre name
        // Modified to accept genre_id instead of genre name
    public function updateMovie($movieId, $title, $genreId, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration) {
        try {
            $this->pdo->beginTransaction();
            $stmt = $this->pdo->prepare("UPDATE movies SET title = ?, mood_id = ?, description = ?, poster_url = ?, trailer_link = ?, release_year = ?, duration = ? WHERE movie_id = ?");
            $stmt->execute([$title, $moodId, $description, $posterUrl, $trailerLink, $releaseYear, $duration, $movieId]);
            // Update movie_genres table: first delete existing, then insert new
            $stmt = $this->pdo->prepare("DELETE FROM movie_genres WHERE movie_id = ?");
            $stmt->execute([$movieId]);
            if ($genreId > 0) { // Ensure a genre is selected
                $stmt = $this->pdo->prepare("INSERT INTO movie_genres (movie_id, genre_id) VALUES (?, ?)");
                $stmt->execute([$movieId, $genreId]);
            }
            $this->pdo->commit();
            return true;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error updating movie: " . $e->getMessage()); // Log the error
            return false;
        }
    }
    public function deleteMovie($movieId) {
        try {
            $this->pdo->beginTransaction();
            // Delete from movie_genres first
            $stmt = $this->pdo->prepare("DELETE FROM movie_genres WHERE movie_id = ?");
            $stmt->execute([$movieId]);
            // Then delete from movies
            $stmt = $this->pdo->prepare("DELETE FROM movies WHERE movie_id = ?");
            $result = $stmt->execute([$movieId]);
            $this->pdo->commit();
            return $result;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error deleting movie: " . $e->getMessage());
            return false;
        }
    }
    public function getAllGenres() {
        // Now fetches from the dedicated genres table
        return $this->pdo->query("SELECT genre_id, genre_name FROM genres ORDER BY genre_name")->fetchAll(PDO::FETCH_ASSOC);
    }

    // New method to get genre by ID
    public function getGenreById($genreId) {
        $stmt = $this->pdo->prepare("SELECT genre_name FROM genres WHERE genre_id = ?");
        $stmt->execute([$genreId]);
        return $stmt->fetchColumn();
    }
    public function getGenreIdByName($genreName) {
        $stmt = $this->pdo->prepare("SELECT genre_id FROM genres WHERE genre_name = ?");
        $stmt->execute([$genreName]);
        return $stmt->fetchColumn();
    }
}
