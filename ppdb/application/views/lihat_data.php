<script src="<?= base_url('./../assets/adminlte/plugins/SimpleTableCellEditor/SimpleTableCellEditor.es6.min.js');?>"></script>
<script src="<?= base_url('./../assets/adminlte/plugins/bootstrap-filestyle/bootstrap-filestyle.min.js');?>"></script>

<section id="main-content">
	<div class="container">
		<div class="well well-lg">
			<div class="content head text-center">
			<h2>Data Calon Siswa</h2>
			<div class="garisbawah"></div>
			</div>
			<div class="content main">
				<div class="clearfix">
					<div class="alert alert-success" role="alert">
						<strong>**</strong> Data pada laman ini adalah hasil input formulir pada laman pendaftaran yang telah di isi sebelumnya.<br/>
						<strong>*</strong> Kamu juga bisa memperbaiki data kamu, jika sewaktu registrasi kamu salah mengisikan datamu.
					</div>
					<div class="row">
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table" id="datadiri">
									<thead>
										<tr>
											<th>A. Data Diri</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($datasiswa as $ds){ ?>
										<tr>
											<th scope="row">Nama</th>
											<td id="nama" class="editMe"><?= $ds->nama;?></td>
										</tr>
										<tr>
											<th scope="row">NISN</th>
											<td id="nis"><?= $ds->nis;?></td>
										</tr>
										<tr>
											<th scope="row">Asal Sekolah</th>
											<td id="nama_asalsekolah" class="editMe"><?= $ds->nama_asalsekolah;?></td>
										</tr>
										<tr>
											<th scope="row">Jenis Kelamin</th>
											<td id="jk" class="editMe"><?= $ds->jk;?></td>
										</tr>
										<tr>
											<th scope="row">Agama</th>
											<td id="agama" class="editMe"><?= $ds->agama;?></td>
										</tr>
										<tr>
											<th scope="row">Hobi</th>
											<td id="hobi" class="editMe"><?= $ds->hobi;?></td>
										</tr>
										<tr>
											<th scope="row">Anak Ke</th>
											<td id="anak_ke" class="editMe"><?= $ds->anak_ke;?></td>
										</tr>
										<tr>
											<th scope="row">Dari Bersaudara</th>
											<td id="bersaudara" class="editMe"><?= $ds->bersaudara;?></td>
										</tr>
										<tr>
											<th scope="row">Tempat Lahir</th>
											<td id="tempat" class="editMe"><?= $ds->tempat;?></td>
										</tr>
										<tr>
											<th scope="row">Tanggal Lahir</th>
											<td id="tanggal_lahir" class="editMe"><?= $ds->tanggal_lahir;?></td>
										</tr>
										<tr>
											<th scope="row">Alamat</th>
											<td id="alamat" class="editMe"><?= $ds->alamat;?></td>
										</tr>
										<tr>
											<th scope="row">RT</th>
											<td id="rt" class="editMe"><?= $ds->rt;?></td>
										</tr>
										<tr>
											<th scope="row">RW</th>
											<td id="rw" class="editMe"><?= $ds->rw;?></td>
										</tr>
										<tr>
											<th scope="row">Nomer Hp</th>
											<td id="nohp" class="editMe"><?= $ds->nohp;?></td>
										</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table" id="dataortu">
									<thead>
										<tr>
											<th>B. Data Orang Tua</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($datasiswa as $ds){ ?>
										<tr>
											<th scope="row">Nama Ayah</th>
											<td id="nama_ayah" class="editMe"><?= $ds->nama_ayah;?></td>
										</tr>
										<tr>
											<th scope="row">Status</th>
											<td id="status_ayah" class="editMe"><?= $ds->status_ayah;?></td>
										</tr>
										<tr>
											<th scope="row">Pendidikan Terakhir</th>
											<td id="pendidikan_terakhir_ayah" class="editMe"><?= $ds->pendidikan_terakhir_ayah;?></td>
										</tr>
										<tr>
											<th scope="row">Pekerjaan</th>
											<td id="pekerjaan_ayah" class="editMe"><?= $ds->pekerjaan_ayah;?></td>
										</tr>
										<tr>
											<th scope="row">Penghasilan</th>
											<td id="penghasilan_ayah" class="editMe"><?= $ds->penghasilan_ayah;?></td>
										</tr>
										<tr>
											<th scope="row">Nomor Hp</th>
											<td id="no_hp_ayah" class="editMe"><?= $ds->no_hp_ayah;?></td>
										</tr>
										<tr>
											<th scope="row"></th>
											<td></td>
										</tr>
										<tr>
											<th scope="row">Nama Ibu</th>
											<td id="nama_ibu" class="editMe"><?= $ds->nama_ibu;?></td>
										</tr>
										<tr>
											<th scope="row">Status</th>
											<td id="status_ibu" class="editMe"><?= $ds->status_ibu;?></td>
										</tr>
										<tr>
											<th scope="row">Pendidikan Terakhir</th>
											<td id="pendidikan_terakhir_ibu" class="editMe"><?= $ds->pendidikan_terakhir_ibu;?></td>
										</tr>
										<tr>
											<th scope="row">Pekerjaan</th>
											<td id="pekerjaan_ibu" class="editMe"><?= $ds->pekerjaan_ibu;?></td>
										</tr>
										<tr>
											<th scope="row">Penghasilan</th>
											<td id="penghasilan_ibu" class="editMe"><?= $ds->penghasilan_ibu;?></td>
										</tr>
										<tr>
											<th scope="row">Nomor Hp</th>
											<td id="no_hp_ibu" class="editMe"><?= $ds->no_hp_ibu;?></td>
										</tr>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="row">
						<?php
						foreach($datasiswa as $ds){ 
							if (isset($ds->nama_wali)) {
						?>
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table" id="datawali">
									<thead>
										<tr>
											<th>C. Data Wali</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<th scope="row">Nama Wali</th>
											<td id="nama_wali" class="editMe"><?= $ds->nama_wali;?></td>
										</tr>
										<tr>
											<th scope="row">Pendidikan Terakhir</th>
											<td id="pendidikan_terakhir_wali" class="editMe"><?= $ds->pendidikan_terakhir_wali;?></td>
										</tr>
										<tr>
											<th scope="row">Pekerjaan</th>
											<td id="pekerjaan_wali" class="editMe"><?= $ds->pekerjaan_wali;?></td>
										</tr>
										<tr>
											<th scope="row">Penghasilan</th>
											<td id="penghasilan_wali" class="editMe"><?= $ds->penghasilan_wali;?></td>
										</tr>
										<tr>
											<th scope="row">Nomor Hp</th>
											<td id="no_hp_wali" class="editMe"><?= $ds->no_hp_wali;?></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
							<?php }else{
							?>
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table" id="datawali">
									<thead>
										<tr>
											<th>C. Data Wali</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<th scope="row">Siswa Tidak Ber Wali</th>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<?php }} ?>
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table" id="datalain2">
									<thead>
										<tr>
											<th>D. Data Lain-lain</th>
										</tr>
									</thead>
									<tbody>
										<?php
										foreach($datasiswa as $ds){ ?>
										<tr>
											<th scope="row">Email</th>
											<td id="email" class="editMe"><?= $ds->email;?></td>
										</tr>
										<tr>
											<th scope="row">Password</th>
											<td id="password" class="editMe"><?= $ds->password;?></td>
										</tr>
										<tr>
											<th scope="row"></th>
											<td>Ukuran Maksimal Upload : 1MB</td>
										</tr>
										<form action="<?php echo base_url();?>ppdb/edit_data_file" method="post" enctype="multipart/form-data">
										<input type="hidden" name="inputNISN" value="<?= $ds->nis;?>">
										<input type="hidden" name="inputID" value="<?= $this->session->id;?>">
										<tr>
											<th scope="row">Status Ijazah</th>
											<td><input type="file" name="ijazah" id="ijazah"><em><?php if(!isset($ds->ijazah)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->ijazah;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status SKHUN</th>
											<td><input type="file" name="skhun" id="skhun"><em><?php if(!isset($ds->skhun)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->skhun;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status KTP Ayah</th>
											<td><input type="file" name="ktpayah" id="ktpayah"><em><?php if(!isset($ds->ktpayah)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->ktpayah;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status KTP Ibu</th>
											<td><input type="file" name="ktpibu" id="ktpibu"><em><?php if(!isset($ds->ktpibu)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->ktpibu;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status KK</th>
											<td><input type="file" name="kk" id="kk"><em><?php if(!isset($ds->kk)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->kk;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status SKTM</th>
											<td><input type="file" name="sktm" id="sktm"><em><?php if(!isset($ds->sktm)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->sktm;}?></em></td>
										</tr>
										<tr>
											<th scope="row">Status PAS Photo</th>
											<td><input type="file" name="pasphoto" id="pasphoto"><em><?php if(!isset($ds->pasphoto)){ echo 'Belum Upload';}else{echo 'Sudah Upload : '.$ds->pasphoto;}?></em></td>
										</tr>
										</form>
										<?php } ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6 col-sm-3">
							<div class="bs-example" data-example-id="contextual-table">
								<table class="table">
									<thead>
										<tr>
											<th>E. Aksi</th>
										</tr>
									</thead>
									<tbody>
										<tr>
											<th scope="row">Edit Data</th>
											<td><button id="edit_data" class="btn btn-warning btn-block">Edit</button></td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script>
$(document).ready(function() {
<?php
foreach($datasiswa as $ds) { 
	if ($ds->id_terima != '2') {
?>
	datadiri = new SimpleTableCellEditor("datadiri");
	dataortu = new SimpleTableCellEditor("dataortu");
	datawali = new SimpleTableCellEditor("datawali");
	datalain2 = new SimpleTableCellEditor("datalain2");
	datadiri.SetEditableClass("editMe");
	dataortu.SetEditableClass("editMe");
	datawali.SetEditableClass("editMe");
	datalain2.SetEditableClass("editMe");

	$('#datadiri').on("cell:edited", function (event) {
	console.log(`'${event.oldValue}' changed to '${event.newValue}'`);
	});

	$('#dataortu').on("cell:edited", function (event) {
	console.log(`'${event.oldValue}' changed to '${event.newValue}'`);
	});

	$('#datawali').on("cell:edited", function (event) {
	console.log(`'${event.oldValue}' changed to '${event.newValue}'`);
	});

	$('#datalain2').on("cell:edited", function (event) {
	console.log(`'${event.oldValue}' changed to '${event.newValue}'`);
	});
	
	
	$('input[type=file]').change(function() { 
    // select the form and submit
		$('form').submit();
	});
	
	
	$('#edit_data').click(function(){
		var nama=document.getElementById("nama").innerHTML;
		var nis=document.getElementById("nis").innerHTML;
		var nama_asalsekolah=document.getElementById("nama_asalsekolah").innerHTML;
		var jk=document.getElementById("jk").innerHTML;
		var agama=document.getElementById("agama").innerHTML;
		var hobi=document.getElementById("hobi").innerHTML;
		var anak_ke=document.getElementById("anak_ke").innerHTML;
		var bersaudara=document.getElementById("bersaudara").innerHTML;
		var tempat=document.getElementById("tempat").innerHTML;
		var tanggal_lahir=document.getElementById("tanggal_lahir").innerHTML;
		var alamat=document.getElementById("alamat").innerHTML;
		var rt=document.getElementById("rt").innerHTML;
		var rw=document.getElementById("rw").innerHTML;
		var nohp=document.getElementById("nohp").innerHTML;
		
		var nama_ayah=document.getElementById("nama_ayah").innerHTML;
		var status_ayah=document.getElementById("status_ayah").innerHTML;
		var pendidikan_terakhir_ayah=document.getElementById("pendidikan_terakhir_ayah").innerHTML;
		var pekerjaan_ayah=document.getElementById("pekerjaan_ayah").innerHTML;
		var penghasilan_ayah=document.getElementById("penghasilan_ayah").innerHTML;
		var no_hp_ayah=document.getElementById("no_hp_ayah").innerHTML;
		var nama_ibu=document.getElementById("nama_ibu").innerHTML;
		var status_ibu=document.getElementById("status_ibu").innerHTML;
		var pendidikan_terakhir_ibu=document.getElementById("pendidikan_terakhir_ibu").innerHTML;
		var pekerjaan_ibu=document.getElementById("pekerjaan_ibu").innerHTML;
		var penghasilan_ibu=document.getElementById("penghasilan_ibu").innerHTML;
		var no_hp_ibu=document.getElementById("no_hp_ibu").innerHTML;
		
		var email=document.getElementById("email").innerHTML;
		var password=document.getElementById("password").innerHTML;
		
		<?php
		foreach($datasiswa as $ds){ 
			if (isset($ds->nama_wali)) {
		?>
		var nama_wali=document.getElementById("nama_wali").innerHTML;
		var pendidikan_terakhir_wali=document.getElementById("pendidikan_terakhir_wali").innerHTML;
		var pekerjaan_wali=document.getElementById("pekerjaan_wali").innerHTML;
		var penghasilan_wali=document.getElementById("penghasilan_wali").innerHTML;
		var no_hp_wali=document.getElementById("no_hp_wali").innerHTML;
		<?php
			}
		}
		?>
		$.ajax({
			url : "<?php echo base_url();?>/ppdb/edit_data",
			method : "POST",
			data : { id_siswa: '<?= $this->session->id;?>', nama: nama, nis: nis, nama_asalsekolah: nama_asalsekolah, jk: jk, agama: agama, hobi: hobi, anak_ke: anak_ke, bersaudara: bersaudara, tempat: tempat, tanggal_lahir: tanggal_lahir, alamat: alamat, rt: rt, rw: rw, nohp: nohp, nama_ayah: nama_ayah, status_ayah: status_ayah, pendidikan_terakhir_ayah: pendidikan_terakhir_ayah, pekerjaan_ayah: pekerjaan_ayah, penghasilan_ayah: penghasilan_ayah, no_hp_ayah: no_hp_ayah, nama_ibu: nama_ibu, status_ibu: status_ibu, pendidikan_terakhir_ibu: pendidikan_terakhir_ibu, pekerjaan_ibu: pekerjaan_ibu, penghasilan_ibu: penghasilan_ibu, no_hp_ibu: no_hp_ibu, <?php
		foreach($datasiswa as $ds){ 
			if (isset($ds->nama_wali)) {
		?>ada_wali: '1', nama_wali: nama_wali, pendidikan_terakhir_wali: pendidikan_terakhir_wali, pekerjaan_wali: pekerjaan_wali, penghasilan_wali: penghasilan_wali, no_hp_wali: no_hp_wali, <?php }else { echo "ada_wali: '0', ";}}?>email: email, password: password },
			async : false,
			dataType : 'json',
			success: function(data){
				alert('success');
			},
			error: function(data){
				document.getElementById("modalpemberitahuan").innerHTML = '<div class="alert alert-success text-center">Update Berhasil!! Data baru sudah tersimpan.<br/> Silakan cetak jika data sudah benar.</div>';
				$('#messageModal').modal('show');
			}
		});
	});
<?php
	}else {
?>
	$('#edit_data').click(function(){
		document.getElementById("modalpemberitahuan").innerHTML = '<div class="alert alert-danger text-center">Stop, Status Anda Sudah di terima.<br/> Untuk mengedit data, silakan hubungi Panitia PPDB.</div>';
		$('#messageModal').modal('show');
	});
<?php
	}
}
?>
});
$(function() {
	$('#ijazah').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#skhun').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#ktpayah').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#ktpibu').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#kk').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#sktm').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
	$('#pasphoto').filestyle({
		htmlIcon : '<span class="fa fa-file"></span> ',
		text : 'Pilih File',
		btnClass : 'btn-primary',
		dragdrop: false
	});
});
</script>

