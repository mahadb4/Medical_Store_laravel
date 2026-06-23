<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup</title>
</head>
<body>

  <div class="form-container">
    <h2>Signup</h2>

    <form method="POST" action="signup_process.php">
      <label>Full Name:</label>
      <input type="text" name="name" required>

      <label>Email:</label>
      <input type="email" name="email" required>

      <label>Phone:</label>
      <input type="text" name="phone" required>

      <label>Password:</label>
      <input type="password" name="password" required>

      <label>Confirm Password:</label>
      <input type="password" name="confirm_password" required>

      <div class="btn-group">
        <input type="submit" class="btn btn-primary" value="Register">
        <a href="login.php" class="btn btn-secondary">Login</a>
      </div>
    </form>

  </div>

    <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: Arial, sans-serif;
  background: none; /* plain background */
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

.form-container {
  background: #fff;
  width: 100%;
  max-width: 450px;
  padding: 35px;
  border-radius: 10px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
   border-top: 8px solid #028090;
}

/* Heading */
h2 {
  text-align: center;
  margin-bottom: 25px;
  font-size: 24px;
  color: #05668D;
  font-weight: 600;
}

/* Labels */
label {
  font-weight: 600;
  margin-bottom: 5px;
  display: block;
   color: #253237;
}

/* Inputs */
input[type="text"],
input[type="email"],
input[type="password"] {
  width: 100%;
  padding: 10px;
  border: 1px solid #028090; /* teal border */
  border-radius: 6px;
  margin-bottom: 18px;
  font-size: 15px;
  outline: none;
  transition: 0.2s;
}

input:focus {
  border-color: #05668D; /* darker teal on focus */
  box-shadow: 0 0 5px rgba(2,128,144,0.2);
}

/* Button Group */
.btn-group {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

/* Buttons */
.btn {
  flex: 1;
  padding: 10px;
  border: none;
  border-radius: 6px;
  font-weight: 600;
  cursor: pointer;
  text-align: center;
  font-size: 15px;
  transition: 0.3s;
}

/* Primary Button */
.btn-primary {
  background: #028090; /* 028 teal */
  color: #fff;
}
.btn-primary:hover {
  background: #05668D; /* darker teal hover */
}

/* Secondary Button */
.btn-secondary {
  background: #A8DADC; /* light teal from your theme */
  color: #1D3557;
  text-decoration: none;
}
.btn-secondary:hover {
  background: #028090;
  color: #fff;
}

/* Success / Error Messages */
.success {
  background: #d4edda;
  color: #155724;
  padding: 10px;
  border-radius: 6px;
  margin-top: 15px;
  text-align: center;
  font-weight: 500;
}

.error {
  background: #f8d7da;
  color: #721c24;
  padding: 10px;
  border-radius: 6px;
  margin-top: 15px;
  text-align: center;
  font-weight: 500;
}

  </style>
</body>
</html>
