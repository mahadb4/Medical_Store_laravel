<?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM purchases WHERE med_id = $id");

$sql = "DELETE FROM medicines WHERE med_id = $id";

if ($conn->query($sql)) {
    echo "<p class='success'>Medicine deleted successfully!</p>";
} else {
    echo "<p class='error'>Error deleting medicine!</p>";
}

header("Location: index.php");
exit;
?>
