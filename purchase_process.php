<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

      $med_id = $_POST['med_id'];
      $quantity = $_POST['quantity'];
      $price_per_unit = $_POST['price_per_unit'];
      $total_amount = $quantity * $price_per_unit;


      $sql = "INSERT INTO purchases (purchase_date, med_id, quantity, price_per_unit, total_amount)
              VALUES (NOW(), $med_id, $quantity, '$price_per_unit', '$total_amount')";
     if($conn->query($sql)){

        $purchase_id = $conn->insert_id;
    } else {
        echo "<p class='error'>Error recording purchase!</p>";
    }

      $sql2 = "UPDATE medicines SET quantity = quantity + $quantity WHERE med_id = $med_id";

    if ($conn->query($sql2)) {
      echo "
      <div style='text-align:center; margin-top:40px;'>
        <p style='color:#155724; background:#d4edda; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'>
            Stock updated successfully!
        </p>
    </div>";
    } else {
    echo "
    <div style='text-align:center; margin-top:40px;'>
        <p style='color:#721c24; background:#f8d7da; display:inline-block; padding:12px 20px; border-radius:6px; font-size:16px;'>
            Error updating stock!
        </p>
    </div>";
    }

    if (isset($purchase_id)) { 
    echo "
    <div style='text-align:center; margin-top:20px;'>
        <a href='generate_bill.php?id=$purchase_id' 
           style='display:inline-block; background:#028090; color:#fff; text-decoration:none; padding:10px 22px; border-radius:6px; font-weight:600; transition:0.3s;'>
           Generate Bill
        </a>
    </div>";
    }

     $conn->close();
  ?>