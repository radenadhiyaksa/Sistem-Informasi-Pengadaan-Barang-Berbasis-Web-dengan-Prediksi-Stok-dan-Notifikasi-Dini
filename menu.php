<?php
session_start();
?>
<?php if ($_SESSION[level]=='logistik'){ ?>
<table border="0" width="100%">
<tr><td><h3 class="judul">Data Supplier</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=supplier_form">Input Supplier</a></td></tr>

<tr><td><img src="images/1.gif"><a href="index.php?file=barang_set">Input Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Transaksi</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=cari_data">Cari Data Permintaan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=penerimaan_set">Penerimaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_form">Pengadaan Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Laporan</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=supplier_report">Data Supplier</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=penerimaan_set_report">Penerimaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_report">Pengadaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report">Permintaan Barang Bulanan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report_harian">Permintaan Barang Harian</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=persediaan_report">Stock Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
</table>
<?php }
if ($_SESSION[level]=='user'){ ?>
<table border="0" width="100%">
<tr><td><h3 class="judul">Transaksi</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_form">Permintaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=inventaris_form">Inventaris Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_form">Pengadaan Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Laporan</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report">Permintaan Barang Bulanan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=inventaris_report">Inventaris Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_report">Pengadaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report_harian">Permintaan Barang Harian</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=persediaan_report">Stock Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
</table>
<?php }
if ($_SESSION[level]=='admin'){ ?>
<table border="0" width="100%">

<tr><td><h3 class="judul">User Management</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=admin">User Maintenance</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Data Management</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=cari_data">Cari Data Permintaan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=supplier_form">Input Supplier</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=barang_set">Input Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_form">Pengadaan Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Laporan</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=supplier_report">Data Supplier</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=penerimaan_set_report">Penerimaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report">Permintaan Barang Bulanan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report_harian">Permintaan Barang Harian</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=inventaris_report">Inventaris Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_report">Pengadaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=persediaan_report">Stock Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
</table>

<?php }
if ($_SESSION[level]=='boss'){ ?>
<table border="0" width="100%">
<tr><td><h3 class="judul">Transaksi</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_form">Pengadaan Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
<tr><td><h3 class="judul">Laporan</h3></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=supplier_report">Data Supplier</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=penerimaan_set_report">Penerimaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report">Permintaan Barang Bulanan</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=inventaris_report">Inventaris Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=pengadaan_report">Pengadaan Barang</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=permintaan_set_report_harian">Permintaan Barang Harian</a></td></tr>
<tr><td><img src="images/1.gif"><a href="index.php?file=persediaan_report">Stock Barang</a></td></tr>
<tr><td>&nbsp;</td></tr>
</table>
<?php
}
?>
<table border="0" width="100%">
<tr><td><h3><a href="logout.php">Logout</a></h3></td></tr>
</table>
