<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
// mengecek apakah kode barang sudah ada atau belum
			//mengecek apakah KODE , Nama dan ALamat dikosongkan
			if (empty($_POST[IDUser])||empty($_POST[NamaBagian]))
				{
				echo "<h3>Error ..</h3>
				<p>Nama Barang dan Jenis <b>tidak boleh dikosongkan !</b></p>
				<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
				} else {
				$sql_update=mysql_query("update tblpengadaan set
				IDUser='$_POST[IDUser]',
				NamaBagian='$_POST[NamaBagian]',
				NamaBarang='$_POST[NamaBarang]',
				Jenis='$_POST[Jenis]',
				Jml_brg='$_POST[Jml_brg]',
				Keterangan='$_POST[Keterangan]'
				where IDUser='$_POST[IDUser]'") or die (mysql_error()) ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=pengadaan_view\">");
				}

} else {
echo "Akses ditolak!";
}
?>
