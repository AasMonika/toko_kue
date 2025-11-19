
<?php include 'session_check.php'; include 'db.php';
$k=$koneksi->query("SELECT * FROM kue");
?>
<a href="tambah_kue.php">Tambah Kue</a>
<div>
<?php while($d=$k->fetch_assoc()): ?>
<div>
<img src="uploads/<?php echo $d['foto']; ?>" width="100">
<p><?php echo $d['nama']; ?></p>
<p><?php echo $d['harga']; ?></p>
<p><?php echo $d['stok']; ?></p>
<a href="edit_kue.php?id=<?php echo $d['id']; ?>">Edit</a>
<a href="hapus_kue.php?id=<?php echo $d['id']; ?>">Hapus</a>
</div>
<?php endwhile; ?>
</div>
