<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AVC College - Student Dashboard</title>
    <style>
        /* College Website Theme */
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; margin: 0; }
        .navbar { background-color: #003366; color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; }
        .container { max-width: 900px; margin: 30px auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .welcome-msg { color: #27ae60; font-size: 22px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        
        /* Profile Table Design */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; color: #555; width: 30%; }
        td { color: #333; font-weight: 500; }
        
        .btn-logout { display: block; width: 150px; margin: 30px auto 0; padding: 12px; background-color: #d9534f; color: white; text-align: center; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-logout:hover { background-color: #c9302c; }
    </style>
</head>
<body>

<div class="navbar">
    AVC COLLEGE OF ENGINEERING - STUDENT PORTAL
</div>

<div class="container">
    <div class="welcome-msg">✓ Login Successful! Welcome, Student</div>
    
    <h3>Student Profile Information</h3>
    <table>
        <tr>
            <th>Full Name</th>
            <td>Dharsh (Sample)</td>
        </tr>
        <tr>
            <th>Register Number</th>
            <td>2026AVC101</td>
        </tr>
        <tr>
            <th>Department</th>
            <td>Information Technology</td>
        </tr>
        <tr>
            <th>Course Year</th>
            <td>III Year - VI Semester</td>
        </tr>
        <tr>
            <th>College Name</th>
            <td>AVC College</td>
        </tr>
    </table>

    <a href="index.php" class="btn-logout">Logout</a>
</div>

</body>
</html>