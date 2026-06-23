<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

      $id = $_GET['id'];
      $name = $_POST['name'];
      $supplier_id = $_POST['supplier_id'];
      $quantity = $_POST['quantity'];
      $price = $_POST['price'];
      $expiry_date = $_POST['expiry_date'];

    $image = "";
if (isset($_FILES['image']['name']) && $_FILES['image']['name'] != "") {
    $image = "uploads/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $image);

    $sql = "UPDATE medicines 
            SET name='$name', supplier_id=$supplier_id, quantity='$quantity', expiry_date='$expiry_date', image='$image' 
            WHERE med_id=$id";
} else {
   
    $sql = "UPDATE medicines 
            SET name='$name', supplier_id=$supplier_id, quantity='$quantity',expiry_date='$expiry_date' 
            WHERE med_id=$id";
}

if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "<p style='color:red; text-align:center;'>Error updating medicine!</p>";
}

   $conn->close();
  ?>