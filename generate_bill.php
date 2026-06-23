<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}

include 'db.php';
$purchase_id = $_GET['id'];


$sql = "SELECT p.*, m.name AS med_name, m.price AS med_price
        FROM purchases p 
        JOIN medicines m ON p.med_id = m.med_id 
        WHERE p.purchase_id = $purchase_id";

$result = $conn->query($sql);

$purchase = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Purchase Bill</title>
</head>

<body>

  <div class="bill-container">
    <h2>Purchase Bill</h2>

    <table>
      <tr>
        <th>Medicine</th>
        <td><?php echo $purchase['med_name']; ?></td>
      </tr>

      <tr>
        <th>Quantity</th>
        <td><?php echo $purchase['quantity']; ?></td>
      </tr>
      <tr>
        <th>Price per Unit</th>
        <td>Rs. <?php echo $purchase['price_per_unit']; ?></td>
      </tr>
      <tr>
        <th>Total Amount</th>
        <td>Rs. <?php echo $purchase['total_amount']; ?></td>
      </tr>
      <tr>
        <th>Purchase Date</th>
        <td><?php echo $purchase['purchase_date']; ?></td>
      </tr>
    </table>

    <a href="index.php" class="back-btn">Back to Dashboard</a>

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
      padding: 35px;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #253237;
    }

    /* BILL CONTAINER */
    .bill-container {
      width: 100%;
      max-width: 720px;
      background: #ffffff;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border-top: 8px solid #028090;
      transition: all 0.3s ease;
    }

    .bill-container:hover {
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    /* HEADING */
    h2 {
      text-align: center;
      margin-bottom: 28px;
      color: #05668D;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    /* TABLE STYLING */
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 25px;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
    }

    table th,
    table td {
      border: 1px solid #A8DADC;
      padding: 14px 12px;
      text-align: left;
      font-size: 15px;
    }

    table th {
      background: #028090;
      color: #fff;
      font-weight: 600;
      letter-spacing: 0.3px;
    }

    table tr:nth-child(even) {
      background: #F8FAFC;
    }

    table tr:hover {
      background: rgba(168, 218, 220, 0.25);
      transition: 0.3s ease;
    }

    /* TOTAL ROW */
    .total {
      font-weight: bold;
      text-align: right;
      color: #05668D;
      font-size: 16px;
      padding-top: 10px;
    }

    /* BACK BUTTON */
    .back-btn {
      display: block;
      width: 220px;
      margin: 20px auto 0;
      padding: 12px 0;
      background: #028090;
      color: #fff;
      text-align: center;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .back-btn:hover {
      background: #05668D;
      transform: translateY(-2px);
    }
  </style>

</body>

</html>
