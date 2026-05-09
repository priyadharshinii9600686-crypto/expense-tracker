<?php
include 'db.php'; // Unga database connection-ai koopiduroam

if (isset($_POST['register'])) {
    $reg_no = $_POST['reg_no'];
    $password = $_POST['password'];

    // Database table-la insert seiyum code
    $sql = "INSERT INTO users (username, password) VALUES ('$reg_no', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration Successful!'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>