<?php

class Mood {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAllMoods() {
        $stmt = $this->pdo->query("SELECT * FROM moods ORDER BY mood_name");
        return $stmt->fetchAll();
    }

    public function getMoodById($moodId) {
        $stmt = $this->pdo->prepare("SELECT * FROM moods WHERE mood_id = ?");
        $stmt->execute([$moodId]);
        return $stmt->fetch();
    }

    public function getMoodCount() {
        return $this->pdo->query("SELECT COUNT(*) FROM moods")->fetchColumn();
    }

    public function addMood($moodName, $mappedGenre, $emoji, $description) {
        $stmt = $this->pdo->prepare("INSERT INTO moods (mood_name, mapped_genre, emoji, description) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$moodName, $mappedGenre, $emoji, $description]);
    }

    public function updateMood($moodId, $moodName, $mappedGenre, $emoji, $description) {
        $stmt = $this->pdo->prepare("UPDATE moods SET mood_name = ?, mapped_genre = ?, emoji = ?, description = ? WHERE mood_id = ?");
        return $stmt->execute([$moodName, $mappedGenre, $emoji, $description, $moodId]);
    }

    public function deleteMood($moodId) {
        // Check if any movies use this mood
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM movies WHERE mood_id = ?");
        $stmt->execute([$moodId]);
        $movieCount = $stmt->fetchColumn();
        
        if ($movieCount > 0) {
            return false; // Cannot delete if associated with movies
        } else {
            $stmt = $this->pdo->prepare("DELETE FROM moods WHERE mood_id = ?");
            return $stmt->execute([$moodId]);
        }
    }
}
