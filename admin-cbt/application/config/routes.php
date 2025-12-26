<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
//Sekolah
$route['default_controller'] = 'admin';
$route['login'] = 'login';
$route['guru'] = 'admin/guru';
$route['mapel'] = 'admin/mapel';
$route['siswa'] = 'admin/siswa';
$route['kelas'] = 'admin/kelas';
$route['nilai/(:num)'] = 'admin/nilai/$1';
$route['cetak_nilai/(:num)'] = 'admin/cetak_nilai/$1';
$route['hapus_banyak_nilai/(:num)/(:num)'] = 'admin/hapus_banyak_nilai/$1/$2';
$route['cetak_analisis_butir_soal/(:num)'] = 'admin/cetak_analisis_butir_soal/$1';
$route['control_ujian/(:num)/(:num)/(:num)/(:num)'] = 'admin/control_ujian/$1/$2/$3/$4';
$route['nilai/(:num)/(:num)/(:num)'] = 'admin/nilai/$1/$2/$3';
$route['nilai/(:num)/(:num)/(:num)/(:num)'] = 'admin/nilai/$1/$2/$3/$4';
$route['setting'] = 'admin/setting';
$route['sekolah'] = 'admin/sekolah';
//CBT
$route['soal/(:any)'] = 'admin/soal/$1';
$route['soal/(:any)/(:any)/(:num)'] = 'admin/soal/$1/$2/$3';
$route['tsoal'] = 'admin/tambahsoal';
$route['usoal'] = 'admin/uploadsoal';
$route['download/(:any)'] = 'admin/download/$1';
$route['editsoal/(:any)/(:num)'] = 'admin/esoal/$1/$2';
$route['ujian'] = 'admin/ujian';
$route['pilihsoal/(:num)/(:num)/(:num)'] = 'admin/pilihsoal/$1/$2/$3';
$route['pilihsoalessay/(:num)/(:num)/(:num)'] = 'admin/pilihsoalessay/$1/$2/$3';
//LIVE SCORE
$route['livescore-new'] = 'login/livescore';
$route['liveupdatescore'] = 'login/liveupdatescore';
$route['livescore-new/(:num)'] = 'login/livescore/$1';
$route['liveupdatescore/(:num)'] = 'login/liveupdatescore/$1';
//LIVE PEROLEHAN
$route['liveperolehan'] = 'login/liveperolehan';
$route['liveperolehanscore'] = 'login/liveperolehanscore';
$route['liveperolehan/(:num)'] = 'login/liveperolehan/$1';
$route['liveperolehanscore/(:num)'] = 'login/liveperolehanscore/$1';
//PPDB
$route['intro'] = 'admin/intro';
$route['carousel'] = 'admin/carousel';
$route['tugas_tambahan'] = 'admin/tugas_tambahan';
$route['lihat_csiswa'] = 'admin/lihat_csiswa';
$route['FAQ'] = 'admin/FAQ';
$route['pengumuman'] = 'admin/pengumuman';
//ETC
$route['404_override'] = 'admin/error';
$route['translate_uri_dashes'] = FALSE;
