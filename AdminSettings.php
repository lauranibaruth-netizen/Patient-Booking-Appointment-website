<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: AdminLoginRegister.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$message = "";

/* Fetch current admin data */
$result = $conn->query("SELECT * FROM admins WHERE id='$admin_id'");
$admin = $result->fetch_assoc() ?: ['fullname' => 'Admin', 'email' => ''];

/* Handle Update */
if(isset($_POST['update'])){
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    // Verify current password (add check if password field exists)
    $pwd_check = true;
    if(!empty($current_password) || !empty($new_password)) {
        if(password_verify($current_password, $admin['password'])) {
            if(!empty($new_password)) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $update_query = $conn->prepare("UPDATE admins SET fullname=?, email=?, password=? WHERE id=?");
                $update_query->bind_param("sssi", $fullname, $email, $hashed, $admin_id);
            } else {
                $update_query = $conn->prepare("UPDATE admins SET fullname=?, email=? WHERE id=?");
                $update_query->bind_param("ssi", $fullname, $email, $admin_id);
            }
            $update_query->execute();
            $message = "Profile updated successfully!";
            $_SESSION['admin'] = $fullname;
        } else {
            $message = "Current password is incorrect!";
            $pwd_check = false;
        }
    } else {
        $update_query = $conn->prepare("UPDATE admins SET fullname=?, email=? WHERE id=?");
        $update_query->bind_param("ssi", $fullname, $email, $admin_id);
        $update_query->execute();
        $message = "Profile updated successfully!";
        $_SESSION['admin'] = $fullname;
    }
    if($pwd_check) $update_query->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Settings | Hospital System</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

body{
display:flex;
background:#0f2027;
color:white;
}

/* SIDEBAR - matching Admin_Dashboard.php */
.sidebar{
width:240px;
height:100vh;
background:#111;
position:fixed;
padding:25px;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar a{
display:flex;
align-items:center;
gap:10px;
padding:12px;
margin:12px 0;
text-decoration:none;
color:white;
border-radius:8px;
transition:0.3s;
}

.sidebar a:hover{
background:#007bff;
transform:translateX(6px);
}

.sidebar a.active{
background:#007bff;
}

/* MAIN CONTENT */
.main{
margin-left:240px;
padding:30px;
width:100%;
}

.container{
background:rgba(255,255,255,0.05); 
padding:40px; 
border-radius:15px; 
backdrop-filter:blur(10px); 
box-shadow:0 10px 30px rgba(0,0,0,0.5); 
width:100%; 
max-width:500px;
}

h1{text-align:center; margin-bottom:20px;}
.message{color:lime; text-align:center; margin-bottom:15px; font-weight:bold;}
form{background:rgba(255,255,255,0.1); padding:20px; border-radius:10px;}
label{display:block; margin-bottom:5px; font-weight:500;}
input[type="text"], input[type="email"], input[type="password"]{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:none; outline:none; background:rgba(255,255,255,0.9);}
button{background:#10b981; color:white; padding:10px; width:100%; border:none; border-radius:5px; cursor:pointer; margin-top:10px; font-weight:500;}
button:hover{background:#059669;}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>Hospital Admin</h2>
<a href="Admin_Dashboard.php">
<i class="fa-solid fa-chart-line"></i><span>Dashboard</span>
</a>
<a href="AdminManageDoctor.php">
<i class="fa-solid fa-user-md"></i><span>Manage Doctors</span>
</a>
<a href="AdminManagePatient.php">
<i class="fa-solid fa-users"></i><span>Manage Patients</span>
</a>
<a href="AdminManageAppointment.php">
<i class="fa-solid fa-calendar-check"></i><span>Appointments</span>
</a>
<a href="AdminManageDepartment.php">
<i class="fa-solid fa-building"></i><span>Departments</span>
</a>
<a href="Message.php">
<i class="fa-solid fa-comments"></i><span>Messages</span>
</a>
<a href="AdminSettings.php" class="active">
<i class="fa-solid fa-cog"></i><span>Settings</span>
</a>
<a href="Admin_Logout.php">
<i class="fa-solid fa-sign-out-alt"></i><span>Logout</span>
</a>
</div>

<!-- MAIN -->
<div class="main">
<div class="topbar">
<h1>Settings</h1>
</div>

<div class="container">
<h1>Admin Settings</h1>
<p class="message"><?php echo $message; ?></p>

<form method="POST">
<label>Full Name</label>
<input type="text" name="fullname" value="<?php echo $admin['fullname']; ?>" required>

<label>Email</label>
<input type="email" name="email" value="<?php echo $admin['email']; ?>" required>

<label>Current Password (required if changing password)</label>
<input type="password" name="current_password" placeholder="Enter current password">

<label>New Password (leave blank to keep current)</label>
<input type="password" name="new_password" placeholder="Enter new password">

<button type="submit" name="update">Update Profile</button>
</form>
</div>
</div>

</body>
</html>
