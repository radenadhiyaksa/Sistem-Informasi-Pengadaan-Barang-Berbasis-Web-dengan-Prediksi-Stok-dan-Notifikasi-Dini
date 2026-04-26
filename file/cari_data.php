<!-- form advanced search -->
    <form name="form1" method="post" action="">
	<table width="100%"align=center>
    <tr><td>Tanggal Transaksi </td><td><input type="text" name="TglTransaksi" id="TglTransaksi"></td></tr>
    <tr><td>Keterangan </td><td><input type="text" name="Keterangan"  id="Keterangan" ></td></tr>
	<tr><td>Jenis Barang </td><td><input type="text" name="NamaBarang"  id="NamaBarang" ></td></tr>
	
    <tr><td colspan=2><input type="submit" value="Cari" name="search"></td></tr>
	</table>
    </form>
	
	
    <!-- menampilkan hasil pencarian -->
    <?php
    if(isset($_POST['search'])){
    	$conn = mysql_connect("localhost", "root", "");
    	mysql_select_db("inventory");
    	$TglTransaksi = $_POST['TglTransaksi'];
    	$Keterangan = $_POST['Keterangan'];
		$NamaBarang = $_POST['NamaBarang'];
		
    	
    	$sql = "select * from v_laporan_permintaan where TglTransaksi like '%$TglTransaksi%' and 
    	Keterangan like '%$Keterangan%' and NamaBarang like '%$NamaBarang%'";
    	$result = mysql_query($sql);
    	if(mysql_num_rows($result) > 0){
    		?>
    		<table align="center" width="100%" cellpadding="0" cellspacing="1" border="1">
			<tr>
			<th width="20"><b>No.</th>
			<th><b>Tanggal</th>
			<th width="150"><b>Nama Bagian</th>
			<th width="450"><b>Barang</th>
			<th>Jml. Barang</th>
			
			
    			</tr>
    			<?php
    			while($v_laporan_permintaan = mysql_fetch_array($result)){
				$no++;
				if($n==0) {$warna="";$n++;} else {$warna="#dedee";$n--;}
				?>
    			
				<tr valign="top"bgcolor="">
    				<td><?php echo $no;?>.</td>
					<td><?php echo $v_laporan_permintaan[TglTransaksi];?></td>
					<td><?php echo $v_laporan_permintaan[Keterangan];?></td>
					<td><?php echo $v_laporan_permintaan[NamaBarang];?></td>
					<td align="center"><?php echo $v_laporan_permintaan[Jumlah];?></td>
					
    			</tr>
				
				<?php
				$jml_permintaan=$jml_permintaan+$v_laporan_permintaan[Jumlah];
				?>
				
				
    			<?php }?>
				
				<tr align="center">
				<th colspan="4" class="th2">Jumlah</th>
				<th><?php echo $jml_permintaan;?></th>
				
				<?php
				if($jml_permintaan>=5)
				{ echo "<h2>TIDAK WAJAR</h2>";}
				else
				{ echo "<h2>WAJAR</h2>";}
				?>
				
				
    		<?php
			
    	}else{
    		echo 'DATA TIDAK DITEMUKAN!'; 
    	}
    }
    ?>
