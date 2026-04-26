<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {


	{
			
		 {
				$sql_simpan=mysql_query("insert into tbluser values
				('$_POST[IDUser]','".md5($_POST[Password])."',
				'$_POST[NamaUser]','$_POST[Level]')") ;
				echo("<META HTTP-EQUIV=Refresh CONTENT=\"0.1;URL=index.php?file=admin\">");
				}
		} 
} 
?>
