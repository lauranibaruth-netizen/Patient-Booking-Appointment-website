<?php
session_start();
include "db.php";

if(!isset($_SESSION['doctor_id'])){
    header("Location: DoctorProfileUpdate.php");
    exit;
}

$doctor_id = $_SESSION['doctor_id'];
$message = "";

// Fetch current doctor info
$result = $conn->query("SELECT * FROM doctors WHERE id=$doctor_id");
$doctor = $result->fetch_assoc();

// Handle form submission
if(isset($_POST['update_profile'])){
$name = $conn->real_escape_string($_POST['name'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];
    $password = $_POST['password'];

    // Update password only if provided
    if(!empty($password)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $conn->query("UPDATE doctors SET name='$name', email='$email', specialization='$specialization', phone='$phone', department='$department', password='$hashedPassword' WHERE id=$doctor_id");
    } else {
        $conn->query("UPDATE doctors SET name='$name', email='$email', specialization='$specialization', phone='$phone', department='$department' WHERE id=$doctor_id");
    }

    $message = "Profile updated successfully!";
    // Refresh data
    $result = $conn->query("SELECT * FROM doctors WHERE id=$doctor_id");
    $doctor = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Profile | Hospital System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{margin:0; padding:0; box-sizing:border-box; font-family:Segoe UI;}
body{height:100vh; display:flex; justify-content:center; align-items:center; background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);}
.container{width:450px; background:rgba(255,255,255,0.95); padding:40px; border-radius:15px; box-shadow:0 20px 40px rgba(0,0,0,0.4); text-align:center; animation:fade 0.7s ease;}
@keyframes fade{from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);}}
h2{margin-bottom:20px; color:#222;}
.message{color:limegreen; margin-bottom:15px; font-weight:bold;}
.input-group{position:relative; margin:15px 0;}
.input-group i{position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#777;}
.input-group input, .input-group select{width:100%; padding:12px 12px 12px 40px; border-radius:8px; border:1px solid #ccc; font-size:14px; transition:0.3s; outline:none;}
.input-group input:focus, .input-group select:focus{border-color:#007bff; box-shadow:0 0 6px #007bff55;}
button{width:100%; padding:12px; border:none; background:linear-gradient(90deg,#007bff,#00c6ff); color:white; font-size:15px; font-weight:bold; border-radius:8px; cursor:pointer; transition:0.3s;}
button:hover{transform:translateY(-2px); box-shadow:0 8px 20px rgba(0,0,0,0.2);}
</style>
</head>
<body>

<div class="container">
<h2>Update Profile</h2>
<p class="message"><?php echo $message; ?></p>

<form method="POST">
<div class="input-group"><i class="fa fa-user"></i>
<input type="text" name="name" placeholder="Full Name" value="<?php echo $doctor['name']; ?>" required></div>

<div class="input-group"><i class="fa fa-envelope"></i>
<input type="email" name="email" placeholder="Email" value="<?php echo $doctor['email']; ?>" required></div>

<div class="input-group"><i class="fa fa-stethoscope"></i>
<input type="text" name="specialization" placeholder="Specialization" value="<?php echo $doctor['specialization']; ?>" required></div>

<div class="input-group"><i class="fa fa-phone"></i>
<input type="text" name="phone" placeholder="Phone" value="<?php echo $doctor['phone']; ?>" required></div>

<div class="input-group"><i class="fa fa-hospital"></i>
<select name="department" required>
<option value="">Select Department</option>
<option <?php if($doctor['department']=="Cardiology") echo "selected";?>>Cardiology</option>
<option <?php if($doctor['department']=="Neurology") echo "selected";?>>Neurology</option>
<option <?php if($doctor['department']=="Pediatrics") echo "selected";?>>Pediatrics</option>
<option <?php if($doctor['department']=="Orthopedics") echo "selected";?>>Orthopedics</option>
<option <?php if($doctor['department']=="Dermatology") echo "selected";?>>Dermatology</option>
</select></div>

<div class="input-group"><i class="fa fa-lock"></i>
<input type="password" name="password" placeholder="New Password (leave blank to keep current)"></div>

<button type="submit" name="update_profile">Update Profile</button>
</form>
</div>

</body>
</html>