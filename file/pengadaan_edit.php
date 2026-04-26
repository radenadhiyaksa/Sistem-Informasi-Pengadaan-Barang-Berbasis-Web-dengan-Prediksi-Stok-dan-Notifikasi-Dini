<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
$data_pengadaan=mysql_fetch_array(mysql_query("select * from tblpengadaan where IDUser='$_GET[id]'"));
?>
<h3>Pengadaan Barang</h3>
<p>Jika anda ingin menambah data pengadaan barang, silahkan isi pada kolom yang telah disediakan.</p>
<form name="f1" method=post action="index.php?file=pengadaan_update">
<table width="100%">
<tr><td>User ID</td>
<td><input type="text" name="IDUser" size="35" value="<?php echo $data_pengadaan[IDUser];?>"> </td></tr>
<tr><td>Nama Bagian</td>
<td><input type="text" name="NamaBagian" size="35" value="<?php echo $data_pengadaan[NamaBagian];?>"> </td></tr>
<tr><td>Nama Barang</td>
<td><input type="text" name="NamaBarang" size="35" value="<?php echo $data_pengadaan[NamaBarang];?>"> </td></tr>
<tr valign="top"><td>Jenis Barang</td>
<td><textarea name="Jenis" rows="5" cols="30"><?php echo $data_pengadaan[Jenis];?></textarea></td></tr>
<tr><td>Jumlah Pengadaan Barang</td>
<td><input type="text" name="Jml_brg" size="20" value="<?php echo $data_pengadaan[Jml_brg];?>"></td></tr>
<tr><td>Keterangan</td>
<td><input type="text" name="Keterangan" size="20" value="<?php echo $data_pengadaan[Keterangan];?>"></td></tr>
<tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<?php
}else{
echo "Akses ditolak!";
}
?>
