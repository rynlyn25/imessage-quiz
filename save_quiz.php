<?php
session_start();
require 'db.php'; // Connect to the database

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // Clean up the text inputs
    $folder_name = trim($_POST['folder_name']);
    $quiz_title = trim($_POST['quiz_title']);
    $question_type = $_POST['question_type'];
    $question_text = trim($_POST['question_text']);
    $correct_answer = trim($_POST['correct_answer']);

    try {
        // 1. Find or Create the FOLDER
        $stmt = $pdo->prepare("SELECT id FROM folders WHERE user_id = ? AND folder_name = ?");
        $stmt->execute([$user_id, $folder_name]);
        $folder = $stmt->fetch();

        if ($folder) {
            $folder_id = $folder['id']; // It exists, use this ID
        } else {
            // It doesn't exist, create it
            $stmt = $pdo->prepare("INSERT INTO folders (user_id, folder_name) VALUES (?, ?)");
            $stmt->execute([$user_id, $folder_name]);
            $folder_id = $pdo->lastInsertId(); // Get the new ID
        }

        // 2. Find or Create the QUIZ
        $stmt = $pdo->prepare("SELECT id FROM quizzes WHERE folder_id = ? AND quiz_title = ?");
        $stmt->execute([$folder_id, $quiz_title]);
        $quiz = $stmt->fetch();

        if ($quiz) {
            $quiz_id = $quiz['id']; // It exists, use this ID
        } else {
            // It doesn't exist, create it
            $stmt = $pdo->prepare("INSERT INTO quizzes (folder_id, quiz_title) VALUES (?, ?)");
            $stmt->execute([$folder_id, $quiz_title]);
            $quiz_id = $pdo->lastInsertId(); // Get the new ID
        }

        // 3. Insert the QUESTION into this specific quiz
        $stmt = $pdo->prepare("INSERT INTO questions (quiz_id, question_type, question_text, correct_answer) VALUES (?, ?, ?, ?)");
        $stmt->execute([$quiz_id, $question_type, $question_text, $correct_answer]);

        // 4. Send them back to the form, passing the folder/quiz names in the URL so we can remember them
        $encoded_folder = urlencode($folder_name);
        $encoded_quiz = urlencode($quiz_title);
        header("Location: make_quiz.php?success=1&folder=$encoded_folder&quiz=$encoded_quiz");
        exit();

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>