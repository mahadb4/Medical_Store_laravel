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
  <title>Suppliers List</title>
</head>
<body>
  <div class="container">
    <h2>Suppliers List</h2>

    <?php
    $sql = "SELECT * FROM suppliers";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Contact</th><th>Address</th></tr>";

        while ($row = $result->fetch_assoc()) {
           echo "<tr>";
           echo "<td>" . $row['supplier_id'] . "</td>";
           echo "<td>" . $row['supplier_name'] . "</td>";
           echo "<td>" . $row['contact'] . "</td>";
           echo "<td>" . $row['address'] . "</td>";
           echo "</tr>";

        }

        echo "</table>";
    } else {
        echo "<p>No suppliers found.</p>";
    }

    $conn->close();
    ?>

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
    max-width: 850px;
    padding: 35px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    border-top: 6px solid #028090; /* 028 theme top border */
}

/* HEADING */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
    color: #05668D;
    font-weight: 600;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}
th, td {
    border: 1px solid #A8DADC; /* light teal border */
    padding: 12px;
    text-align: center;
    font-size: 15px;
    color: #1D3557;
}
th {
    background-color: #028090; /* 028 teal header */
    color: #fff;
    font-weight: 600;
}

/* BACK BUTTON */
.btn-back {
    display: block;
    text-align: center;
    margin-top: 25px;
    padding: 12px 0;
    background: #028090; /* 028 teal */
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

</style>
</body>
</html>
