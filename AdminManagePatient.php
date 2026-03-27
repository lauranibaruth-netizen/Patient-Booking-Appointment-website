<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin_id'])){
    header("Location: AdminLoginRegister.php");
    exit;
}
$admin = $_SESSION['admin'] ?? 'Admin';
$message="";

/* Handle Delete */
if(isset($_GET['delete_id'])){
    $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
    $stmt->bind_param("i", $_GET['delete_id']);
    $stmt->execute();
    $stmt->close();
    $message="Patient deleted successfully!";
}

/* Handle Edit */
if(isset($_POST['edit_patient'])){
    $id = $_POST['patient_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

$stmt = $conn->prepare("UPDATE patients SET fullname=?, email=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $fullname, $email, $phone, $id);
    $stmt->execute();
    $stmt->close();
    $message="Patient updated successfully!";
}

/* Fetch all patients */
$result = $conn->query("SELECT * FROM patients ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Patients | Hospital System</title>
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

/* SIDEBAR */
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

/* MAIN */
.main{
margin-left:240px;
padding:30px;
width:100%;
}

.container{max-width:1200px; margin:auto; background:rgba(255,255,255,0.05); padding:30px; border-radius:15px; backdrop-filter:blur(10px); box-shadow:0 10px 30px rgba(0,0,0,0.5);}
h1{text-align:center; margin-bottom:20px;}
.message{color:lime; text-align:center; margin-bottom:15px; font-weight:bold;}
#searchInput{padding:10px; margin-bottom:15px; width:100%; border-radius:8px; border:none; font-size:14px; outline:none;}
table{width:100%; border-collapse:collapse; background:rgba(255,255,255,0.1); border-radius:10px; overflow:hidden;}
th,td{padding:15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.2);}
th{background:rgba(0,0,0,0.3); font-weight:600;}
tr:hover{background:rgba(255,255,255,0.1);}
a.btn{padding:5px 10px; border-radius:5px; text-decoration:none; color:white; margin-right:5px; transition:0.3s;}
a.edit{background:#3b82f6;}
a.delete{background:#ef4444;}
a.btn:hover{transform:translateY(-2px); box-shadow:0 5px 15px rgba(0,0,0,0.3);}
.modal{display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); justify-content:center; align-items:center;}
.modal-content{background:white; color:black; padding:20px; border-radius:10px; width:400px; position:relative;}
.modal-content h2{text-align:center; margin-bottom:20px;}
.modal-content input, .modal-content select{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:1px solid #ccc; outline:none;}
.modal-content button{width:100%; padding:10px; margin-top:10px; border:none; border-radius:5px; background:#007bff; color:white; cursor:pointer; transition:0.3s;}
.modal-content button:hover{background:#0056b3;}
.close{position:absolute; top:10px; right:15px; cursor:pointer; font-size:20px;}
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
                found=true; break;
            }
        }
        rows[i].style.display = found ? "" : "none";
    }
}

/* Modal for editing */
function openModal(id,fullname,email,phone){
    document.getElementById("patient_id").value=id;
    document.getElementById("fullname").value=fullname;
    document.getElementById("email").value=email;
    document.getElementById("phone").value=phone;
    document.getElementById("editModal").style.display="flex";
}

function closeModal(){
    document.getElementById("editModal").style.display="none";
}
</script>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>Hospital Admin</h2>
<a href="Admin_Dashboard.php"><i class="fa-solid fa-chart-line"></i><span>Dashboard</span></a>
<a href="AdminManageDoctor.php"><i class="fa-solid fa-user-md"></i><span>Manage Doctors</span></a>
<a href="AdminManagePatient.php" class="active"><i class="fa-solid fa-users"></i><span>Manage Patients</span></a>
<a href="AdminManageAppointment.php"><i class="fa-solid fa-calendar-check"></i><span>Appointments</span></a>
<a href="AdminManageDepartment.php"><i class="fa-solid fa-building"></i><span>Departments</span></a>
<a href="Message.php"><i class="fa-solid fa-comments"></i><span>Messages</span></a>
<a href="AdminSettings.php"><i class="fa-solid fa-cog"></i><span>Settings</span></a>
<a href="Admin_Logout.php"><i class="fa-solid fa-sign-out-alt"></i><span>Logout</span></a>
</div>

<!-- MAIN -->
<div class="main">
<div class="topbar">
<h1>Manage Patients</h1>
</div>
<div class="container">
<p class="message"><?php echo $message; ?></p>

<input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search patients...">

<table>
<tr>
<th>ID</th>
<th>Full Name</th>
<th>Email</th>
<th>Phone</th>
<th>Actions</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['fullname']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>
<a class="btn edit" href="javascript:void(0)" onclick="openModal('<?php echo $row['id']?>','<?php echo $row['fullname']?>','<?php echo $row['email']?>','<?php echo $row['phone']?>')">Edit</a>
<a class="btn delete" href="?delete_id=<?php echo $row['id']?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeModal()">&times;</span>
<h2>Edit Patient</h2>
<form method="POST">
<input type="hidden" name="patient_id" id="patient_id">
<input type="text" name="fullname" id="fullname" placeholder="Full Name" required>
<input type="email" name="email" id="email" placeholder="Email" required>
<input type="text" name="phone" id="phone" placeholder="Phone" required>
<button type="submit" name="edit_patient">Update Patient</button>
</form>
</div>
</div>

</body>
</html>