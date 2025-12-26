<?php

class M_Admin extends CI_Model{
    
    function __construct()
    {
        parent::__construct();

    }
    private $_batchImport;
 
    public function setBatchImport($batchImport) {
        $this->_batchImport = $batchImport;
    }
    //Login
    function login_admin($where){
        return $this->db->get_where('admin', $where);
    }
    function login_guru($username, $password){
        //return $this->db->get_where('guru', $where);
        $this->db->select('*');
        $this->db->from('guru');
        $this->db->join('mapel', 'guru.mapel=mapel.id_mapel');
        $this->db->where('nip', $username);
        $this->db->or_where('nuptk', $username);
        $this->db->where('password', $password);
        return $this->db->get();
    }

    //Cek password admin
    function cek_passwd_admin($where){
        $this->db->select('password');
        return $this->db->get_where('admin', $where);
    }
    //Cek Password Default Guru
    function cek_passwd_guru($where){
        $this->db->select("(CASE WHEN (`guru`.`nip` IS NULL or `guru`.`nip` = '') THEN `guru`.`nuptk` ELSE `guru`.`nip` END) AS username, guru.password");
        return $this->db->get_where('guru', $where);
    }
    //Ganti Password Guru
    function update_passwd($table, $data, $where){
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    //Halaman Utama

    //Guru
    function list_guru(){
        //return $this->db->get('guru');
        //$this->db->select('guru.*, mapel.*');
        //$this->db->from('guru');
        //$this->db->join('mapel', 'mapel.id_mapel=guru.mapel');
        //$this->db->order_by('mapel.mapel', 'asc');
        //$query = $this->db->get();
        return $this->db->query('SELECT `guru`.id_guru, `guru`.nip, `guru`.nuptk, `guru`.nama, `guru`.mapel, GROUP_CONCAT( DISTINCT mapel.mapel ORDER BY mapel.id_mapel ) nama_mapel, (CASE WHEN (`guru`.`nip` IS NULL or `guru`.`nip` = "") THEN `guru`.`nuptk` ELSE `guru`.`nip` END) AS username, `guru`.password, `guru`.alamat, `guru`.tlfn, `guru`.hp, `guru`.id_tugas_tambahan FROM `guru` JOIN `mapel` ON FIND_IN_SET (`mapel`.`id_mapel`, `guru`.`mapel`) GROUP BY guru.id_guru');
    }
    function insert_guru($table, $data){
        $this->db->insert($table, $data);
    }
    function update_guru($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_guru($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }

    //Mapel
    function list_mapel(){
        $this->db->order_by('mapel');
        return $this->db->get('mapel');
    }
    function list_mapel_guru($where){
        return $this->db->query('SELECT mapel.id_mapel, guru.id_guru, mapel.mapel FROM `mapel` JOIN `guru` ON FIND_IN_SET (`mapel`.`id_mapel`, `guru`.`mapel`) WHERE guru.id_guru='.$where.' GROUP BY mapel.id_mapel');
    }
    function insert_mapel($table, $data){
        $this->db->insert($table, $data);
    }
    function update_mapel($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_mapel($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }

    //Siswa
    function list_siswa(){
        return $this->db->query('select siswa.*, kelas.kode_kelas, kelas.kelas from siswa join kelas on siswa.kelas=kelas.id_kelas where siswa.id_terima="2" order by nis');
    }
	function cari_nis_siswa($where){
        $this->db->select('siswa.id_siswa');
        $this->db->from('siswa');
		$this->db->where($where);
        return $this->db->get();
    }
	function last_siswa_id(){
		return $this->db->query("SELECT `AUTO_INCREMENT` AS id_siswa FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = 'cbt' AND TABLE_NAME = 'siswa'");
	}
	function batch_insert_siswa() {
        $data = $this->_batchImport;
        $this->db->insert_batch('siswa', $data);
    }
    function insert_siswa($table, $data){
        $this->db->insert($table, $data);
    }
    function update_siswa($table, $data, $where){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_siswa($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }

    //Kelas
    function list_kelas(){
        //return $this->db->get('kelas');
        $this->db->select('kelas.*, jurusan.*');
        $this->db->from('kelas');
        $this->db->join('jurusan', 'jurusan.id_jurusan=kelas.jurusan');
        $this->db->where('kelas.id_kelas !=', '0');
        $this->db->where('jurusan.id_jurusan !=', '0');
        $this->db->order_by('id_kelas', 'ASC');
        $query = $this->db->get();
        return $query;
    }
    function insert_kelas($table, $data){
        $this->db->insert($table, $data);
    }
    function update_kelas($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_kelas($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }
    function pilih_kelas($where){
        $this->db->where($where);
        return $this->db->get('kelas');
    }
    //Jurusan
    function list_jurusan(){
		$this->db->where('id_jurusan !=', '0');
		$this->db->where('id_jurusan !=', '1');
        return $this->db->get('jurusan');
    }
    function insert_jurusan($table, $data){
        $this->db->insert($table, $data);
    }
    function update_jurusan($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_jurusan($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }
    // tampil hanya kelas
    function perkelas(){
        return $this->db->query('SELECT kelas, kode_kelas FROM kelas WHERE NOT id_kelas="0" GROUP BY kode_kelas');
    }
    // tampil perkelas jurusan
    function perkelasjurusan($where){
        $this->db->select('id_kelas, kelas');
        $this->db->from('kelas');
        $this->db->where($where);
        return $this->db->get();
    }

    // tampil perkelas  guru
    function perkelas_g($id){
        return $this->db->query('select kelas.* from soal, guru, kelas where guru.id_guru='.$id.' and soal.guru=guru.id_guru and soal.kode_kelas=kelas.kode_kelas group by kode_kelas');
    }
    // tampil perkelas jurusan - guru
    function perkelasjurusan_g($kelas, $idguru){
        return $this->db->query('select kelas.* from soal, guru, kelas where guru.id_guru='.$idguru.' and kelas.kelas="'.$kelas.'" and soal.guru=guru.id_guru and soal.kode_kelas=kelas.kode_kelas group by kode_kelas');
    }
   
    //Soal
    //Tampil Soal Admin
    function soal_admin($mapel, $pjk, $typesoal){
        //return $this->db->get_where('soal', $where);
		if ($typesoal == 'PG'){
			$typesoal = '';			
		}else if ($typesoal == 'Essay'){
			$typesoal = '_essay';
		}
		return $this->db->query('select soal'.$typesoal.'.*, kelas.id_kelas, kelas.kode_kelas, guru.id_guru, guru.nama, (guru.mapel) AS guru_mapel, mapel.mapel from soal'.$typesoal.', kelas, guru, mapel where soal'.$typesoal.'.kode_kelas='.$pjk.' and soal'.$typesoal.'.mapel='.$mapel.' and soal'.$typesoal.'.mapel=mapel.id_mapel and soal'.$typesoal.'.kode_kelas=kelas.kode_kelas and soal'.$typesoal.'.guru=guru.id_guru group by soal'.$typesoal.'.id_soal asc');
    }

    //Tampil Soal Guru
    function soal_guru($idguru, $pkj, $typesoal){
        //return $this->db->get_where('soal, guru, kelas', $where);
		if ($typesoal == 'PG'){
			$typesoal = '';			
		}else if ($typesoal == 'Essay'){
			$typesoal = '_essay';
		}
//		return $this->db->query('select soal'.$typesoal.'.*, kelas.id_kelas, kelas.kode_kelas, guru.id_guru, guru.nama, (guru.mapel) AS guru_mapel, mapel.mapel from soal'.$typesoal.', kelas, guru, mapel where soal'.$typesoal.'.kode_kelas='.$pjk.' and soal'.$typesoal.'.mapel='.$idguru.' and soal'.$typesoal.'.mapel=mapel.id_mapel and soal'.$typesoal.'.kode_kelas=kelas.kode_kelas and soal'.$typesoal.'.guru='.$idguru.' group by soal'.$typesoal.'.id_soal asc');
		return $this->db->query('select soal'.$typesoal.'.*, guru.nama from soal'.$typesoal.', guru, kelas where guru.id_guru='.$idguru.' and kelas.id_kelas='.$pkj.' and soal'.$typesoal.'.guru=guru.id_guru and soal'.$typesoal.'.kode_kelas=kelas.id_kelas');
    }
	function soal_list_guru($where){
        $this->db->select('*');
        $this->db->from('guru');
        $this->db->where('FIND_IN_SET("'.$where.'", mapel)');
        return $this->db->get();
    }
	function soal_essay_list_by_ujian($where){
        $this->db->select('*');
        $this->db->from('soal_essay');
        $this->db->where('id_ujian', $where);
        return $this->db->get();
    }
	
	
	function soal_list_by_ujian($where){
        $this->db->select('*');
        $this->db->from('soal');
        $this->db->where('FIND_IN_SET("'.$where.'", id_ujian)');
        return $this->db->get();
    }
	

    //Tambah soal tanpa media
    function in_soal_nomedia($table, $data){
        $this->db->insert($table, $data);
    }

    //Tambah soal dengan media
    function in_soal_media($table, $data){
        $this->db->insert($table, $data);
    }

    //Update soal tanpa media
    function up_soal_nomedia($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    //Update soal dengan media
    function up_soal_media($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    //get soal by id
    function get_soal_by_id($typesoal, $where){
		if ($typesoal == 'PG'){
			$typesoal = '';			
		}else if ($typesoal == 'Essay'){
			$typesoal = '_essay';
		}
        $this->db->join('kelas', 'soal'.$typesoal.'.kode_kelas=kelas.kode_kelas');
        $this->db->join('guru', 'soal'.$typesoal.'.guru=guru.id_guru');
        $this->db->join('mapel', 'soal'.$typesoal.'.mapel=mapel.id_mapel');
        return $this->db->get_where('soal'.$typesoal.'', $where);
    }
	
	//analisis butir soal
	function get_analisis_butir_soal($id_ujian){
		return $this->db->query("SELECT ikut_ujian.id_tes, ujian.nama_ujian, ikut_ujian.id_ujian, ikut_ujian.type_ujian, ikut_ujian.id_siswa, ikut_ujian.id_kelas, ikut_ujian.list_jawaban, ikut_ujian.jml_benar, ikut_ujian.nilai, siswa.nama, siswa.nis, kelas.kelas FROM ikut_ujian LEFT JOIN siswa ON ikut_ujian.id_siswa=siswa.id_siswa LEFT JOIN kelas ON ikut_ujian.id_kelas=kelas.id_kelas LEFT JOIN ujian ON ikut_ujian.id_ujian=ujian.id_ujian WHERE ikut_ujian.id_ujian=".$id_ujian);
	}


    //Tampil kelas
    function vkelas($where){
        return $this->db->get_where('kelas', $where);
    }

    //Ujian
    function list_ujian(){
        //$this->db->select('ujian.*, kelas.id_kelas, kelas.kode_kelas, kelas.kelas, mapel.*, guru.id_guru, guru.nama');
        //$this->db->from('ujian');
        //$this->db->join('kelas', 'ujian.id_kelas=kelas.id_kelas');
        //$this->db->join('mapel', 'ujian.id_mapel=mapel.id_mapel');
        //$this->db->join('guru', 'ujian.id_guru=guru.id_guru');
        return $this->db->query("SELECT `ujian`.`id_ujian`, `ujian`.`nama_ujian`, `ujian`.`waktu`, `ujian`.`tanggalmulai`, `ujian`.`tanggalberakhir`, `ujian`.`acaksoal`, `ujian`.`acakjawaban`, `ujian`.`tampil_nilai`, `ujian`.`enablingessay`, `ujian`.`mode_ujian`, `ujian`.`blokir_ujian`, `ujian`.`id_mapel`, `mapel`.mapel, `ujian`.`id_kelas`, `kelas`.`kode_kelas`, (SELECT GROUP_CONCAT(kelas.kelas) FROM kelas WHERE FIND_IN_SET( kelas.id_kelas, ujian.id_kelas)) AS kelas, CONCAT ((select count(id_ujian) from soal where kode_kelas=`kelas`.`kode_kelas` AND find_in_set(`ujian`.`id_ujian`,id_ujian) <> 0), ' + ', (select count(id_ujian) from soal_essay where kode_kelas=`kelas`.`kode_kelas` AND find_in_set(`ujian`.`id_ujian`,id_ujian) <> 0)) AS jumlahsoal, `guru`.`id_guru`, `guru`.`nama` FROM `ujian` INNER JOIN `kelas` ON `ujian`.`id_kelas`=`kelas`.`id_kelas` JOIN `mapel` ON `ujian`.`id_mapel`=`mapel`.`id_mapel` JOIN `guru` ON `ujian`.`id_guru`=`guru`.`id_guru` ORDER BY `ujian`.`id_ujian` DESC");
    }
    function list_ujian_guru($where){
        //$this->db->select('ujian.*, kelas.id_kelas, kelas.kode_kelas, kelas.kelas, mapel.*, guru.id_guru, guru.nama');
        //$this->db->from('ujian');
        //$this->db->join('kelas', 'ujian.id_kelas=kelas.id_kelas');
        //$this->db->join('mapel', 'ujian.id_mapel=mapel.id_mapel');
        //$this->db->join('guru', 'ujian.id_guru=guru.id_guru');
        return $this->db->query("SELECT `ujian`.*, `kelas`.`id_kelas`, CONCAT ((select count(id_ujian) from soal where kode_kelas=`kelas`.`kode_kelas` AND find_in_set(`ujian`.`id_ujian`,id_ujian) <> 0), ' + ', (select count(id_ujian) from soal_essay where kode_kelas=`kelas`.`kode_kelas` AND find_in_set(`ujian`.`id_ujian`,id_ujian) <> 0)) AS jumlahsoal, `kelas`.`kode_kelas`, (SELECT GROUP_CONCAT(kelas.kelas) FROM kelas WHERE FIND_IN_SET( kelas.id_kelas, ujian.id_kelas)) AS kelas, `mapel`.*, `guru`.`id_guru`, `guru`.`nama` FROM `ujian` JOIN `kelas` ON `ujian`.`id_kelas`=`kelas`.`id_kelas` JOIN `mapel` ON `ujian`.`id_mapel`=`mapel`.`id_mapel` JOIN `guru` ON `ujian`.`id_guru`=`guru`.`id_guru` WHERE `ujian`.`id_guru`='".$where."'");
    }
	function list_ujian_by_guru_mapel($pjk, $mapel, $id_guru){
		//return $this->db->query("SELECT ujian.id_ujian, ujian.nama_ujian, (FORMAT(IFNULL(AVG(ikut_ujian.nilai),0),0)) AS rata2, ujian.tanggalmulai, guru.nama, mapel.mapel FROM ujian LEFT JOIN kelas ON ujian.id_kelas=kelas.id_kelas LEFT JOIN guru ON ujian.id_guru=guru.id_guru LEFT JOIN mapel ON ujian.id_mapel=mapel.id_mapel LEFT JOIN ikut_ujian ON ujian.id_ujian=ikut_ujian.id_ujian WHERE FIND_IN_SET('".$pjk."', ujian.id_kelas) GROUP BY ujian.id_ujian");
		return $this->db->query("SELECT ujian.id_ujian, ujian.nama_ujian, ujian.tanggalmulai, guru.nama, mapel.mapel FROM ujian LEFT JOIN kelas ON ujian.id_kelas=kelas.id_kelas LEFT JOIN guru ON ujian.id_guru=guru.id_guru LEFT JOIN mapel ON ujian.id_mapel=mapel.id_mapel LEFT JOIN ikut_ujian ON ujian.id_ujian=ikut_ujian.id_ujian WHERE FIND_IN_SET('".$pjk."', ujian.id_kelas) AND ujian.id_mapel='".$mapel."' AND ujian.id_guru='".$id_guru."' GROUP BY ujian.id_ujian");
	}
    //Tambah ujian
    function t_ujian($table, $data){
        $this->db->insert($table, $data);
    }
    //Edit ujian
    function e_ujian($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
	//carisoal
	function pilihsoal($kode_kelas, $id_mapel){
        return $this->db->query('select soal.*, kelas.id_kelas, kelas.kode_kelas, guru.id_guru, guru.nama, guru.mapel from soal, kelas, guru where soal.kode_kelas='.$kode_kelas.' and soal.mapel='.$id_mapel.' and soal.kode_kelas=kelas.kode_kelas and soal.guru=guru.id_guru group by soal.id_soal asc');
    }
	function pilihsoalessay($kode_kelas, $id_mapel){
        return $this->db->query('select soal_essay.*, kelas.id_kelas, kelas.kode_kelas, guru.id_guru, guru.nama, guru.mapel from soal_essay, kelas, guru where soal_essay.kode_kelas='.$kode_kelas.' and soal_essay.mapel='.$id_mapel.' and soal_essay.kode_kelas=kelas.kode_kelas and soal_essay.guru=guru.id_guru group by soal_essay.id_soal asc');
    }
	function soal($where){
		$this->db->select('*');
        $this->db->from('soal');
        $this->db->where('id_soal', $where);
        return $this->db->get();
    }
	function soal_essay($where){
		$this->db->select('*');
        $this->db->from('soal_essay');
        $this->db->where('id_soal', $where);
        return $this->db->get();
    }
	
	//Sekolah
    function list_sekolah(){
		$this->db->select('sekolah.id_sekolah, sekolah.nama_sekolah, sekolah.npsn, sekolah.alamat_sekolah, sekolah.email, jenjang.nama_jenjang, sekolah.tlpn, sekolah.hp, sekolah.logo');
        $this->db->from('sekolah');
		$this->db->join('jenjang', 'sekolah.id_jenjang=jenjang.id_jenjang');
        return $this->db->get();
    }
    function update_sekolah($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
    function delete_sekolah($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }
	
	//PPDB
	
	function list_total_cowo(){
		$this->db->select('*');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->where('keterangan_siswa.jk', 'Laki-Laki');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', '2020');
        return $this->db->get();
	}
	function list_total_cewe(){
		$this->db->select('keterangan_siswa.jk');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->where('keterangan_siswa.jk', 'Perempuan');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', '2020');
        return $this->db->get();
	}
	function list_hariini(){
		$this->db->select('*');
        $this->db->from('keterangan_siswa_daftar');
		$this->db->where('tanggal_daftar', date('Y-m-d'));
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', '2020');
        return $this->db->get();
	}
	
	function lihat_csiswa(){
		$this->db->select('siswa.id_siswa, siswa.nis, siswa.nama, keterangan_siswa.jk, keterangan_siswa.nama_asalsekolah, keterangan_siswa_daftar.tanggal_daftar, status_siswa.status');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('status_siswa', 'siswa.id_terima=status_siswa.id_terima');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', date('Y'));
		$this->db->order_by('siswa.id_siswa', 'DESC');
        return $this->db->get();
	}
	
	function lihat_percsiswa($where){
		$this->db->select('`siswa`.`id_siswa`, `siswa`.`nis`, `siswa`.`nama`, `siswa`.`email`, `siswa`.`nohp`, `keterangan_siswa`.`jk`, `keterangan_siswa`.`agama`, `keterangan_siswa`.`nama_asalsekolah`, `keterangan_siswa`.`anak_ke`, `keterangan_siswa`.`bersaudara`, `keterangan_siswa`.`alamat`, `keterangan_siswa`.`rt`, `keterangan_siswa`.`rw`, keterangan_siswa.hobi, keterangan_siswa.tempat, keterangan_siswa.tanggal_lahir, keterangan_siswa.jurpil, keterangan_siswa.jurpilalt, desa.nama_desa, kecamatan.nama_kecamatan, kota.nama_kota, `keterangan_siswa_daftar`.`tanggal_daftar`, keterangan_siswa_ortu.nama_ayah, keterangan_siswa_ortu.pendidikan_terakhir_ayah, keterangan_siswa_ortu.status_ayah, keterangan_siswa_ortu.pekerjaan_ayah, keterangan_siswa_ortu.no_hp_ayah, keterangan_siswa_ortu.penghasilan_ayah, keterangan_siswa_ortu.nama_ibu, keterangan_siswa_ortu.pendidikan_terakhir_ibu, keterangan_siswa_ortu.status_ibu, keterangan_siswa_ortu.pekerjaan_ibu, keterangan_siswa_ortu.no_hp_ibu, keterangan_siswa_ortu.penghasilan_ibu, keterangan_siswa_ortu.nama_wali, keterangan_siswa_ortu.pendidikan_terakhir_wali, keterangan_siswa_ortu.pekerjaan_wali, keterangan_siswa_ortu.no_hp_wali, keterangan_siswa_ortu.penghasilan_wali, `status_siswa`.`status`');
        $this->db->from('siswa');
		$this->db->join('keterangan_siswa', 'siswa.id_siswa=keterangan_siswa.id_siswa');
		$this->db->join('keterangan_siswa_daftar', 'siswa.id_siswa=keterangan_siswa_daftar.id_siswa');
		$this->db->join('keterangan_siswa_ortu', 'siswa.id_siswa=keterangan_siswa_ortu.id_siswa');
		$this->db->join('desa', 'keterangan_siswa.id_desa=desa.id_desa');
		$this->db->join('kecamatan', 'keterangan_siswa.id_kecamatan=kecamatan.id_kecamatan');
		$this->db->join('kota', 'keterangan_siswa.id_kota=kota.id_kota');
		$this->db->join('status_siswa', 'siswa.id_terima=status_siswa.id_terima');
		$this->db->where('year(keterangan_siswa_daftar.tanggal_daftar)', date('Y'));
		$this->db->where('siswa.nis', $where);
		$this->db->order_by('siswa.id_siswa', 'DESC');
        return $this->db->get();
	}
	function ketua_panitia(){
		$this->db->select('guru.nama, guru.nip');
        $this->db->from('guru');
		$this->db->where('id_tugas_tambahan', '1');
        return $this->db->get();
	}
	
	function introppdb(){
		$this->db->select('*');
		$this->db->from('depan_ppdb');
		return $this->db->get();
	}
    function update_ppdb($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }
	
	
	function FAQ(){
		$this->db->select('depan_ppdb.FAQ');
		$this->db->from('depan_ppdb');
		return $this->db->get();
	}
	
	function pengumuman(){
		$this->db->select('pengumuman.dibuka');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '1');
		return $this->db->get();
	}
	
	function pendaftaran(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '2');
		return $this->db->get();
	}
	
	function daftarulang(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '3');
		return $this->db->get();
	}
	
	function mpls(){
		$this->db->select('*');
		$this->db->from('pengumuman');
        $this->db->where('id_pengumuman', '4');
		return $this->db->get();
	}
	
	function carousel(){
		$this->db->select('*');
		$this->db->from('depan_ppdb_carousel');
		return $this->db->get();
	}
	
    function insert_carousel($table, $data){
        $this->db->insert($table, $data);
    }
	
    function update_carousel($where, $table, $data){
        $this->db->where($where);
        $this->db->update($table, $data);
    }    
	function delete_carousel($where, $table){
        $this->db->where($where);
        $this->db->delete($table);
    }
	
	
    function list_guru_tambahan(){
        $this->db->select('guru.*, tugas_tambahan.*');
        $this->db->from('guru');
        $this->db->join('tugas_tambahan', 'guru.id_tugas_tambahan=tugas_tambahan.id_tugas_tambahan', 'left');
        return $this->db->get();
    }
	
    function list_tugas_tambahan(){
        $this->db->select('*');
        $this->db->from('tugas_tambahan');
        return $this->db->get();
    }

}