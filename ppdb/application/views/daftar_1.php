
<!-- Select -->
<link rel="stylesheet" href="<?= base_url('./../assets/adminlte/plugins/bootstrap-select/bootstrap-select.min.css');?>">
<script>
$(function() {
	$('.inputStatusAyah').selectpicker();
	$('.inputPendTerAyah').selectpicker();
	$('.inputPenghasilanAyah').selectpicker();
	$('.inputStatusIbu').selectpicker();
	$('.inputPendTerIbu').selectpicker();
	$('.inputPenghasilanIbu').selectpicker();
	$('.inputPendTerWali').selectpicker();
	$('.inputPenghasilanWali').selectpicker();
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
					<h3>B. Data Orang Tua</h3>
					<form class="form-signin form-horizontal" action="<?=base_url('daftar/2');?>" method="post">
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
						?>
						<div class="form-group row">
							<label for="inputNamaAyah" class="col-sm-2 control-label">Nama Ayah :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNamaAyah" name="inputNamaAyah" class="form-control" placeholder="Nama Lengkap Ayah" autofocus required>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputStatusAyah" class="col-sm-2 control-label">Status :</label>
							<div class="col-sm-2">						
								<select class="form-control inputStatusAyah" name="inputStatusAyah" data-live-search="false">
									<option value="Masih Ada">Masih Ada</option>
									<option value="Meninggal">Meninggal</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPendTerAyah" class="col-sm-2 control-label">Pendidikan Ayah :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPendTerAyah" name="inputPendTerAyah" data-live-search="false">
									<option value="Tidak Sekolah">Tidak Sekolah</option>
									<option value="SD">SD</option>
									<option value="SMP/MTs">SMP/MTs</option>
									<option value="SMA/MA/SMK">SMA/MA/SMK</option>
									<option value="D1">D1</option>
									<option value="D2">D2</option>
									<option value="D3">D3</option>
									<option value="D4/S1">D4/S1</option>
									<option value="S2">S2</option>
									<option value="S3">S3</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPekerjaanAyah" class="col-sm-2 control-label">Pekerjaan Ayah :</label>
							<div class="col-sm-10">
								<input type="text" id="inputPekerjaanAyah" name="inputPekerjaanAyah" class="form-control" placeholder="Pekerjaan Ayah" maxlength="40" autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPenghasilanAyah" class="col-sm-2 control-label">Penghasilan Ayah :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPenghasilanAyah" name="inputPenghasilanAyah" data-live-search="false">
									<option value="Kurang dari 500rb">Kurang dari 500rb</option>
									<option value="500rb - 1Jt">500rb - 1Jt</option>
									<option value="1Jt - 3Jt">1Jt - 3Jt</option>
									<option value="3Jt - 5Jt">3Jt - 5Jt</option>
									<option value="5Jt - 10Jt">5Jt - 10Jt</option>
									<option value="Lebih dari 10Jt">Lebih dari 10Jt</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNoHpAyah" class="col-sm-2 control-label">No. Kontak/HP/Whatsapp :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNoHpAyah" name="inputNoHpAyah" class="form-control" placeholder="08XXXXXXXXXX" maxlength="14" onkeypress="return isNumber(event)"autofocus>
							</div>
						</div>
						<div class="clearfix"></div>
						<br><br>
						<div class="form-group row">
							<label for="inputNamaIbu" class="col-sm-2 control-label">Nama Ibu :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNamaIbu" name="inputNamaIbu" class="form-control" placeholder="Nama Lengkap Ibu" required autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputStatusIbu" class="col-sm-2 control-label">Status :</label>
							<div class="col-sm-2">						
								<select class="form-control inputStatusIbu" name="inputStatusIbu" data-live-search="false">
									<option value="Masih Ada">Masih Ada</option>
									<option value="Meninggal">Meninggal</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPendTerIbu" class="col-sm-2 control-label">Pendidikan Ibu :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPendTerIbu" name="inputPendTerIbu" data-live-search="false">
									<option value="Tidak Sekolah">Tidak Sekolah</option>
									<option value="SD">SD</option>
									<option value="SMP/MTs">SMP/MTs</option>
									<option value="SMA/MA/SMK">SMA/MA/SMK</option>
									<option value="D1">D1</option>
									<option value="D2">D2</option>
									<option value="D3">D3</option>
									<option value="D4/S1">D4/S1</option>
									<option value="S2">S2</option>
									<option value="S3">S3</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPekerjaanIbu" class="col-sm-2 control-label">Pekerjaan Ibu :</label>
							<div class="col-sm-10">
								<input type="text" id="inputPekerjaanIbu" name="inputPekerjaanIbu" class="form-control" placeholder="Pekerjaan Ibu" maxlength="40" required autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPenghasilanIbu" class="col-sm-2 control-label">Penghasilan Ibu :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPenghasilanIbu" name="inputPenghasilanIbu" data-live-search="false">
									<option value="Kurang dari 500rb">Kurang dari 500rb</option>
									<option value="500rb - 1Jt">500rb - 1Jt</option>
									<option value="1Jt - 3Jt">1Jt - 3Jt</option>
									<option value="3Jt - 5Jt">3Jt - 5Jt</option>
									<option value="5Jt - 10Jt">5Jt - 10Jt</option>
									<option value="Lebih dari 10Jt">Lebih dari 10Jt</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNoHpIbu" class="col-sm-2 control-label">No. Kontak/HP/Whatsapp :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNoHpIbu" name="inputNoHpIbu" class="form-control" placeholder="08XXXXXXXXXX" maxlength="14" onkeypress="return isNumber(event)" autofocus>
							</div>
						</div>
						<?php
						if ($inputBertempatTinggal == '2') {
						?>
						<div class="clearfix"></div>
						<br><br>
						<div class="form-group row">
							<label for="inputNamaWali" class="col-sm-2 control-label">Nama Wali :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNamaWali" name="inputNamaWali" class="form-control" placeholder="Nama Lengkap Wali" autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPendTerWali" class="col-sm-2 control-label">Pendidikan Wali :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPendTerWali" name="inputPendTerWali" data-live-search="false">
									<option value="Tidak Sekolah">Tidak Sekolah</option>
									<option value="SD">SD</option>
									<option value="SMP/MTs">SMP/MTs</option>
									<option value="SMA/MA/SMK">SMA/MA/SMK</option>
									<option value="D1">D1</option>
									<option value="D2">D2</option>
									<option value="D3">D3</option>
									<option value="D4/S1">D4/S1</option>
									<option value="S2">S2</option>
									<option value="S3">S3</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPekerjaanWali" class="col-sm-2 control-label">Pekerjaan Wali :</label>
							<div class="col-sm-10">
								<input type="text" id="inputPekerjaanWali" name="inputPekerjaanWali" class="form-control" placeholder="Pekerjaan Wali" maxlength="40" autofocus>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputPenghasilanWali" class="col-sm-2 control-label">Penghasilan Wali :</label>
							<div class="col-sm-2">						
								<select class="form-control inputPenghasilanWali" name="inputPenghasilanWali" data-live-search="false">
									<option value="Kurang dari 500rb">Kurang dari 500rb</option>
									<option value="500rb - 1Jt">500rb - 1Jt</option>
									<option value="1Jt - 3Jt">1Jt - 3Jt</option>
									<option value="3Jt - 5Jt">3Jt - 5Jt</option>
									<option value="5Jt - 10Jt">5Jt - 10Jt</option>
									<option value="Lebih dari 10Jt">Lebih dari 10Jt</option>
								</select>
							</div>
						</div>
						<div class="form-group row">
							<label for="inputNoHpWali" class="col-sm-2 control-label">No. Kontak/HP/Whatsapp :</label>
							<div class="col-sm-10">
								<input type="text" id="inputNoHpWali" name="inputNoHpWali" class="form-control" placeholder="08XXXXXXXXXX" maxlength="14" onkeypress="return isNumber(event)" autofocus>
							</div>
						</div>
						<?php } ?>
						<div class="row">
							<div class="col-sm-offset-2 col-sm-2">
								<input class="btn btn-primary btn-block" name="next-daftar" type="submit" value="Ke Tahap 3" />
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
$(document).ready(function(){
	$('.inputStatusAyah').change(function() {
		if(this.value == "Meninggal") {
			$('select[name=inputPendTerAyah],input[name=inputPekerjaanAyah],select[name=inputPenghasilanAyah],input[name=inputNoHpAyah]').prop("disabled", true);
		}else if(this.value == "Masih Ada") {
			$('select[name=inputPendTerAyah],input[name=inputPekerjaanAyah],select[name=inputPenghasilanAyah],input[name=inputNoHpAyah]').prop("disabled", false);
		}
	});
	$('.inputStatusIbu').change(function() {
		if(this.value == "Meninggal") {
			$('select[name=inputPendTerIbu],input[name=inputPekerjaanIbu],select[name=inputPenghasilanIbu],input[name=inputNoHpIbu]').prop("disabled", true);
		}else if(this.value == "Masih Ada") {
			$('select[name=inputPendTerIbu],input[name=inputPekerjaanIbu],select[name=inputPenghasilanIbu],input[name=inputNoHpIbu]').prop("disabled", false);
		}
	});
});
</script>