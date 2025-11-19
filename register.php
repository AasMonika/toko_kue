
<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $u=$_POST['username']; $p=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt=$koneksi->prepare("INSERT INTO users(username,password) VALUES(?,?)");
    $stmt->bind_param("ss",$u,$p);
    if($stmt->execute()){ header("Location: login.php"); exit; }
}
?>
<form method="post">
<input name="username" placeholder="Username">
<input name="password" type="password" placeholder="Password">
<button type="submit">Register</button>
</form>
