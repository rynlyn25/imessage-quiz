
<?php
session_start(); // Start the session so we can remember the user
require 'db.php'; // Connect to the database we made in Step 3
session_start();
$_SESSION['user_id'] = $user_data['id']; // Store their ID
header("Location: dashboard.php"); // Send them to the main menu

// Check if the form was actually submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Check if they clicked the "login" or "register" button
    $action = $_POST['action']; 
    $username = $_POST['username'];
    $password = $_POST['password'];

    // --- REGISTRATION LOGIC ---
    if ($action == 'register') {
        $course = $_POST['course'];
        $school = $_POST['school'];
        
        // SECURE THE PASSWORD: Never save a plain password to the DB!
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            // Insert the new user into the database
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, course, school) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $course, $school]);
            
            echo "Registration successful! 🎉 <br><br>";
            echo "<a href='login.php'>Click here to go back and Log In</a>";
        } catch(PDOException $e) {
            // If the username already exists, it will throw an error
            echo "Error: That username might already be taken. <a href='login.php'>Try again</a>.";
        }
    } 
    
    // --- LOGIN LOGIC ---
    elseif ($action == 'login') {
        // Find the user in the database
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(); // Grab their data row

        // Check if user exists AND the typed password matches the hashed password
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // Success! Store their ID in the server session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Send them to the main app dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Incorrect username or password. ❌ <br><br>";
            echo "<a href='login.php'>Try again</a>";
        }
    }
}
?>