<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

      $supplier_name = $_POST['supplier_name'];
      $contact = $_POST['contact'];
      $address = $_POST['address'];

      $sql = "INSERT INTO suppliers (supplier_name, contact, address) 
              VALUES ('$supplier_name', '$contact', '$address')";

    if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "<p style='color:red; text-align:center;'>Error adding medicine!</p>";
}

   $conn->close();
  ?>