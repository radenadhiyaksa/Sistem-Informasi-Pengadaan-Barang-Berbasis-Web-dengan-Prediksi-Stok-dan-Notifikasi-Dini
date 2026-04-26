<?php 
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {

			{
				$sql_update=mysql_query("update tbluser set
				IDUser='$_POST[IDUser]',
				Password='$_POST[Password]',
				NamaUser='$_POST[NamaUser]',
				Level='$_POST[Level]' 
				where IDUser='$_POST[IDUser]'") or die (mysql_error()) ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=admin_view\">");
				}
	
} 
?>
