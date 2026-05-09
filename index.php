<!DOCTYPE html>
<html>
<head>
    <title>AVC College - Login</title>
    <style>
        body { font-family: Arial; background-color: #f0f0f0; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ccc; box-sizing: border-box; border-radius: 5px; }
        button { width: 100%; padding: 12px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="color: #333;">Student Portal</h2>
        <form action="login.php" method="POST">
            <input type="text" name="reg_no" placeholder="Register Number" required>
            <input type="password" name="dob" placeholder="Password (DOB)" required>
            <button type="submit" name="submit">Login</button>
        </form>
    </div>
</body>
</html>
<p>New Student? <a href="register.php">Register here</a></p>