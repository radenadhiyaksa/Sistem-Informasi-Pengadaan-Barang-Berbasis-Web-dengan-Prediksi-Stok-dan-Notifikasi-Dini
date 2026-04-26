<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {
$sql_hapus=mysql_query("delete from tbluser where IDUser='$_GET[id]'");
echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=admin_view\">");

} 
?>