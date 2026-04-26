<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
$tgl_transaksi=date("Y-m-d");
?>

<h3>Transaksi Pengadaan Barang</h3>
<p>Untuk melakukan transaksi Pengadaan Barang, silahkan isi pada kolom yang disediakan.</p>
<form name="f1" method="post" action="index.php?file=pengadaan_save">
<table width="100%"align=center>

<tr><td>User ID </td><td><input type="text" name="IDUser" maxlength="100"></td></tr>
<tr><td>Nama Bagian </td><td><input type="text" name="NamaBagian" maxlength="100"></td></tr>
<tr><td>Nama Barang </td><td><input type="text" name="NamaBarang" maxlength="100"></td></tr>
<tr><td>Jenis </td><td><input type="text" name="Jenis" maxlength="100"></td></tr>
<tr><td>Jumlah Pengadaan Barang</td><td><input type="text" name="Jml_brg" maxlength="11"></td></tr>
<tr><td>Keterangan </td><td><input type="text" name="Keterangan" maxlength="100"></td></tr>
<tr><td colspan=2><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<br/>
<?php
include("./file/pengadaan_view.php");



} else {
echo"Akses ditolak!";
}

?>
