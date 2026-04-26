<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {
//query
$sql_tbluser=mysql_query("select * from tbluser order by IDUser asc");
//menampilkan ke layar
?>
<h3>Data pengguna</h3>
<p>Daftar data pengguna yang sudah diinput pada aplikasi pengelolaan persediaan barang, untuk
melakukan editing klik pada User ID dan jika ingin menghapus klik tombol hapus.</p>
<table align="center" width="100%" cellpading="0" cellspacing="1" border="1">
<tr>
<th width="2">No.</th>
<th width="60">IDUser</th>
<th>Password</th>
<th>NamaUser</th>
<th colspan="2">Level</b></th>
</tr>
<?php
while($baris_tbluser=mysql_fetch_array($sql_tbluser)) {
$no++;
if($n==0){$warna="";$n++;} else {$warna="#dedee";$n--;}
?>
<tr valign="top">
<td><?php echo $no;?>.</td>
<td ><a href="index.php?file=admin_edit&id=<?php echo $baris_tbluser[IDUser];?>">
<?php echo $baris_tbluser[IDUser];?></a></td>
<td><?php echo $baris_tbluser[Password];?></td>
<td><?php echo $baris_tbluser[NamaUser];?></td>
<td><?php echo $baris_tbluser[Level];?></td>
<td width="20">
[<a href="index.php?file=admin_hapus&id=<?php echo $baris_tbluser[IDUser];?>">Hapus</a>]</td>
</tr>
<?php } ?>
</table>

<?php
} else {
echo"Akses ditolak! anda login sebagai $_SESSION[level]";
}
?>
