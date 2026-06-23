<?php
session_start();
include 'db.php';

if (isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        header("Location: index.php");
        exit;

    }else {
    echo "<div style='text-align:center; margin-top:40px;'>
            <p style='color:#721c24; background:#f8d7da; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'>Wrong password!</p><br>
            <a href='login.php' style='display:inline-block; margin-top:15px; background:#5b7fff; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px;'>Try Again</a>
          </div>";
}
} else {
    echo "<div style='text-align:center; margin-top:40px;'>
            <p style='color:#721c24; background:#f8d7da; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'>Email not found!</p><br>
            <a href='login.php' style='display:inline-block; margin-top:15px; background:#5b7fff; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px;'>Try Again</a>
          </div>";
}


$conn->close();
?>
