<?php
session_start();
include "db.php";

if(!isset($_SESSION['doctor_id'])){
    header("Location: DoctorLoginRegister.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];

// Fetch doctor's info
$doctor_query = $conn->query("SELECT name, specialization FROM doctors WHERE id='$doctor_id'");
$doctor = $doctor_query->fetch_assoc();
$doctor_name = $doctor['name'];
$doctor_specialization = $doctor['specialization'];

/* stats */
$totalAppointments = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE doctor_id='$doctor_id'")->fetch_assoc()['total'];
$pendingAppointments = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE doctor_id='$doctor_id' AND status='Pending'")->fetch_assoc()['total'];
$totalPatients = $conn->query("SELECT COUNT(DISTINCT patient_id) as total FROM appointments WHERE doctor_id='$doctor_id'")->fetch_assoc()['total'];

// Fetch upcoming appointments for the consultation list
$appointments_query = $conn->query("
    SELECT p.id as patient_id, p.fullname AS patient_name, a.appointment_date, a.appointment_time, a.status
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    WHERE a.doctor_id = '$doctor_id' AND a.appointment_date >= CURDATE()
    ORDER BY a.appointment_date, a.appointment_time
    LIMIT 5
");
$upcoming_appointments = [];
if ($appointments_query) {
    while($row = $appointments_query->fetch_assoc()){
        $upcoming_appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #007bff;
            --primary-color-light: #e6f2ff;
            --secondary-color: #6c757d;
            --text-color: #495057;
            --heading-color: #212529;
            --bg-color: #f9fbfd;
            --white: #fff;
            --border-color: #e9ecef;
            --shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            margin: 0;
            font-size: 15px;
        }
        .sidebar {
            width: 260px;
            background-color: var(--white);
            height: 100vh;
            padding: 24px;
            display: flex;
            flex-direction: column;
            position: fixed;
            border-right: 1px solid var(--border-color);
        }
        .sidebar .doctor-profile { text-align: center; margin-bottom: 24px; }
        .sidebar .doctor-profile img { width: 80px; height: 80px; border-radius: 50%; object-fit: cover; margin-bottom: 12px; border: 3px solid var(--primary-color-light); }
        .sidebar .doctor-profile h3 { color: var(--heading-color); font-size: 17px; font-weight: 600; margin: 0; }
        .sidebar .doctor-profile p { font-size: 14px; color: var(--secondary-color); margin-top: 4px; }
        .sidebar .new-appointment-btn { display: block; width: 100%; padding: 12px; background-color: var(--primary-color); color: var(--white); border: none; border-radius: 8px; font-size: 15px; font-weight: 500; cursor: pointer; text-align: center; text-decoration: none; margin-bottom: 24px; }
        .sidebar .nav-links { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .sidebar .nav-links a { display: flex; align-items: center; gap: 12px; padding: 12px; color: var(--secondary-color); text-decoration: none; border-radius: 6px; margin-bottom: 8px; font-weight: 500; transition: all 0.2s ease; }
        .sidebar .nav-links a:hover, .sidebar .nav-links a.active { background-color: var(--primary-color-light); color: var(--primary-color); }
        .sidebar .nav-links a i { font-size: 18px; width: 20px; text-align: center; }
        .sidebar .logout-link a { margin-top: 16px; }

        .main-content { margin-left: 260px; flex-grow: 1; padding: 30px; }
        .main-content .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .main-content .header h1 { color: var(--heading-color); font-size: 26px; font-weight: 700; }
        .header-actions { display: flex; align-items: center; gap: 16px; }
        .search-bar { position: relative; }
        .search-bar input { width: 250px; padding: 10px 10px 10px 40px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--secondary-color); }
        .header-actions .icon-btn { font-size: 20px; color: var(--secondary-color); background: none; border: none; cursor: pointer; }
        
        .overview-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 30px; }
        .card { background-color: var(--white); padding: 24px; border-radius: 12px; border: 1px solid var(--border-color); display: flex; align-items: center; gap: 20px; }
        .card .icon-box { font-size: 22px; width: 48px; height: 48px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .card .icon-box.patients { background-color: #fff0f7; color: #f35a9a; }
        .card .icon-box.appointments { background-color: #e6f2ff; color: #007bff; }
        .card .icon-box.pending { background-color: #fff8e1; color: #ffc107; }
        .card-content h3 { font-size: 26px; color: var(--heading-color); margin: 0; font-weight: 700; }
        .card-content p { margin: 4px 0 0; font-size: 14px; color: var(--secondary-color); }

        .consultation-list { background-color: var(--white); padding: 24px; border-radius: 12px; border: 1px solid var(--border-color); }
        .consultation-list h2 { color: var(--heading-color); font-size: 18px; font-weight: 600; margin-bottom: 20px; }
        .consultation-table { width: 100%; border-collapse: collapse; }
        .consultation-table th, .consultation-table td { padding: 14px; text-align: left; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        .consultation-table th { font-weight: 600; color: var(--secondary-color); font-size: 13px; text-transform: uppercase; }
        .patient-cell { display: flex; align-items: center; gap: 12px; }
        .patient-cell img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .patient-cell span { font-weight: 500; color: var(--heading-color); }
        .status { padding: 4px 10px; border-radius: 16px; font-size: 12px; font-weight: 500; }
        .status.pending { background-color: #fff8e1; color: #b78b00; }
        .status.approved { background-color: #e6f2ff; color: #007bff; }
        .status.completed { background-color: #eaf7ec; color: #28a745; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="doctor-profile">
            <img src="https://i.pravatar.cc/80?u=<?php echo $doctor_id; ?>" alt="Doctor Avatar">
            <h3>Dr. <?php echo htmlspecialchars($doctor_name); ?></h3>
            <p><?php echo htmlspecialchars($doctor_specialization); ?></p>
        </div>
        <a href="DoctorViewAppointment.php" class="new-appointment-btn">New Appointment</a>
        <ul class="nav-links">
            <li><a href="Doctor_Dashboard.php" class="active"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a></li>
            <li><a href="DoctorViewAppointment.php"><i class="fa-solid fa-calendar-check"></i><span>Appointments</span></a></li>
            <li><a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a></li>
            <li><a href="DoctorProfileUpdate.php"><i class="fa-solid fa-user-gear"></i><span>Profile Settings</span></a></li>
        </ul>
        <div class="logout-link">
             <a href="DoctorLogout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Dashboard</h1>
            <div class="header-actions">
                <div class="search-bar">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Search patient...">
                </div>
                <button class="icon-btn"><i class="fa-regular fa-bell"></i></button>
            </div>
        </div>

        <div class="overview-cards">
            <div class="card">
                <div class="icon-box patients"><i class="fa-solid fa-users"></i></div>
                <div class="card-content"><h3><?php echo $totalPatients; ?></h3><p>Total Patients</p></div>
            </div>
            <div class="card">
                <div class="icon-box appointments"><i class="fa-solid fa-calendar-days"></i></div>
                <div class="card-content"><h3><?php echo $totalAppointments; ?></h3><p>All Appointments</p></div>
            </div>
            <div class="card">
                <div class="icon-box pending"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="card-content"><h3><?php echo $pendingAppointments; ?></h3><p>Pending Requests</p></div>
            </div>
        </div>

        <div class="consultation-list">
            <h2>Upcoming Consultations</h2>
            <table class="consultation-table">
                <thead>
                    <tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($upcoming_appointments)): ?>
                        <?php foreach ($upcoming_appointments as $appt): ?>
                            <tr>
                                <td>
                                    <div class="patient-cell">
                                        <img src="https://i.pravatar.cc/40?u=<?php echo $appt['patient_id']; ?>" alt="Patient Avatar">
                                        <span><?php echo htmlspecialchars($appt['patient_name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo date("M d, Y", strtotime($appt['appointment_date'])); ?></td>
                                <td><?php echo date("h:i A", strtotime($appt['appointment_time'])); ?></td>
                                <td><span class="status <?php echo strtolower(htmlspecialchars($appt['status'])); ?>"><?php echo htmlspecialchars(ucfirst($appt['status'])); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align: center; padding: 40px;">No upcoming appointments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
