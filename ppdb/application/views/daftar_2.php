<script src="<?= base_url('./../assets/adminlte/plugins/bootstrap-filestyle/bootstrap-filestyle.min.js');?>"></script>
<section id="main-content">
	<div class="container">
		<div class="well well-lg">
			<div class="content head text-center">
			<h2>Pendaftaran Siswa Baru di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h2>
			<div class="garisbawah"></div>
			</div>
			<div class="content main">
				<div class="clearfix">
					<h3>C. Upload Berkas</h3>
					<form class="form-signin form-horizontal" action="<?=base_url('daftar/3');?>" method="post" enctype="multipart/form-data">
						<?php
						echo '<input type="hidden" name="inputNama" value="'.$inputNama.'">';
						echo '<input type="hidden" name="inputNISN" value="'.$inputNISN.'">';
						echo '<input type="hidden" name="inputAsalSekolah" value="'.$inputAsalSekolah.'">';
						echo '<input type="hidden" name="inputJK" value="'.$inputJK.'">';
						echo '<input type="hidden" name="inputTempat" value="'.$inputTempat.'">';
						echo '<input type="hidden" name="inputTanggalLahir" value="'.$inputTanggalLahir.'">';
						if(isset($inputHobi)) {
							echo '<input type="hidden" name="inputHobi" value="'.$inputHobi.'">';
						}
						echo '<input type="hidden" name="inputAgama" value="'.$inputAgama.'">';
						echo '<input type="hidden" name="inputAnakKe" value="'.$inputAnakKe.'">';
						echo '<input type="hidden" name="inputBersaudara" value="'.$inputBersaudara.'">';
						echo '<input type="hidden" name="inputAlamat" value="'.$inputAlamat.'">';
						echo '<input type="hidden" name="inputRT" value="'.sprintf("%'03d", $inputRT).'">';
						echo '<input type="hidden" name="inputRW" value="'.sprintf("%'03d", $inputRW).'">';
						echo '<input type="hidden" name="inputKotaKab" value="'.$inputKotaKab.'">';
						echo '<input type="hidden" name="inputKecamatan" value="'.$inputKecamatan.'">';
						echo '<input type="hidden" name="inputKelurahan" value="'.$inputKelurahan.'">';
						if(isset($inputNohp)) {
							echo '<input type="hidden" name="inputNohp" value="'.$inputNohp.'">';
						}
						if(isset($inputEmail)) {
							echo '<input type="hidden" name="inputEmail" value="'.$inputEmail.'">';
						}
						echo '<input type="hidden" name="inputBertempatTinggal" value="'.$inputBertempatTinggal.'">';
						echo '<input type="hidden" name="inputJurusan" value="'.$inputJurusan.'">';
						echo '<input type="hidden" name="inputJurusanAlt" value="'.$inputJurusanAlt.'">';
						echo '<input type="hidden" name="inputNamaAyah" value="'.$inputNamaAyah.'">';
						echo '<input type="hidden" name="inputStatusAyah" value="'.$inputStatusAyah.'">';
						if(isset($inputPendTerAyah)) {
							echo '<input type="hidden" name="inputPendTerAyah" value="'.$inputPendTerAyah.'">';
							echo '<input type="hidden" name="inputPekerjaanAyah" value="'.$inputPekerjaanAyah.'">';
							echo '<input type="hidden" name="inputPenghasilanAyah" value="'.$inputPenghasilanAyah.'">';
							echo '<input type="hidden" name="inputNoHpAyah" value="'.$inputNoHpAyah.'">';
						}
						echo '<input type="hidden" name="inputNamaIbu" value="'.$inputNamaIbu.'">';
						echo '<input type="hidden" name="inputStatusIbu" value="'.$inputStatusIbu.'">';
						if(isset($inputPendTerIbu)) {
							echo '<input type="hidden" name="inputPendTerIbu" value="'.$inputPendTerIbu.'">';
							echo '<input type="hidden" name="inputPekerjaanIbu" value="'.$inputPekerjaanIbu.'">';
							echo '<input type="hidden" name="inputPenghasilanIbu" value="'.$inputPenghasilanIbu.'">';
							echo '<input type="hidden" name="inputNoHpIbu" value="'.$inputNoHpIbu.'">';
						}
						if ($inputBertempatTinggal == '2') {
							echo '<input type="hidden" name="inputNamaWali" value="'.$inputNamaWali.'">';
							echo '<input type="hidden" name="inputPendTerWali" value="'.$inputPendTerWali.'">';
							echo '<input type="hidden" name="inputPekerjaanWali" value="'.$inputPekerjaanWali.'">';
							echo '<input type="hidden" name="inputPenghasilanWali" value="'.$inputPenghasilanWali.'">';
							echo '<input type="hidden" name="inputNoHpWali" value="'.$inputNoHpWali.'">';
						}
						?>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">Ijazah :</label>
							<div class="col-sm-3">
								<input type="file" name="ijazah" id="ijazah"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">SKHUN :</label>
							<div class="col-sm-3">
								<input type="file" name="skhun" id="skhun"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">KTP Ayah :</label>
							<div class="col-sm-3">
								<input type="file" name="ktpayah" id="ktpayah"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">KTP Ibu :</label>
							<div class="col-sm-3">
								<input type="file" name="ktpibu" id="ktpibu"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">SKTM :</label>
							<div class="col-sm-3">
								<input type="file" name="sktm" id="sktm"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPasPhoto" class="col-sm-2 control-label">Pas Photo :</label>
							<div class="col-sm-3">
								<input type="file" name="pasphoto" id="pasphoto"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">Kartu Keluarga :</label>
							<div class="col-sm-3">
								<input type="file" name="kk" id="kk"><em>*Tidak Wajib</em>
							</div>
						</div>
						<div class="clearfix"></div>
						<br/><br/>
						<h3>D. Password Login</h3>
						<div class="form-group row">
							<label for="inputPassword" class="col-sm-2 control-label">Password :</label>
							<div class="col-sm-10">
								<input type="text" id="inputPassword" name="inputPassword" class="form-control" placeholder="Password" maxlength="60" required autofocus>
								<em>Akan di gunakan untuk Passowrd Saat Login</em>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-offset-2 col-sm-2">
								<input class="btn btn-primary btn-block" name="next-daftar" id="simpan-daftar" type="submit" value="Simpan" />
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
//$(document).ready(function(){
//	if ($('#kk').get(0).files.length === 0) {
//		console.log("No files selected.");
//	}
//});
//$(document).ready(function() {
//    $('#simpan-daftar').bind("click",function() 
//    { 
//        var kk = $('#kk').val(); 
//        if(kk=='') 
//        { 
//			$('#modalpemberitahuan').html('<div class="alert alert-warning text-center">Kartu Keluarga Wajib di sertakan di upload.</div>');
//			$('#messageModal').modal('show');
//			return false; 
//        }else{
//			return true; 
//		}
//    }); 
//});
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