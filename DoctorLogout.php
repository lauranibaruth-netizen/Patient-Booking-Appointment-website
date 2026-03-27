<?php
session_start();

/* destroy doctor session */

unset($_SESSION['doctor']);
unset($_SESSION['user_id']);
unset($_SESSION['name']);
unset($_SESSION['role']);

$_SESSION = array();
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>

<title>Doctor Logout | Hospital System</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
}

/* Container */

.container{
text-align:center;
background:rgba(0,0,0,0.4);
padding:40px;
border-radius:12px;
width:420px;
box-shadow:0 15px 40px rgba(0,0,0,0.5);
animation:fadeIn 1s ease;
}

/* Icon */

.icon{
font-size:60px;
margin-bottom:15px;
color:#00d4ff;
}

/* Spinner */

.spinner{
margin:20px auto;
width:40px;
height:40px;
border:4px solid rgba(255,255,255,0.3);
border-top:4px solid #00d4ff;
border-radius:50%;
animation:spin 1s linear infinite;
}

/* Button */

button{
margin-top:20px;
padding:10px 20px;
border:none;
background:#007bff;
color:white;
border-radius:6px;
cursor:pointer;
font-size:16px;
transition:0.3s;
}

button:hover{
background:#0056b3;
transform:scale(1.05);
}

/* Animations */

@keyframes spin{
0%{transform:rotate(0deg);}
100%{transform:rotate(360deg);}
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(-20px);}
to{opacity:1;transform:translateY(0);}
}

</style>

</head>

<body>

<div class="container">

<div class="icon">👨‍⚕️</div>

<h2>You have logged out</h2>

<p>Thank you for using the Hospital System</p>

<div class="spinner"></div>

<p>Redirecting to login...</p>

<button onclick="goLogin()">Go to Login Now</button>

</div>

<script>

/* automatic redirect */

setTimeout(function(){
window.location.href="DoctorLoginRegister.php";
},4000);

function goLogin(){
window.location.href="DoctorLoginRegister.php";
}

</script>

</body>
</html>