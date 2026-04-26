<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {
?>
<h3>Penambahan Data Pengguna</h3>
<p>Jika anda ingin menambah data pengguna, silahkan isi pada kolom yang telah disediakan.</p>
<form name="f1" method=post action="index.php?file=admin_save">
<table width="100%">
<tr><td width="150">IDUser</td>
<td><input type="text" name="IDUser" maxlength="6"></td></tr>
<tr><td>Password</td>
<td><input type="text" name="Password" size="20"></td></tr>
<tr><td>NamaUser</td>
<td><input type="text" name="NamaUser" size="35"></td></tr>
<tr><td>Jenis Login</td>
    <td><select name="Level" id="Level">
        <option value="admin">Admin</option>
        <option value="logistik">Gudang</option>
        <option value="user">User</option>
		<option value="boss">Pimpinan</option>
      </select></td></tr>

<tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>

<?php
if(isset($_GET['edit']))
{
	
	$rs=mysql_query("Insert tbluser SET password='".md5($_POST['Password'])."',Level='".$_POST['Level']."' Where sha1(IDUser)='".$_GET['id']."'");
	if($rs)
	{
		echo "<script>window.location='?file=admin'</script>";
	}
}
?>

<?php
include('admin_view.php');
}else{
echo "Akses ditolak!";
}
?>
