<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../css/adminHome.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
<div class="container-fluid">
<a class="navbar-brand fs-3 fw-bold">Admin Dashboard</a>
<div class="ms-auto">
<button onclick="location.href='../index.html'" class="btn btn-outline-light me-2">Home</button>
<button onclick="location.href='logout.php'" class="btn btn-outline-danger text-light ">Logout</button>
</div>
</div>
</nav>

<div class="bg-section">
<div class="bg-overlay d-flex justify-content-center align-items-center">
<div class="text-center admin-menu">
<button onclick="location.href='doctors.php'" class="btn btn-primary btn-lg w-100 mb-3">Manage Doctors</button>
<button onclick="location.href='patients.php'" class="btn btn-primary btn-lg w-100 mb-3">Manage Patients</button>
<button onclick="location.href='appointments.php'" class="btn btn-primary btn-lg w-100 mb-3">View Appointments</button>
</div>
</div>
</div>

</body>
</html>
