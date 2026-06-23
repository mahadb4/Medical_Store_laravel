<?php
session_start();
include 'db.php';

if (isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>
<body>
  <div class="login-container">
    <h2> Login</h2>

    <form action="login_process.php" method="POST">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required>
      
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
      
      <div class="btn-group">
        <input type="submit" value="Login" class="btn btn-primary">
        <a href="signup.php" class="btn btn-secondary">Signup</a>
      </div>
    </form>
  </div>

   <style>
  /* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* BODY */
body {
  font-family: Arial, sans-serif;
  background: none; /* plain background to match other pages */
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding-top: 25px;
}

/* LOGIN CONTAINER */
.login-container {
  background: #fff;
  border-top: 8px solid #028090;
  padding: 30px 35px;
  border-radius: 10px;
  width: 100%;
  max-width: 380px;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
}

/* HEADER */
h2 {
  text-align: center;
  color: #05668D;
  margin-bottom: 22px;
  font-size: 24px;
  font-weight: 600;
}

/* FORM */
form {
  display: flex;
  flex-direction: column;
}

label {
  font-weight: 600;
  margin-bottom: 5px;
   color: #253237;
}

input[type="email"],
input[type="password"] {
  padding: 12px;
  margin-bottom: 18px;
  border: 2px solid #A8DADC;
  border-radius: 8px;
  background: #F8FAFC;
  transition: 0.3s;
  font-size: 15px;
}

input:focus {
  border-color: #02C39A;
  outline: none;
  box-shadow: 0 0 8px rgba(2, 195, 154, 0.3);
}

/* BUTTON GROUP */
.btn-group {
  display: flex;
  gap: 10px;
  margin-top: 5px;
}

/* BASE BUTTON STYLE */
.btn {
  flex: 1;
  padding: 11px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  font-size: 15px;
  transition: all 0.3s ease;
  text-decoration: none;
}

/* PRIMARY BUTTON */
.btn-primary {
  background: #028090; /* teal tone from theme */
  color: #fff;
}
.btn-primary:hover {
  background: #05668D;
  transform: translateY(-2px);
}

/* SECONDARY BUTTON */
.btn-secondary {
  background: #A8DADC;
  color: #1D3557;
  text-align: center;
}
.btn-secondary:hover {
  background: #02C39A;
  color: #fff;
  transform: translateY(-2px);
}

/* PARAGRAPH BELOW FORM */
p {
  text-align: center;
  font-size: 15px;
  margin-top: 12px;
  color: #1D3557;
}

/* STATUS MESSAGES */
.success {
  color: #02C39A;
  font-weight: 600;
  text-align: center;
}

.error {
  color: #E63946;
  font-weight: 600;
  text-align: center;
}

  </style>
  
</body>
</html>
