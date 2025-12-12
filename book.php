<?php
session_start();
include "db.php";

$stmt = $conn->prepare("SELECT * FROM doctors ORDER BY doc_name ASC");
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="css/book.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>



        <nav class="navbar navbar-expand-lg navbar-dark bg-dark p-3">
        <div class="container-fluid">
        <a class="navbar-brand fs-3 fw-bold">Book Appointment</a>
        <div class="ms-auto">
        <button onclick="location.href='index.html'" class="btn btn-outline-light me-2">Home</button>
        <button onclick="location.href='hasAppointment.php'" class="btn btn-light">Check Appointment</button>
        </div>
        </div>
        </nav>

<div class="bg-section">
    <div class="bg-overlay">
        <div class="container mt-4">
            <div class="row">
                <?php while($row = $result->fetch_assoc()) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-lg h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row['doc_name'] ?></h5>
                            <p class="card-text">
                                <strong>Specialization:</strong> <?= $row['specialization'] ?><br>
                                <strong>Phone:</strong> <?= $row['phone'] ?><br>
                                <strong>Address:</strong> <?= $row['address'] ?>
                            </p>
                            <a href="patient.php?doc_id=<?= $row['doc_id'] ?>" class="btn btn-primary w-100">Book Token</a>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>

    </div>
</div>

</body>
</html>
