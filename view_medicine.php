<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

// Get medicine ID from URL
$id = $_GET['id'];

// Fetch medicine details
$sql = "SELECT * FROM medicines WHERE med_id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Medicine</title>
</head>
<body>

<div class="container">
  <h2>Medicine Details</h2>

  <?php 
  $image = "";
if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
    $image = "uploads/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $image);
}

  ?>

  <div class="detail">
  <img src="<?= $row['image']; ?>" width="120" height="120">
</div>

<div class="detail">Name: <?= $row['name']; ?></div>
<div class="detail">serial_id: <?= $row['serial_id']; ?></div>
<div class="detail">Supplier ID: <?= $row['supplier_id']; ?></div>
<div class="detail">Quantity: <?= $row['quantity']; ?></div>
<div class="detail">Price: <?= $row['price']; ?></div>
<div class="detail">Expiry Date: <?= $row['expiry_date']; ?></div>


  <a href="index.php" class="btn-back">Back to Dashboard</a>
</div>


<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* BODY */
body {
    font-family: Arial, sans-serif;
    background: none; /* plain background */
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 25px;
}

/* MAIN CONTAINER */
.container {
    background: #fff;
    width: 100%;
    max-width: 520px;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1); /* only container shadow */
    border-top: 6px solid #028090; /* 028 teal top border */
}

/* HEADING */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    color: #05668D;
    font-weight: 600;
}

/* DETAILS */
.detail {
    margin-bottom: 14px;
    font-size: 16px;
    color: #023047; /* dark text */
    background: #fff; /* remove light green */
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #A8DADC; /* subtle border instead of left line */
}

/* MEDICINE IMAGE */
img {
    display: block;
    margin: 0 auto 18px auto;
    width: 150px;
    height: 150px;
    border-radius: 8px;
    border: 3px solid #028090; /* 028 teal border */
}

/* BACK BUTTON */
.btn-back {
    display: block;
    text-align: center;
    margin-top: 25px;
    padding: 12px 0;
    background: #028090; /* 028 teal button */
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: 600;
    font-size: 15px;
    transition: 0.3s ease;
}
.btn-back:hover {
    background: #05668D; /* darker teal on hover */
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #A8DADC;
    padding: 10px;
    text-align: center;
    font-size: 15px;
    color: #023047;
}
th {
    background: #fff; /* removed light green */
    color: #028090; /* 028 teal heading */
    font-weight: 600;
}



</style>

</body>
</html>
