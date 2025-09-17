<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Data Siswa</title>
</head>
<body bgcolor="skyblue" style="margin:0; padding:0; height:90vh; background-image: url('ian 1.jpeg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
	<center>
		<h4>DATA SISWA</h4>
        <hr>
        <a href="siswa_tambah.php">Tambah Siswa</a>
        <br>
        <br>
        <table border="1" cellpadding="5" cellspacing="0">
        	<tr>
        		<th>No</th>
				<th>NISN</th>
				<th>Nama Siswa</th>
				<th>Tempat Lahir</th>   
				<th>Tanggal Lahir</th>
				<th>Jenis Kelamin</th>
				<th>Kelas</th>
				<th>Alamat</th>
				<th>Aksi</th>      

        	</tr>
        	<?php 
        	include 'koneksi.php';
        	$no = 1;
        	$tampil		= mysqli_query($koneksi, "SELECT * FROM tb_siswa");
        	while ($data= mysqli_fetch_array($tampil)) {
        	 ?>
        	 <tr>
        	 	<td align="center"><?php echo $no++; ?></td>
        	 	<td><?php echo $data ['nisn']; ?></td>
        	 	<td><?php echo $data ['nama'] ?></td>
        	 	<td><?php echo $data ['tempat_lahir']; ?></td>
        	 	<td><?php echo $data ['tanggal_lahir'] ?></td>
        	 	<td><?php echo $data ['jk']; ?></td>
        	 	<td><?php echo $data ['kelas'] ?></td>
        	 	<td><?php echo $data ['alamat']; ?></td>
        	 	<td>
        	 		<a href="siswa_ubah.php?id_ubah=<?php echo $data['nisn']; ?>">Ubah</a>
        	 		<a href="siswa_hapus.php?id_hapus=<?php echo $data['nisn']; ?>" onclick="return confirm('Apakah anda ingin menghapus data ini?')">Hapus</a>
        	 	</td>
        	 </tr>
        	<?php  }?>
        </table>
	</center>
</body>
</html>
