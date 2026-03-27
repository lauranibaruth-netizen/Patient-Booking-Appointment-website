<?php
session_start();
include "db.php";

/* ===== CHECK LOGIN FOR ALL USERS ===== */
if(!isset($_SESSION['user_id'])){
    header("Location:PatientLoginRegistration.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];
$user_role = $_SESSION['role'];

/* ===== FETCH ALL OTHER USERS ===== */
$users = $conn->query("SELECT id, fullname as name, 'patient' as role FROM patients UNION SELECT id, name, 'doctor' as role FROM doctors UNION SELECT id, fullname as name, 'admin' as role FROM admins WHERE id != '$user_id'");

/* ===== SEND MESSAGE ===== */
if(isset($_POST['send'])){
    $receiver_type = $_POST['receiver_type'];
    $message = $_POST['message'];

    if($receiver_type == 'user'){
        $receiver = $_POST['receiver'];
        $conn->query("INSERT INTO messages(sender_id,receiver_id,message,created_at) VALUES('$user_id','$receiver','$message',NOW())");
    } elseif($receiver_type == 'self'){
        $conn->query("INSERT INTO messages(sender_id,receiver_id,message,created_at) VALUES('$user_id','$user_id','$message',NOW())");
    } elseif($receiver_type == 'all'){
        $all_users = $conn->query("SELECT id FROM patients UNION SELECT id FROM doctors UNION SELECT id FROM admins WHERE id != '$user_id'");
        while($u = $all_users->fetch_assoc()){
            $conn->query("INSERT INTO messages(sender_id,receiver_id,message,created_at) VALUES('$user_id','".$u['id']."','$message',NOW())");
        }
    }
}

/* ===== SELECT CHAT ===== */
$chat_user = $_GET['user'] ?? null;

/* ===== LOAD CHAT ===== */
$chat = [];
if($chat_user){
    if($chat_user == 'self'){
        $result = $conn->query("SELECT * FROM messages WHERE sender_id='$user_id' AND receiver_id='$user_id' ORDER BY created_at ASC");
    } elseif($chat_user == 'all'){
        $result = $conn->query("SELECT m.*, u.name as sender_name FROM messages m JOIN (SELECT id, fullname as name FROM patients UNION SELECT id, name FROM doctors UNION SELECT id, fullname as name FROM admins) u ON m.sender_id = u.id WHERE m.receiver_id='$user_id' AND m.sender_id != '$user_id' ORDER BY m.created_at ASC");
    } else {
        $result = $conn->query("SELECT * FROM messages WHERE (sender_id='$user_id' AND receiver_id='$chat_user') OR (sender_id='$chat_user' AND receiver_id='$user_id') ORDER BY created_at ASC");
    }

    while($row = $result->fetch_assoc()){
        $chat[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Messaging</title>

<style>

/* GLOBAL */
*{margin:0;padding:0;box-sizing:border-box;font-family:Segoe UI;}
body{display:flex;height:100vh;background:#0f2027;color:white;}

/* SIDEBAR */
.sidebar{
width:280px;
background:linear-gradient(180deg,#111,#1b2a33);
padding:20px;
overflow-y:auto;
}

.logo{
text-align:center;
font-size:20px;
margin-bottom:20px;
color:#00d4ff;
}

/* USER LIST */
.user{
padding:12px;
margin:10px 0;
background:#1b2a33;
border-radius:10px;
cursor:pointer;
transition:0.3s;
display:flex;
justify-content:space-between;
}

.user:hover{
background:#007bff;
transform:translateX(5px);
}

/* CHAT AREA */
.chat{
flex:1;
display:flex;
flex-direction:column;
}

/* HEADER */
.header{
padding:15px;
background:#1b2a33;
border-bottom:1px solid #333;
}

/* MESSAGES */
.messages{
flex:1;
padding:20px;
overflow-y:auto;
display:flex;
flex-direction:column;
gap:10px;
}

/* BUBBLES */
.msg{
max-width:60%;
padding:12px;
border-radius:15px;
animation:fadeIn 0.3s ease;
}

.sent{
align-self:flex-end;
background:#007bff;
}

.received{
align-self:flex-start;
background:#444;
}

@keyframes fadeIn{
from{opacity:0;transform:translateY(10px);}
to{opacity:1;transform:translateY(0);}
}

/* INPUT */
.input-box{
display:flex;
padding:15px;
background:#1b2a33;
}

.input-box input{
flex:1;
padding:10px;
border:none;
border-radius:5px;
}

.input-box button{
margin-left:10px;
padding:10px 15px;
background:#007bff;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
}

.input-box button:hover{
background:#0056b3;
}

/* RESPONSIVE */
@media(max-width:800px){
.sidebar{display:none;}
}

</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

<div class="logo">
💬 Chats
<br>
<small><?php echo $user_name; ?> (<?php echo $user_role; ?>)</small>
</div>

<a href="?user=self" style="text-decoration:none;color:white;">
<div class="user">
<span>Self (Notes)</span>
<small>Personal</small>
</div>
</a>

<a href="?user=all" style="text-decoration:none;color:white;">
<div class="user">
<span>All Users</span>
<small>Broadcast</small>
</div>
</a>

<?php while($u=$users->fetch_assoc()){ ?>
<a href="?user=<?php echo $u['id']; ?>" style="text-decoration:none;color:white;">
<div class="user">
<span><?php echo $u['name']; ?></span>
<small><?php echo $u['role']; ?></small>
</div>
</a>
<?php } ?>

</div>

<!-- CHAT AREA -->
<div class="chat">

<div class="header">
<?php
if($chat_user == 'self'){
    echo "Personal Notes";
} elseif($chat_user == 'all'){
    echo "Broadcast Messages";
} elseif($chat_user){
    $cu=$conn->query("SELECT name FROM (SELECT id, fullname as name FROM patients UNION SELECT id, name FROM doctors UNION SELECT id, fullname as name FROM admins) as u WHERE id='$chat_user'")->fetch_assoc();
    echo "Chat with ".$cu['name'];
} else {
    echo "Select someone to chat";
}
?>
</div>

<div class="messages" id="chatBox">

<?php foreach($chat as $msg){ ?>
<div class="msg <?php echo ($msg['sender_id']==$user_id)?'sent':'received'; ?>">
<?php 
if($chat_user == 'all' && $msg['sender_id'] != $user_id){
    echo "<strong>".$msg['sender_name'].":</strong> ";
}
echo $msg['message']; 
?>
<small style="display:block;margin-top:5px;color:#ccc;"><?php echo $msg['created_at']; ?></small>
</div>
<?php } ?>

</div>

<?php if($chat_user){ ?>
<form method="POST" class="input-box">
<input type="hidden" name="receiver_type" value="<?php echo $chat_user == 'self' ? 'self' : ($chat_user == 'all' ? 'all' : 'user'); ?>">
<?php if($chat_user != 'self' && $chat_user != 'all'){ ?>
<input type="hidden" name="receiver" value="<?php echo $chat_user; ?>">
<?php } ?>
<input type="text" name="message" placeholder="Type message..." required>
<button name="send">➤</button>
</form>
<?php } ?>

</div>

<script>
let chatBox=document.getElementById("chatBox");
chatBox.scrollTop=chatBox.scrollHeight;
</script>

</body>
</html>