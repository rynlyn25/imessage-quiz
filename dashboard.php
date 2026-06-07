<?php
// Start the session to remember the user
session_start(); 

// SECURITY CHECK: If they aren't logged in, kick them back to the login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Grab their username from the session to say hello
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App - Dashboard</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #f4f4f8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        /* The Phone Container */
        .iphone-container { 
            width: 100%; max-width: 390px; height: 844px; max-height: 95vh; 
            background-color: #ffffff; display: flex; flex-direction: column; 
            padding: 60px 30px 40px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.15); border-radius: 45px; 
            position: relative; border: 12px solid #111; 
        }

        /* The Dynamic Island */
        .iphone-container::before {
            content: ''; position: absolute; top: 12px; left: 50%; 
            transform: translateX(-50%); width: 120px; height: 30px; 
            background-color: #111; border-radius: 20px;
        }

        /* Profile Header */
        .header { text-align: center; margin-bottom: 40px; margin-top: 20px; }
        .avatar { width: 80px; height: 80px; background-color: #007aff; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 32px; margin: 0 auto 15px; font-weight: bold; }
        h2 { margin: 0; color: #111; font-size: 24px; }
        p { margin: 5px 0 0; color: #8e8e93; font-size: 14px; }

        /* Action Buttons */
        .btn-container { display: flex; flex-direction: column; gap: 15px; flex: 1; }
        
        .dash-btn { 
            display: block; width: 100%; padding: 20px; background-color: #f2f2f7; 
            color: #111; text-decoration: none; border-radius: 16px; 
            text-align: center; font-weight: 600; font-size: 18px; 
            transition: all 0.2s; border: 2px solid transparent;
        }
        .dash-btn:hover { background-color: #e5e5ea; transform: translateY(-2px); }
        .dash-btn:active { transform: scale(0.98); }
        
        /* Specific styling for the primary action */
        .primary-btn { background-color: #007aff; color: white; }
        .primary-btn:hover { background-color: #005bb5; }

        /* Logout Button */
        .logout-btn { 
            display: block; text-align: center; padding: 15px; 
            color: #ff3b30; text-decoration: none; font-weight: 600; 
            margin-top: auto; border-radius: 12px; background-color: #ffeaea;
            transition: 0.2s;
        }
        .logout-btn:hover { background-color: #ffd1d1; }
    </style>
</head>
<body>

    <div class="iphone-container">
        
        <div class="header">
            <div class="avatar"><?php echo strtoupper(substr($username, 0, 1)); ?></div>
            <h2>Welcome, <?php echo $username; ?>!</h2>
            <p>What would you like to do today?</p>
        </div>

        <div class="btn-container">
            <a href="make_quiz.php" class="dash-btn primary-btn">📝 Make a Quiz</a>
            <a href="take_quiz.php" class="dash-btn">📂 Take a Quiz</a>
        </div>

        <a href="logout.php" class="logout-btn">Log Out</a>

    </div>

</body>
</html>