<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
// mengecek apakah kode supplier sudah ada atau belum
if (cek_user($_POST[kode_user])<1)
	{
			//mengecek apakah KODE , Nama dan Jenis Barang dikosongkan
			if (empty($_POST[IDUser])||empty($_POST[NamaBagian])||empty($_POST[NamaBarang]))
				{
				echo "<h3>Error ..</h3>
				<p>Nama Bagian, Nama Barang, Jenis <b>tidak boleh dikosongkan !</b></p>
				<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
				} else {
				$sql_simpan=mysql_query("insert into tblpengadaan values
				('$_POST[IDUser]','$_POST[NamaBagian]','$_POST[NamaBarang]','$_POST[Jenis]',
				'$_POST[Jml_brg]','$_POST[Keterangan]')") ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=pengadaan_form\">");
				}
		} else {
	echo "<h3>Error ..</h3>
	<p>Kode $_POST[kode_user] sudah ada</p>
	<p><a href=\"javascript:history.back()\">[ Kembali ]</a>";
	}
} else {
echo "Akses ditolak!";
}
?>
