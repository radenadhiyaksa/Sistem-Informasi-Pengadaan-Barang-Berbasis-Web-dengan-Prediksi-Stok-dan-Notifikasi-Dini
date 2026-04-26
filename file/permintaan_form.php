<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user') {
$tgl_transaksi=date("Y-m-d");
?>

<h3>Transaksi Permintaan Barang</h3>
<p>Untuk melakukan transaksi Permintaan Barang, silahkan isi pada kolom yang disediakan.</p>
<form name="f1" method="post" action="index.php?file=permintaan_save">
<table width="100%"align=center>
<tr><td>Nama Barang - Sisa</td><td><input type="hidden" value="<?php echo $tgl_transaksi;?>" name="tanggal">
<select name="kode">
<option value="-">--Pilih Barang--</option>
<?php

$sql_tblbarang=mysql_query("SELECT distinct IDBarang,NamaSupplier,NamaBarang  from v_laporan_persediaan") or die (mysql_error());

while($baris_tblbarang=mysql_fetch_array($sql_tblbarang)) {
//mengecek apakah barang masih ada atau belum
if(sisa_barang($baris_tblbarang[IDBarang])<>0||sisa_barang($baris_tblbarang[IDBarang])==null){
echo"<option value=\"$baris_tblbarang[IDBarang]\">$baris_tblbarang[NamaBarang] | ".sisa_barang($baris_tblbarang[IDBarang])."</option>";
}
}
?>

</select></td></tr>
<tr><td>Nama Bagian </td><td><input type="text" name="keterangan" maxlength="100"></td></tr>
<tr><td>Jumlah Permintaan Barang</td><td><input type="text" name="jumlah" maxlength="11"></td></tr>
<tr><td colspan=2><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<br/>
<?php
include("./file/permintaan_view.php");



} else {
echo"Akses ditolak!";
}

?>
