 <?php
session_start();
if (!isset($_SESSION['email'])) {
  header("Location: login.php");
  exit;
}
include 'db.php';


      $name = $_POST['name'];
      $supplier_id = $_POST['supplier_id'];
      $expiry_date = $_POST['expiry_date'];

        $image = "";
    if(isset($_FILES['image']['name']) && $_FILES['image']['name'] != ""){
        $image = "uploads/".basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

      $sql = "INSERT INTO medicines (name, supplier_id, expiry_date, image) 
              VALUES ('$name', $supplier_id,'$expiry_date', '$image')";

    if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "<p style='color:red; text-align:center;'>Error adding medicine!</p>";
}

  $conn->close();
  ?>