
<!-- Select -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/bootstrap-select/bootstrap-select.min.css');?>">
<script>
$(function() {
	$('.inputJurusan').selectpicker();
	$('.inputJurusanAlt').selectpicker();
});
</script>
<script src="<?= base_url('./../assets/adminlte/plugins/bootstrap-select/bootstrap-select.min.js');?>"></script>
<section id="main-content">
	<div class="container">
		<div class="well well-lg">
			<div class="content head text-center">
			<h2>Pendaftaran Siswa Baru di <?php foreach($sekolah as $sk){ echo $sk->nama_sekolah; } ?></h2>
			<div class="garisbawah"></div>
			</div>
			<div class="content main">
				<div class="clearfix">
					<h3>A1. Data Jurusan</h3>
					<form class="form-signin form-horizontal" action="<?=base_url('daftar/1');?>" method="post">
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
						?>
						<div class="form-group row">
							<label for="inputJurusan" class="col-sm-2 control-label">Jurusan Pilihan :</label>
							<div class="col-sm-2">						
								<select class="form-control inputJurusan" name="inputJurusan" id="inputJurusan" data-live-search="false">
									<option value="0">Teknik Komputer dan Jaringan</option>
									<option value="1">Teknik Sepeda Motor</option>
									<option value="2">Teknik Kendaraan Ringan</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputJurusanAlt" class="col-sm-2 control-label">Jurusan Alternatif Pilihan :</label>
							<div class="col-sm-2">						
								<select class="form-control inputJurusanAlt" name="inputJurusanAlt" id="inputJurusanAlt" data-live-search="false">
									<option value="0">Teknik Komputer dan Jaringan</option>
									<option value="1">Teknik Sepeda Motor</option>
									<option value="2">Teknik Kendaraan Ringan</option>
								</select>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-offset-2 col-sm-2">
								<input class="btn btn-primary btn-block" id="next-daftar" name="next-daftar" type="submit" value="Ke Tahap 2" />
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
$(document).ready(function() {
	$('#next-daftar').click(function(){
		if ($('#inputJurusan').val() == $('#inputJurusanAlt').val()){
			document.getElementById("modalpemberitahuan").innerHTML = '<div class="alert alert-danger text-center">Maaf, Jurusan dan Jurusan Alternatif Harus Berbeda !<br/> Harap Perbaiki untuk melanjutkan.</div>';
			$('#messageModal').modal('show');
			return false;
		}
	});
});
</script>