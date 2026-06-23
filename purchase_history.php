<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';


$sql = "SELECT p.purchase_id, p.purchase_date, m.name AS med_name, 
               p.quantity, p.price_per_unit, p.total_amount
        FROM purchases p
        JOIN medicines m ON p.med_id = m.med_id
        ORDER BY p.purchase_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Purchase History</title>
</head>
<body>

<div class="history-container">
    <h2>Purchase History</h2>

    <table>
        <tr>
            <th>Purchase ID</th>
            <th>Medicine</th>
            <th>Quantity</th>
            <th>Price/Unit</th>
            <th>Total Amount</th>
            <th>Date</th>
            <th>Bill</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['purchase_id']}</td>";
                echo "<td>{$row['med_name']}</td>";
                echo "<td>{$row['quantity']}</td>";
                echo "<td>Rs. {$row['price_per_unit']}</td>";
                echo "<td>Rs. {$row['total_amount']}</td>";
                echo "<td>{$row['purchase_date']}</td>";
                echo "<td><a class='view-link' href='generate_bill.php?id={$row['purchase_id']}'>View Bill</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' style='text-align:center; color:#721c24; background-color:#f8d7da;'>No purchase records found.</td></tr>";
        }

        $conn->close();
        ?>
    </table>

    <a href="index.php" class="back-btn">Back to Dashboard</a>
</div>
<style>

/* PAGE BASE */
body {
  font-family: Arial, sans-serif;
  background: none; /* plain background to match other pages */
  padding: 30px;
  margin: 0;
}

/* CONTAINER */
.history-container {
  max-width: 800px;
  margin: auto;
  background: #fff;
  padding: 28px;
  border-radius: 12px;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
  border-top: 8px solid #028090;
}

/* HEADER */
h2 {
  text-align: center;
  color: #05668D;
  margin-bottom: 25px;
  font-size: 24px;
  font-weight: 600;
}

/* TABLE */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}

table th,
table td {
  border: 1.5px solid #A8DADC;
  padding: 12px;
  text-align: left;
  font-size: 15px;
  color: #1D3557;
}

table th {
  background-color: #028090;
  color: #fff;
  font-weight: 600;
  font-size: 16px;
}

table td {
  background: #F8FAFC;
}

/* BILL VIEW LINK */
.view-link {
  color: #028090;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}
.view-link:hover {
  color: #05668D;
  text-decoration: underline;
}

/* BACK BUTTON */
.back-btn {
  display: block;
  width: 200px;
  margin: 25px auto 0;
  padding: 12px 0;
  background: #028090; /* teal tone */
  color: #fff;
  text-align: center;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  transition: 0.3s;
  border: none;
}
.back-btn:hover {
  background: #05668D;
  transform: translateY(-2px);
}
</style>
</body>
</html>
