<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='user'||$_SESSION[level]=='admin'||$_SESSION[level]=='boss') {
$sql_hapus=mysql_query("delete from tblinv where IDBarang='$_GET[id]'");
echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=inventaris_view\">");

} else {
echo"Akses ditolak! anda login sebagai $_SESSION[level]";
}
?>