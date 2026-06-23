<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search == "") {
    $sql = "SELECT * FROM medicines";
} else {
    $sql = "SELECT * FROM medicines WHERE name LIKE '%$search%'";
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard - Medical Inventory</title>

</head>

<body>

<div class="header">Medical Inventory Dashboard</div>

<div class="container">

<div class="top-buttons">
    <a href="add_medicine.php">Add Medicine</a>
    <a href="add_supplier.php">Add Supplier</a>
    <a href="supplier_list.php">Suppliers List</a>
    <a href="purchase_medicine.php">Purchase Medicine</a>
    <a href="purchase_history.php">Purchase History</a>
    <a href="logout.php">Logout</a>
  
</div>

<div class="search-box">
<form method="GET">
    <input type="text" name="search" placeholder="Search medicine here" value="<?php echo $search; ?>">
    <button type="submit">Search</button>
</form>
</div>

<div class="table-box">
<table>
<tr>
    <th>Image</th>
    <th>Medicine Name</th>
    <th>Stock</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

        $qty = $row['quantity'];

        if ($qty == 0) {
            $status = "<span class='no-stock'>No Stock</span>";
        } elseif ($qty > 0 && $qty < 10) {
            $status = "<span class='low-stock'>Low Stock</span>";
        } else {
            $status = "<span class='good-stock'>In Stock</span>";
        }

        $image = ($row['image'] != "") ? "<img src='" . $row['image'] . "' width='50' height='50'>" : "No Image";

        echo "<tr>
            <td>$image</td>
            <td>{$row['name']}</td>
            <td>{$row['quantity']}</td>
            <td>$status</td>
            <td>
                <a class='action-btn edit-btn' href='edit_medicine.php?id={$row['med_id']}'>Edit</a>
                <a class='action-btn delete-btn' href='delete_medicine.php?id={$row['med_id']}'>Delete</a>
                <a class='action-btn view-btn' href='view_medicine.php?id={$row['med_id']}'>View</a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No medicines found.</td></tr>";
}
?>

</table>
</div>
</div>

<style>
/* GENERAL PAGE STYLE */
body {
  font-family: Arial, sans-serif;
  background: none; /* plain background */
  margin: 0;
  padding-top: 25px;
}

/* HEADER */
.header {
  background: #1d3557; /* soft green shade */
  color: #fff;
  font-size: 26px;
  font-weight: 600;
  padding: 18px 25px;
  text-align: center;
  border-radius: 0 0 14px 14px;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
}

/* TOP BUTTONS BAR */
.top-buttons {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
  margin: 25px 0 10px;
}

.top-buttons a {
  padding: 10px 20px;
  background: #028090; /* teal shade from theme */
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
  border: none;
}
.top-buttons a:hover {
  background: #05668D; /* darker teal on hover */
  transform: translateY(-2px);
}

/* SEARCH BOX */
.search-box {
  text-align: center;
  margin: 25px 0;
}
.search-box input {
  width: 350px;
  padding: 12px 15px;
  border: 2px solid #A8DADC;
  border-radius: 10px;
  font-size: 15px;
  background: #F8FAFC;
  transition: 0.25s;
}
.search-box input:focus {
  border-color: #02C39A;
  outline: none;
  box-shadow: 0 0 8px rgba(2, 195, 154, 0.3);
}
.search-box button {
  padding: 12px 20px;
  margin-left: 8px;
  background: #028090; /* teal tone */
  border: none;
  color: #fff;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
}
.search-box button:hover {
  background: #05668D;
  transform: translateY(-2px);
}

/* TABLE CONTAINER */
.table-box {
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  width: 90%;
  margin: 0 auto 40px;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.1);
}

/* TABLE */
table {
  width: 100%;
  border-collapse: collapse;
  text-align: center;
}
th, td {
  padding: 14px;
  border-bottom: 1.8px solid #E5E5E5;
  font-size: 15px;
}
th {
  background: #A8DADC;
  color: #1D3557;
  font-weight: 600;
  font-size: 16px;
}

/* STOCK STATUS COLORS */
.no-stock {
  color: #E63946; /* red */
  font-weight: bold;
}
.low-stock {
  color: #E76F51; /* orange-red */
  font-weight: bold;
}
.good-stock {
  color: #02C39A; /* green */
  font-weight: bold;
}

/* MEDICINE IMAGE */
td img {
  width: 75px;
  height: 75px;
  border-radius: 8px;
  object-fit: cover;
}

/* ACTION BUTTONS */
.action-btn {
  padding: 8px 12px;
  border-radius: 6px;
  color: #fff;
  font-weight: 600;
  text-decoration: none;
  margin: 2px;
  display: inline-block;
  transition: 0.3s;
}
.action-btn:hover {
  transform: translateY(-2px);
}

/* BUTTON COLORS (FLAT, NO GRADIENTS) */
.edit-btn {
  background: #02C39A; /* green */
}
.edit-btn:hover {
  background: #028090;
}

.delete-btn {
  background: #E63946; /* red */
}
.delete-btn:hover {
  background: #C02735;
}

.view-btn {
  background: #A8DADC; /* light teal */
  color: #1D3557;
}
.view-btn:hover {
  background: #028090;
  color: #fff;
}

</style>

</body>
</html>
