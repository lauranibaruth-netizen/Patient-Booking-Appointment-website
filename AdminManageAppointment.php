<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: AdminLoginRegister.php");
    exit;
}

$admin = $_SESSION['admin'];
$message="";

/* Handle Approve/Reject */
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action=='approve'){
        $conn->query("UPDATE appointments SET status='Approved' WHERE id=$id");
        $message="Appointment approved!";
    } elseif($action=='reject'){
        $conn->query("UPDATE appointments SET status='Rejected' WHERE id=$id");
        $message="Appointment rejected!";
    }
}

/* Fetch all appointments */
$sql = "SELECT a.id,a.appointment_date,a.appointment_time,a.status,
        p.fullname AS patient_name, d.name AS doctor_name
        FROM appointments a
        JOIN patients p ON a.patient_id=p.id
        JOIN doctors d ON a.doctor_id=d.id
        ORDER BY a.appointment_date DESC,a.appointment_time DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Appointments | Hospital System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI;
}

body{
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
color:white;
padding:20px;
}

.container{
max-width:1200px;
margin:auto;
background:rgba(255,255,255,0.05);
padding:30px;
border-radius:15px;
backdrop-filter:blur(10px);
box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

h1{
text-align:center;
margin-bottom:20px;
}

.message{
color:lime;
text-align:center;
margin-bottom:15px;
font-weight:bold;
}

/* table */
table{
width:100%;
border-collapse:collapse;
background:rgba(255,255,255,0.1);
border-radius:10px;
overflow:hidden;
}

th,td{
padding:15px;
text-align:left;
border-bottom:1px solid rgba(255,255,255,0.2);
}

th{
background:rgba(0,0,0,0.3);
font-weight:600;
}

tr:hover{
background:rgba(255,255,255,0.1);
}

.status{
padding:5px 10px;
border-radius:5px;
font-weight:bold;
color:white;
text-align:center;
}

.status.Pending{background:#f59e0b;}
.status.Approved{background:#10b981;}
.status.Rejected{background:#ef4444;}

/* buttons */
a.btn{
padding:5px 10px;
border-radius:5px;
text-decoration:none;
color:white;
margin-right:5px;
transition:0.3s;
}

a.approve{background:#10b981;}
a.reject{background:#ef4444;}

a.btn:hover{
transform:translateY(-2px);
box-shadow:0 5px 15px rgba(0,0,0,0.3);
}

/* search */
#searchInput{
padding:10px;
margin-bottom:15px;
width:100%;
border-radius:8px;
border:none;
font-size:14px;
outline:none;
}

</style>

<script>
function searchTable(){
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.getElementsByTagName("tr");

    for(let i=1;i<rows.length;i++){
        let cells = rows[i].getElementsByTagName("td");
        let found=false;
        for(let j=0;j<cells.length;j++){
            if(cells[j].innerText.toLowerCase().includes(input)){
                found=true;
                break;
            }
        }
        rows[i].style.display = found ? "" : "none";
    }
}
</script>

</head>
<body>

<div class="container">

<h1>Manage Appointments</h1>

<p class="message"><?php echo $message; ?></p>

<input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search appointments...">

<table>
<tr>
<th>ID</th>
<th>Patient</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['doctor_name']; ?></td>
<td><?php echo $row['appointment_date']; ?></td>
<td><?php echo $row['appointment_time']; ?></td>
<td><span class="status <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
<td>
<?php if($row['status']=='Pending'){ ?>
<a class="btn approve" href="?action=approve&id=<?php echo $row['id']; ?>">Approve</a>
<a class="btn reject" href="?action=reject&id=<?php echo $row['id']; ?>">Reject</a>
<?php } else { echo "-"; } ?>
</td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>