<?php
defined("VALIDASI") or die( 'Tidak diperkenankan mengakses file ini secara langsung !' );
if($_SESSION[level]=='admin') {
$baris_tbluser=mysql_fetch_array(mysql_query("select * from tbluser where IDUser='$_GET[id]'"));
?>
<h3>Penambahan Data Pengguna</h3>
<p>Jika anda ingin menambah data pengguna, silahkan isi pada kolom yang telah disediakan.</p>
<form name="f1" method=post action="index.php?file=admin_update">
<table width="100%">
<tr><td width="150">IDUser</td>
<td><input type="text" name="IDUser" maxlength="6" value="<?php echo $baris_tbluser[IDUser];?>" readonly="yes"></td></tr>
<tr><td>Password</td>
<td><input type="text" name="Password" size="20" value="<?php echo $baris_tbluser[Password];?>"> </td></tr>
<tr valign="top"><td>Nama Pengguna</td>
<td><input type="text" name="NamaUser" size="35" value="<?php echo $baris_tbluser[NamaUser];?>"> </td></tr>
<tr><td>Jenis Login</td>
    <td><select name="Level" id="Level">
        <option value="admin">Admin</option>
        <option value="logistik">Gudang</option>
        <option value="user">User</option>
      </select></td></tr>

<tr><td colspan="2"><input type="submit" name="simpan" value="Simpan"></td></tr>
</table>
</form>
<?php
}else{
echo "Akses ditolak!";
}
?>
