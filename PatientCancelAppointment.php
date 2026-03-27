<?php
session_start();
include "db.php";

// Check if patient is logged in
if(!isset($_SESSION['patient_id'])){
    header("Location:PatientCancelAppointment.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$message = "";

// Handle Cancel Appointment
if(isset($_GET['cancel_id'])){
$cancel_id = intval($_GET['cancel_id']);
    $sql = "UPDATE appointments SET status='Cancelled' WHERE id=$cancel_id AND patient_id=$patient_id";
    if($conn->query($sql) === TRUE) {
        $message = "Appointment cancelled successfully!";
    } else {
        $message = "Error cancelling appointment: " . $conn->error;
    }
}

// Fetch patient's appointments that can be cancelled (e.g., 'Pending' or 'Confirmed')
$appointments_query = $conn->query("SELECT a.id, d.name AS doctor_name, a.appointment_date, a.appointment_time, a.status 
                                    FROM appointments a 
                                    JOIN doctors d ON a.doctor_id = d.id 
                                    WHERE a.patient_id='$patient_id' 
                                    AND (a.status='Pending' OR a.status='Confirmed')
                                    ORDER BY a.appointment_date, a.appointment_time");

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cancel Appointment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }
        body{
            display:flex;
            min-height: 100vh;
            background: url('https://static.vecteezy.com/system/resources/thumbnails/040/330/485/small_2x/group-of-african-american-doctor-and-nurse-in-hospital-ward-photo.jpg') no-repeat center center / cover;
            color:white;
        }

        /* Sidebar */
        .sidebar{
            width:240px;
            height:100vh;
            background:rgba(17, 17, 17, 0.9);
            position:fixed;
            padding:25px;
            transition:0.3s;
            z-index:1000;
        }
        .sidebar .logo{
            display:flex;
            align-items:center;
            gap:10px;
            font-size:20px;
            font-weight:bold;
            margin-bottom:40px;
            color:#00d4ff;
        }
        .sidebar .logo i{
            font-size:28px;
        }
        .nav-links{
            list-style:none;
        }
        .nav-links li{
            margin:15px 0;
        }
        .nav-links a{
            display:flex;
            align-items:center;
            gap:12px;
            text-decoration:none;
            color:white;
            padding:12px;
            border-radius:8px;
            transition:0.3s;
            font-size:15px;
        }
        .nav-links a:hover, .nav-links a.active{
            background:#007bff;
            transform:translateX(6px);
        }
        .nav-links i{
            font-size:18px;
            width:20px;
            text-align:center;
        }

        /* Main Content */
        .main{
            margin-left:240px;
            padding:30px;
            width:calc(100% - 240px);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container{
            width: 100%;
            max-width: 900px;
            background:rgba(0, 0, 0, 0.8);
            padding:35px;
            border-radius:15px;
            box-shadow:0 20px 40px rgba(0,0,0,0.6);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        h1{
            text-align: center;
            margin-bottom: 25px;
            color: #00d4ff;
            font-size: 2em;
            text-shadow: 0 0 10px #00d4ff;
        }
        .message{
            color: #28a745;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
            padding: 10px;
            border-radius: 5px;
            background: rgba(40, 167, 69, 0.2);
        }

        /* Appointments Table */
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .appointments-table th, .appointments-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #444;
        }
        .appointments-table thead {
            background-color: #007bff;
        }
        .appointments-table th {
            font-weight: bold;
            color: #fff;
        }
        .appointments-table tbody tr {
            background-color: rgba(255, 255, 255, 0.05);
            transition: background-color 0.3s, transform 0.2s;
        }
        .appointments-table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.15);
            transform: scale(1.02);
        }
        .appointments-table td {
            color: #ddd;
        }
        .btn-cancel {
            background: linear-gradient(90deg, #ff416c, #ff4b2b);
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-cancel:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(255, 75, 43, 0.4);
        }
        .no-appointments {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #aaa;
        }

        /* Responsive */
        @media(max-width:900px){
            .sidebar{
                transform:translateX(-100%);
            }
            .sidebar.active{
                transform:translateX(0);
            }
            .main {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fa-solid fa-user-injured"></i>
            <span>Patient Panel</span>
        </div>
        <ul class="nav-links">
            <li><a href="patient_dashboard.php"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a></li>
            <li><a href="PatientBookApointment.php"><i class="fa-solid fa-calendar-plus"></i><span>Book Appointment</span></a></li>
            <li><a href="PatientCancelAppointment.php" class="active"><i class="fa-solid fa-calendar-times"></i><span>Cancel Appointment</span></a></li>
            <li><a href="PatientViewAppointments.php"><i class="fa-solid fa-calendar-check"></i><span>My Appointments</span></a></li>
            <li><a href="PatientProfileUpdate.php"><i class="fa-solid fa-user"></i><span>Profile</span></a></li>
            <li><a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a></li>
            <li><a href="patient_logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="container">
            <h1>Cancel Appointment</h1>
            <?php if($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <div style="overflow-x:auto;">
                <table class="appointments-table">
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($appointments_query->num_rows > 0): ?>
                            <?php while($row = $appointments_query->fetch_assoc()): ?>
                                <tr>
                                    <td>Dr. <?php echo htmlspecialchars($row['doctor_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['appointment_date']); ?></td>
                                    <td><?php echo htmlspecialchars($row['appointment_time']); ?></td>
                                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                                    <td>
                                        <a href="PatientCancelAppointment.php?cancel_id=<?php echo $row['id']; ?>" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this appointment?');">Cancel</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="no-appointments">You have no upcoming appointments to cancel.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
