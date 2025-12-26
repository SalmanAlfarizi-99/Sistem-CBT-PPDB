<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use \Mpdf\Mpdf;

date_default_timezone_set("Asia/Jakarta");

class Admin extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	function __construct()
	{
		parent::__construct();
        $this->db->query('SET time_zone="+7:00"');
		if(!$this->session->status){
			redirect('login');
		}
		$this->load->model('M_Admin', 'm_admin');
	}

	//Header
	private function header($data){
		//admin
		// if ($this->session->status == 'admin') {
			# code...
			$data['perkelas'] = $this->m_admin->perkelas()->result();
		// }
		// Guru
		// if ($this->session->status == 'guru') {
			// # code...
			// $guru = $this->session->id;
			// $data['perkelas'] = $this->m_admin->perkelas_g($guru)->result();
		// }
		//$data['perkelas'] = $this->m_admin->perkelas()->result();

		$this->load->view('template/header', $data);
	}

	//Logout
	public function logout(){
		$this->session->sess_destroy();
		redirect('login');
	}

	//Index
	public function index(){
		//Cek Password Guru
		if($this->session->status == 'guru'){
			$where = array(
				'id_guru' => $this->session->id
			);
			$data['passwdguru'] = $this->m_admin->cek_passwd_guru($where)->row_array();
		}

		$data['jmlmapel'] = $this->m_admin->list_mapel()->num_rows();
		$data['jmlsiswa'] = $this->m_admin->list_siswa()->num_rows();
		$data['jmljurusan'] = $this->m_admin->list_jurusan()->num_rows();
		$data['jmlkelas'] = $this->m_admin->list_kelas()->num_rows();
		
		//ppdb
		$data['jmlcowo'] = $this->m_admin->list_total_cowo()->num_rows();
		$data['jmlcewe'] = $this->m_admin->list_total_cewe()->num_rows();
		$data['jmlhariini'] = $this->m_admin->list_hariini()->num_rows();
		$data['jmlkeseluruhan'] = $this->m_admin->lihat_csiswa()->num_rows();

		$data['title'] = 'Dashboard';

		$this->header($data);
		$this->load->view('utama');
		$this->load->view('template/footer');
	}

	// Guru
	public function guru(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data['title'] = 'Guru';
		$data['guru'] = $this->m_admin->list_guru()->result();
		$data['listmapel'] = $this->m_admin->list_mapel()->result();

		$this->header($data);
		$this->load->view('guru');
		$this->load->view('template/footer');
	}
	public function tambah_guru(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data = $this->input->post();
		$data['mapel'] = implode(",", $data['mapel']);
		$this->m_admin->insert_guru('guru', $data);
		redirect('guru');
	}
	public function edit_guru($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data = $this->input->post();
		$data['mapel'] = implode(",", $data['mapel']);
		$where = array('id_guru' => $id);
		$this->m_admin->update_guru($where, 'guru', $data);
		redirect('guru');
	}
	public function hapus_guru($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$where = array('id_guru' => $id);
		$this->m_admin->delete_guru($where, 'guru');
		redirect('guru');
	}
	public function hapus_bnyk_guru(){
	    if($this->session->status == 'admin'){
			$id_guru = $this->input->post('id_guru');
    		$count = count($id_guru);
    		for ($i = 0;$i < $count;$i++) {

				$where = array('id_guru' => $id_guru[$i]);
				$this->m_admin->delete_guru($where, 'guru');
			}
		echo '1';
		}
	}

	//Mapel
	public function mapel(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data['title'] = 'Mata Pelajaran';

		$data['mapel'] = $this->m_admin->list_mapel()->result();

		$this->header($data);
		$this->load->view('mapel');
		$this->load->view('template/footer');
	}
	public function tambah_mapel(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$mapel = $this->input->post('mapel');
		$data = array('mapel' => $mapel);
		$this->m_admin->insert_mapel('mapel', $data);
		redirect('mapel');
	}
	public function edit_mapel($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$mapel = $this->input->post('mapel');
		$where = array('id_mapel' => $id);
		$data = array('mapel' => $mapel);
		$this->m_admin->update_mapel($where, 'mapel', $data);
		redirect('mapel');
	}
	public function hapus_mapel($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		// $scan = glob('./../media/soal/*/*/*/'.$id);
		//rmdir($scan);
		$where = array('id_mapel' => $id);
		$this->m_admin->delete_mapel($where, 'mapel');
		redirect('mapel');
	}

	//Siswa
	public function siswa(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data['title'] = 'Siswa';
		$data['siswa'] = $this->m_admin->list_siswa()->result();
		$data['listkelas'] = $this->m_admin->list_kelas()->result();

		$this->header($data);
		$this->load->view('siswa');
		$this->load->view('template/footer');
	}
	public function tambah_siswa(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		//jika ada file

		if (empty($_FILES['uploadsiswa']['name'])) {
			$wherecalonsiswa = array('nis' => $this->input->post('nis'));
			$cek = $this->m_admin->cari_nis_siswa($wherecalonsiswa);
			if ($cek->num_rows() > 0) {
				$this->session->set_flashdata('siswa','<div class="alert alert-danger text-center">Gagal.<br/> NISN Sudah ada dalam Database, Silakkan Login atau hubungi Panitia di Kolom bawah pada Web.</div>');
				redirect('siswa');
			}else{
				$nama = $this->input->post('nama');
				$nis = $this->input->post('nis');
				$kelas = $this->input->post('kelas');
				$password = $this->input->post('nis');
				$nohp = $this->input->post('nohp');
				$data = array(
					'nama' => $nama,
					'nis' => $nis,
					'kelas' => $kelas,
					'password' => $password,
					'nohp' => $nohp
				);
				$this->m_admin->insert_siswa('siswa', $data);
				$this->session->set_flashdata('siswa', 'Siswa berhasil ditambahkan');
				redirect('siswa');
			}
		}else {
			$config['upload_path'] = './../media/siswa';
			$config['allowed_types'] = 'csv|xlsx|xls';
			//load library upload
			$this->load->library('upload', $config);
			
			if (!$this->upload->do_upload('uploadsiswa')) {
				//$data['error'] = $this->upload->display_errors();
				$data['error'] = $this->upload->display_errors();
				$this->session->set_flashdata('siswa', $data['error']);
				redirect('siswa');
			}else{
				$media = $this->upload->data('file_name');
				$extension = pathinfo($media, PATHINFO_EXTENSION);
				if($extension == 'csv'){
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
				} elseif($extension == 'xlsx') {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
				} else {
					$reader = new \PhpOffice\PhpSpreadsheet\Reader\Xls();
				}
				$spreadsheet = $reader->load($_FILES['uploadsiswa']['tmp_name']);
				$allDataInSheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
				
				$arrayCount  = count($allDataInSheet);
				$flag = 0;
				$createArray = array('Nama', 'NIS', 'Password', 'IDKelas', 'NomorHP');
				$makeArray = array('Nama' => 'Nama', 'NIS' => 'NIS', 'Password' => 'Password', 'IDKelas' => 'IDKelas', 'NomorHP' => 'NomorHP');
				$SheetDataKey = array();
				foreach ($allDataInSheet as $dataInSheet) {
					foreach ($dataInSheet as $key => $value) {
						if (in_array(trim($value), $createArray)) {
							$value = preg_replace('/\s+/', '', $value);
							$SheetDataKey[trim($value)] = $key;
						} 
					}
				}
				$dataDiff = array_diff_key($makeArray, $SheetDataKey);
				if (empty($dataDiff)) {
					$flag = 1;
				}
				// match excel sheet column
				if ($flag == 1) {
					for ($i = 2; $i <= $arrayCount; $i++) {
						$nama = $SheetDataKey['Nama'];
						$nis = $SheetDataKey['NIS'];
						$kelas = $SheetDataKey['IDKelas'];
						$password = $SheetDataKey['Password'];
						$nohp = $SheetDataKey['NomorHP'];
						

						$nama = filter_var(trim($allDataInSheet[$i][$nama]), FILTER_SANITIZE_STRING);
						$nis = filter_var(trim($allDataInSheet[$i][$nis]), FILTER_SANITIZE_STRING);
						$kelas = filter_var(trim($allDataInSheet[$i][$kelas]), FILTER_SANITIZE_STRING);
						$password = filter_var(trim($allDataInSheet[$i][$password]), FILTER_SANITIZE_STRING);
						$nohp = filter_var(trim($allDataInSheet[$i][$nohp]), FILTER_SANITIZE_STRING);
						$fetchData = array('nama' => $nama, 'nis' => $nis, 'kelas' => $kelas, 'password' => $password, 'nohp' => $nohp);
						$this->m_admin->insert_siswa('siswa', $fetchData);
						if ($i == '370') {
							break;
						}
					}
					$this->session->set_flashdata('siswa', 'Siswa berhasil ditambahkan');
				}
				redirect('siswa');
			}
		}
	}
	public function edit_siswa($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$nama = $this->input->post('nama');
		$nis = $this->input->post('nis');
		$kelas = $this->input->post('kelas');
		$nohp = $this->input->post('nohp');
		$password = $this->input->post('password');
		$pertanyaan = $this->input->post('pertanyaan');
		$jawaban = $this->input->post('jawaban');
		$data = array(
			'nama' => $nama,
			'nis' => $nis,
			'kelas' => $kelas,
			'password' => $password,
			'nohp' => $nohp,
			'pertanyaan' => $pertanyaan,
			'jawaban' => $jawaban
		);
		$where = array('id_siswa' => $id);
		$this->m_admin->update_siswa('siswa', $data, $where);
		redirect('siswa');
	}
	public function hapus_siswa($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$where = array('id_siswa' => $id);
		$this->m_admin->delete_siswa($where, 'siswa');
		redirect('siswa');
	}
	public function hapus_bnyk_siswa(){
	    if($this->session->status == 'admin'){
			$id_siswa = $this->input->post('id_siswa');
    		$count = count($id_siswa);
    		for ($i = 0;$i < $count;$i++) {

				$where = array('id_siswa' => $id_siswa[$i]);
				$this->m_admin->delete_siswa($where, 'siswa');
			}
		echo '1';
		}
	}

	//Kelas
	public function kelas(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data['title'] = 'Kelas / Jurusan';

		$data['kelas'] = $this->m_admin->list_kelas()->result();
		$data['jurusan'] = $this->m_admin->list_jurusan()->result();
		$data['jenjang'] = $this->m_admin->list_sekolah()->row('nama_jenjang');

		$this->header($data);
		$this->load->view('kelas');
		$this->load->view('template/footer');
	}
	public function tambah_kelas(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$kelas = $this->input->post('kelas');
		$jurusan = $this->input->post('jurusan');
		$rombel = $this->input->post('rombel');
		//$kodekelas = sprintf("%'03d", $this->input->post('kodekelas'));
		$kodekelas = $this->input->post('kodekelas');
		$data = array(
			'kelas' => $kelas,
			'jurusan' => $jurusan,
			'rombel' => $rombel,
			'kode_kelas' => $kodekelas
		);
		$this->m_admin->insert_kelas('kelas', $data);
		redirect('kelas');
	}
	public function edit_kelas($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$kelas = $this->input->post('kelas');
		$jurusan = $this->input->post('jurusan');
		$rombel = $this->input->post('rombel');
		//$kodekelas = sprintf("%'03d", $this->input->post('kodekelas'));
		$kodekelas = $this->input->post('kodekelas');
		$data = array(
			'kelas' => $kelas,
			'jurusan' => $jurusan,
			'rombel' => $rombel,
			'kode_kelas' => $kodekelas
		);
		$where = array('id_kelas' => $id);
		$this->m_admin->update_kelas($where, 'kelas', $data);
		redirect('kelas');
	}
	public function hapus_kelas($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$where = array('id_kelas' => $id);
		$this->m_admin->delete_kelas($where, 'kelas');
		redirect('kelas');
	}
	//Jurusan
	public function tambah_jurusan(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$jurusan = $this->input->post('jurusan');
		$data = array('jurusan' => $jurusan);
		$this->m_admin->insert_jurusan('jurusan', $data);
		redirect('kelas');
	}
	public function edit_jurusan($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$jurusan = $this->input->post('jurusan');
		$data = array('jurusan' => $jurusan);
		$where = array('id_jurusan' => $id);
		$this->m_admin->update_jurusan($where, 'jurusan', $data);
		redirect('kelas');
	}
	public function hapus_jurusan($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$where = array('id_jurusan' => $id);
		$this->m_admin->delete_jurusan($where, 'jurusan');
		redirect('kelas');
	}

	//Soal
	public function soal($pjk){
		//$data['title'] = 'Soal';
		$typesoal = $this->uri->segment(3);

		$vkelas = array('kode_kelas' => $pjk);
		$data['kelas'] = $this->m_admin->vkelas($vkelas)->row_array();		
		$data['title'] = 'Soal ' . (isset($data['kelas']['kode_kelas']) ? $data['kelas']['kode_kelas'] : $pjk);
		
		//admin
		if($this->session->status == 'admin'){
			$data['pilihmapel'] = $this->m_admin->list_mapel()->result();
			$mapel = $this->uri->segment(4);
			$data['listsoal'] = "";
		}
		//Guru
		if($this->session->status == 'guru'){
			$mapel = $this->session->id;
			$data['listsoal'] = "";
		}
		if(($typesoal == "PG") || ($typesoal == "Essay")){
			if($mapel) {
				if($this->session->status == 'admin'){
					$data['listsoal'] = $this->m_admin->soal_admin($mapel, $pjk, $typesoal)->result();
				}else if($this->session->status == 'guru'){
					$data['listsoal'] = $this->m_admin->soal_guru($mapel, $pjk, $typesoal)->result();
				}
			}
		}

		$this->header($data);
		$this->load->view('soal');
		$this->load->view('template/footer');
	}
	function soal_by_mapel($kelas, $mapel){
		$soal = $this->db->query('SELECT * FROM soal WHERE kelas='.$kelas.' AND mapel='.$mapel)->result();
		$this->j($soal);
	}

	//Tambah Soal
	//Sebelum menambah soal, ubah settingan maximum file upload pada php.ini
	public function tambahsoal(){
		$data['title'] = 'Tambah Soal';
		
		if($this->session->status == 'admin'){
			$data['listmapel'] = $this->m_admin->list_mapel()->result();
		}
		//Guru
		if($this->session->status == 'guru'){
			$data['listmapel'] = $this->m_admin->list_mapel_guru($this->session->id)->result();
		}
		$data['listkelas'] = $this->m_admin->perkelas()->result();
		$data['sekolah'] = $this->m_admin->list_sekolah()->result();

		$this->header($data);
		$this->load->view('tambahsoal');
		$this->load->view('template/footer');
	}
	public function uploadsoal(){
		$data['title'] = 'Upload Soal';
		
		if($this->session->status == 'admin'){
			$data['listmapel'] = $this->m_admin->list_mapel()->result();
		}
		//Guru
		if($this->session->status == 'guru'){
			$data['listmapel'] = $this->m_admin->list_mapel_guru($this->session->id)->result();
		}
		$data['listkelas'] = $this->m_admin->perkelas()->result();
		$data['sekolah'] = $this->m_admin->list_sekolah()->result();

		$this->header($data);
		$this->load->view('uploadsoal');
		$this->load->view('template/footer');
	}
	function act_usoal(){
		$uploadsoal = $_FILES['uploadsoal'];
		$content = $uploadsoal["tmp_name"];
		$mapel = $this->input->post('mapel');
		$jenjang = $this->input->post('jenjang');
		$tanggal = $this->input->post('tanggal');
		$kelas = $this->input->post('kelas');
		$guru = $this->input->post('guru');
		$zip = new ZipArchive;
		$res = $zip->open($content);
		if ($res === TRUE) {
			if (!is_dir('./../media/soal/' . preg_replace('|/|','', $jenjang) . '/' . $guru . '/' . $kelas . '/' . $mapel)) {
				mkdir('./../media/soal/' . preg_replace('|/|','', $jenjang) . '/' . $guru . '/' . $kelas . '/' . $mapel, 0777, TRUE);
			}
			$folder_tujuan = './../media/soal/' . preg_replace('|/|','', $jenjang) . '/' . $guru . '/' . $kelas . '/' . $mapel.'/';
			$folder_gambar = './../../../../media/soal/' . preg_replace('|/|','', $jenjang) . '/' . $guru . '/' . $kelas . '/' . $mapel.'/';
			$zip->extractTo($folder_tujuan);

			$htmFile = '';
			$nama_folder = '';
			$filess = '';
			for( $i = 0; $i < $zip->numFiles; $i++ ){ 
				if(pathinfo($zip->getNameIndex($i), PATHINFO_EXTENSION) ==  "htm"){
					$htmFile = $zip->getNameIndex($i); //you only  have 1 xml file iside of the zip	
					$nama_folder = str_replace(' ', '%20', pathinfo($htmFile, PATHINFO_FILENAME)).'_files/';
				}
				// if($zip->getNameIndex($i) == $filess){
					// $nama_folder = $zip->statIndex($i);
				// }
			}
			$zip->close();
			//read the xml file inside the zip without extracting it to disk (memory)
			$content = file_get_contents("zip://$content#$htmFile");
			$dom = new DOMDocument();
			$dom->loadHTML($content);
			
			$xpath = new DOMXPath($dom);
			$xtype = $xpath->query('//p[@class="MsoNormal"][position()=2]');
			
			$data = array();
			$typesoal = $xtype['ts']->textContent;
			if(empty($typesoal)) {
				$this->session->set_flashdata('usoal', 'Soal gagal ditambahkan');
				redirect('usoal');
				exit;
			}
			
			if ($typesoal == "PG") {
				$tables = $xpath->query('//table[@class="MsoTableGrid"][position()=1]/tr[position()>1]');
				foreach ($tables as $tr) {
					$datarows = array();
					$tds = $xpath->query("td[position()>1]", $tr); // all child td's in $tr
					foreach ($tds as $key => $td) {
						if($key == '0'){
							$datarows["soal"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if($key == '1'){
							$datarows["opsi_a"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if($key == '2'){
							$datarows["opsi_b"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if($key == '3'){
							$datarows["opsi_c"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if($key == '4'){
							$datarows["opsi_d"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if ($jenjang != 'SMP/MTs'){
							if($key == '5'){
								$datarows["opsi_e"] = preg_replace('/<img\s+[^>]*?src="([^"]+)"[^>]+>/i', '<img src="$1" class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
							}					
							if($key == '6'){
								$datarows["jawaban"] = strtoupper(preg_replace("/[^A-Za-z]/", "", $td->textContent));
							}
							if($key == '6'){
								$datarows["mapel"] = $mapel;
								$datarows["kode_kelas"] = $kelas;
								$datarows["guru"] = $guru;
								$datarows["tanggal"] = $tanggal;
							}
						}else{					
							if($key == '5'){
								$datarows["jawaban"] = strtoupper(preg_replace("/[^A-Za-z]/", "", $td->textContent));
							}
							if($key == '5'){
								$datarows["mapel"] = $mapel;
								$datarows["kode_kelas"] = $kelas;
								$datarows["guru"] = $guru;
								$datarows["tanggal"] = $tanggal;
							}
						}
					}
					array_push($data, $datarows);
				}
				// print_r($data);
				$count = count($data);
				for ($i = 0;$i < $count;$i++) {
					$this->m_admin->in_soal_nomedia('soal', $data[$i]);
				}
			}else if ($typesoal == "Essay") {
				$tables = $xpath->query('//table[@class="MsoTableGrid"][position()=2]/tr[position()>1]');
				foreach ($tables as $tr) {
					$datarows = array();
					$tds = $xpath->query("td[position()>1]", $tr); // all child td's in $tr
					foreach ($tds as $key => $td) {
						if($key == '0'){
							$datarows["soal"] = preg_replace('#<img (.+) style="(.+)" />#isU', '<img $1 class="img-responsive" />', str_replace($nama_folder, $folder_gambar . $nama_folder, str_replace("&#xD;
	  ", "", preg_replace("#</?td[^>]*>#is", "", $td->C14N()))));
						}
						if($key == '0'){
							$datarows["mapel"] = $mapel;
							$datarows["kode_kelas"] = $kelas;
							$datarows["guru"] = $guru;
							$datarows["tanggal"] = $tanggal;
						}
					}
					array_push($data, $datarows);
				}
				$count = count($data);
				for ($i = 0;$i < $count;$i++) {
					$this->m_admin->in_soal_nomedia('soal_essay', $data[$i]);
				}
			}else if ($typesoal = "Keduanya") {
				$this->session->set_flashdata('usoal', 'Upload soal untuk Keduanya belum tersedia.');
				redirect('usoal');
			}
			$this->session->set_flashdata('usoal', 'Soal berhasil ditambahkan');
			redirect('usoal');
		}
		$this->session->set_flashdata('usoal', 'Soal gagal ditambahkan');
		redirect('usoal');
	}
	
	public function download(){
		$file = $this->uri->segment(2);
		if ($file == 'formatsoalsmpmts'){
			force_download('./../media/cbt/format_soal_smpmts.docx',NULL);
		}
		if ($file == 'formatsoalsmasmk'){
			force_download('./../media/cbt/format_soal_smasmk.docx',NULL);
		}
		if ($file == 'formattemplatesiswa'){
			force_download('./../media/siswa/upload_siswa.xlsx',NULL);
		}
	}
		
	//Aksi tambah soal
	function act_tsoal(){
		$typesoal = $this->input->post('typesoal');
		$mapel = $this->input->post('mapel');
		$jenjang = $this->input->post('jenjang');
		$tanggal = $this->input->post('tanggal');
		$kelas = $this->input->post('kelas');
		$guru = $this->input->post('guru');
		$soal = $this->input->post('soal');
		$a = $this->input->post('a');
		$b = $this->input->post('b');
		$c = $this->input->post('c');
		$d = $this->input->post('d');
		if ($jenjang != 'SMP/MTs'){
			$e = $this->input->post('e');
		}
		$jawaban = $this->input->post('jawaban');
		$cekmedia = $_FILES['media'];
		$cekuploadsoal = $_FILES['uploadsoal'];
		if ($typesoal == 'PG'){
			//jika ada file
			if (empty($cekmedia['name'])) {
				# code...
				if ($jenjang != 'SMP/MTs'){
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'opsi_a' => $a,
						'opsi_b' => $b,
						'opsi_c' => $c,
						'opsi_d' => $d,
						'opsi_e' => $e,
						'jawaban' => $jawaban,
						'tanggal' => $tanggal
					);
				}else{
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'opsi_a' => $a,
						'opsi_b' => $b,
						'opsi_c' => $c,
						'opsi_d' => $d,
						'jawaban' => $jawaban,
						'tanggal' => $tanggal
					);
				}
				$this->m_admin->in_soal_nomedia('soal', $data);
				$this->session->set_flashdata('soal', 'Soal PG berhasil ditambahkan');
				redirect('tsoal');
			}else{
				$config['upload_path'] = './../media';
				$config['allowed_types'] = 'jpg|png|gif|wav|mp3';
				//load library upload
				$this->load->library('upload', $config);

				//proses upload file
				if (!$this->upload->do_upload('media')) {
					$data['error'] = $this->upload->display_errors();
					redirect('tsoal', $data);
				}else{
					$media = $this->upload->data('file_name');
					
					if ($jenjang != 'SMP/MTs'){
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'opsi_a' => $a,
							'opsi_b' => $b,
							'opsi_c' => $c,
							'opsi_d' => $d,
							'opsi_e' => $e,
							'jawaban' => $jawaban,
							'tanggal' => $tanggal
						);
					}else{
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'opsi_a' => $a,
							'opsi_b' => $b,
							'opsi_c' => $c,
							'opsi_d' => $d,
							'jawaban' => $jawaban,
							'tanggal' => $tanggal
						);
					}

					$this->m_admin->in_soal_media('soal', $data);
					$this->session->set_flashdata('soal', 'Soal PG berhasil ditambahkan');
					redirect('tsoal');
				}
			}
		}else if ($typesoal == 'Essay'){
			//jika ada file
			if (empty($cekmedia['name'])) {
				# code...
				if ($jenjang != 'SMP/MTs'){
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'tanggal' => $tanggal
					);
				}else{
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'tanggal' => $tanggal
					);
				}
				$this->m_admin->in_soal_nomedia('soal_essay', $data);
				$this->session->set_flashdata('soal', 'Soal Essay berhasil ditambahkan');
				redirect('tsoal');
			}else{
				$config['upload_path'] = './../media';
				$config['allowed_types'] = 'jpg|png|gif|wav|mp3';
				//load library upload
				$this->load->library('upload', $config);

				//proses upload file
				if (!$this->upload->do_upload('media')) {
					$data['error'] = $this->upload->display_errors();
					redirect('tsoal', $data);
				}
				else{
					$media = $this->upload->data('file_name');
					
					if ($jenjang != 'SMP/MTs'){
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'tanggal' => $tanggal
						);
					}else{
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'tanggal' => $tanggal
						);
					}

					$this->m_admin->in_soal_media('soal_essay', $data);
					$this->session->set_flashdata('soal', 'Soal Essay berhasil ditambahkan');
					redirect('tsoal');
				}
			}
		}else {
			$this->session->set_flashdata('soal', 'Gagal, silakan pilih Type Soal');
			redirect('tsoal');
		}
	}
	//Edit Soal
	public function esoal($typesoal, $id){
		$data['title'] = 'Edit Soal '.$typesoal;
		$data['typesoal'] = $typesoal;
		$data['listmapel'] = $this->m_admin->list_mapel()->result();
		$data['listkelas'] = $this->m_admin->perkelas()->result();
		//$data['listguru'] = $this->m_admin->list_guru()->result();
		$data['jenjang'] = $this->m_admin->list_sekolah()->row('nama_jenjang');
		$data['soal'] = $this->m_admin->get_soal_by_id($typesoal, ['id_soal' => $id])->row();

		$this->header($data);
		$this->load->view('editsoal');
		$this->load->view('template/footer');
	}
	function cari_guru(){
		$where = $this->input->post('id_mapel');
        $data = $this->m_admin->soal_list_guru($where)->result();
        echo json_encode($data);
	}
	//Aksi ediit soal
	function act_esoal($id){
		$typesoal = $this->input->post('typesoal');
		$mapel = $this->input->post('mapel');
		$kelas = $this->input->post('kelas');
		$guru = $this->input->post('guru');
		$soal = $this->input->post('soal');
		$a = $this->input->post('a');
		$b = $this->input->post('b');
		$c = $this->input->post('c');
		$d = $this->input->post('d');
		$e = $this->input->post('e');
		$jawaban = $this->input->post('jawaban');
		$cekmedia = $_FILES['media'];

		$where = ['id_soal' => $id];
		//jika ada file
		if (empty($cekmedia['name'])) {
			# code...
			if ($jenjang != 'SMP/MTs'){
				if ($typesoal == 'PG') {
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'opsi_a' => $a,
						'opsi_b' => $b,
						'opsi_c' => $c,
						'opsi_d' => $d,
						'opsi_e' => $e,
						'jawaban' => $jawaban
					);
				}else if ($typesoal == 'Essay') {
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal
					);
				}
			}else {
				if ($typesoal == 'PG') {
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal,
						'opsi_a' => $a,
						'opsi_b' => $b,
						'opsi_c' => $c,
						'opsi_d' => $d,
						'jawaban' => $jawaban
					);
				}else if ($typesoal == 'Essay') {
					$data = array(
						'mapel' => $mapel,
						'kode_kelas' => $kelas,
						'guru' => $guru,
						'soal' => $soal
					);
				}
			}
			if ($typesoal == 'PG') {
				$this->m_admin->up_soal_nomedia($where, 'soal', $data);
			}else if ($typesoal == 'Essay') {
				$this->m_admin->up_soal_nomedia($where, 'soal_essay', $data);
			}
			$this->session->set_flashdata('soal', 'Soal berhasil diubah');
			redirect($this->agent->referrer());
		}else{
			$s = $this->db->query('select media from soal where id_soal='.$id)->row();
			unlink('./../media/'.$s->media);
			$config['upload_path'] = './../media';
			$config['allowed_types'] = 'jpg|png|gif|wav|mp3';
			//load library upload
			$this->load->library('upload', $config);

			//proses upload file
			if (!$this->upload->do_upload('media')) {
				$data['error'] = $this->upload->display_errors();
				redirect('tsoal', $data);
			}
			else{
				$media = $this->upload->data('file_name');
				
				if ($jenjang != 'SMP/MTs'){
					if ($typesoal == 'PG') {
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'opsi_a' => $a,
							'opsi_b' => $b,
							'opsi_c' => $c,
							'opsi_d' => $d,
							'opsi_e' => $e,
							'jawaban' => $jawaban
						);
					}else if ($typesoal == 'Essay') {
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media
						);
					}
				}else {
					if ($typesoal == 'PG') {
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media,
							'opsi_a' => $a,
							'opsi_b' => $b,
							'opsi_c' => $c,
							'opsi_d' => $d,
							'jawaban' => $jawaban
						);
					}else if ($typesoal == 'Essay') {
						$data = array(
							'mapel' => $mapel,
							'kode_kelas' => $kelas,
							'guru' => $guru,
							'soal' => $soal,
							'media' => $media
						);
					}
				}
				$this->m_admin->up_soal_media($where, 'soal', $data);
				$this->session->set_flashdata('soal', 'Soal berhasil diubah');
				redirect($this->agent->referrer());
			}
		}
	}
	//Hapus Soal
	function hapus_soal($id){
		$this->db->query("DELETE FROM soal WHERE id_soal=".$id);
		redirect($this->agent->referrer());
	}
	public function hapus_bnyk_soal(){
	    if($this->session->status == 'admin'){
			$id_soal = $this->input->post('id_soal');
    		$count = count($id_soal);
    		for ($i = 0;$i < $count;$i++) {

				$where = array('id_soal' => $id_soal[$i]);
				$this->m_admin->delete_guru($where, 'soal');
			}
		echo '1';
		}
	}

	//Nilai
	public function nilai($pjk){
		$mapel = $this->uri->segment(3);
		$id_guru = $this->uri->segment(4);
		$id_ujian = $this->uri->segment(5);

		$vkelas = array('id_kelas' => $pjk);
		$data['kelas'] = $this->m_admin->vkelas($vkelas)->row_array();
		$data['title'] = 'Nilai Kelas '.$data['kelas']['kode_kelas'];
		$data['judul'] = 'Nilai';
		
		if($this->session->status == 'guru'){
			$data['listmapel'] = $this->m_admin->list_mapel_guru($this->session->id)->result();
		}
		if($this->session->status == 'admin'){
			$data['listmapel'] = $this->m_admin->list_mapel()->result();
		}
		$data['nilai'] = '';

		if ($mapel) {
			$data['listujian_by'] = $this->m_admin->list_ujian_by_guru_mapel($pjk, $mapel, $id_guru)->result();
			$data['mapel'] = $mapel;
			$data['id_guru'] = $id_guru;
			if ($id_ujian) {
				$m = $this->db->query('SELECT mapel FROM mapel WHERE id_mapel='.$mapel)->row_array();
				$data['judul'] = 'Nilai '.$m['mapel'];
				$data['title'] = 'Nilai '.$m['mapel'].' '.$data['kelas']['kode_kelas'];
				$data['nilai'] = $this->nilai_by_mapel($pjk, $mapel, $id_guru, $id_ujian)->result();
				$data['id_ujian'] = $id_ujian;
			}
		}
		$this->header($data);
		$this->load->view('nilai');
		$this->load->view('template/footer');
	} 
	function nilai_by_mapel($kelas, $mapel, $guru, $id_ujian){
		// return $this->db->query('SELECT siswa.id_siswa, siswa.nis, siswa.nama, mapel.mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.nilai, ujian.id_kelas, ujian.id_mapel FROM siswa, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian='.$id_ujian.' AND ikut_ujian.id_kelas='.$kelas.' AND ujian.id_mapel='.$mapel.' AND ujian.id_guru='.$guru.' GROUP BY ikut_ujian.id_tes');
		return $this->db->query('SELECT siswa.id_siswa, siswa.nis, siswa.nama, mapel.mapel, mapel.id_mapel, ikut_ujian.id_tes, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.nilai, ujian.id_kelas, ujian.id_mapel FROM siswa, ikut_ujian, ujian, mapel WHERE ikut_ujian.id_siswa=siswa.id_siswa AND ujian.id_mapel=mapel.id_mapel AND ikut_ujian.id_ujian='.$id_ujian.' AND ikut_ujian.id_kelas='.$kelas.' AND ujian.id_mapel='.$mapel.' AND ujian.id_guru='.$guru.' AND ikut_ujian.type_ujian=0 GROUP BY ikut_ujian.id_tes');
	}
	
	function cetak_analisis_butir_soal($id_ujian){
		$data['listsiswa'] = $this->m_admin->get_analisis_butir_soal($id_ujian)->result();
		$data['ujian'] = $this->m_admin->soal_list_by_ujian($id_ujian)->result();
		$count_ujian = count($data['ujian']);
		$count_listsiswa = count($data['listsiswa']);
		$jawaban_soal = array();
		$jawaban_siswa = array();
		
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'Nama Ujian');
		$sheet->setCellValue('A2', $data['listsiswa'][0]->nama_ujian);
		
		for($i = 0; $i < $count_ujian; $i++){
			$jawaban_soal[$i] = array($data['ujian'][$i]->id_soal, $data['ujian'][$i]->soal, $data['ujian'][$i]->jawaban);
		}
		sort($jawaban_soal);
		
		$x = 4;
		$v = 0;
		for($o = 0; $o < $count_listsiswa; $o++){
			$list_jawaban = explode(',', $data['listsiswa'][$o]->list_jawaban);
			$count_list_jawaban = count($list_jawaban);
			for($u = 0; $u < $count_list_jawaban; $u++){
				$jawaban_siswa[$o][$u] = explode(':', $list_jawaban[$u]);
				
			}
			$columns = array_column($jawaban_siswa[$o], 0);
			array_multisort($columns, SORT_ASC, $jawaban_siswa[$o]);
			
			$startColumn = 'C';
			$endColumn = 'HA';
			$column = $startColumn;
			if ($v == '1'){
				$o = 0;
			}
			for($e = 0; $e < $count_list_jawaban; $e++){
				if ($v == '0'){
					$sheet->setCellValue('A'.$x, 'NIS');
					$sheet->setCellValue('B'.$x, 'NAMA');
					$sheet->setCellValue($column.$x, 'SOAL');
					$column++;
					$sheet->setCellValue($column.$x, 'KUNCI');
					$column++;
					$sheet->setCellValue($column.$x, 'HASIL');
					$column++;
					$sheet->setCellValue($column.$x, 'KETERANGAN');
					$column++;
				}else{
					$sheet->setCellValue('A'.$x, $data['listsiswa'][$o]->nis);
					$sheet->setCellValue('B'.$x, $data['listsiswa'][$o]->nama);
					$sheet->setCellValue($column.$x, str_replace('&#xD;', '',strip_tags($jawaban_soal[$e][1])));
					$column++;
					$sheet->setCellValue($column.$x, $jawaban_soal[$e][2]);
					$column++;
					$sheet->setCellValue($column.$x, $jawaban_siswa[$o][$e][1]);
					$column++;
					if($jawaban_soal[$e][2] == $jawaban_siswa[$o][$e][1]) {
						$sheet->setCellValue($column.$x, 'Jawaban Benar');
					}else{
						$sheet->setCellValue($column.$x, 'Jawaban Salah');
					}
					$column++;
				}
				$column !== $endColumn;
			}
			$v++;
			$x++;
		}
		$writer = new Xlsx($spreadsheet);
		if (!is_dir('./../media/analisissoal')) {
			mkdir('./../media/analisissoal/', 0777, TRUE);
		}
		$nama_ujian = preg_replace('/[^A-Za-z0-9\-]/', '', preg_replace('/\s+/', '_', $data['listsiswa'][0]->nama_ujian));
		$writer->save('./../media/analisissoal/analisis_soal_mapel_'.$nama_ujian.'.xlsx');
		force_download('./../media/analisissoal/analisis_soal_mapel_'.$nama_ujian.'.xlsx',NULL);
		if(file_exists('./../media/analisissoal/analisis_soal_mapel_'.$nama_ujian.'.xlsx')){
			chmod('./../media/analisissoal/analisis_soal_mapel_'.$nama_ujian.'.xlsx', 0777);
			unlink('./../media/analisissoal/analisis_soal_mapel_'.$nama_ujian.'.xlsx');
		}
	}
	
	function cetak_nilai($id_ujian){
		$id_siswa = $this->uri->segment(4);
		if(isset($id_siswa)) {
			$data = $this->db->query('SELECT ikut_ujian.id_tes, ujian.nama_ujian, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.id_siswa, ikut_ujian.id_kelas, ikut_ujian.list_soal, ikut_ujian.list_jawaban, ikut_ujian.jml_benar, ikut_ujian.nilai, ikut_ujian.tgl_mulai, ikut_ujian.tgl_selesai, siswa.nama, siswa.nis, siswa.password, kelas.kelas FROM ikut_ujian LEFT JOIN siswa ON ikut_ujian.id_siswa=siswa.id_siswa LEFT JOIN kelas ON ikut_ujian.id_kelas=kelas.id_kelas LEFT JOIN ujian ON ikut_ujian.id_ujian=ujian.id_ujian WHERE ikut_ujian.id_ujian='.$id_ujian.' AND ikut_ujian.id_siswa='.$id_siswa)->result();
			$list_jawaban = explode(",",$data[0]->list_jawaban);
			sort($list_jawaban, SORT_NUMERIC);
			$array_list_jawaban = array();
			$spreadsheet = new Spreadsheet();
			$sheet = $spreadsheet->getActiveSheet();
			$sheet->setCellValue('A1', 'Nama Ujian');
			$sheet->setCellValue('B1', $data[0]->nama_ujian);
			$sheet->setCellValue('A2', $data[0]->nis);
			$sheet->setCellValue('B2', $data[0]->nama);
			$sheet->setCellValue('C2', $data[0]->kelas);
			$sheet->setCellValue('D2', $data[0]->nilai);
			$sheet->setCellValue('A4', 'Hasil PG');
			$i = 5;
			foreach($list_jawaban as $t) {
				$array_list_jawaban = explode(":",$t);
				$sheet->setCellValue('A'.$i, $array_list_jawaban[0]);
				$sheet->setCellValue('B'.$i, $array_list_jawaban[1]);
				$i++;
			}
			$writer = new Xlsx($spreadsheet);
			if (!is_dir('./../media/nilai')) {
				mkdir('./../media/nilai/', 0777, TRUE);
			}
			$nama = preg_replace('/[^A-Za-z0-9\-]/', '', preg_replace('/\s+/', '_', $data[0]->nama));
			$writer->save('./../media/nilai/nilai_siswa_'.$nama.'.xlsx');
			force_download('./../media/nilai/nilai_siswa_'.$nama.'.xlsx',NULL);
			if(file_exists('./../media/nilai/nilai_siswa_'.$nama.'.xlsx')){
				chmod('./../media/nilai/nilai_siswa_'.$nama.'.xlsx', 0777);
				unlink('./../media/nilai/nilai_siswa_'.$nama.'.xlsx');
			}
		}else{
			$data = $this->db->query('SELECT ikut_ujian.id_tes, ujian.nama_ujian, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.id_siswa, ikut_ujian.id_kelas, ikut_ujian.list_soal, ikut_ujian.list_jawaban, ikut_ujian.jml_benar, ikut_ujian.nilai, ikut_ujian.tgl_mulai, ikut_ujian.tgl_selesai, siswa.nama, siswa.nis, siswa.password, kelas.kelas FROM ikut_ujian LEFT JOIN siswa ON ikut_ujian.id_siswa=siswa.id_siswa LEFT JOIN kelas ON ikut_ujian.id_kelas=kelas.id_kelas LEFT JOIN ujian ON ikut_ujian.id_ujian=ujian.id_ujian WHERE ikut_ujian.id_ujian='.$id_ujian.' AND ikut_ujian.type_ujian=0')->result();
			$list_jawaban = explode(",",$data->list_jawaban);
			sort($list_jawaban, SORT_NUMERIC);
			$array_list_jawaban = array();
			$spreadsheet = new Spreadsheet();
			$sheet = $spreadsheet->getActiveSheet();
			$sheet->setCellValue('A1', 'Nama Ujian');
			$sheet->setCellValue('B1', $data[0]->nama_ujian);
			$i = 2;
			foreach($data as $dt) {
				$sheet->setCellValue('A'.$i, $dt->nis);
				$sheet->setCellValue('B'.$i, $dt->nama);
				$sheet->setCellValue('C'.$i, $dt->kelas);
				$sheet->setCellValue('D'.$i, $dt->nilai);
				$i++;
			}
			$writer = new Xlsx($spreadsheet);
			if (!is_dir('./../media/nilai')) {
				mkdir('./../media/nilai/', 0777, TRUE);
			}
			$nama_ujian = preg_replace('/[^A-Za-z0-9\-]/', '', preg_replace('/\s+/', '_', $data[0]->nama_ujian));
			$writer->save('./../media/nilai/nilai_ujian_'.$nama_ujian.'.xlsx');
			force_download('./../media/nilai/nilai_ujian_'.$nama_ujian.'.xlsx',NULL);
			if(file_exists('./../media/nilai/nilai_ujian_'.$nama_ujian.'.xlsx')){
				chmod('./../media/nilai/nilai_ujian_'.$nama_ujian.'.xlsx',0777);
				unlink('./../media/nilai/nilai_ujian_'.$nama_ujian.'.xlsx');
			}
		}
			// $styleArray = [
				// 'borders' => [
					// 'allBorders' => [
						// 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					// ],
				// ],
			// ];
			// $i = $i - 1;
			// $sheet->getStyle('A1:B'.$i)->applyFromArray($styleArray);
		 
		
		
		// $sheet->setCellValue('A1', 'No');
		// $sheet->setCellValue('B1', 'Nama');
		// $sheet->setCellValue('C1', 'Kelas');
		// $sheet->setCellValue('D1', 'Alamat');
		// $mpdf = new Mpdf(['mode' => 'utf-8', 'format' => [210, 148]]);

		// $html='';
		// $mpdf->WriteHTML(utf8_encode($html));
		// $mpdf->Output('bukti_pendaftaran-'.$data->nama.'.pdf', 'I');
		
		// redirect($this->agent->referrer());
	}
	function hapus_nilai($id_ujian, $id_siswa){
		$this->db->query('DELETE FROM ikut_ujian WHERE id_ujian='.$id_ujian.' AND id_siswa='.$id_siswa);
		redirect($this->agent->referrer());
	}
	function hapus_banyak_nilai($id_kelas, $id_ujian){
		$this->db->query('DELETE FROM ikut_ujian WHERE id_kelas='.$id_kelas.' AND id_ujian='.$id_ujian);
		redirect($this->agent->referrer());
	}

	//Ujian
	public function ujian(){
		$data['title'] = 'Ujian';
		$data['listkelas'] = $this->m_admin->list_kelas()->result();
		if($this->session->status == 'guru'){
			$data['listmapel'] = $this->m_admin->list_mapel_guru($this->session->id)->result();
			$data['listujian'] = $this->m_admin->list_ujian_guru($this->session->id)->result();
		}
		if($this->session->status == 'admin'){
			$data['listmapel'] = $this->m_admin->list_mapel()->result();
			$data['listujian'] = $this->m_admin->list_ujian()->result();
		}

		$this->header($data);
		$this->load->view('ujian');
		$this->load->view('template/footer');
	}
	
	// function control_ujian(){
		// $data['control_ujian'] = $this
		// $data['nilai'] = $this->nilai_by_mapel($pjk, $mapel, $id_guru, $id_ujian)->result();

		// $this->header($data);
		// $this->load->view('control_ujian');
		// $this->load->view('template/footer');
	// }
	function mapel_by_kelas($id){
		$mapel = $this->db->query('SELECT mapel.* FROM mapel, soal WHERE soal.mapel=mapel.id_mapel AND soal.mapel=mapel.id_mapel AND soal.kelas='.$id.' GROUP BY mapel')->result();
		echo json_encode($mapel);
	}
	public function pilihsoal(){
		if($this->session->status != 'admin' && $this->session->status != 'guru'){
			redirect('');
		}
		$kode_kelas = $this->uri->segment('2');
		$id_mapel = $this->uri->segment('3');
		$data['id_ujian'] = $this->uri->segment('4');
		
		$data['title'] = 'Pilih Soal PG Ujian';
		$data['listsoal'] = $this->m_admin->pilihsoal($kode_kelas, $id_mapel)->result();
		
		$this->header($data);
		$this->load->view('pilih_soal_ujian');
		$this->load->view('template/footer');
	}
	public function pilihsoalessay(){
		if($this->session->status != 'admin' && $this->session->status != 'guru'){
			redirect('');
		}
		$kode_kelas = $this->uri->segment('2');
		$id_mapel = $this->uri->segment('3');
		$data['id_ujian'] = $this->uri->segment('4');
		
		$data['title'] = 'Pilih Soal Essay Ujian';
		$data['listsoal'] = $this->m_admin->pilihsoalessay($kode_kelas, $id_mapel)->result();
		
		$this->header($data);
		$this->load->view('pilih_soal_essay_ujian');
		$this->load->view('template/footer');
	}
	
	function ubah_stat_soal($id_ujian, $id_soal, $jenis_soal){
		$count = count($id_soal);
		for ($i = 0;$i < $count;$i++) {
			if ($jenis_soal[0] == 'pg') {
				$datasoal = $this->m_admin->soal($id_soal[$i])->row();
			}else if ($jenis_soal[0] == 'essay') {
				$datasoal = $this->m_admin->soal_essay($id_soal[$i])->row();
			}
			if (($datasoal->id_ujian != '0') AND ($datasoal->id_ujian != $id_ujian[$i]) AND ($id_ujian[$i] != '0')){
				$id_ujian_daridatabase = explode(",",$datasoal->id_ujian);
				$id_ujian[$i] = explode(",",$id_ujian[$i]);
				if (in_array('0', $id_ujian[$i])){
					$id_ujian_daripost = $id_ujian[$i];
					$index = array_search('0',$id_ujian_daripost);
					unset($id_ujian_daripost[$index]);
					
					$id_ujian_daripost = $id_ujian_daripost['1'];
					
					$index = array_search($id_ujian_daripost,$id_ujian_daridatabase);
					if($index !== FALSE){
						unset($id_ujian_daridatabase[$index]);
					}
					$id_ujian[$i] = implode(",", $id_ujian_daridatabase);
				}else{
					$id_ujian[$i] = implode(",", $id_ujian[$i]);
					if (in_array($id_ujian[$i], $id_ujian_daridatabase)){
						$index = array_search($id_ujian[$i],$id_ujian_daridatabase);
						unset($id_ujian_daridatabase[$index]);
					}
					if (empty($datasoal->id_ujian)){
						array_push($id_ujian_daridatabase ,$id_ujian[$i]);
						$id_ujian[$i] = implode("", $id_ujian_daridatabase);
					}else{
						array_push($id_ujian_daridatabase ,$id_ujian[$i]);
						$id_ujian[$i] = implode(",", $id_ujian_daridatabase);
					}
				}
			}
			$data = array('id_ujian' => $id_ujian[$i]);
			if ($jenis_soal[0] == 'pg') {
				$where = array('id_soal' => $id_soal[$i]);
				$this->m_admin->up_soal_nomedia($where, 'soal', $data);
			}else if ($jenis_soal[0] == 'essay') {
				$where = array('id_soal' => $id_soal[$i]);
				$this->m_admin->up_soal_nomedia($where, 'soal_essay', $data);
			}
		}
		echo json_encode($count);
	}
	
	
	function ubah_status_soal(){
		$id_ujian = $this->input->post('id_ujian');
		$id_soal = $this->input->post('id_soal');
		$jenis_soal = $this->input->post('jenis_soal');
		$this->ubah_stat_soal($id_ujian, $id_soal, $jenis_soal);
		
	}
	function tambah_ujian(){
		$ujian = $this->input->post('nmujian');
		$kelas = implode(',', $this->input->post('kelas'));
		$mapel = $this->input->post('mapel');
		$guru = $this->input->post('guru');
		$waktu = $this->input->post('waktu');
		$timemulai = $this->input->post('tanggalmulai');
		$timeberakhir = $this->input->post('tanggalberakhir');
		$timestampmulai = strtotime($timemulai);
		$timestampberakhir = strtotime($timeberakhir);
		$tanggalmulai = date('Y-m-d H:i:s', $timestampmulai);
		$tanggalberakhir = date('Y-m-d H:i:s', $timestampberakhir);
		$acaksoal = $this->input->post('acaksoal');
		$acakjawaban = $this->input->post('acakjawaban');
		$tampilnilai = $this->input->post('tampilnilai');
		$enablingessay = $this->input->post('enablingessay');
		$modeujian = $this->input->post('modeujian');
		$blokirujian = $this->input->post('blokirujian');
		if($modeujian == '1'){
			$waktu = '0';
		}
		$data = [
			'nama_ujian' => $ujian,
			'id_kelas' => $kelas,
			'id_mapel' => $mapel,
			'id_guru' => $guru,
			'waktu' => $waktu,
			'tanggalmulai' => $tanggalmulai,
			'tanggalberakhir' => $tanggalberakhir,
			'acaksoal' => $acaksoal,
			'tampil_nilai' => $tampilnilai,
			'acakjawaban' => $acakjawaban,
			'enablingessay' => $enablingessay,
			'mode_ujian' => $modeujian,
			'blokir_ujian' => $blokirujian
		];

		$this->m_admin->t_ujian("ujian", $data);
		$this->session->set_flashdata('t_ujian', '');
		redirect('ujian');
	}
	function edit_ujian($id_ujian){
		$ujian = $this->input->post('nmujian');
		$kelas = implode(',', $this->input->post('kelas'));
		$mapel = $this->input->post('mapel');
		$guru = $this->input->post('guru');
		$waktu = $this->input->post('waktu');
		$timemulai = $this->input->post('tanggalmulai');
		$timeberakhir = $this->input->post('tanggalberakhir');
		$timestampmulai = strtotime($timemulai);
		$timestampberakhir = strtotime($timeberakhir);
		$tanggalmulai = date('Y-m-d H:i:s', $timestampmulai);
		$tanggalberakhir = date('Y-m-d H:i:s', $timestampberakhir);
		$acaksoal = $this->input->post('acaksoal');
		$acakjawaban = $this->input->post('acakjawaban');
		$tampilnilai = $this->input->post('tampilnilai');
		$enablingessay = $this->input->post('enablingessay');
		$modeujian = $this->input->post('modeujian');
		$blokirujian = $this->input->post('blokirujian');
		if($modeujian == '1'){
			$waktu = '0';
		}
		
		$where = ['id_ujian' => $id_ujian];
		$data = [
			'nama_ujian' => $ujian,
			'id_kelas' => $kelas,
			'id_mapel' => $mapel,
			'id_guru' => $guru,
			'waktu' => $waktu,
			'tanggalmulai' => $tanggalmulai,
			'tanggalberakhir' => $tanggalberakhir,
			'acaksoal' => $acaksoal,
			'tampil_nilai' => $tampilnilai,
			'acakjawaban' => $acakjawaban,
			'enablingessay' => $enablingessay,
			'mode_ujian' => $modeujian,
			'blokir_ujian' => $blokirujian
		];
		
		if ($enablingessay == '0') {
			$soal_essay = $this->m_admin->soal_essay_list_by_ujian($id_ujian)->result();
			$count = count($soal_essay);
			for ($i = 0;$i < $count;$i++) {
				$ubahsoal['jenis_soal'][$i] = 'essay';
				$ubahsoal['id_soal'][$i] = $soal_essay[$i]->id_soal;
				$ubahsoal['id_ujian'][$i] = '0,'. $soal_essay[$i]->id_ujian;
			}
			$this->ubah_stat_soal($ubahsoal['id_ujian'], $ubahsoal['id_soal'], $ubahsoal['jenis_soal']);
			// print_r($ubahsoal); 
		}

		$this->m_admin->e_ujian($where, 'ujian', $data);
		$this->session->set_flashdata('t_ujian', '');
		redirect('ujian');
	}
	function hapus_ujian($id){
		$id_ujian = $id;
		$soal = $this->db->query("SELECT soal.id_soal, soal.id_ujian FROM soal WHERE FIND_IN_SET('".$id."', soal.id_ujian)")->result();
		$count = count($soal);
		if($count > 0) {
			for ($i = 0;$i < $count;$i++) {
				
				//echo $soal[$i]->id_ujian;
				$soal[$i]->id_ujian = explode(",",$soal[$i]->id_ujian);
				
				$index = array_search($id_ujian,$soal[$i]->id_ujian);
				if($index !== FALSE){
					unset($soal[$i]->id_ujian[$index]);
				}
				$soal[$i]->id_ujian = implode(",", $soal[$i]->id_ujian);
				$where = array('id_soal' => $soal[$i]->id_soal);
				$data = array('id_ujian' => $soal[$i]->id_ujian);
				$this->m_admin->up_soal_nomedia($where, 'soal', $data);
			}
		}
		$this->db->query("DELETE FROM ujian WHERE id_ujian=".$id);
		redirect($this->agent->referrer());
	}
	public function hapus_bnyk_ujian(){
	    if($this->session->status == 'admin'){
			$id_ujian = $this->input->post('id_ujian');
    		$count_ujian = count($id_ujian);
    		for ($a = 0;$a < $count_ujian;$a++) {
				$soal = $this->db->query("SELECT soal.id_soal, soal.id_ujian FROM soal WHERE FIND_IN_SET('".$id_ujian[$a]."', soal.id_ujian)")->result();
				$count = count($soal);
				if($count > 0) {
					for ($i = 0;$i < $count;$i++) {
						
						//echo $soal[$i]->id_ujian;
						$soal[$i]->id_ujian = explode(",",$soal[$i]->id_ujian);
						
						$index = array_search($id_ujian,$soal[$i]->id_ujian);
						if($index !== FALSE){
							unset($soal[$i]->id_ujian[$index]);
						}
						$soal[$i]->id_ujian = implode(",", $soal[$i]->id_ujian);
						$where = array('id_soal' => $soal[$i]->id_soal);
						$data = array('id_ujian' => $soal[$i]->id_ujian);
						$this->m_admin->up_soal_nomedia($where, 'soal', $data);
					}
				}
				$this->db->query("DELETE FROM ujian WHERE id_ujian=".$id_ujian[$a]);
			}
		echo '1';
		}
	}
	
	//Sekolah
	public function sekolah(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$data['title'] = 'Pengaturan Sekolah';

		$data['sekolah'] = $this->m_admin->list_sekolah()->result();

		$this->header($data);
		$this->load->view('sekolah');
		$this->load->view('template/footer');
	}
	public function tambah_sekolah(){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$sekolah = $this->input->post('sekolah');
		$data = array('sekolah' => $sekolah);
		$this->m_admin->insert_sekolah('sekolah', $data);
		redirect('sekolah');
	}
	public function edit_sekolah($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		
		$nama_sekolah = $this->input->post('nama_sekolah');
		$npsn = $this->input->post('npsn');
		$alamat_sekolah = $this->input->post('alamat_sekolah');
		$email = $this->input->post('email');
		$tlpn = $this->input->post('tlpn');
		$hp = $this->input->post('hp');
		$cekfoto = $_FILES['logo'];
		//jika ada file
		if (empty($cekfoto['name'])) {
			$data = [
				'nama_sekolah' => $nama_sekolah,
				'npsn' => $npsn,
				'alamat_sekolah' => $alamat_sekolah,
				'email' => $email,
				'tlpn' => $tlpn,
				'hp' => $hp
			];
			$where = array('id_sekolah' => $id);
			$this->m_admin->update_sekolah($where, 'sekolah', $data);
			redirect('sekolah');
		}else{
			$s = $this->db->query("select logo from sekolah where id_sekolah='1'")->row();
			if (!empty($s->logo)) {
				unlink('./../media/'.$s->logo);
			}
			$config['upload_path'] = './../media';
			$config['allowed_types'] = 'jpg|jpeg|png';
			//load library upload
			$this->load->library('upload', $config);

			//proses upload file
			if (!$this->upload->do_upload('logo')) {
				$this->session->set_flashdata('gagal', 'Gagal ');
				redirect('sekolah');
			}
			else{
				$media = $this->upload->data('file_name');
				$data = [
					'nama_sekolah' => $nama_sekolah,
					'npsn' => $npsn,
					'alamat_sekolah' => $alamat_sekolah,
					'email' => $email,
					'tlpn' => $tlpn,
					'logo' => $media,
					'hp' => $hp
				];

				$where = array('id_sekolah' => $id);
				$this->m_admin->update_sekolah($where, 'sekolah', $data);
				$this->session->set_flashdata('intro', 'Berhasil');
				redirect('sekolah');
			}
		}
	}
	public function hapus_sekolah($id){
		if($this->session->status != 'admin'){
			redirect('');
		}
		$where = array('id_sekolah' => $id);
		$this->m_admin->delete_sekolah($where, 'sekolah');
		redirect('sekolah');
	}

	//Setting
	public function setting(){
		if ($this->session->status == 'admin') {
			$data['admin'] = $this->db->query('SELECT id_admin, nama, username FROM admin')->result();
		}
		$data['title'] = 'Pengaturan';

		$this->header($data);
		$this->load->view('setting');
		$this->load->view('template/footer');
	}
	function ganti_passwd_admin(){
		$password = $this->input->post('password');
		$passwordbaru = $this->input->post('passwordbaru');

		$id = ['id_admin' => $this->session->id];
		$cek = $this->m_admin->cek_passwd_admin($id)->row();
		if (password_verify($password, $cek->password)) {
			# code...
			$pb = password_hash($passwordbaru, PASSWORD_DEFAULT);
			$data = ['password' => $pb];
			$this->m_admin->update_passwd('admin', $data, $id);
			$this->session->set_flashdata('passwd', 'Password berhasil diubah');
			redirect('setting');
		}
		else{
			$this->session->set_flashdata('error', 'Password lama salah !');
			redirect('setting');
		}
	}
	function ganti_passwd_guru(){
		$password = $this->input->post('password');
		$passwordbaru = $this->input->post('passwordbaru');
		$where = ['id_guru' => $this->session->id];
		$cek = $this->m_admin->cek_passwd_guru($where)->row();
		if ($password == $cek->password) {
			$data = ['password' => $passwordbaru];
			$this->m_admin->update_passwd('guru', $data, $where);
			$this->session->set_flashdata('passwd', 'Password berhasil diubah');
			redirect('setting');
		}
		else{
			$this->session->set_flashdata('error', 'Password lama salah !');
			redirect('setting');
		}
	}
	function ganti_user(){
		$id = $this->session->id;
		$nama = $this->input->post('nama');
		$username = $this->input->post('username');
		$data = ['nama' => $nama, 'username' => $username];
		if ($this->session->status == 'admin') {
			$where = ['id_admin' => $id];
			$this->m_admin->update_passwd('admin', $data, $where);

			$this->session->unset_userdata(['nama','username']);
			$this->session->set_userdata($data);

			$this->session->set_flashdata('passwd', 'Nama/Username berhasil diubah');
			redirect('setting');
		}
		if ($this->session->status == 'guru') {
			$where = ['id_guru' => $id];
			$this->m_admin->update_passwd('guru', $data, $where);

			$this->session->unset_userdata(['nama','username']);
			$this->session->set_userdata($data);

			$this->session->set_flashdata('passwd', 'Nama/Username berhasil diubah');
			redirect('setting');
		}
	}
	function tambah_admin(){
		$nama = $this->input->post('nama');
		$username = $this->input->post('username');
		$password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
		$data = ['nama' => $nama, 'username' => $username, 'password' => $password];
		$this->db->insert('admin', $data);
		$this->session->set_flashdata('tambahadmin', $nama.' berhasil ditambahkan sebagai admin');
		redirect('setting');
	}
	function hapus_admin($id){
		$this->db->query('DELETE FROM admin WHERE id_admin='.$id);
		redirect('setting');
	}
	
	function lihat_csiswa(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'Lihat Pendaftar';
		$data['data_csiswa'] = $this->m_admin->lihat_csiswa()->result();

		$this->header($data);
		$this->load->view('ppdb/lihat_csiswa');
		$this->load->view('template/footer');
	}
	function terima_bnyksiswa(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$status = $this->input->post('status');
		$id_siswa = $this->input->post('id_siswa');
		$count = count($id_siswa);
		for ($i = 0;$i < $count;$i++) {
			if($status[$i] == 'Terima Siswa')
			{
				$data = array(
					'id_terima' => '2'
				);
				$data_terima = array(
					'tanggal_terima' => date("Y-m-d")
				);
				$where = array('id_siswa' => $id_siswa[$i]);
				$this->m_admin->update_siswa('siswa', $data, $where);
				$this->m_admin->update_siswa('keterangan_siswa_daftar', $data_terima, $where);
				echo '1';
			}
			else if($status[$i] == 'Tolak Siswa')
			{
				$data = array(
					'id_terima' => '3'
				);
				$where = array('id_siswa' => $id_siswa[$i]);
				$this->m_admin->update_siswa('siswa', $data, $where);
				echo '1';
			} 
		}
	}
	function terima_csiswa($id){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		if($this->input->post('status') == 'Terima Siswa') {
			$data = array(
				'id_terima' => '2'
			);
			$data_terima = array(
				'tanggal_terima' => date("Y-m-d")
			);
			$where = array('id_siswa' => $id);
			$this->m_admin->update_siswa('siswa', $data, $where);
			$this->m_admin->update_siswa('keterangan_siswa_daftar', $data_terima, $where);
			redirect('lihat_csiswa');
		}else if($this->input->post('status') == 'Tolak Siswa') {
			$data = array(
				'id_terima' => '3'
			);
			$where = array('id_siswa' => $id);
			$this->m_admin->update_siswa('siswa', $data, $where);
			redirect('lihat_csiswa');
		}else if($this->input->post('download_file')) {
			$nis = $this->input->post('nis');
			$this->load->library('zip');
			$path = './../media/siswa/'.$nis.'/';
			$this->zip->read_dir($path);
			$this->zip->download(''.$nis.'.zip'); 
		}else if($this->input->post('download_data')) {
			$nis = $this->input->post('nis');
			$datacsiswa = $this->m_admin->lihat_percsiswa($nis)->row();
			$ketuapanitia = $this->m_admin->ketua_panitia()->row();
			$datasekolah = $this->m_admin->list_sekolah()->row();
			$mpdf = new Mpdf(['mode' => 'utf-8', 'format' => [215, 330]]);
			function hariIndo ($hariInggris) {
			  switch ($hariInggris) {
				case 'Sunday':
				  return 'Minggu';
				case 'Monday':
				  return 'Senin';
				case 'Tuesday':
				  return 'Selasa';
				case 'Wednesday':
				  return 'Rabu';
				case 'Thursday':
				  return 'Kamis';
				case 'Friday':
				  return 'Jumat';
				case 'Saturday':
				  return 'Sabtu';
				default:
				  return 'hari tidak valid';
			  }
			}
			function bulanIndo ($bulanInggris) {
			  switch ($bulanInggris) {
				case 'January':
				  return 'Januari';
				case 'February':
				  return 'Februari';
				case 'March':
				  return 'Maret';
				case 'April':
				  return 'April';
				case 'May':
				  return 'Mei';
				case 'June':
				  return 'Juni';
				case 'July':
				  return 'Juli';
				case 'August':
				  return 'Agustus';
				case 'September':
				  return 'September';
				case 'October':
				  return 'Oktober';
				case 'November':
				  return 'November';
				case 'December':
				  return 'Desember';
				default:
				  return 'bulan tidak valid';
			  }
			}
			if ($datacsiswa->jurpil == 0){
				$datacsiswa->jurpil = "Teknik Komputer dan Jaringan";
			}else if($datacsiswa->jurpil == 1){
				$datacsiswa->jurpil = "Teknik Sepeda Motor";
			}else if($datacsiswa->jurpil == 2){
				$datacsiswa->jurpil = "Teknik Kendaraan Ringan";
			}
			if ($datacsiswa->jurpilalt == 0){
				$datacsiswa->jurpilalt = "Teknik Komputer dan Jaringan";
			}else if($datacsiswa->jurpilalt == 1){
				$datacsiswa->jurpilalt = "Teknik Sepeda Motor";
			}else if($datacsiswa->jurpilalt == 2){
				$datacsiswa->jurpilalt = "Teknik Kendaraan Ringan";
			}
			$html='
			<!DOCTYPE html>
			<html>
			<head>
			<style>
			body {
				font-family: "Times New Roman", Times, serif;
			}
			h1,h2,h3,h4,h5 {
				margin:0;
			}
			table, thead {
				border: 1px solid black;
				
			}
			th, td {
			  border: 1px solid #fff;
			  border-collapse: collapse;
			  padding: 5px;
			  text-align: left;    
			}
			p {
				font-size: 13px;
				margin:0;
			}
			</style>
			</head>
			<body>
			
			<table style="width:100%">
				<tbody>
					<tr>
						<td rowspan="6" style="padding-left: 10px;"><img src="'.base_url("./../media/index.png").'" width="95" /></td>
					</tr>
					<tr>
						<td style="font-size: 13px; text-align:center; padding:0;"><h3>DINAS PENDIDIKAN PROVINSI JAWA BARAT</h3></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><h4>'.$datasekolah->nama_sekolah.'</h4></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><p>'.$datasekolah->alamat_sekolah.'</p></td>
					</tr>
					<tr>
						<td style="text-align:center; padding:0;"><p>Telepon  '.$datasekolah->tlpn.' Email: '.$datasekolah->email.'</p></td>
					</tr>
				<tbody>
			</table>
			
			<table style="width:100%">
			  <thead>
				<tr>
					<th style="width: 120px; text-align: center;font-size: 9px; padding: 0;">Tanggal Daftar</th>
					<th rowspan="2" style="text-align: center;font-size: 11px; padding: 0; padding-right: 120px">DATA CALON PESERTA DIDIK BARU TA '.date("Y").'/'.date('Y', strtotime('+1 year')).'</th>
				</tr>
				<tr>
					<th style="width: 120px; text-align: center;font-size: 11px; padding: 0;">'.date("d-m-Y", strtotime($datacsiswa->tanggal_daftar)).'</th>
				</tr>
			  </thead>
			</table>
			<table style="width:100%">
			  <tbody>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="border: none; width:100%; border-radius: 10%; padding: 18px;">
								<tr>
									<td style="text-align: center;font-size: 13px; padding: 0 0 10px 0;"><b>A. DATA DIRI</b></td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nama Lengkap</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.strtoupper($datacsiswa->nama).'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">NISN</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->nis.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Tempat, Tanggal Lahir</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->tempat.', '.date("d-m-Y", strtotime($datacsiswa->tanggal_lahir)).'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Asal Sekolah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.strtoupper($datacsiswa->nama_asalsekolah).'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Jenis Kelamin</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->jk.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Agama</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->agama.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Email</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->email.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Alamat</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->alamat.', RT/RW '.$datacsiswa->rt.'/'.$datacsiswa->rw.' Desa '.$datacsiswa->nama_desa.' Kota/Kab '.$datacsiswa->nama_kota.'</td>
								</tr>
							</table>
					   </td>
				  </tr>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="border: none; width:100%; border-radius: 10%; padding: 0 18px 10px 18px;">
								<tr>
									<td style="text-align: center;font-size: 13px; padding: 0 0 10px 0;"><b>B. LAIN-LAIN</b></td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Hobi</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->hobi.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Anak Ke</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->anak_ke.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Dari Bersaudara</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->bersaudara.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nomor Telepon</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->nohp.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Jurusan Pilihan</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->jurpil.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Jurusan Alternatif Pilihan</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->jurpilalt.'</td>
								</tr>
							</table>
					   </td>
				  </tr>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="border: none; width:100%; border-radius: 10%; padding: 0 18px 10px 18px;">
								<tr>
									<td style="text-align: center;font-size: 13px; padding: 0 0 10px 0;"><b>C. DATA AYAH</b></td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nama Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->nama_ayah.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pendidikan Terakhir Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pendidikan_terakhir_ayah.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pekerjaan Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pekerjaan_ayah.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Penghasilan Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->penghasilan_ayah.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nomor Telepon Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->no_hp_ayah.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Status Ayah</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->status_ayah.'</td>
								</tr>
							</table>
					   </td>
				  </tr>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="border: none; width:100%; border-radius: 10%; padding: 0 18px 10px 18px;">
								<tr>
									<td style="text-align: center;font-size: 13px; padding: 0 0 10px 0;"><b>D. DATA IBU</b></td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nama Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->nama_ibu.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pendidikan Terakhir Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pendidikan_terakhir_ibu.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pekerjaan Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pekerjaan_ibu.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Penghasilan Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->penghasilan_ibu.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nomor Telepon Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->no_hp_ibu.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Status Ibu</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->status_ibu.'</td>
								</tr>
							</table>
					   </td>
				  </tr>
					<tr>
						<td colspan="2" style="padding: 0;">
							<table style="border: none; width:100%; border-radius: 10%; padding: 0 18px 10px 18px;">
								<tr>
									<td style="text-align: center;font-size: 13px; padding: 0 0 10px 0;"><b>E. DATA WALI</b></td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nama Wali</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->nama_wali.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pendidikan Terakhir Wali</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pendidikan_terakhir_wali.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Pekerjaan Wali</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->pekerjaan_wali.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Penghasilan Wali</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->penghasilan_wali.'</td>
								</tr>
								<tr>
									<td style="width:140px; padding: 0; font-size: 11px;">Nomor Telepon Wali</td>
									<td style="width:20px; padding: 0; font-size: 11px;">:</td>
									<td style="padding: 0; font-size: 11px;">'.$datacsiswa->no_hp_wali.'</td>
								</tr>
							</table>
					   </td>
				  </tr>
					<tr>
						<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
						<td style="padding:0; font-size: 11px;">Cirebon, '.hariIndo(date('l')).' '.date('d').' '.bulanIndo(date('F')).' '.date('Y').'</td>
					</tr>
					<tr>
						<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
						<td style="padding:0; font-size: 11px;">Ketua PPDB '.$datasekolah->nama_sekolah.'</td>
					</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;</td>
                   	</tr>
                	<tr>
                    	<td style="padding:0; font-size: 11px;">&nbsp;</td>
                   	</tr>
					<tr>
						<td style="padding:0; font-size: 11px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
						<td style="padding:0; font-size: 11px;">'.$ketuapanitia->nama.'</td>
					</tr>
					<tr>
						<td style="padding:0; font-size: 9px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
						<td style="padding:0; font-size: 11px;">NIP. '.$ketuapanitia->nip.'</td>
					</tr>
				</tbody>
			</table>
			<table style="width:100%; border: 1px solid #fff">
				<tbody>
					<tr>
						<td style="float: right; font-size: 9px;">Tanggal Cetak : '.date("d-m-Y").'</td>
					</tr>
				</tbody>
			</table>

			</body>
			</html>';
			// echo $html;
			$mpdf->WriteHTML(utf8_encode($html));
			$mpdf->Output('data_ppdb-'.$datacsiswa->nis.'.pdf', 'I');
		}
	}
	
	function intro(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'Intro PPDB';
		$data['intro_ppdb'] = $this->m_admin->introppdb()->result();

		$this->header($data);
		$this->load->view('ppdb/intro');
		$this->load->view('template/footer');
	}
	function act_ppdb_intro(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_ppdb = '1';
		$header_text = $this->input->post('header_text1');
		$header_text2 = $this->input->post('header_text2');
		$intro = $this->input->post('intro');
		$cekfoto = $_FILES['foto'];

		//jika ada file
		if (empty($cekfoto['name'])) {
			$data = [
				'header_text' => $header_text,
				'header_text2' => $header_text2,
				'intro' => $intro
			];

			$where = array('id_ppdb' => $id_ppdb);
			$this->m_admin->update_ppdb($where, 'depan_ppdb', $data);
			$this->session->set_flashdata('intro', 'Berhasil');
			redirect('intro');
		}else{
			$s = $this->db->query("select foto from depan_ppdb where id_ppdb='1'")->row();;
			unlink('./../media/ppdb/depan/'.$s->foto);
			$config['upload_path'] = './../media/ppdb/depan';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			//load library upload
			$this->load->library('upload', $config);

			//proses upload file
			if (!$this->upload->do_upload('foto')) {
				$this->session->set_flashdata('gagal', 'Gagal ');
				redirect('intro');
			}
			else{
				$media = $this->upload->data('file_name');
				$data = [
					'header_text' => $header_text,
					'header_text2' => $header_text2,
					'foto' => $media,
					'intro' => $intro
				];

				$where = array('id_ppdb' => $id_ppdb);
				$this->m_admin->update_ppdb($where, 'depan_ppdb', $data);
				$this->session->set_flashdata('intro', 'Berhasil');
				redirect('intro');
			}
		}

	}
	
	function FAQ(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'FAQ';
		$data['FAQ'] = $this->m_admin->FAQ()->result();

		$this->header($data);
		$this->load->view('ppdb/FAQ');
		$this->load->view('template/footer');
	}
	function act_ppdb_FAQ(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_ppdb = '1';
		$FAQ = $this->input->post('FAQ');
		$data = [
			'FAQ' => $FAQ
		];

		$where = array('id_ppdb' => $id_ppdb);
		$this->m_admin->update_ppdb($where, 'depan_ppdb', $data);
		$this->session->set_flashdata('FAQ', 'Berhasil');
		redirect('FAQ');
	}
	
	function pengumuman(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'Jadwal';
		$data['pengumuman'] = $this->m_admin->pengumuman()->result();
		$data['pendaftaran'] = $this->m_admin->pendaftaran()->result();
		$data['daftarulang'] = $this->m_admin->daftarulang()->result();
		$data['mpls'] = $this->m_admin->mpls()->result();

		$this->header($data);
		$this->load->view('ppdb/jadwal');
		$this->load->view('template/footer');
	}
	function act_ppdb_pengumuman(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_pengumuman = '1';
		$dibuka = $this->input->post('dibuka');
		$ditutup = $this->input->post('ditutup');
		$data = [
			'dibuka' => $dibuka,
			'ditutup' => $ditutup
		];

		$where = array('id_pengumuman' => $id_pengumuman);
		$this->m_admin->update_ppdb($where, 'pengumuman', $data);
		$this->session->set_flashdata('pengumuman', 'Berhasil');
		redirect('pengumuman');
	}
	function act_ppdb_pendaftaran(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_pengumuman = '2';
		$dibuka = $this->input->post('dibuka');
		$ditutup = $this->input->post('ditutup');
		$data = [
			'dibuka' => $dibuka,
			'ditutup' => $ditutup
		];

		$where = array('id_pengumuman' => $id_pengumuman);
		$this->m_admin->update_ppdb($where, 'pengumuman', $data);
		$this->session->set_flashdata('pengumuman', 'Berhasil');
		redirect('pengumuman');
	}
	function act_ppdb_daftarulang(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_pengumuman = '3';
		$dibuka = $this->input->post('dibuka');
		$ditutup = $this->input->post('ditutup');
		$data = [
			'dibuka' => $dibuka,
			'ditutup' => $ditutup
		];

		$where = array('id_pengumuman' => $id_pengumuman);
		$this->m_admin->update_ppdb($where, 'pengumuman', $data);
		$this->session->set_flashdata('pengumuman', 'Berhasil');
		redirect('pengumuman');
	}
	function act_ppdb_mpls(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$id_pengumuman = '4';
		$dibuka = $this->input->post('dibuka');
		$ditutup = $this->input->post('ditutup');
		$data = [
			'dibuka' => $dibuka,
			'ditutup' => $ditutup
		];

		$where = array('id_pengumuman' => $id_pengumuman);
		$this->m_admin->update_ppdb($where, 'pengumuman', $data);
		$this->session->set_flashdata('pengumuman', 'Berhasil');
		redirect('pengumuman');
	}
	
	function carousel() {
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'Carousel';
		$data['carousel'] = $this->m_admin->carousel()->result();

		$this->header($data);
		$this->load->view('ppdb/carousel');
		$this->load->view('template/footer');
	}
	
	function tambah_carousel() {
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data = $this->input->post();
		
		$config['upload_path'] = './../media/carousel/ppdb';
		$config['allowed_types'] = 'png|jpg|jpeg';
		$config['max_size'] = '1024';
		
		if (!empty($_FILES['gambar_carousel']['name'])) {
			$name = $_FILES["gambar_carousel"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'carousel-ppdb-'.$name.'';

			$data['gambar_carousel'] = 'carousel-ppdb-'.$name.'';
			$this->load->library('upload', $config, 'gambarcarouselupload');
			if ($this->gambarcarouselupload->do_upload('gambar_carousel')){
				
				
				$this->m_admin->insert_carousel('depan_ppdb_carousel', $data);
				$this->session->set_flashdata('carousel','"Sukses!", "Carousel berhasil ditambahkan", "success"');
				redirect('carousel');
			}else{
				$this->session->set_flashdata('carousel','"Gagal" ,"Upload Gagal<br/> '.$this->gambarcarouselupload->display_errors().'" ,"warning"');
				redirect('carousel');
			}
		}
	}
	
	function edit_carousel($id) {
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data = $this->input->post();
		
		$where = array('id_carousel' => $id);
		if (!empty($_FILES['gambar_carousel']['name'])) {
			$config['upload_path'] = './../media/carousel/ppdb';
			$config['allowed_types'] = 'png|jpg|jpeg';
			$config['max_size'] = '1024';
			
			$name = $_FILES["gambar_carousel"]["name"];
			$ext = end((explode(".", $name)));
			$config['file_name'] = 'carousel-ppdb-'.$name.'';
			
			$data['gambar_carousel'] = 'carousel-ppdb-'.$name.'';
			$this->load->library('upload', $config, 'gambarcarouselupload');
			if ($this->gambarcarouselupload->do_upload('gambar_carousel')){
				$s = $this->db->query("select gambar_carousel from depan_ppdb_carousel where id_carousel='".$id."'")->row();
				if (file_exists('./../media/carousel/ppdb/'.$s->gambar_carousel)) {   
					unlink('./../media/carousel/ppdb/'.$s->gambar_carousel);
				}
				$this->m_admin->update_carousel($where, 'depan_ppdb_carousel', $data);
				$this->session->set_flashdata('carousel','"Sukses!", "Carousel berhasil diupdate", "success"');
				redirect('carousel');
			}else{
				$this->session->set_flashdata('carousel','"Gagal" ,"Upload Gagal<br/> '.$this->gambarcarouselupload->display_errors().'" ,"warning"');
				redirect('carousel');
			}
		}else {
			$this->session->set_flashdata('carousel','"Sukses!", "Carousel berhasil diupdate", "success"');
			$this->m_admin->update_carousel($where, 'depan_ppdb_carousel', $data);
			redirect('carousel');
		}
	}
	
	function hapus_carousel($id) {
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$s = $this->db->query("select gambar_carousel from depan_ppdb_carousel where id_carousel='".$id."'")->row();
		if (file_exists('./../media/carousel/ppdb/'.$s->gambar_carousel)) {   
			unlink('./../media/carousel/ppdb/'.$s->gambar_carousel);
			$where = array('id_carousel' => $id);
			$this->m_admin->delete_carousel($where, 'depan_ppdb_carousel');
			$this->session->set_flashdata('carousel','"Success" ,"Carousel Berhasil di hapus" ,"warning"');
			redirect('carousel');
		}
	}
	
	
	public function tugas_tambahan(){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data['title'] = 'Pengurus';
		$data['guru'] = $this->m_admin->list_guru_tambahan()->result();
		$data['tugas_tambahan'] = $this->m_admin->list_tugas_tambahan()->result();

		$this->header($data);
		$this->load->view('ppdb/tugas_tambahan');
		$this->load->view('template/footer');
	}
	
	public function beri_tugas_tambahan($id){
		if(($this->session->id_tugas_tambahan == '0') AND ($this->session->status != 'admin')){
			redirect('');
		}
		$data = $this->input->post();
		$where = array('id_guru' => $id);
		$this->m_admin->update_guru($where, 'guru', $data);
		$this->session->set_flashdata('tugas_tambahan','"Success" ,"Guru berhasil di beri Tugas Tambahan" ,"success"');
		redirect('tugas_tambahan');
	}

	//Reset aplikasi
	function teser(){
		$this->db->query('SET FOREIGN_KEY_CHECKS = 0');
		$this->db->truncate('guru');
		$this->db->truncate('ikut_ujian');
		$this->db->truncate('jurusan');
		$this->db->truncate('kelas');
		$this->db->truncate('mapel');
		$this->db->truncate('siswa');
		$this->db->truncate('soal');
		$this->db->truncate('soal_essay');
		$this->db->truncate('ujian');
		$this->db->query('SET FOREIGN_KEY_CHECKS = 1');
		delete_files('./../media/');
		redirect('');
	}

	//Error 404
	public function error(){
		$data['title'] = '404 Not Found';

		$this->header($data);
		$this->load->view('template/404');
		$this->load->view('template/footer');
	}

	function j($data){
		header('Content-Type: application/json');
		echo json_encode($data);
	}
}
