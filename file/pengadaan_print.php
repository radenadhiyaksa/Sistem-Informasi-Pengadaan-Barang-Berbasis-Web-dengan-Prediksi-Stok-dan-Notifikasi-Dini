<?php
ini_set('display_errors', 1); ini_set('error_reporting', E_ERROR);
session_start();
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='logistik'||$_SESSION[level]=='boss') {
include('../config.php');
$hari_ini=date("d-M-Y");
$sql_tblpengadaan=mysql_query("select * from tblpengadaan order by IDUser asc");
?>
<html>
<head>
<title><?php echo nama_perusahaan;?></title>
<link rel="stylesheet" type="text/css" href="../css/print.css" />
</head>
<body>
<h2 align=center>Laporan Pengadaan Barang<br>
<?php echo nama_perusahaan;?><br>
<?php echo alamat_perusahaan;?></h2>
<br/>

<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="2">No.</th>
<th width="60">User ID</th>
<th>Nama Bagian</th>
<th>Nama Barang</th>
<th>Jenis Barang</th>
<th>Jumlah Pengadaan Barang</th>
<th>Keterangan</b></th>
</tr>
<?php
while($baris_tblpengadaan=mysql_fetch_array($sql_tblpengadaan)) {
$no++;
if($n==0){$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top">
<td><?php echo $no;?>.</td>
<td><?php echo $baris_tblpengadaan[IDUser];?></td>
<td><?php echo $baris_tblpengadaan[NamaBagian];?></td>
<td><?php echo $baris_tblpengadaan[NamaBarang];?></td>
<td><?php echo $baris_tblpengadaan[Jenis];?></td>
<td><?php echo $baris_tblpengadaan[Jml_brg];?></td>
<td><?php echo $baris_tblpengadaan[Keterangan];?></td>
</tr>
<?php } ?>
</table>
<br>
<p align="right">Jakarta, <?php echo $hari_ini;?>
<br>
<br>
<br>
<br>
<u><b><?php echo nama_pimpinan;?><b></u></p>

<input type="button" value="Print" OnClick="javascript:window.print();">
<input type="button" value="Tutup" OnClick="javascript:window.close();">

</body>
</html>

<?php
} else {
echo"Akses ditolak ! ";
}
?>
