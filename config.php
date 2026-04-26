<?php
$mysql_user="root";
$mysql_password="";
$mysql_database="inventory";
$mysql_host="localhost";
$koneksi_db = mysql_connect($mysql_host, $mysql_user, $mysql_password);
mysql_select_db($mysql_database, $koneksi_db);

define( 'VALIDASI', 1 );
define("nama_aplikasi","Sistem Informasi Persediaan");
define("nama_perusahaan","PT. Abadi Karya Sejahtera");
define("alamat_perusahaan","Jl. Sawo No. 5-6, RT. 06/RW. 01, Kel. Pondok Kelapa, Kec. Duren Sawit, Jakarta Timur");
define("nama_pimpinan","Drs. Siapa Saja");

include('fungsi.php');

?>
