<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Supplier</title>
</head>
<body>

<div class="form-container">
  <h2>Add New Supplier</h2>

  <form method="POST" action="supplier_process.php">

    <label>Supplier Name:</label>
    <input type="text" name="supplier_name" required>

    <label>Contact:</label>
    <input type="text" name="contact">

    <label>Address:</label>
    <input type="text" name="address">

    <div class="btn-group">
      <input type="submit" class="btn btn-primary" value="Add Supplier">
      <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
  </form>

</div>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* PAGE BACKGROUND */
body {
  font-family: Arial, sans-serif;
  background: none;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 25px;
  color: #253237;
}

/* FORM CONTAINER */
.form-container {
  background: #ffffff;
  width: 100%;
  max-width: 520px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
  border-top: 8px solid #028090;
  transition: all 0.3s ease;
}

.form-container:hover {
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

/* HEADING */
h2 {
  text-align: center;
  margin-bottom: 28px;
  font-size: 24px;
  color: #05668D;
  font-weight: 700;
  letter-spacing: 0.5px;
}

/* LABELS */
label {
  font-weight: 600;
  margin-bottom: 6px;
  display: block;
  color: #253237;
  font-size: 15px;
}

/* INPUT FIELDS */
input[type="text"],
select {
  width: 100%;
  padding: 12px 14px;
  border: 1.8px solid #A8DADC;
  border-radius: 8px;
  margin-bottom: 20px;
  font-size: 15px;
  background: #F8FAFC;
  color: #253237;
  transition: all 0.25s ease;
}

input:focus,
select:focus {
  border-color: #02C39A;
  outline: none;
  box-shadow: 0 0 0 3px rgba(2, 195, 154, 0.25);
  background: #ffffff;
}

/* BUTTON GROUP */
.btn-group {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  margin-top: 10px;
}

/* BUTTON BASE */
.btn {
  flex: 1;
  padding: 12px 0;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  text-align: center;
  font-size: 15px;
  text-decoration: none;
  transition: all 0.3s ease;
}

/* PRIMARY BUTTON */
.btn-primary {
  background: #028090;
  color: #ffffff;
}
.btn-primary:hover {
  background: #05668D;
  transform: translateY(-2px);
}

/* SECONDARY BUTTON */
.btn-secondary {
  background: #A8DADC;
  color: #253237;
}
.btn-secondary:hover {
  background: #02C39A;
  color: #fff;
  transform: translateY(-2px);
}

/* PLACEHOLDER STYLE */
input::placeholder {
  color: #9ba3a6;
}

/* SUBTLE INNER GLOW ON FOCUS */
input:focus,
select:focus {
  box-shadow: 0 0 5px rgba(0, 168, 150, 0.3);
}
</style>

</body>
</html>
