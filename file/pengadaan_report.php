<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
//query
$sql_tblpengadaan=mysql_query("select * from tblpengadaan order by IDUser asc");
//menampilkan ke layar
?>
<h3 align="center">Laporan Pengadaan Barang</h3>
<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="20"><b>No.</th>
<th>User ID</th>
<th>Nama Bagian</th>
<th>Nama Barang</th>
<th>Jenis Barang</th>
<th>Jumlah Pengadaan Barang</th>
<th>Keterangan</th>
</tr>
<?php
while($baris_tblpengadaan=mysql_fetch_array($sql_tblpengadaan)) {
$no++;
if($n==0) {$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr  bgcolor="<?php echo $warna;?>">
<td><?php echo $no;?>.</td>
<td><?php echo $baris_tblpengadaan[IDUser];?></td>
<td><?php echo $baris_tblpengadaan[NamaBagian];?></td>
<td><?php echo $baris_tblpengadaan[NamaBarang];?></td>
<td><?php echo $baris_tblpengadaan[Jenis];?></td>
<td><?php echo $baris_tblpengadaan[Jml_brg];?></td>
<td><?php echo $baris_tblpengadaan[Keterangan];?></td>
</tr>
<?php
}
?>
</table>
<p align="center">[<a href="./file/pengadaan_print.php" target="_blank">Tampilan Cetak</a>]
[<a href="./file/data4.php" target="_blank">Export To Excel</a>]</p>
</p>

<?php
} else {
echo"Akses ditolak !";
}
?>
