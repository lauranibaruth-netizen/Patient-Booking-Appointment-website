<?php
session_start();
include "db.php";

if(!isset($_SESSION['patient_id'])){
    header("Location: PatientLoginRegistration.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

$message="";

/* Fetch Doctors */
$doctors = $conn->query("SELECT id,name,department FROM doctors");

/* Book Appointment */
if(isset($_POST['book'])){
$doctor_id = $_POST['doctor'];
$date = $_POST['date'];
$time = $_POST['time'];

$conn->query("INSERT INTO appointments(patient_id,doctor_id,appointment_date,appointment_time)
VALUES('$patient_id','$doctor_id','$date','$time')");

$message="Appointment booked successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Book Appointment | Hospital System</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
}

.container{
width:420px;
background:rgba(33, 37, 49, 0);
padding:35px;
border-radius:15px;
box-shadow:0 20px 40px rgba(0,0,0,0.4);
text-align:center;
animation:fade 0.7s ease;
}

@keyframes fade{
from{opacity:0; transform:translateY(20px);}
to{opacity:1; transform:translateY(0);}
}

h2{
margin-bottom:20px;
color:#222;
}

.message{
color:green;
font-weight:bold;
margin-bottom:10px;
}

.input-group{
position:relative;
margin:15px 0;
}

.input-group i{
position:absolute;
top:50%;
left:12px;
transform:translateY(-50%);
color:#777;
}

.input-group input,
.input-group select{
width:100%;
padding:12px 12px 12px 40px;
border-radius:8px;
border:1px solid #ccc;
font-size:14px;
outline:none;
transition:0.3s;
}

.input-group input:focus,
.input-group select:focus{
border-color:#007bff;
box-shadow:0 0 6px #007bff55;
}

button{
width:100%;
padding:12px;
border:none;
background:linear-gradient(90deg,#007bff,#00c6ff);
color:white;
font-size:15px;
font-weight:bold;
border-radius:8px;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(0,0,0,0.2);
}

</style>

<script>

/* Show doctor department automatically */

function showDepartment(){
var select=document.getElementById("doctor");
var dept=select.options[select.selectedIndex].getAttribute("data-dept");

if(dept){
document.getElementById("department").value=dept;
}
}

</script>

</head>

<body>

<div class="container">

<h2>Book Appointment</h2>

<p class="message"><?php echo $message; ?></p>

<form method="POST">

<div class="input-group">
<i class="fa fa-user-md"></i>

<select name="doctor" id="doctor" onchange="showDepartment()" required>

<option value="">Select Doctor</option>

<?php
while($row=$doctors->fetch_assoc()){
echo "<option value='".$row['id']."' data-dept='".$row['department']."'>Dr. ".$row['name']."</option>";
}
?>

</select>

</div>

<div class="input-group">
<i class="fa fa-hospital"></i>
<input type="text" id="department" placeholder="Department" readonly>
</div>

<div class="input-group">
<i class="fa fa-calendar"></i>
<input type="date" name="date" required>
</div>

<div class="input-group">
<i class="fa fa-clock"></i>
<input type="time" name="time" required>
</div>

<button type="submit" name="book">Book Appointment</button>

</form>

</div>

</body>
</html>