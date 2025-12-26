<?php
defined('BASEPATH') OR exit('No direct script access allowed');

date_default_timezone_set("Asia/Jakarta");

class Login extends CI_Controller{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Ppdb', 'm_ppdb');
    }
	
	private function header($data){
		$this->load->view('_template/header', $data);
	}

    //index
    public function index(){
        if($this->session->status){
            redirect('');
        }
		$data['title'] = 'Halaman Awal';
		$data['judul'] = 'PPDB Online';
		$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
		$data['introppdb'] = $this->m_ppdb->introppdb()->result();
		$data['carousel'] = $this->m_ppdb->carousel()->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		$data['jmlcowo'] = $this->m_ppdb->list_total_cowo()->num_rows();
		$data['jmlcewe'] = $this->m_ppdb->list_total_cewe()->num_rows();
		$data['jumlahcsiswa'] = $this->m_ppdb->calon_data_siswa()->num_rows();
		
		$this->header($data);
        $this->load->view('halaman-awal');
		$this->load->view('_template/footer');
    }
	
	public function calon_data_siswa(){
        if($this->session->status){
            redirect('');
        }
		$data['title'] = 'Calon Data Siswa';
		$data['judul'] = 'PPDB Online Pendaftar';
		$data['calon_data_siswa'] = $this->m_ppdb->calon_data_siswa()->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		
		$this->header($data);
        $this->load->view('calon_data_siswa');
		$this->load->view('_template/footer');
	}
	//Login
	public function actlogin(){
		$nisn = $this->input->post('nisn');
		$password = $this->input->post('password');
		$wherecalonsiswa = array('nis' => $nisn);
		$cek = $this->m_ppdb->login_csiswa($wherecalonsiswa);
		if ($cek->num_rows() > 0) {
			$d = $cek->row_array();
			if ($password == $d['password']) {
				# data session
				$data = [
					'id' => $d['id_siswa'],
					'nama' => $d['nama'],
					'email' => $d['email'],
					'id_terima' => $d['id_terima'],
					'status' => 'login'
				];
				$this->session->set_userdata($data);
				$this->session->set_flashdata('msg', '<div class="alert alert-success text-center">Login Berhasil !</div>');
				redirect('');
			}
			else{
				$this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">Login Gagal !<br/>Email / Password salah</div>');
				redirect('login');
			}
		}
		else{
			$this->session->set_flashdata('msg', '<div class="alert alert-danger text-center">Login Gagal !<br/>Email / Password salah</div>');
			redirect('login');
		}
	}
	
	//Daftar
	public function daftar(){
		if($this->session->status){
            redirect('');
        }
        
        $datapendaftaran = $this->m_ppdb->waktu_pendaftaran()->row();
        $waktu_sekarang = date('Y-m-d H:i:s', strtotime(date('Y-m-d H:i:s')));
        $waktu_buka = date('Y-m-d H:i:s', strtotime($datapendaftaran->dibuka));
        $waktu_tutup = date('Y-m-d H:i:s', strtotime($datapendaftaran->ditutup));
    	if (($waktu_sekarang >= $waktu_buka) && ($waktu_sekarang <= $waktu_tutup)){
    		if ($this->uri->segment('2') == "0") {
    			if ($this->input->post('next-daftar') == 'Ke Tahap Selanjutnya'){
    				$data = $this->input->post();
    			}else {
    				redirect('daftar');
    			}
				$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
				$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
        		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
        		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();

    			
    			$wherecalonsiswa = array('nis' => $data['inputNISN']);
    			$cek = $this->m_ppdb->login_csiswa($wherecalonsiswa);
    			if ($cek->num_rows() > 0) {
    				$this->session->set_flashdata('msg','<div class="alert alert-danger text-center">Gagal.<br/> NISN Sudah ada dalam Database, Silakkan Login atau hubungi Panitia di Kolom bawah pada Web.</div>');
    				redirect('daftar');
    			}else{			
    				$data['title'] = 'Daftar Tahap A1';
    				$data['judul'] = 'PPDB Online Daftar';
    				$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
            		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
    				$this->header($data);
    				$this->load->view('daftar_0');
    				$this->load->view('_template/footer');
    			}
    		}else if ($this->uri->segment('2') == "1") {
    			if ($this->input->post('next-daftar') == 'Ke Tahap 2'){
    				$data = $this->input->post();
    			}else {
    				redirect('daftar');
    			}
				$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
				$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
        		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
        		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();

    			
    			$wherecalonsiswa = array('nis' => $data['inputNISN']);
    			$cek = $this->m_ppdb->login_csiswa($wherecalonsiswa);
    			if ($cek->num_rows() > 0) {
    				$this->session->set_flashdata('msg','<div class="alert alert-danger text-center">Gagal.<br/> NISN Sudah ada dalam Database, Silakkan Login atau hubungi Panitia di Kolom bawah pada Web.</div>');
    				redirect('daftar');
    			}else{			
    				$data['title'] = 'Daftar Tahap 2';
    				$data['judul'] = 'PPDB Online Daftar';
    				$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
    				$data['kotakab'] = $this->m_ppdb->kotakab()->result();
            		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
    				$this->header($data);
    				$this->load->view('daftar_1');
    				$this->load->view('_template/footer');
    			}
    		}else if ($this->uri->segment('2') == "2") {
    			if ($this->input->post('next-daftar') == 'Ke Tahap 3'){
    				$data = $this->input->post();
    			}else {
    				redirect('daftar');
    			}
    			
    			$data['title'] = 'Daftar Tahap 3';
    			$data['judul'] = 'PPDB Online Daftar';
    			$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
    			$data['kotakab'] = $this->m_ppdb->kotakab()->result();
    			$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
    			$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
        		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
        		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
        		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();

    			
    			$this->header($data);
    			$this->load->view('daftar_2');
    			$this->load->view('_template/footer');
    		}else if ($this->uri->segment('2') == "3") {
    			if ($this->input->post('next-daftar') == 'Simpan'){
    				$data = $this->input->post();
    			}else {
    				redirect('daftar');
    			}
    			
    			$data_thp_1['nama'] = $data['inputNama'];
    			$data_thp_1['nis'] = $data['inputNISN'];
    			$data_thp_1['kelas'] = '0';
    			$data_thp_1['id_terima'] = '1';
    			if (isset($data['inputEmail'])) {
    				$data_thp_1['email'] = $data['inputEmail'];
    			}
    			$data_thp_1['password'] = $data['inputPassword'];
    			if (isset($data['inputNohp'])) {
    				$data_thp_1['nohp'] = $data['inputNohp'];
    			}
    			$data_thp_2['jk'] = $data['inputJK'];
    			$data_thp_2['agama'] = $data['inputAgama'];
    			$data_thp_2['nama_asalsekolah'] = $data['inputAsalSekolah'];
    			$data_thp_2['anak_ke'] = $data['inputAnakKe'];
    			$data_thp_2['bersaudara'] = $data['inputBersaudara'];
    			$data_thp_2['tempat'] = $data['inputTempat'];
    			$data_thp_2['tanggal_lahir'] = $data['inputTanggalLahir'];
    			$data_thp_2['alamat'] = $data['inputAlamat'];
    			$data_thp_2['rt'] = $data['inputRT'];
    			$data_thp_2['rw'] = $data['inputRW'];
    			if (isset($data['inputHobi'])) {
    				$data_thp_2['hobi'] = $data['inputHobi'];
    			}
    			$data_thp_2['id_kota'] = $data['inputKotaKab'];
    			$data_thp_2['id_kecamatan'] = $data['inputKecamatan'];
    			$data_thp_2['id_desa'] = $data['inputKelurahan'];
    			$data_thp_2['jurpil'] = $data['inputJurusan'];
    			$data_thp_2['jurpilalt'] = $data['inputJurusanAlt'];
    			
    			$data_thp_3['nama_ayah'] = $data['inputNamaAyah'];
    			$data_thp_3['status_ayah'] = $data['inputStatusAyah'];
    			if (isset($data['inputPendTerAyah'])) {
    				$data_thp_3['pendidikan_terakhir_ayah'] = $data['inputPendTerAyah'];
    				$data_thp_3['pekerjaan_ayah'] = $data['inputPekerjaanAyah'];
    				$data_thp_3['penghasilan_ayah'] = $data['inputPenghasilanAyah'];
    				$data_thp_3['no_hp_ayah'] = $data['inputNoHpAyah'];
    			}
    			$data_thp_3['nama_ibu'] = $data['inputNamaIbu'];
    			$data_thp_3['status_ibu'] = $data['inputStatusIbu'];
    			if (isset($data['inputPendTerIbu'])) {
    				$data_thp_3['pendidikan_terakhir_ibu'] = $data['inputPendTerIbu'];
    				$data_thp_3['pekerjaan_ibu'] = $data['inputPekerjaanIbu'];
    				$data_thp_3['penghasilan_ibu'] = $data['inputPenghasilanIbu'];
    				$data_thp_3['no_hp_ibu'] = $data['inputNoHpIbu'];
    			}
    			if ($data['inputBertempatTinggal'] == '2') {
    				$data_thp_3['nama_wali'] = $data['inputNamaWali'];
    				$data_thp_3['pendidikan_terakhir_wali'] = $data['inputPendTerWali'];
    				$data_thp_3['pekerjaan_wali'] = $data['inputPekerjaanWali'];
    				$data_thp_3['penghasilan_wali'] = $data['inputPenghasilanWali'];
    				$data_thp_3['no_hp_wali'] = $data['inputNoHpWali'];
    			}
    			$wherecalonsiswa = array('nis' => $data['inputNISN']);
    			$cek = $this->m_ppdb->login_csiswa($wherecalonsiswa);
    			if ($cek->num_rows() > 0) {
    				$this->session->set_flashdata('msg','<div class="alert alert-danger text-center">Gagal.<br/> NISN Sudah ada dalam Database, Silakkan Login atau hubungi Panitia di Kolom bawah pada Web.</div>');
    				redirect('daftar');
				}else{
        			//initialize folder
        			if (!is_dir('../media/siswa/'.$data_thp_1['nis'])) {
        				mkdir('./../media/siswa/' . $data_thp_1['nis'], 0777, TRUE);
        			}
        			//initialize config upload
        			$config['upload_path'] = './../media/siswa/'.$data_thp_1['nis'];
        			$config['allowed_types'] = 'png|jpg|jpeg|pdf';
        			$config['max_size'] = '1024000';
        
        			//load library upload
        			if (!empty($_FILES['kk']['name'])) {
        				$name = $_FILES["kk"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'kk-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['kk'] = 'kk-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'kkupload');
        				$kk = $this->kkupload->do_upload('kk');
        			}
        			if (!empty($_FILES['skhun']['name'])) {
        				$name = $_FILES["skhun"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'skhun-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['skhun'] = 'skhun-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'skhunupload');
        				$skhun = $this->skhunupload->do_upload('skhun');
        			}
        			if (!empty($_FILES['ktpayah']['name'])) {
        				$name = $_FILES["ktpayah"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'ktpayah-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['ktpayah'] = 'ktpayah-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'ktpayahupload');
        				$ktpayah = $this->ktpayahupload->do_upload('ktpayah');
        			}
        			if (!empty($_FILES['ktpibu']['name'])) {
        				$name = $_FILES["ktpibu"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'ktpibu-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['ktpibu'] = 'ktpibu-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'ktpibuupload');
        				$ktpibu = $this->ktpibuupload->do_upload('ktpibu');
        			}
        			if (!empty($_FILES['ijazah']['name'])) {
        				$name = $_FILES["ijazah"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'ijazah-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['ijazah'] = 'ijazah-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'ijazahupload');
        				$ijazah = $this->ijazahupload->do_upload('ijazah');
        			}
        			if (!empty($_FILES['sktm']['name'])) {
        				$name = $_FILES["sktm"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'sktm-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['sktm'] = 'sktm-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'sktmupload');
        				$sktm = $this->sktmupload->do_upload('sktm');
        			}
        			if (!empty($_FILES['pasphoto']['name'])) {
        				$name = $_FILES["pasphoto"]["name"];
        				$ext = end((explode(".", $name)));
        				$config['file_name'] = 'pasphoto-'.$data_thp_1['nis'].'';
        				
        				$data_thp_4['pasphoto'] = 'pasphoto-'.$data_thp_1['nis'].'.'.$ext.'';
        				$this->load->library('upload', $config, 'pasphotoupload');
        				$pasphoto = $this->pasphotoupload->do_upload('pasphoto');
        			}
        			
        			$data_thp_5['tanggal_daftar'] = date('Y-m-d');

        			$data_id = $this->m_ppdb->last_siswa_id()->row();
        			$data_id_siswa['id_siswa'] = "id_siswa='".$data_id->id_siswa."'";
        			$this->m_ppdb->insert_csiswa('siswa', $data_thp_1);
        			
        			$this->m_ppdb->update_data('keterangan_siswa', $data_thp_2, $data_id_siswa['id_siswa']);
        			$this->m_ppdb->update_data('keterangan_siswa_ortu', $data_thp_3, $data_id_siswa['id_siswa']);
					if (isset($data_thp_4)){
						$this->m_ppdb->update_data('file_siswa', $data_thp_4, $data_id_siswa['id_siswa']);
        			}
        			$this->m_ppdb->update_data('keterangan_siswa_daftar', $data_thp_5, $data_id_siswa['id_siswa']);
        			$this->session->set_flashdata('msg','<div class="alert alert-success text-center">Daftar Berhasil!! Data sudah tersimpan.<br/> Silakan Login untuk Cetak Pendaftaran di menu Lihat Data.</div>');
        			redirect('halaman-awal');
    			}
    		}else {
			    $data['title'] = 'Daftar Tahap 1';
    			$data['judul'] = 'PPDB Online Daftar';
    			$data['sekolah'] = $this->m_ppdb->list_sekolah()->result();
			    $data['kotakab'] = $this->m_ppdb->kotakab()->result();
			    $data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
			    $data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
        		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
        		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
        		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();

    			
    			$this->header($data);
    			$this->load->view('daftar');
    			$this->load->view('_template/footer');
    		}
    	}else if($waktu_sekarang <= $waktu_buka){
    	    $this->session->set_flashdata('msg','<div class="alert alert-warning text-center">Pendaftaran belum dibuka<br/>Silakkan menunggu, pendaftaran di buka<br/>Tanggal '.$waktu_buka.' s/d '.$waktu_tutup.'</div>');
            redirect('halaman-awal');
		}else if($waktu_sekarang >= $waktu_tutup){
    	    $this->session->set_flashdata('msg','<div class="alert alert-danger text-center">Maaf, pendaftaran sudah di tutup.<br/>Silakkan hubungi Panitia</div>');
            redirect('halaman-awal');
		}
	}
	
	function get_kecamatan(){
        $id = $this->input->post('id');
        $data = $this->m_ppdb->kecamatan($id)->result();
        echo json_encode($data);
    }
	
	function get_desa(){
        $id = $this->input->post('id');
        $data = $this->m_ppdb->desa($id)->result();
        echo json_encode($data);
    }
	
	function FAQ(){
		$data['title'] = 'FAQ';
		$data['judul'] = 'PPDB Online FAQ';
		$data['FAQ'] = $this->m_ppdb->FAQ()->result();
		$data['list_panitia'] = $this->m_ppdb->list_panitia()->result();
		$data['waktu_pengumuman'] = $this->m_ppdb->waktu_pengumuman()->row();
		$data['waktu_pendaftaran'] = $this->m_ppdb->waktu_pendaftaran()->row();
		$data['waktu_daftarulang'] = $this->m_ppdb->waktu_daftarulang()->row();
		$data['waktu_mpls'] = $this->m_ppdb->waktu_mpls()->row();
		
		$this->header($data);
        $this->load->view('FAQ');
		$this->load->view('_template/footer');
	}
}
?>