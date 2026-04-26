<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user') {
// mengecek apakah kode barang sudah ada atau belum
			//mengecek apakah KODE , Nama dan ALamat dikosongkan
			if (empty($_POST[NamaBarang])||empty($_POST[Jenis]))
				{
				echo "<h3>Error ..</h3>
				<p>Kode Barang, Nama Barang dan ALamat Barang <b>tidak boleh dikosongkan !</b></p>
				<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
				} else {
				$sql_update=mysql_query("update tblinv set
				NamaBagian='$_POST[NamaBagian]',
				NamaBarang='$_POST[NamaBarang]',
				Jenis='$_POST[Jenis]',
				Jml_brg_ok='$_POST[Jml_brg_ok]',
				Jml_brg_rusak='$_POST[Jml_brg_rusak]'
				where IDBarang='$_POST[IDBarang]'") or die (mysql_error()) ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=inventaris_view\">");
				}

} else {
echo "Akses ditolak!";
}
?>
