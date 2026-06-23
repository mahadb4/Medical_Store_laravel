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
<title>Purchase Medicine</title>
</head>
<body>

<div class="form-container">
  <h2>Purchase Medicine</h2>

  <form method="POST" action="purchase_process.php">

    <label>Medicine:</label>
    <select name="med_id" required>
      <option value="">Select Medicine</option>
      <?php
      $sql = "SELECT med_id, name FROM medicines";
      $result = $conn->query($sql);
      while($row = $result->fetch_assoc()){
          echo "<option value='{$row['med_id']}'>{$row['name']}</option>";
      }
      ?>
    </select>

    <label>Quantity:</label>
    <input type="number" name="quantity" required>

    <label>Price per Unit:</label>
    <input type="text" name="price_per_unit" required>

    <div class="btn-group">
      <input type="submit" class="btn btn-primary" value="Purchase">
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
    font-family: 'Segoe UI', Arial, sans-serif;
    background: none; /* soft clean bg */
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 25px;
}

/* FORM CONTAINER */
.form-container {
  background:  #ffffff;
  width: 100%;
  max-width: 520px;
  padding: 40px;
  border-radius: 15px;
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
  border-top: 8px solid #028090;

}

.form-container:hover {
  box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
}

/* HEADING */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 24px;
   color: #05668D;
    font-weight: 600;
}

/* LABELS */
label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #253237;
}

/* INPUTS & SELECT */
input,
select {
    width: 100%;
    padding: 10px;
    border: 1px solid #028090; /* teal border */
    border-radius: 6px;
    margin-bottom: 18px;
    font-size: 15px;
    outline: none;
    transition: 0.2s;
}

input:focus,
select:focus {
    border-color: #05668D; /* darker teal on focus */
    box-shadow: 0 0 0 3px rgba(2,128,144,0.15); /* subtle teal glow */
}


/* BUTTON GROUP */
.btn-group {
    display: flex;
    gap: 12px;
    justify-content: center;
    margin-top: 10px;
}

/* COMMON BUTTON STYLING */
.btn,
.btn-group input[type="submit"] {
    flex: 1;
    max-width: 160px;
    height: 44px; /* ✅ same height for both */
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    line-height: 44px; /* ✅ centers text vertically */
    transition: 0.3s;
    display: inline-block;
    box-sizing: border-box;
    padding: 0; /* ✅ removes default input padding */
}


/* PRIMARY BUTTON */
.btn-primary {
    background: #028080;   /* 028 teal main tone */
    color: #fff;
}
.btn-primary:hover {
    background: #05668D;  /* darker teal on hover */
}

/* SECONDARY BUTTON */
.btn-secondary {
    background: #A8DADC;
    color: #1D3557;
    text-decoration: none;
}
.btn-secondary:hover {
     background: #02C39A;
     color: #fff;  /* slightly deeper teal hover */
}

</style>
</body>
</html>
