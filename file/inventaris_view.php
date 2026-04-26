<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin') {
//query
$sql_tblinv=mysql_query("select * from tblinv order by IDBarang asc");
//menampilkan ke layar
?>
<h3>Inventaris Barang</h3>
<p>Daftar data inventaris barang yang sudah diinput pada aplikasi pengelolaan persediaan barang, untuk
melakukan editing klik pada Kode Barang dan jika ingin menghapus klik tombol hapus.</p>
<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
<tr>
<th width="2">No.</th>
<th width="60">Kode Barang</th>
<th>Nama Bagian</th>
<th>Nama Barang</th>
<th>Jenis Barang</th>
<th>Jumlah Barang OKE</th>
<th colspan="2">Jumlah Barang Rusak</b></th>
</tr>
<?php
while($baris_tblinv=mysql_fetch_array($sql_tblinv)) {
$no++;
if($n==0){$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top">
<td><?php echo $no;?>.</td>
<td ><a href="index.php?file=inventaris_edit&id=<?php echo $baris_tblinv[IDBarang];?>">
<?php echo $baris_tblinv[IDBarang];?></a></td>
<td><?php echo $baris_tblinv[NamaBagian];?></td>
<td><?php echo $baris_tblinv[NamaBarang];?></td>
<td><?php echo $baris_tblinv[Jenis];?></td>
<td><?php echo $baris_tblinv[Jml_brg_ok];?></td>
<td><?php echo $baris_tblinv[Jml_brg_rusak];?></td>
<td width="20">
[<a href="index.php?file=inventaris_hapus&id=<?php echo $baris_tblinv[IDBarang];?>">Hapus</a>]</td>
</tr>
<?php } ?>
</table>

<?php
} else {
echo"Akses ditolak! anda login sebagai $_SESSION[level]";
}
?>
