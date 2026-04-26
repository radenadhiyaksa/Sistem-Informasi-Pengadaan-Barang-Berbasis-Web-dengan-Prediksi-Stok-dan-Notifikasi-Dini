<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );

if($_SESSION[level]=='user') {
$hari_ini=date("Y-m-d");
?>

<h3>Transaksi Retur Barang</h3>
<p>Untuk mendata transaksi Retur Barang, silahkan tentukan tanggal transaksi Retur Barang.</p>
<form name="f1" method="post" action="index.php?file=retur_jual_form">
	<p>Tanggal Transaksi <input type="date" name="tgl_transaksi" size="15" value="<?php echo $hari_ini;?>"></p>
<p><input type="submit" name="simpan" value="OK"></p>
</form>

<?php
} else {
echo "Akses ditolak!";
}
?>
