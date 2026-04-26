<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin') {
// mengecek apakah kode supplier sudah ada atau belum
if (cek_barang($_POST[kode_barang])<1)
	{
			//mengecek apakah KODE , Nama dan Jenis Barang dikosongkan
			if (empty($_POST[IDBarang])||empty($_POST[NamaBarang])||empty($_POST[Jenis]))
				{
				echo "<h3>Error ..</h3>
				<p>Kode Barang, Nama dan Jenis Barang<b>tidak boleh dikosongkan !</b></p>
				<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
				} else {
				$sql_simpan=mysql_query("insert into tblinv values
				('$_POST[IDBarang]','$_POST[NamaBagian]','$_POST[NamaBarang]',
				'$_POST[Jenis]','$_POST[Jml_brg_ok]','$_POST[Jml_brg_rusak]')") ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=inventaris_form\">");
				}
		} else {
	echo "<h3>Error ..</h3>
	<p>Kode $_POST[kode_barang] sudah ada</p>
	<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
	}
} else {
echo "Akses ditolak!";
}
?>
