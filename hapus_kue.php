
<?php include 'session_check.php'; include 'db.php';
$id=$_GET['id'];
$d=$koneksi->query("SELECT * FROM kue WHERE id=$id")->fetch_assoc();
unlink("uploads/".$d['foto']);
$koneksi->query("DELETE FROM kue WHERE id=$id");
header("Location: dashboard.php");
?>
