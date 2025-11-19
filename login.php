
<?php
session_start();
include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $u=$_POST['username']; $p=$_POST['password'];
    $q=$koneksi->prepare("SELECT * FROM users WHERE username=?");
    $q->bind_param("s",$u);
    $q->execute(); $r=$q->get_result()->fetch_assoc();
    if($r && password_verify($p,$r['password'])){
        $_SESSION['user']=$r['username'];
        header("Location: dashboard.php"); exit;
    } else { echo "Login gagal"; }
}
?>
<form method="post">
<input name="username">
<input name="password" type="password">
<button type="submit">Login</button>
</form>
