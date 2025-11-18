<?php
 // Start the session if not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If the session is empty, redirect to the login page.
if(empty($_SESSION['username_kedaimatcha'])) {
    header('location:login');
    // Exit() is crucial after a header redirect to stop script execution.
    exit();
}

// Include the database connection file.
include "proses/connect.php";

// Use a prepared statement to prevent SQL injection.
// The '?' is a placeholder for the username data.
$stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");

// Bind the session username to the placeholder. The 's' indicates the data is a string.
$stmt->bind_param("s", $_SESSION['username_kedaimatcha']);

// Execute the prepared statement.
$stmt->execute();

// Get the result from the executed statement.
$result = $stmt->get_result();
$hasil = $result->fetch_assoc();


// Close the statement to free up resources.
$stmt->close();
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kedai Matcha - Minuman Dan Makanan Matcha</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/css/dashboard.css?v=2">
  <link rel="stylesheet" href="assets/css/matcha-theme.css?v=3">
</head>

<body style="height: 3000px" ;>
  <?php include "header.php"; ?>
  <div class="container-lg">
    <div class="row">
      <?php if(($page ?? '') !== 'setting.php') { include "sidebar.php"; } ?>

      <?php
      
      //  echo "page:".$page;
       // exit;
        
        include $page;
      ?>
    </div>
    <div class="fixed-bottom text-center mb-2" style="color: var(--matcha-dark); font-weight: 500;">
      🍵 Copyright 2025 Kedai Matcha
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4"
    crossorigin="anonymous"></script>
</body>

</html>