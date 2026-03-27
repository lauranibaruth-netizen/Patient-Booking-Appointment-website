
<?php
session_start();
include "db.php";

if(!isset($_SESSION['doctor_id'])){
    header("Location: DoctorViewAppointment.php");
    exit;}

$doctor_id = $_SESSION['doctor_id'];
$message = "";

// Handle actions: approve, reject, cancel
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if($action == 'approve'){
        $conn->query("UPDATE appointments SET status='Approved' WHERE id=$id AND doctor_id=$doctor_id");
        $message = "Appointment approved!";
    } elseif($action == 'reject'){
        $conn->query("UPDATE appointments SET status='Rejected' WHERE id=$id AND doctor_id=$doctor_id");
        $message = "Appointment rejected!";
    } elseif($action == 'cancel'){
        $conn->query("UPDATE appointments SET status='Cancelled by Doctor' WHERE id=$id AND doctor_id=$doctor_id");
        $message = "Appointment cancelled!";
    }
}

// Fetch doctor's info for sidebar
$doctor_query = $conn->query("SELECT name, specialization FROM doctors WHERE id='$doctor_id'");
$doctor = $doctor_query->fetch_assoc();
$doctor_name = $doctor['name'];
$doctor_specialization = $doctor['specialization'];

// Fetch all appointments for this doctor with patient info
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status,
        p.id as patient_id, p.fullname AS patient_name, p.email, p.phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.doctor_id = $doctor_id
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments | Doctor Dashboard</title>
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
            --cancel-color: #dc3545;
            --cancel-light: #f8d7da;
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
        .sidebar .nav-links a { 
            display: flex; align-items: center; gap: 12px; padding: 12px; color: var(--secondary-color); text-decoration: none; border-radius: 6px; margin-bottom: 8px; font-weight: 500; transition: all 0.2s ease; 
        }
        .sidebar .nav-links a:hover, .sidebar .nav-links a.active { background-color: var(--primary-color-light); color: var(--primary-color); }
        .sidebar .nav-links a i { font-size: 18px; width: 20px; text-align: center; }
        .sidebar .logout-link a { margin-top: 16px; }

        .main-content { margin-left: 260px; flex-grow: 1; padding: 30px; }
        .main-content .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .main-content .header h1 { color: var(--heading-color); font-size: 26px; font-weight: 700; }
        .message { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; }
        .message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        
        .search-bar { position: relative; }
        .search-bar input { width: 250px; padding: 10px 10px 10px 40px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 14px; }
        .search-bar i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--secondary-color); }

        .appointments-table { width: 100%; border-collapse: collapse; background: var(--white); border-radius: 12px; overflow: hidden; box-shadow: var(--shadow); }
        .appointments-table th, .appointments-table td { padding: 14px; text-align: left; border-bottom: 1px solid var(--border-color); vertical-align: middle; }
        .appointments-table th { background-color: var(--primary-color-light); font-weight: 600; color: var(--primary-color); font-size: 13px; text-transform: uppercase; }
        .appointments-table tr:hover { background-color: var(--primary-color-light); }
        .patient-cell { display: flex; align-items: center; gap: 12px; }
        .patient-cell img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
        .status { padding: 4px 10px; border-radius: 16px; font-size: 12px; font-weight: 500; }
        .status.pending { background-color: #fff8e1; color: #b78b00; }
        .status.approved { background-color: #e6f2ff; color: #007bff; }
        .status.rejected, .status.cancelled { background-color: #f8d7da; color: #dc3545; }
        .action-buttons { display: flex; gap: 8px; }
        .btn { padding: 6px 12px; border: none; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 500; cursor: pointer; transition: all 0.2s; }
        .btn.approve { background-color: #28a745; color: white; }
        .btn.reject, .btn.cancel { background-color: var(--cancel-color); color: white; }
        .btn:hover { transform: translateY(-1px); opacity: 0.9; }
        @media (max-width: 768px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="doctor-profile">
            <img src="https://i.pravatar.cc/80?u=<?php echo $doctor_id; ?>" alt="Doctor Avatar">
            <h3>Dr. <?php echo htmlspecialchars($doctor_name); ?></h3>
            <p><?php echo htmlspecialchars($doctor_specialization); ?></p>
        </div>
        <a href="Doctor_Dashboard.php" class="new-appointment-btn"><i class="fa-solid fa-chart-pie"></i> Dashboard</a>
        <ul class="nav-links">
            <li><a href="Doctor_Dashboard.php"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a></li>
            <li><a href="DoctorViewAppointment.php" class="active"><i class="fa-solid fa-calendar-check"></i><span>Appointments</span></a></li>
            <li><a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a></li>
            <li><a href="DoctorProfileUpdate.php"><i class="fa-solid fa-user-gear"></i><span>Profile Settings</span></a></li>
        </ul>
        <div class="logout-link">
            <a href="DoctorLogout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>My Appointments</h1>
            <div class="search-bar">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="searchInput" placeholder="Search patients, dates..." onkeyup="searchTable()">
            </div>
        </div>
        <?php if($message): ?>
            <div class="message success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <table class="appointments-table">
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <div class="patient-cell">
                                    <img src="https://i.pravatar.cc/40?u=<?php echo $row['patient_id']; ?>" alt="Patient">
                                    <div>
                                        <span><?php echo htmlspecialchars($row['patient_name']); ?></span>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['appointment_date'])); ?></td>
                            <td><?php echo date('h:i A', strtotime($row['appointment_time'])); ?></td>
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td><span class="status <?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars(ucfirst($row['status'])); ?></span></td>
                            <td>
                                <?php if($row['status'] == 'Pending'): ?>
                                    <div class="action-buttons">
                                        <a href="?action=approve&id=<?php echo $row['id']; ?>" class="btn approve" onclick="return confirm('Approve?')">Approve</a>
                                        <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn reject" onclick="return confirm('Reject?')">Reject</a>
                                        <a href="?action=cancel&id=<?php echo $row['id']; ?>" class="btn cancel" onclick="return confirm('Cancel this appointment?')">Cancel</a>
                                    </div>
                                <?php else: ?>
                                    <span>-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align: center; padding: 40px;">No appointments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
    function searchTable() {
        let input = document.getElementById('searchInput').value.toLowerCase();
        let table = document.querySelector('.appointments-table tbody');
        let rows = table.getElementsByTagName('tr');
        for(let i = 0; i < rows.length; i++) {
            let found = false;
            let cells = rows[i].getElementsByTagName('td');
            for(let j = 0; j < cells.length; j++) {
                if(cells[j].textContent.toLowerCase().indexOf(input) > -1) {
                    found = true;
                    break;
                }
            }
            rows[i].style.display = found ? '' : 'none';
        }
    }
    </script>
</body>
</html>

