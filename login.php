<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $reg_no = $_POST['reg_no'];
    $dob = $_POST['dob'];

    $sql = "SELECT * FROM users WHERE username = '$reg_no' AND password = '$dob'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Indha line-ai thaan error kaatudhu, ippo idhu correct-ah irukku:
        header("Location: home.php");
        exit();
    } else {
        echo "<script>alert('Invalid Register Number or Password'); window.location='index.php';</script>";
    }
}
?>