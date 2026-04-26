<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
IF($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss') {
//query
$sql_tblinv=mysql_query("select * from tblinv order by IDBarang asc");
//menampilkan ke layar
?>
<h3 align="center">Laporan Data Inventaris</h3>
<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="20"><b>No.</th>
<th>IDBarang</th>
<th>Nama Bagian</th>
<th>Nama Barang</th>
<th>Jenis</th>
<th>Jml_brg_ok</th>
<th>Jml_brg_rusak</th>
</tr>
<?php
while($baris_tblinv=mysql_fetch_array($sql_tblinv)) {
$no++;
if($n==0) {$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr  bgcolor="<?php echo $warna;?>">
<td><?php echo $no;?>.</td>
<td><?php echo $baris_tblinv[IDBarang];?></td>
<td><?php echo $baris_tblinv[NamaBagian];?></td>
<td><?php echo $baris_tblinv[NamaBarang];?></td>
<td><?php echo $baris_tblinv[Jenis];?></td>
<td><?php echo $baris_tblinv[Jml_brg_ok];?></td>
<td><?php echo $baris_tblinv[Jml_brg_rusak];?></td>
</tr>
<?php
}
?>
</table>
<p align="center">[<a href="./file/inventaris_print.php" target="_blank">Tampilan Cetak</a>]
[<a href="./file/data3.php" target="_blank">Export To Excel</a>]</p>
</p>

<?php
} else {
echo"Akses ditolak !";
}
?>
