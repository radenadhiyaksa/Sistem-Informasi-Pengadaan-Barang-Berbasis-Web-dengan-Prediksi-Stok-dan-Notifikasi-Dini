<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='logistik'||$_SESSION[level]=='boss') {
$tgl=date("d-M-Y");

?>
<h2>Laporan Permintaan Barang Harian</h2>
<p>Jika Anda menampilkan Laporan Permintaan Barang Harian, silahkan tentukan tanggal laporan barang.</p>
<form name="f1" method=post action="index.php?file=permintaan_report_harian">
Harian Pelaporan : <input type="date" name="tgl" value="<?php echo $tgl;?>"><br/>
<input type="submit" name="simpan" value="OK">
</form>
<?php
} else {
echo "Akses ditolak !";
}


?>