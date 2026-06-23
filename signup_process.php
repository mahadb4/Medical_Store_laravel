<?php
include 'db.php';

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        echo "<p style='color:red; text-align:center;> Passwords do not match!</p>";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check);
        
        if ($result->num_rows > 0) {
            echo "<p style='color:red; text-align:center;'> Email already exists!</p>";
        } else {
            $sql = "INSERT INTO users (name, email, phone, password)
                    VALUES ('$name', '$email', '$phone', '$hashed')";
      
            if ($conn->query($sql)) {
    echo "<div style='text-align:center; margin-top:40px;'>
            <p style='color:#155724; background:#d4edda; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'> Registration successful!</p><br>
            <a href='login.php' style='display:inline-block; margin-top:15px; background:#5b7fff; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px;'>Login Now</a>
          </div>";
} else {
    echo "<div style='text-align:center; margin-top:40px;'>
            <p style='color:#721c24; background:#f8d7da; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'>Something went wrong!</p><br>
            <a href='signup.php' style='display:inline-block; margin-top:15px; background:#5b7fff; color:#fff; text-decoration:none; padding:10px 20px; border-radius:6px;'>Try Again</a>
          </div>";
}

        }
    }
    $conn->close();

?>
