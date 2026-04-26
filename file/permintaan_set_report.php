<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='logistik'||$_SESSION[level]=='boss') {
$bln_ini=date("Y-m");
?>
<h2>Laporan Permintaan Barang Bulanan</h2>
<p>Jika Anda menampilkan Laporan Permintaan Barang Bulanan, silahkan tentukan tanggal laporan barang.</p>
<form name="f1" method=post action="index.php?file=permintaan_report">
Bulanan Pelaporan : <input type="month" name="bln" value="<?php echo $bln_ini;?>"><br/>
<input type="submit" name="simpan" value="OK">
</form>
<?php
} else {
echo "Akses ditolak !";
}


?>