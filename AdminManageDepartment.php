<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: AdminLoginRegister.php");
    exit;
}

$message="";

/* Handle Add */
if(isset($_POST['add_department'])){
    $name = $_POST['name'];
    $conn->query("INSERT INTO departments(name) VALUES('$name')");
    $message="Department added successfully!";
}

/* Handle Delete */
if(isset($_GET['delete_id'])){
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM departments WHERE id=$id");
    $message="Department deleted successfully!";
}

/* Handle Edit */
if(isset($_POST['edit_department'])){
    $id = $_POST['department_id'];
    $name = $_POST['name'];
    $conn->query("UPDATE departments SET name='$name' WHERE id=$id");
    $message="Department updated successfully!";
}

/* Fetch all departments */
$result = $conn->query("SELECT * FROM departments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Departments | Hospital System</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{margin:0; padding:0; box-sizing:border-box; font-family:Segoe UI;}
body{background:linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:white; padding:20px;}
.container{max-width:800px; margin:auto; background:rgba(255,255,255,0.05); padding:30px; border-radius:15px; backdrop-filter:blur(10px); box-shadow:0 10px 30px rgba(0,0,0,0.5);}
h1{text-align:center; margin-bottom:20px;}
.message{color:lime; text-align:center; margin-bottom:15px; font-weight:bold;}
form{background:rgba(255,255,255,0.1); padding:20px; border-radius:10px; margin-bottom:20px;}
input[type="text"]{width:100%; padding:10px; margin:10px 0; border-radius:5px; border:none; outline:none;}
button{background:#10b981; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer;}
button:hover{background:#059669;}
table{width:100%; border-collapse:collapse; background:rgba(255,255,255,0.1); border-radius:10px; overflow:hidden; margin-top:20px;}
th,td{padding:15px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.2);}
th{background:rgba(0,0,0,0.3); font-weight:600;}
tr:hover{background:rgba(255,255,255,0.1);}
.btn{padding:5px 10px; border-radius:5px; text-decoration:none; color:white; margin-right:5px;}
.edit{background:#f59e0b;}
.delete{background:#ef4444;}
</style>

<script>
function openModal(id, name){
    document.getElementById("department_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("editModal").style.display = "flex";
}
function closeModal(){
    document.getElementById("editModal").style.display = "none";
}
</script>
</head>
<body>

<div class="container">
<h1>Manage Departments</h1>

<p class="message"><?php echo $message; ?></p>

<!-- Add Department -->
<form method="POST">
<h3>Add New Department</h3>
<input type="text" name="name" placeholder="Department Name" required>
<button type="submit" name="add_department">Add Department</button>
</form>

<!-- Departments Table -->
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td>
<a class="btn edit" href="javascript:void(0)" onclick="openModal('<?php echo $row['id']; ?>','<?php echo $row['name']; ?>')">Edit</a>
<a class="btn delete" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php } ?>
</table>
</div>

<!-- Edit Modal -->
<div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
<div style="background:white; padding:20px; border-radius:10px; width:300px;">
<span style="float:right; cursor:pointer;" onclick="closeModal()">&times;</span>
<h3>Edit Department</h3>
<form method="POST">
<input type="hidden" name="department_id" id="department_id">
<input type="text" name="name" id="edit_name" placeholder="Department Name" required>
<button type="submit" name="edit_department">Update</button>
</form>
</div>
</div>

</body>
</html>