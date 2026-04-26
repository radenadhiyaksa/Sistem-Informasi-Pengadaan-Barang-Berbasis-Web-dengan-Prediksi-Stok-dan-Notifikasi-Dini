<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='logistik'||$_SESSION[level]=='boss') {
//query
$sql_tbltransaksi=mysql_query("select * from v_laporan_permintaan
where TglTransaksi like '$_POST[tgl]%' and jumlah>0 order by IDtransaksi desc") or die
(mysql_error());
?>
<h3 align="center">Laporan Permintaan Barang<br/>
Tanggal : <?php echo tgl_indonesia($_POST[tgl]);?></h3>

<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="20"><b>No.</th>
<th><b>Tanggal</th>
<th width="150"><b>Nama Bagian</th>
<th width="450"><b>Barang</th>
<th>Jml. Barang</th>


<?php
if(mysql_num_rows($sql_tbltransaksi)>0){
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
} else {
?>
	<tr align="center"><td colspan="6"><b><font color="red">Tidak Ada Transaksi Permintaan !</font></b></td></tr>
<?php } ?>
</table>
<p align="center">[<a href="./file/permintaan_print_harian.php?tgl=<?php echo $_POST[tgl];?>" target="_blank">Tampilan Cetak</a>]
[<a href="./file/data.php?tgl=<?php echo $_POST[tgl];?>" target="_blank">Export To Excel</a>]</p>

<?php
} else {

echo"Akses di tolak! anda login sebagai $_SESSION[level]";
}

?>
