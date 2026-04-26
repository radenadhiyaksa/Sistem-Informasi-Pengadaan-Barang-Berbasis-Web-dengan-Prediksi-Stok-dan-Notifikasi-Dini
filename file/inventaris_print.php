<?php
ini_set('display_errors', 1); ini_set('error_reporting', E_ERROR);
session_start();
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss') {
include('../config.php');
$hari_ini=date("d-M-Y");
$sql_tblinv=mysql_query("select * from tblinv order by IDBarang asc");
?>
<html>
<head>
<title><?php echo nama_perusahaan;?></title>
<link rel="stylesheet" type="text/css" href="../css/print.css" />
</head>
<body>
<h2 align=center>Laporan Inventaris Barang<br>
<?php echo nama_perusahaan;?><br>
<?php echo alamat_perusahaan;?></h2>
<br/>

<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="2">No.</th>
<th width="60">Kode Barang</th>
<th>Nama Barang</th>
<th>Jenis Barang</th>
<th>Jumlah Barang OKE</th>
<th>Jumlah Barang Rusak</b></th>
</tr>
<?php
while($baris_tblinv=mysql_fetch_array($sql_tblinv)) {
$no++;
if($n==0){$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top">
<td><?php echo $no;?>.</td>
<td><?php echo $baris_tblinv[IDBarang];?></td>
<td><?php echo $baris_tblinv[NamaBarang];?></td>
<td><?php echo $baris_tblinv[Jenis];?></td>
<td><?php echo $baris_tblinv[Jml_brg_ok];?></td>
<td><?php echo $baris_tblinv[Jml_brg_rusak];?></td>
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
