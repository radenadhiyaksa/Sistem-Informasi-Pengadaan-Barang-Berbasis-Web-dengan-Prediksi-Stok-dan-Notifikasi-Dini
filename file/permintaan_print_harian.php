<?php
ini_set('display_errors', 1); ini_set('error_reporting', E_ERROR);
session_start();
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='logistik'||$_SESSION[level]=='boss') {
include('../config.php');
$sql_tbltransaksi=mysql_query("select * from v_laporan_permintaan
where Tgltransaksi like '$_GET[tgl]%' and jumlah>0 order by IDtransaksi desc") or die
(mysql_error());
$tgl=date("d-M-Y");

?>
<html>
<head>
<title>Laporan Permintaan Barang</title>
<link rel="stylesheet" type="text/css" href="../css/print.css" />
</head>
<body>
<h2 align="center">Laporan Permintaan Barang Harian<br/>
<?php echo nama_perusahaan;?><br>
<?php echo alamat_perusahaan;?></h2>
<p><b>Tanggal : <?php echo tgl_indonesia($_GET[tgl]);?></b></p>
				
<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="20"><b>No.</th>
<th>Tanggal</th>
<th width="150"><b>Nama Bagian</th>
<th width="450"><b>Barang</th>
<th>Jml. Barang</th>
</tr>
<?php
while($baris_tbltransaksi=mysql_fetch_array($sql_tbltransaksi)) {
$no++;
if($n==0) {$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top"bgcolor="">
<td><?php echo $no;?>.</td>
<td><?php echo $baris_tbltransaksi[TglTransaksi];?></td>
<td><?php echo $baris_tbltransaksi[Keterangan];?></td>
<td><?php echo $baris_tbltransaksi[IDBarang]." - ".$baris_tbltransaksi[NamaBarang];?></td>
	<td align="right"><?php echo $baris_tbltransaksi[Jumlah];?></td>
	
</tr>
<?php
}
?>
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

echo"Akses di tolak!";
}

?>