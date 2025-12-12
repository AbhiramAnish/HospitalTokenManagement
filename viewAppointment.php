<?php
include "db.php";

if (!isset($_GET['patient_id'])) {
    header("Location: hasAppointment.php");
    exit();
}

$patient_id = $_GET['patient_id'];

if (isset($_GET['delete']) && isset($_GET['patient_id'])) {
    $del_id = $_GET['delete'];
    $stmtDel = $conn->prepare("DELETE FROM appointments WHERE ap_id=?");
    $stmtDel->bind_param("i", $del_id);
    $stmtDel->execute();
    header("Location: viewAppointment.php?patient_id=".$_GET['patient_id']);
    exit();
}



$stmtPatient = $conn->prepare("SELECT patient_name FROM patients WHERE patient_id=?");
if(!$stmtPatient){
    die("Prepare failed (patient): ".$conn->error);
}
$stmtPatient->bind_param("i", $patient_id);
$stmtPatient->execute();
$resultPatient = $stmtPatient->get_result();
if($resultPatient->num_rows === 0){
    die("Patient not found.");
}
$patient = $resultPatient->fetch_assoc();
$patient_name = $patient['patient_name'];


$stmt = $conn->prepare("
    SELECT a.ap_id, a.date, a.token_no, d.doc_name, d.specialization, d.phone, d.address
    FROM appointments a
    JOIN doctors d ON a.doc_id = d.doc_id
    WHERE a.patient_id = ?
    ORDER BY a.date ASC
");
if(!$stmt){
    die("Prepare failed (appointments): ".$conn->error);
}
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/hasAppointment.css">
    <title>Appointments for <?= $patient_name ?></title>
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
<div class="container mt-4">
    <h2 style="color: white;">Appointments for <?= $patient_name ?></h2>
    <table class="table table-bordered table-striped mt-3">
    <tr class="table-dark">
        <th>Sl No</th>
        <th>Doctor</th>
        <th>Specialization</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Date</th>
        <th>Token No</th>
        <th>Action</th>
    </tr>
    <?php
    if($result->num_rows > 0){
        $i = 1;
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$i."</td>";
            echo "<td>".$row['doc_name']."</td>";
            echo "<td>".$row['specialization']."</td>";
            echo "<td>".$row['phone']."</td>";
            echo "<td>".$row['address']."</td>";
            echo "<td>".$row['date']."</td>";
            echo "<td>".$row['token_no']."</td>";
            echo "<td>
                    <a href='viewAppointment.php?delete=".$row['ap_id']."&patient_id=".$patient_id."' 
                       class='btn btn-danger btn-sm' 
                       onclick=\"return confirm('Delete this appointment?')\">
                       Delete
                    </a>
                  </td>";
            echo "</tr>";
            $i++;
        }
    } else {
        echo "<tr><td colspan='8'>No appointments found.</td></tr>";
    }
    ?>
</table>

    <a href="book.php" class="btn btn-primary mt-3">Book Another Appointment</a>
    <a href="index.html" class="btn btn-secondary mt-3">Home</a>
</div>
</div>
</div>
</body>
</html>
