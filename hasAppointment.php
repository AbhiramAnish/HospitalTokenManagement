<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['patient_name'];
    $phone = $_POST['patient_phone'];

    $stmt = $conn->prepare("SELECT patient_id FROM patients WHERE patient_name=? AND patient_phone=?");
    $stmt->bind_param("ss", $name, $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $patient = $result->fetch_assoc();
        $id = $patient['patient_id'];
        $_SESSION['patient_name'] = $name;
        header("Location: viewAppointment.php?patient_id=$id");
        exit();
    } else {
        echo "<script>alert('No patient found with this name and phone.'); window.location.href='index.html';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check Your Appointment</title>
    <link rel="stylesheet" href="css/hasAppointment.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
<div class="container-fluid">
<a class="navbar-brand fs-3 fw-bold">Baby Memorial Hospital</a>
<div class="ms-auto">
<button onclick="location.href='admin/login.html'" class="btn btn-outline-light me-2">Admin Login</button>
<button onclick="location.href='contact.html'" class="btn btn-outline-light">Contact Us</button>
</div>
</div>
</nav>

<div class="bg-section">
    <div class="bg-overlay d-flex align-items-center justify-content-center">
        <div class="card p-4" style="max-width:400px; width:100%;">
            <h3 class="mb-4 text-center">Check Your Appointment</h3>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="patient_name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="patient_phone" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">View Appointment</button>
            </form>
            <button onclick="location.href='index.html'" class="btn btn-light w-100 mt-3">Home</button>
        </div>
    </div>
</div>

</body>
</html>
