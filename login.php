<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App - Login</title>
    <style>
        /* Base Background */
        * { box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f4f8; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        
        /* The Phone Container - Taller and closer to true iPhone proportions */
        .iphone-container { 
            width: 100%; 
            max-width: 390px; /* Standard iPhone width */
            height: 844px;    /* Standard iPhone height */
            max-height: 95vh; /* Prevents it from getting completely cut off on small laptop screens */
            background-color: #ffffff; 
            display: flex; 
            flex-direction: column; 
            justify-content: center; 
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15); 
            border-radius: 45px; /* Rounder corners */
            position: relative; 
            border: 12px solid #111; /* Thicker bezel */
        }

        /* The Dynamic Island / Camera Notch */
        .iphone-container::before {
            content: '';
            position: absolute;
            top: 12px;
            left: 50%;
            transform: translateX(-50%);
            width: 120px;
            height: 30px;
            background-color: #111;
            border-radius: 20px;
        }
        
        /* Headings */
        h3 { margin-top: 0; text-align: center; font-size: 28px; color: #111; margin-bottom: 30px; font-weight: 700; }
        
        /* Inputs */
        input { width: 100%; padding: 16px; margin: 8px 0; border: 1px solid #ddd; border-radius: 12px; font-size: 15px; transition: border 0.3s; background-color: #f9f9f9; }
        input:focus { outline: none; border-color: #007aff; background-color: #fff; }
        
        /* Buttons */
        button { width: 100%; padding: 16px; background-color: #007aff; color: white; border: none; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; margin-top: 20px; transition: 0.2s; }
        button:hover { background-color: #005bb5; }
        button:active { transform: scale(0.98); }
        
        /* Toggle Text at the bottom */
        .toggle-text { text-align: center; margin-top: 25px; font-size: 14px; color: #8e8e93; }
        .toggle-text span { color: #007aff; cursor: pointer; font-weight: 600; transition: color 0.2s; }
        .toggle-text span:hover { text-decoration: underline; color: #005bb5; }

        /* Hide the registration form by default */
        #register-box { display: none; }
    </style>
</head>
<body>

    <div class="iphone-container">
        
        <div id="login-box">
            <h3>Log In</h3>
            <form action="process_login.php" method="POST">
                <input type="hidden" name="action" value="login">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Log In</button>
            </form>
            <div class="toggle-text">
                Don't have an account? <br><br> <span onclick="toggleForms()">Create Account</span>
            </div>
        </div>

        <div id="register-box">
            <h3>Create Account</h3>
            <form action="process_login.php" method="POST">
                <input type="hidden" name="action" value="register">
                <input type="text" name="username" placeholder="Choose a Username" required>
                <input type="password" name="password" placeholder="Create a Password" required>
                <input type="text" name="course" placeholder="Course (e.g., BSCS)">
                <input type="text" name="school" placeholder="School">
                <button type="submit">Register</button>
            </form>
            <div class="toggle-text">
                Already have an account? <br><br> <span onclick="toggleForms()">Log In</span>
            </div>
        </div>

    </div>

    <script>
        function toggleForms() {
            const loginBox = document.getElementById('login-box');
            const registerBox = document.getElementById('register-box');
            
            if (loginBox.style.display === 'none') {
                loginBox.style.display = 'block';
                registerBox.style.display = 'none';
            } else {
                loginBox.style.display = 'none';
                registerBox.style.display = 'block';
            }
        }
    </script>
</body>
</html>