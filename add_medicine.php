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
  <title>Add Medicine</title>
</head>

<body>

  <div class="form-container">
    <h2>Add New Medicine</h2>

    <form method="POST" action="medicine_process.php" enctype="multipart/form-data">

      <label>Serial No:</label>
      <input type="number" name="name" required>

      <label>Medicine Name:</label>
      <input type="text" name="name" required>
    
      <label>Supplier Name:</label>
      <select name="supplier_id" required>
        <option value="">-- Select Supplier --</option>
        <?php
        $result = $conn->query("SELECT supplier_id, supplier_name FROM suppliers");
        while ($row = $result->fetch_assoc()) {
          echo "<option value='{$row['supplier_id']}'>{$row['supplier_name']}</option>";
        }
        ?>
      </select>

      <label>Expiry Date:</label>
      <input type="date" name="expiry_date" required>

      <label>Image:</label>
      <input type="file" name="image" required>

      <div class="btn-group">
        <input type="submit" class="btn btn-primary" value="Add Medicine">
        <a href="index.php" class="btn btn-secondary">Back</a>
      </div>
    </form>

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
      background: none;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 25px;
      color: #253237;
      /* dark grey text */
    }

    /* FORM CONTAINER */
    .form-container {
      background: #ffffff;
      width: 100%;
      max-width: 520px;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border-top: 8px solid #028090;
      transition: all 0.3s ease;
    }

    .form-container:hover {
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
    }

    /* HEADING */
    h2 {
      text-align: center;
      margin-bottom: 28px;
      font-size: 24px;
      color: #05668D;
      font-weight: 700;
      letter-spacing: 0.5px;
    }

    /* LABELS */
    label {
      font-weight: 600;
      margin-bottom: 6px;
      display: block;
      color: #253237;
      font-size: 15px;
    }

    /* INPUTS & SELECT */
    input[type="text"],
    input[type="number"],
    input[type="date"],
    input[type="file"],
    select {
      width: 100%;
      padding: 12px 14px;
      border: 1.8px solid #A8DADC;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 15px;
      background: #ffffff;
      color: #253237;
      transition: all 0.25s ease;
    }

    input:focus,
    select:focus {
      border-color: #02C39A;
      outline: none;
      box-shadow: 0 0 0 3px rgba(2, 195, 154, 0.25);
    }

    /* SELECT DROPDOWN STYLE */
    select {
      cursor: pointer;
      background-color: #ffffff;
    }

    /* BUTTON GROUP */
    .btn-group {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    /* BUTTON BASE STYLE */
    .btn {
      flex: 1;
      padding: 11px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      text-align: center;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    /* PRIMARY BUTTON */
    .btn-primary {
      background: #028090;
      color: #ffffff;
    }

    .btn-primary:hover {
      background: #05668D;
      transform: translateY(-2px);
    }

    /* SECONDARY BUTTON */
    .btn-secondary {
      background: #A8DADC;
      color: #253237;
    }

    .btn-secondary:hover {
      background: #02C39A;
      color: #fff;
      transform: translateY(-2px);
    }

    /* FILE INPUT */
    input[type="file"]::-webkit-file-upload-button {
      background: #028090;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }

    input[type="file"]::-webkit-file-upload-button:hover {
      background: #05668D;
    }

    /* SMALL TOUCH – subtle inner glow for focus */
    input:focus,
    select:focus {
      box-shadow: 0 0 5px rgba(0, 168, 150, 0.3);
    }
  </style>

</body>

</html>
