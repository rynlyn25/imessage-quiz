<?php
session_start();
// Kick user out if they aren't logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App - Make a Quiz</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background-color: #f4f4f8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        .iphone-container { 
            width: 100%; max-width: 390px; height: 844px; max-height: 95vh; 
            background-color: #ffffff; display: flex; flex-direction: column; 
            padding: 50px 25px 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.15); 
            border-radius: 45px; position: relative; border: 12px solid #111; 
        }

        .iphone-container::before {
            content: ''; position: absolute; top: 12px; left: 50%; 
            transform: translateX(-50%); width: 120px; height: 30px; 
            background-color: #111; border-radius: 20px;
        }

        /* Top Navigation */
        .top-nav { display: flex; align-items: center; margin-bottom: 20px; margin-top: 10px; }
        .back-btn { color: #007aff; text-decoration: none; font-size: 16px; font-weight: 500; }
        h2 { flex: 1; text-align: center; margin: 0; font-size: 20px; padding-right: 40px; } /* padding offsets the back button to keep title centered */

        /* Basic Inputs */
        .basic-input { width: 100%; padding: 15px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 12px; font-size: 15px; background-color: #f9f9f9; }
        .basic-input:focus { outline: none; border-color: #007aff; background-color: #fff; }

        /* The Q&A Box Container */
        .qa-container { background-color: #f2f2f7; border-radius: 16px; padding: 15px; display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
        
        select { padding: 10px; border-radius: 8px; border: 1px solid #ccc; font-size: 15px; outline: none; background: white; }
        
        /* The Two Rectangle Text Areas */
        textarea { width: 100%; height: 100px; padding: 15px; border-radius: 12px; border: 1px solid #ddd; font-size: 16px; resize: none; outline: none; font-family: inherit; transition: 0.2s; }
        textarea:focus { border-color: #007aff; }
        
        .divider { text-align: center; color: #8e8e93; font-size: 12px; font-weight: 600; text-transform: uppercase; margin: 5px 0; }

        /* Save Button */
        .save-btn { width: 100%; padding: 16px; background-color: #007aff; color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; margin-top: auto; }
        .save-btn:active { transform: scale(0.98); }
    </style>
</head>
<body>

    <div class="iphone-container">
        
        <div class="top-nav">
            <a href="dashboard.php" class="back-btn">‹ Back</a>
            <h2>Make a Quiz</h2>
        </div>

        <form action="save_quiz.php" method="POST" style="display: flex; flex-direction: column; height: 100%;">
            
            <?php 
                $saved_folder = isset($_GET['folder']) ? htmlspecialchars($_GET['folder']) : '';
                $saved_quiz = isset($_GET['quiz']) ? htmlspecialchars($_GET['quiz']) : '';
            ?>
            <input type="text" name="folder_name" class="basic-input" placeholder="Folder Name (e.g., Science)" value="<?php echo $saved_folder; ?>" required>
            <input type="text" name="quiz_title" class="basic-input" placeholder="Quiz Title (e.g., Physics 101)" value="<?php echo $saved_quiz; ?>" required>

            <div class="qa-container">
                <select name="question_type">
                    <option value="identification">Identification</option>
                    <option value="true_false">True or False</option>
                    <option value="multiple_choice">Multiple Choice</option>
                </select>

                <textarea name="question_text" placeholder="Type your question here..." required></textarea>
                
                <div class="divider">Answer</div>
                
                <textarea name="correct_answer" placeholder="Type the correct answer here..." required></textarea>
            </div>

            <button type="submit" class="save-btn">Save to Folder</button>
        </form>

    </div>

</body>
</html>