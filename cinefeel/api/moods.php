<?php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add_mood':
        $moodName = sanitize($_POST['mood_name']);
        $mappedGenre = sanitize($_POST['mapped_genre']);
        $emoji = sanitize($_POST['emoji']);
        $description = sanitize($_POST['description']);

        if (empty($moodName) || empty($mappedGenre) || empty($emoji)) {
            jsonResponse(['success' => false, 'message' => 'Mood name, mapped genre, and emoji are required.'], 400);
        }

        try {
            if ($moodModel->addMood($moodName, $mappedGenre, $emoji, $description)) {
                // Fetch the newly added mood to return its ID and other details
                $lastInsertId = $pdo->lastInsertId();
                $newMood = $moodModel->getMoodById($lastInsertId);
                jsonResponse(['success' => true, 'message' => 'Mood added successfully!', 'mood' => $newMood]);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to add mood.'], 500);
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    case 'update_mood':
        $moodId = (int)($_POST['mood_id'] ?? 0);
        $moodName = sanitize($_POST['mood_name']);
        $mappedGenre = sanitize($_POST['mapped_genre']);
        $emoji = sanitize($_POST['emoji']);
        $description = sanitize($_POST['description']);

        if ($moodId <= 0 || empty($moodName) || empty($mappedGenre) || empty($emoji)) {
            jsonResponse(['success' => false, 'message' => 'Invalid data provided.'], 400);
        }

        try {
            if ($moodModel->updateMood($moodId, $moodName, $mappedGenre, $emoji, $description)) {
                $updatedMood = $moodModel->getMoodById($moodId); // Fetch updated mood details
                jsonResponse(['success' => true, 'message' => 'Mood updated successfully!', 'mood' => $updatedMood]);
            } else {
                jsonResponse(['success' => false, 'message' => 'Failed to update mood.'], 500);
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    case 'delete_mood':
        $moodId = (int)($_POST['mood_id'] ?? 0);

        if ($moodId <= 0) {
            jsonResponse(['success' => false, 'message' => 'Invalid mood ID.'], 400);
        }

        try {
            if ($moodModel->deleteMood($moodId)) {
                jsonResponse(['success' => true, 'message' => 'Mood deleted successfully!']);
            } else {
                jsonResponse(['success' => false, 'message' => 'Cannot delete mood - it is associated with existing movies.'], 409); // Conflict
            }
        } catch (PDOException $e) {
            jsonResponse(['success' => false, 'message' => 'Database error: ' . $e->getMessage()], 500);
        }
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Invalid action.'], 400);
        break;
}
