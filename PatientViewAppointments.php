<?php
session_start();
include "db.php";

// Check if patient is logged in
if(!isset($_SESSION['patient_id'])){
    header("Location: PatientLoginRegistration.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$message = "";

// Fetch patient info
$patient_query = $conn->query("SELECT fullname FROM patients WHERE id='$patient_id'");
$patient_name = "Patient";
if($patient_query && $patient_query->num_rows > 0){
    $patient = $patient_query->fetch_assoc();
    $patient_name = $patient['fullname'];
}

// Fetch appointments with join
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, d.name AS doctor_name, d.specialization
        FROM appointments a 
        JOIN doctors d ON a.doctor_id = d.id 
        WHERE a.patient_id = '$patient_id' 
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments | Patient Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', sans-serif; }
        body { 
            display:flex; 
            background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%); 
            color:white; 
            min-height:100vh;
        }
        .sidebar {
            width:240px; height:100vh; background:rgba(17,17,17,0.95); position:fixed; padding:25px; 
        }
        .logo { display:flex; align-items:center; gap:10px; font-size:20px; font-weight:bold; margin-bottom:40px; color:#00d4ff; }
        .logo i { font-size:28px; }
        .nav-links { list-style:none; }
        .nav-links li { margin:15px 0; }
        .nav-links a { 
            display:flex; align-items:center; gap:12px; text-decoration:none; color:white; padding:12px; 
            border-radius:8px; transition:0.3s; font-size:15px; 
        }
        .nav-links a:hover, .nav-links a.active { background:#007bff; transform:translateX(6px); }
        .main { margin-left:240px; padding:30px; width:calc(100vw - 240px); }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; }
        .header h1 { font-size:26px; }
        .message { 
            padding:12px 20px; border-radius:8px; margin-bottom:20px; font-weight:500; 
            background:rgba(40,167,69,0.2); color:#28a745; border:1px solid rgba(40,167,69,0.3);
        }
        .appointments-table { 
            width:100%; border-collapse:collapse; background:rgba(255,255,255,0.1); 
            border-radius:12px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.3);
        }
        .appointments-table th, .appointments-table td { padding:18px 15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.1); }
        .appointments-table th { background:rgba(0,123,255,0.3); font-weight:600; }
        .appointments-table tr:hover { background:rgba(255,255,255,0.1); }
        .status-badge { 
            padding:6px 12px; border-radius:20px; font-size:14px; font-weight:500; 
        }
        .status-pending { background:rgba(255,193,7,0.3); color:#ffc107; }
        .status-approved { background:rgba(40,167,69,0.3); color:#28a745; }
        .status-completed { background:rgba(0,123,255,0.3); color:#007bff; }
        .status-cancelled { background:rgba(220,53,69,0.3); color:#dc3545; }
        .doctor-info { display:flex; align-items:center; gap:10px; }
        .doctor-avatar { width:40px; height:40px; border-radius:50%; background:#007bff; display:flex; align-items:center; justify-content:center; font-weight:bold; }
        @media(max-width:768px){ .sidebar{display:none;} .main{margin-left:20px; width:calc(100vw - 40px);} }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">
        <i class="fa-solid fa-user-injured"></i>
        <span>Patient Panel</span>
    </div>
    <ul class="nav-links">
        <li><a href="patient_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
        <li><a href="PatientBookApointment.php" class="active"><i class="fa-solid fa-calendar-plus"></i> Book Appointment</a></li>
        <li><a href="PatientViewAppointments.php"><i class="fa-solid fa-calendar-check"></i> My Appointments</a></li>
        <li><a href="PatientProfileUpdate.php"><i class="fa-solid fa-user"></i> Profile</a></li>
        <li><a href="Message.php"><i class="fa-solid fa-comments"></i> Messages</a></li>
        <li><a href="patient_logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main">
    <div class="header">
        <h1>My Appointments - <?php echo $patient_name; ?></h1>
    </div>
    
    <?php if($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if($result && $result->num_rows > 0): ?>
        <table class="appointments-table">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Specialization</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <div class="doctor-info">
                                <div class="doctor-avatar"><?php echo strtoupper(substr($row['doctor_name'], 0, 1)); ?></div>
                                <div>
                                    <strong>Dr. <?php echo htmlspecialchars($row['doctor_name']); ?></strong>
                                </div>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['appointment_date'])); ?></td>
                        <td><?php echo date('g:i A', strtotime($row['appointment_time'])); ?></td>
                        <td><?php echo htmlspecialchars($row['specialization']); ?></td>
                        <td><span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $row['status'])); ?>">
                            <?php echo ucfirst($row['status']); ?>
                        </span></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div style="text-align:center; padding:60px; background:rgba(255,255,255,0.05); border-radius:12px;">
            <i class="fa-solid fa-calendar-xmark" style="font-size:64px; color:#666; margin-bottom:20px;"></i>
            <h3 style="margin-bottom:10px;">No Appointments Found</h3>
            <p>Book your first appointment to get started.</p>
            <a href="PatientBookApointment.php" style="display:inline-block; padding:12px 30px; background:#007bff; color:white; text-decoration:none; border-radius:8px; margin-top:20px;">Book Appointment</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
