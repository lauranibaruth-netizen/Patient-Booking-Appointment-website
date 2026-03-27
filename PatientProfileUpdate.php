t the remember me t<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id'])){
    header("Location: PatientProfileUpdate.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];
$message = "";

// Fetch current patient info
$escaped_patient_id = $conn->real_escape_string($patient_id);
$result = $conn->query("SELECT * FROM patients WHERE id='$escaped_patient_id'");
$patient = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_profile'])){
    $fullname = $conn->real_escape_string($_POST['fullname'] ?? '');
    $email = $conn->real_escape_string($_POST['email'] ?? '');
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $password = $_POST['password']; 

    if(!empty($password)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("UPDATE patients SET fullname='$fullname', email='$email', phone='$phone', password='$hashedPassword' WHERE id='$escaped_patient_id'");
    } else {
        $conn->query("UPDATE patients SET fullname='$fullname', email='$email', phone='$phone' WHERE id='$escaped_patient_id'");
    }

    $message = "Profile updated successfully!";
    // Refresh data
    $result = $conn->query("SELECT * FROM patients WHERE id='$escaped_patient_id'");
    $patient = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Patient Profile | Hospital System</title>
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
    max-width: 450px;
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
.input-group{position:relative; margin:15px 0;}
.input-group i{position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#ddd;}
.input-group input{width:100%; padding:12px 12px 12px 40px; border-radius:8px; border:1px solid #444; font-size:14px; transition:0.3s; outline:none; background:rgba(255,255,255,0.1); color:white;}
.input-group input:focus{border-color:#007bff; box-shadow:0 0 6px #007bff55;}
.input-group input::placeholder {color: #aaa;}
button{width:100%; padding:12px; border:none; background:linear-gradient(90deg,#007bff,#00c6ff); color:white; font-size:15px; font-weight:bold; border-radius:8px; cursor:pointer; transition:0.3s;}
button:hover{transform:translateY(-2px); box-shadow:0 8px 20px rgba(0,0,0,0.2);}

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
            <li><a href="PatientCancelAppointment.php"><i class="fa-solid fa-calendar-times"></i><span>Cancel Appointment</span></a></li>
            <li><a href="PatientViewAppointments.php"><i class="fa-solid fa-calendar-check"></i><span>My Appointments</span></a></li>
            <li><a href="PatientProfileUpdate.php" class="active"><i class="fa-solid fa-user"></i><span>Profile</span></a></li>
            <li><a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a></li>
            <li><a href="patient_logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="container">
            <h1>Update Profile</h1>
            <?php if($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="input-group"><i class="fa fa-user"></i>
                <input type="text" name="fullname" placeholder="Full Name" value="<?php echo htmlspecialchars($patient['fullname']); ?>" required></div>

                <div class="input-group"><i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($patient['email']); ?>" required></div>

                <div class="input-group"><i class="fa fa-phone"></i>
                <input type="text" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($patient['phone']); ?>" required></div>

                <div class="input-group"><i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="New Password (leave blank to keep current)"></div>

                <button type="submit" name="update_profile">Update Profile</button>
            </form>
        </div>
    </div>
</body>
</html>
