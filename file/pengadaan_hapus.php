<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss'||$_SESSION[level]=='logistik') {
$sql_hapus=mysql_query("delete from tblpengadaan where IDUser='$_GET[id]'");
echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=pengadaan_view\">");

} else {
echo"Akses ditolak! anda login sebagai $_SESSION[level]";
}
?>