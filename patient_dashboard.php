<?php
session_start();
include "db.php";

// Check if patient is logged in
if(!isset($_SESSION['patient_id'])){
    header("Location: PatientLoginRegistration.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient info
$patient_query = $conn->query("SELECT fullname FROM patients WHERE id='$patient_id'");
if($patient_query->num_rows > 0){
    $patient = $patient_query->fetch_assoc();
    $patient_name = $patient['fullname'];
} else {
    $patient_name = "Patient";
}

/* ====== Stats ====== */

// Make sure column names match your DB
// Adjust `patient_id` in the queries below to match your actual appointments table column
$appointments_column = "patient_id"; // <-- change this if your table uses a different column
$messages_column = "patient_id";     // <-- change this if your messages table uses a different column

// Total appointments
$totalAppointments_query = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE $appointments_column='$patient_id'");
$totalAppointments = ($totalAppointments_query) ? $totalAppointments_query->fetch_assoc()['total'] : 0;

// Pending appointments
$pendingAppointments_query = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE $appointments_column='$patient_id' AND status='Pending'");
$pendingAppointments = ($pendingAppointments_query) ? $pendingAppointments_query->fetch_assoc()['total'] : 0;

// Completed appointments
$completedAppointments_query = $conn->query("SELECT COUNT(*) as total FROM appointments WHERE $appointments_column='$patient_id' AND status='Completed'");
$completedAppointments = ($completedAppointments_query) ? $completedAppointments_query->fetch_assoc()['total'] : 0;

// Messages from doctors
$totalMessages_query = $conn->query("SELECT COUNT(*) as total FROM messages WHERE receiver_id='$patient_id' AND sender_id IN (SELECT id FROM doctors)");
$totalMessages = ($totalMessages_query) ? $totalMessages_query->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Patient Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI;}
body{display:flex;background:#0f2027;color:white;}

/* Sidebar */
.sidebar{
width:240px;
height:100vh;
background:#111;
position:fixed;
padding:25px;
transition:0.3s;
z-index:1000;
}
.sidebar .logo{display:flex;align-items:center;gap:10px;font-size:20px;font-weight:bold;margin-bottom:40px;color:#00d4ff;}
.sidebar .logo i{font-size:28px;}
.nav-links{list-style:none;}
.nav-links li{margin:15px 0;}
.nav-links a{display:flex;align-items:center;gap:12px;text-decoration:none;color:white;padding:12px;border-radius:8px;transition:0.3s;font-size:15px;}
.nav-links a:hover{background:#007bff;transform:translateX(6px);}
.nav-links a.active{background:#007bff;}
.nav-links i{font-size:18px;width:20px;text-align:center;}
.menu-toggle{display:none;position:fixed;top:15px;left:15px;background:#007bff;color:white;border:none;padding:10px 12px;border-radius:5px;cursor:pointer;z-index:1100;}
@media(max-width:900px){.sidebar{transform:translateX(-100%);}.sidebar.active{transform:translateX(0);}.menu-toggle{display:block;}}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

/* Main */
.main{margin-left:240px;padding:30px;width:100%;}

/* Stats Cards */
.stats-container{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:25px;margin-bottom:40px;}
.stat-card{display:flex;align-items:center;gap:20px;padding:25px;border-radius:15px;background:linear-gradient(135deg,#203a43,#2c5364);box-shadow:0 10px 25px rgba(0,0,0,0.4);position:relative;overflow:hidden;transition:0.4s;}
.stat-card:hover{transform:translateY(-10px);box-shadow:0 20px 40px rgba(0,0,0,0.5);}
.icon-box{width:60px;height:60px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:linear-gradient(135deg,#00c6ff,#0072ff);font-size:25px;color:white;box-shadow:0 5px 15px rgba(0,0,0,0.4);}
.stat-info h3{font-size:34px;font-weight:bold;color:#00e1ff;}
.stat-info p{font-size:15px;color:#ccc;}
.stat-card::before{content:"";position:absolute;width:120%;height:120%;background:linear-gradient(120deg,transparent,#00d4ff,transparent);top:-10%;left:-10%;opacity:0;transition:0.5s;}
.stat-card:hover::before{opacity:0.2;}

/* Charts */
.charts{display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:25px;margin-top:30px;}
.chart-card{background:linear-gradient(135deg,#203a43,#2c5364);padding:25px;border-radius:15px;box-shadow:0 15px 30px rgba(0,0,0,0.4);transition:0.4s;position:relative;overflow:hidden;}
.chart-card:hover{transform:translateY(-8px);box-shadow:0 20px 40px rgba(0,0,0,0.5);}
.chart-card h3{margin-bottom:15px;font-size:18px;color:#00e1ff;}

/* Responsive */
@media(max-width:768px){.stat-card{flex-direction:column;text-align:center;}.charts{grid-template-columns:1fr;}}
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
<li><a href="patient_dashboard.php" class="active"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a></li>
<li><a href="PatientBookAppointment.php"><i class="fa-solid fa-calendar-plus"></i><span>Book Appointment</span></a></li>
<li><a href="PatientViewAppointments.php"><i class="fa-solid fa-calendar-check"></i><span>My Appointments</span></a></li>
<li><a href="PatientProfileUpdate.php"><i class="fa-solid fa-user"></i><span>Profile</span></a></li>
<li><a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a></li>
<li><a href="patient_logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
</ul>
</div>

<!-- Toggle Button -->
<button class="menu-toggle" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>

<div class="main">
<h1>Welcome <?php echo $patient_name; ?></h1>

<!-- Stats Cards -->
<div class="stats-container">
<div class="stat-card">
<div class="icon-box"><i class="fa-solid fa-calendar-check"></i></div>
<div class="stat-info"><h3 class="counter" data-target="<?php echo $totalAppointments; ?>">0</h3><p>Total Appointments</p></div>
</div>

<div class="stat-card">
<div class="icon-box"><i class="fa-solid fa-clock"></i></div>
<div class="stat-info"><h3 class="counter" data-target="<?php echo $pendingAppointments; ?>">0</h3><p>Pending Appointments</p></div>
</div>

<div class="stat-card">
<div class="icon-box"><i class="fa-solid fa-check"></i></div>
<div class="stat-info"><h3 class="counter" data-target="<?php echo $completedAppointments; ?>">0</h3><p>Completed Appointments</p></div>
</div>

<div class="stat-card">
<div class="icon-box"><i class="fa-solid fa-comments"></i></div>
<div class="stat-info"><h3 class="counter" data-target="<?php echo $totalMessages; ?>">0</h3><p>Messages</p></div>
</div>
</div>

<!-- Charts -->
<div class="charts">
<div class="chart-card"><h3>Appointments Overview</h3><canvas id="chart1"></canvas></div>
<div class="chart-card"><h3>Status Distribution</h3><canvas id="chart2"></canvas></div>
<div class="chart-card"><h3>Messages Trend</h3><canvas id="chart3"></canvas></div>
</div>

</div>

<script>
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('active');}

/* Animated Counters */
const counters=document.querySelectorAll('.counter');
counters.forEach(counter=>{
counter.innerText="0";
const updateCounter=()=>{
let target=+counter.getAttribute("data-target");
let current=+counter.innerText;
let inc=target/50;
if(current<target){counter.innerText=Math.ceil(current+inc);setTimeout(updateCounter,30);}
else{counter.innerText=target;}
};
updateCounter();
});

/* Gradient for charts */
const ctx1=document.getElementById('chart1').getContext('2d');
const gradient1=ctx1.createLinearGradient(0,0,0,400);
gradient1.addColorStop(0,"#00c6ff"); gradient1.addColorStop(1,"#0072ff");

const ctx3=document.getElementById('chart3').getContext('2d');
const gradient3=ctx3.createLinearGradient(0,0,0,400);
gradient3.addColorStop(0,"#00ff87"); gradient3.addColorStop(1,"#60efff");

/* Chart1: Line */
new Chart(ctx1,{
type:'line',
data:{labels:["Total","Pending","Completed"],datasets:[{label:"Appointments",data:[<?php echo $totalAppointments;?>,<?php echo $pendingAppointments;?>,<?php echo $completedAppointments;?>],borderColor:"#00d4ff",backgroundColor:gradient1,fill:true,tension:0.4,pointRadius:6,pointBackgroundColor:"#fff"}]},
options:{responsive:true,plugins:{legend:{display:true},tooltip:{backgroundColor:"#000"}},scales:{y:{beginAtZero:true}}}
});

/* Chart2: Doughnut */
new Chart(document.getElementById('chart2'),{
type:'doughnut',
data:{labels:["Pending","Completed"],datasets:[{data:[<?php echo $pendingAppointments;?>,<?php echo $completedAppointments;?>],backgroundColor:["#ffce56","#4bc0c0"],borderWidth:2}]},
options:{responsive:true,plugins:{legend:{position:"bottom",labels:{color:"#fff"}}}}
});

/* Chart3: Bar */
new Chart(ctx3,{type:'bar',data:{labels:["Messages"],datasets:[{label:"Doctor Messages",data:[<?php echo $totalMessages;?>],backgroundColor:gradient3,borderRadius:6}]} ,options:{responsive:true,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
</script>

</body>
</html>