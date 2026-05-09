<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .reg-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 350px; text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn { background-color: #27ae60; color: white; border: none; cursor: pointer; font-size: 16px; transition: 0.3s; }
        .btn:hover { background-color: #219150; }
        a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="reg-card">
        <h2>Register Portal</h2>
        <form action="register_logic.php" method="POST">
            <input type="text" name="reg_no" placeholder="Enter Register Number" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <input type="submit" name="register" value="Sign Up" class="btn">
        </form>
        <p>Already a member? <a href="index.php">Login here</a></p>
    </div>
</body>
</html>