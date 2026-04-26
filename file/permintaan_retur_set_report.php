<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin') {
$bln_ini=date("Y-m");
?>
<h2>Laporan Pengembalian Barang Yang Cacat (Retur)</h2>
<p>Jika Anda menampilkan Laporan Pengembalian Barang Yang Cacat, silahkan tentukan tanggal laporan barang.</p>
<form name="f1" method=post action="index.php?file=penjualan_retur_report">
Bulanan Pelaporan : <input type="month" name="bln" value="<?php echo $bln_ini;?>"><br/>
<input type="submit" name="simpan" value="OK">
</form>
<?php
} else {
echo "Akses ditolak !";
}


?>