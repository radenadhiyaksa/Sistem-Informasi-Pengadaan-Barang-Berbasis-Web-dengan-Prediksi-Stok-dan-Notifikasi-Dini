<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );

if($_SESSION[level]=='logistik') {
$hari_ini=date("Y-m-d");
?>

<h3>Transaksi Penerimaan Barang</h3>
<p>Untuk mendata Penerimaan barang masuk, silahkan tentukan tanggal Penerimaan barang.</p>
<form name="f1" method="post" action="index.php?file=penerimaan_form">
	<p>Tanggal Penerimaan <input type="date" name="tgl_transaksi" size="15" value="<?php echo $hari_ini;?>"></p>
<p><input type="submit" name="simpan" value="OK"></p>
</form>

<?php
} else {
echo "Akses ditolak!";
}
?>