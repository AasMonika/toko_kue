
<?php include 'session_check.php'; include 'db.php';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $nama=$_POST['nama']; $harga=$_POST['harga']; $stok=$_POST['stok'];
    $f=uniqid()."_".$_FILES['foto']['name'];
    move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/".$f);
    $stmt=$koneksi->prepare("INSERT INTO kue(nama,harga,stok,foto) VALUES(?,?,?,?)");
    $stmt->bind_param("siis",$nama,$harga,$stok,$f);
    $stmt->execute();
    header("Location: dashboard.php"); exit;
}
?>
<form method="post" enctype="multipart/form-data">
<input name="nama">
<input name="harga">
<input name="stok">
<input type="file" name="foto">
<button type="submit">Simpan</button>
</form>
