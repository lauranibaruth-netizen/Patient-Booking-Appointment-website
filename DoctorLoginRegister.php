<?php
session_start();
include "db.php";

$message = "";

// Check for remember me cookie
if (isset($_COOKIE['remember_doctor'])) {
    list($doctor_id, $token) = explode(':', $_COOKIE['remember_doctor'], 2);

    $sql = "SELECT * FROM doctors WHERE id = '$doctor_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if (hash_equals($row['remember_token'], hash('sha256', $token))) {
            $_SESSION['doctor_id'] = $row['id'];
            $_SESSION['doctor_email'] = $row['email'];
            header("Location: Doctor_Dashboard.php");
            exit();
        }
    }
}

/* Doctor Login */
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM doctors WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($password, $row['password'])){
            $_SESSION['doctor_id'] = $row['id'];
            $_SESSION['doctor_email'] = $row['email'];

            if (isset($_POST['remember'])) {
                $token = bin2hex(random_bytes(16));
                $hashed_token = hash('sha256', $token);
                $doctor_id = $row['id'];

                $update_sql = "UPDATE doctors SET remember_token = '$hashed_token' WHERE id = '$doctor_id'";
                $conn->query($update_sql);

                setcookie('remember_doctor', $doctor_id . ':' . $token, time() + (86400 * 30), "/"); // 30 days
            }

            header("Location: Doctor_Dashboard.php");
            exit();
        } else {
            $message = "Invalid Password!";
        }
    } else {
        $message = "Doctor not found!";
    }
}

/* Doctor Registration */
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $department = $_POST['department'];

    // Check if email already exists
    $check = $conn->query("SELECT * FROM doctors WHERE email='$email'");
    if($check->num_rows > 0){
        $message = "Email already registered!";
    } else {
        $conn->query("INSERT INTO doctors(name,email,password,specialization,phone,department) 
                     VALUES('$name','$email','$password','$specialization','$phone','$department')");
        $message = "Doctor registered successfully! You can login now.";
    }
}

/* Forgot Password */
if(isset($_POST['forgot'])){
    $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE doctors SET password='$new_password'");
    $message = "Password updated successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Doctor Login | Hospital System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{margin:0; padding:0; box-sizing:border-box; font-family:Segoe UI;}
body{height:100vh; display:flex; justify-content:center; align-items:center; background: url('https://2blackexcellence.files.wordpress.com/2021/06/88176.jpg') no-repeat center center fixed; background-size: cover; position:relative;}
body::before{content:''; position:absolute; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1;}
.container{display:flex; width:90%; max-width:1200px; border-radius:15px; box-shadow:0 20px 40px rgba(0,0,0,0.4); overflow:hidden; position:relative; z-index:2; animation:fade 0.7s ease;}
@keyframes fade{from{opacity:0; transform:translateY(20px);} to{opacity:1; transform:translateY(0);}}
.form-section{width:50%; padding:40px; display:flex; flex-direction:column; justify-content:center; background:rgba(255,255,255,0);}
.form-section h2{text-align:center; margin-bottom:20px; color:#fff;}
.message{color: red; text-align:center; margin-bottom:10px;}
.input-group{position:relative; margin:15px 0;}
.input-group i{position:absolute; top:50%; left:12px; transform:translateY(-50%); color:#777;}
.input-group input, .input-group select{width:100%; padding:12px 12px 12px 40px; border-radius:8px; border:1px solid #cccccc; font-size:14px; transition:0.3s; outline:none; background:rgba(255,255,255,0.0); color:white;}
.input-group input:focus, .input-group select:focus{border-color:#007bff; box-shadow:0 0 6px #007bff55; background:rgba(255,255,255,0.0);}
.remember-me{display:flex; align-items:center; margin:10px 0; color:#fff;}
.remember-me input[type="checkbox"]{margin-right:10px; cursor:pointer;}
.remember-me label{cursor:pointer;}
button{width:100%; padding:12px; border:none; background:linear-gradient(90deg,#007bff,#00c6ff); color:white; font-size:15px; font-weight:bold; border-radius:8px; cursor:pointer; transition:0.3s;}
button:hover{transform:translateY(-2px); box-shadow:0 8px 20px rgba(0,0,0,0.2);}
.switch{color:#007bff; cursor:pointer; text-align:center; margin-top:10px;}
.forgot{color:#007bff; cursor:pointer; text-align:center; margin-top:10px;}
.modal{display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index:3;}
.modal-content{background:rgba(255, 255, 255, 0); padding:20px; border-radius:10px; width:300px;}
.close{float:right; cursor:pointer; font-size:20px;}
@media(max-width:768px){.container{flex-direction:column; height:auto;}.form-section{width:100%;}}
</style>

<script>
function showRegister(){
    document.getElementById("login-section").style.display="none";
    document.getElementById("register-section").style.display="flex";
}
function showLogin(){
    document.getElementById("register-section").style.display="none";
    document.getElementById("login-section").style.display="flex";
}
function openForgotModal(){
    document.getElementById("forgot-modal").style.display="flex";
}
function closeForgotModal(){
    document.getElementById("forgot-modal").style.display="none";
}
</script>
</head>

<body>
<div class="container">
    <div class="form-section" id="login-section">
        <h2>Doctor Login</h2>
        <p class="message"><?php echo $message; ?></p>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Remember Me</label>
            </div>
            <button type="submit" name="login">Login</button>
            <div class="forgot" onclick="openForgotModal()">Forgot Password?</div>
            <p class="switch" onclick="showRegister()">Create Doctor Account</p>
        </form>
    </div>
    <div class="form-section" id="register-section" style="display:none;">
        <h2>Doctor Register</h2>
        <p class="message"><?php echo $message; ?></p>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Full Name" required>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="input-group">
                <i class="fas fa-stethoscope"></i>
                <input type="text" name="specialization" placeholder="Specialization" required>
            </div>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="phone" placeholder="Phone" required>
            </div>
            <div class="input-group">
                <i class="fas fa-building"></i>
                <input type="text" name="department" placeholder="Department" required>
            </div>
            <button type="submit" name="register">Register</button>
            <p class="switch" onclick="showLogin()">Already have account?</p>
        </form>
    </div>
</div>

<div class="modal" id="forgot-modal">
    <div class="modal-content">
        <span class="close" onclick="closeForgotModal()">&times;</span>
        <h3>Forgot Password</h3>
        <form method="POST">
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="new_password" placeholder="Enter New Password" required>
            </div>
            <button type="submit" name="forgot">Update Password</button>
        </form>
    </div>
</div>

</body>
</html>
</body>
</html>