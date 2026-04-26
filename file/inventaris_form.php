<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin') {
?>
<h3>Inventaris Barang</h3>
<p>Jika anda ingin menambah data inventaris barang, silahkan isi pada kolom yang telah disediakan.</p>
<form name="f1" method=post action="index.php?file=inventaris_save">
<table width="100%">
<tr><td width="150">Kode Barang</td>
<td><input type="text" name="IDBarang" maxlength="6"></td></tr>
<tr><td>Nama Bagian</td>
<td><input type="text" name="NamaBagian" size="35"></td></tr>
<tr><td>Nama Barang</td>
<td><input type="text" name="NamaBarang" size="35"></td></tr>
<tr><td>Jenis Barang</td>
<td><input type="text" name="Jenis" size="20"></textarea></td></tr>
<tr><td>Jumlah Barang OK</td>
<td><input type="text" name="Jml_brg_ok" size="20"></td></tr>
<tr><td>Jumlah Barang Rusak</td>
<td><input type="text" name="Jml_brg_rusak" size="20"></td></tr>

<tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<?php
include('inventaris_view.php');
}else{
echo "Akses ditolak!";
}
?>
