<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
//query
$sql_tblpengadaan=mysql_query("select * from tblpengadaan order by IDUser asc");
//menampilkan ke layar
?>
<h3>Pengadaan Barang</h3>
<p>Daftar data pengadaan barang yang sudah diinput pada aplikasi pengelolaan persediaan barang, untuk
melakukan editing klik pada Nama Barang dan jika ingin menghapus klik tombol hapus.</p>
<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="2">No.</th>
<th>User ID</th>
<th>Nama Bagian</th>
<th>Nama Barang</th>
<th>Jenis Barang</th>
<th>Jumlah Pengadaan Barang</th>
<th colspan="2">Keterangan</b></th>
</tr>
<?php
while($baris_tblpengadaan=mysql_fetch_array($sql_tblpengadaan)) {
$no++;
if($n==0){$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top">
<td><?php echo $no;?>.</td>
<td ><a href="index.php?file=pengadaan_edit&id=<?php echo $baris_tblpengadaan[IDUser];?>">
<?php echo $baris_tblpengadaan[IDUser];?></a></td>
<td><?php echo $baris_tblpengadaan[NamaBagian];?></td>
<td><?php echo $baris_tblpengadaan[NamaBarang];?></td>
<td><?php echo $baris_tblpengadaan[Jenis];?></td>
<td><?php echo $baris_tblpengadaan[Jml_brg];?></td>
<td><?php echo $baris_tblpengadaan[Keterangan];?></td>
<td width="20">
[<a href="index.php?file=pengadaan_hapus&id=<?php echo $baris_tblpengadaan[IDUser];?>">Hapus</a>]</td>
</tr>
<?php } ?>
</table>

<?php
} else {
echo"Akses ditolak! anda login sebagai $_SESSION[level]";
}
?>
