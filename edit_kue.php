
<?php include 'session_check.php'; include 'db.php';
$id=$_GET['id'];
$d=$koneksi->query("SELECT * FROM kue WHERE id=$id")->fetch_assoc();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nama=$_POST['nama']; $harga=$_POST['harga']; $stok=$_POST['stok'];
    $foto_lama=$d['foto'];
    if($_FILES['foto']['name']){
        $f=uniqid()."_".$_FILES['foto']['name'];
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/".$f);
        unlink("uploads/".$foto_lama);
    } else { $f=$foto_lama; }
    $stmt=$koneksi->prepare("UPDATE kue SET nama=?,harga=?,stok=?,foto=? WHERE id=?");
    $stmt->bind_param("siisi",$nama,$harga,$stok,$f,$id);
    $stmt->execute();
    header("Location: dashboard.php"); exit;
}
?>
<form method="post" enctype="multipart/form-data">
<input name="nama" value="<?php echo $d['nama']; ?>">
<input name="harga" value="<?php echo $d['harga']; ?>">
<input name="stok" value="<?php echo $d['stok']; ?>">
<input type="file" name="foto">
<button type="submit">Update</button>
</form>
