<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin') {
$data_inventaris=mysql_fetch_array(mysql_query("select * from tblinv where IDBarang='$_GET[id]'"));
?>
<h3>Inventaris Barang</h3>
<p>Jika anda ingin menambah data inventaris barang, silahkan isi pada kolom yang telah disediakan.</p>
<form name="f1" method=post action="index.php?file=inventaris_update">
<table width="100%">
<tr><td width="150">Kode Barang</td>
<td><input type="text" name="IDBarang" maxlength="6" value="<?php echo $data_inventaris[IDBarang];?>" readonly="yes"></td></tr>
<tr><td>Nama Bagian</td>
<td><input type="text" name="NamaBagian" size="35" value="<?php echo $data_inventaris[NamaBagian];?>"> </td></tr>
<tr><td>Nama Barang</td>
<td><input type="text" name="NamaBarang" size="35" value="<?php echo $data_inventaris[NamaBarang];?>"> </td></tr>
<tr valign="top"><td>Jenis Barang</td>
<td><textarea name="Jenis" rows="5" cols="30"><?php echo $data_inventaris[Jenis];?></textarea></td></tr>
<tr><td>Jumlah Barang OK</td>
<td><input type="text" name="Jml_brg_ok" size="20" value="<?php echo $data_inventaris[Jml_brg_ok];?>"></td></tr>
<tr><td>Jumlah Barang Rusak</td>
<td><input type="text" name="Jml_brg_rusak" size="20" value="<?php echo $data_inventaris[Jml_brg_rusak];?>"></td></tr>
<tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<?php
}else{
echo "Akses ditolak!";
}
?>
