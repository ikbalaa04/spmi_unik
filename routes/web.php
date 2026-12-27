<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

//Auth
Route::get('login', 'AuthController@index')->name('login');
Route::post('proses', 'AuthController@proses')->middleware('throttle:10,1');
Route::post('logout', 'AuthController@logout')->name('logout');

//HOME
Route::get('/', 'HomeController@index')->name('home');

Route::get('tabel/{prodi:kode}', 'HomeController@tabel');
Route::get('tabel/berkas/{element}', 'HomeController@berkas');
Route::get('tabel/view/{berkas}', 'HomeController@view');

Route::get('single-search', 'HomeController@singleSearch')->name('singleSearch');
Route::post('single-search/hasil', 'HomeController@hasilsingleSearch');

Route::get('multiple-search', 'HomeController@multiSearch')->name('multipleSearch');
Route::post('multi-search/hasil', 'HomeController@hasilmultiSearch');

Route::get('diagram', 'HomeController@diagram')->name('diagram');
Route::redirect('diagram/login', '/login');
Route::get('diagram/{prodi:kode}', 'HomeController@radarDiagram');
Route::get('akreditasi', 'AkreditasiController@publicIndex')->name('akreditasi.public');
Route::get('site-media/{filename}', 'SiteSettingController@media')
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('site-settings.media');

Route::middleware(['auth', 'cekRole:Admin,Ketua LPM,Ketua Program Studi,Dosen,UPPS,Mahasiswa,Alumni'])->group(function () {
//DASHBOARD
    Route::get('dashboard', 'DashboardController@index')->name('dashboard');
    Route::get('profil', 'ProfileController@edit')->name('profile.edit');
    Route::put('profil', 'ProfileController@update')->name('profile.update');

    Route::get('kriteria/{jenjang:kode}', 'KriteriaController@index')->name('kriteria.show')->middleware('cekRole:Admin');
    Route::get('prodi/{prodi:kode}', 'ProdiController@index')->name('prodi.show');
    Route::get('prodi/{prodi:kode}/{label}', 'ProdiController@butir')->name('prodi.butir');

//C1
    Route::post('kriteria/store', 'KriteriaController@store')->middleware('cekRole:Admin');
    Route::delete('kriteria/hapus/{l1}', 'KriteriaController@hapus')->middleware('cekRole:Admin');
    Route::put('kriteria/put/{l1}', 'KriteriaController@put')->middleware('cekRole:Admin');

//C1.x
    Route::get('sub-kriteria/l2/{jenjang:kode}', 'Level2Controller@sort')->middleware('cekRole:Admin');
    Route::get('sub-kriteria/l2', 'Level2Controller@index')->name('level2')->middleware('cekRole:Admin');
    Route::post('sub-kriteria/l2/post', 'Level2Controller@store')->middleware('cekRole:Admin');
    Route::delete('sub-kriteria/l2/hapus/{l2}', 'Level2Controller@hapus')->middleware('cekRole:Admin');
    Route::put('sub-kriteria/l2/put/{l2}', 'Level2Controller@put')->middleware('cekRole:Admin');

//C1.x.x
    Route::get('sub-kriteria/l3/{jenjang:kode}', 'Level3Controller@sort')->middleware('cekRole:Admin');
    Route::get('sub-kriteria/l3', 'Level3Controller@index')->name('level3')->middleware('cekRole:Admin');
    Route::post('sub-kriteria/l3/post', 'Level3Controller@store')->middleware('cekRole:Admin');
    Route::delete('sub-kriteria/l3/hapus/{l3}', 'Level3Controller@hapus')->middleware('cekRole:Admin');
    Route::put('sub-kriteria/l3/put/{l3}', 'Level3Controller@put')->middleware('cekRole:Admin');

//C1.x.x
    Route::get('sub-kriteria/l4/{jenjang:kode}', 'Level4Controller@sort')->middleware('cekRole:Admin');
    Route::get('sub-kriteria/l4', 'Level4Controller@index')->name('level4')->middleware('cekRole:Admin');
    Route::post('sub-kriteria/l4/post', 'Level4Controller@store')->middleware('cekRole:Admin');
    Route::delete('sub-kriteria/l4/hapus/{l4}', 'Level4Controller@hapus')->middleware('cekRole:Admin');
    Route::put('sub-kriteria/l4/put/{l4}', 'Level4Controller@put')->middleware('cekRole:Admin');

//Indikator
    Route::post('indikator/store', 'IndikatorController@store')->middleware('cekRole:Admin');
    Route::get('indikator/input-score/{indikator}', 'IndikatorController@inputScore')->middleware('cekRole:Admin');
    Route::post('indikator/store-score', 'IndikatorController@storeScore')->middleware('cekRole:Admin');
    Route::get('indikator/cek-score/{indikator}', 'IndikatorController@cekScore')->middleware('cekRole:Admin');

    Route::get('indikator/konfirmasi/{indikator}', 'IndikatorController@konfirmasi')->middleware('cekRole:Admin');
    Route::delete('indikator/hapus/{indikator}', 'IndikatorController@hapusIndikator')->middleware('cekRole:Admin');
    Route::get('indikator/edit/{indikator}', 'IndikatorController@editFormIndikator')->middleware('cekRole:Admin');
    Route::put('indikator/put/{indikator}', 'IndikatorController@putIndikator')->middleware('cekRole:Admin');

    Route::get('indikator/konfrimasi-score/{score}', 'IndikatorController@konfirmasiScore')->middleware('cekRole:Admin');
    Route::delete('indikator/score-hapus/{score}', 'IndikatorController@hapusScore')->middleware('cekRole:Admin');
    Route::get('indikator/score/edit/{score}', 'IndikatorController@editScore')->middleware('cekRole:Admin');
    Route::put('indikator/score/put/{score}', 'IndikatorController@putScore')->middleware('cekRole:Admin');

//Element
    Route::get('element/tambah', 'ElementController@tambahElement')->name('tambah-element');
    Route::post('element/store', 'ElementController@store');

    Route::get('element/unggah-berkas/{element}', 'ElementController@unggahBerkas');
    Route::post('element/store-berkas', 'ElementController@storeBerkas');
    Route::get('element/lihat-berkas/{element}', 'ElementController@lihatBerkas');

    Route::get('element/syarat-akreditasi/{element}', 'ElementController@akreditas');
    Route::put('element/put-akreditasi/{element}', 'ElementController@putAkreditas');

    Route::get('element/syarat-unggul/{element}', 'ElementController@unggul');
    Route::put('element/put-unggul/{element}', 'ElementController@putUnggul');

    Route::get('element/syarat-baik/{element}', 'ElementController@baik');
    Route::put('element/put-baik/{element}', 'ElementController@putBaik');

    Route::delete('element/reset/{element}', 'ElementController@resetData');
    Route::get('element/konfirmasi/{element}', 'ElementController@konfirHapus');
    Route::delete('element/delete/{element}', 'ElementController@delete');

    Route::get('element/detail/{element}', 'ElementController@detailElement');
    Route::put('element/bobot/put/{element}', 'ElementController@putBobot');

    Route::get('element/{prodi:kode}', 'ElementController@index')->name('element.show');
    Route::get('indikator/{jenjang:kode}', 'IndikatorController@index')->name('indikator.show')->middleware('cekRole:Admin');

//DATA BERKAS
    Route::get('berkas/cari', 'BerkasController@cari')->name('berkas');
    Route::post('berkas/hasil', 'BerkasController@hasil');
    Route::get('berkas/{berkas}', 'BerkasController@detail');
    Route::get('berkas/{berkas}/file', 'BerkasController@file')->name('berkas.file');

    Route::delete('berkas/hapus/{berkas}', 'BerkasController@hapus');
    Route::get('berkas/edit/{berkas}', 'BerkasController@edit');
    Route::put('berkas/put/{berkas}', 'BerkasController@put');

//Pengaturan
    Route::get('jenjang-pendidkan', 'PengaturanController@jenjang')->name('jenjang')->middleware('cekRole:Admin,UPPS');
    Route::post('jenjang-pendidikan/post', 'PengaturanController@jenjangPost')->middleware('cekRole:Admin,UPPS');
    Route::delete('jenjang-pendidikan/hapus/{jenjang}', 'PengaturanController@jenjangDelete')->middleware('cekRole:Admin,UPPS');
    Route::put('jenjang-pendidikan/put/{jenjang}', 'PengaturanController@jenjangPut')->middleware('cekRole:Admin,UPPS');

    Route::get('program-studi', 'PengaturanController@prodi')->name('prodi')->middleware('cekRole:Admin,UPPS');
    Route::post('program-studi/post', 'PengaturanController@prodiPost')->middleware('cekRole:Admin,UPPS');
    Route::delete('program-studi/hapus/{prodi}', 'PengaturanController@prodiDelete')->middleware('cekRole:Admin,UPPS');
    Route::put('program-studi/put/{prodi}', 'PengaturanController@prodiPut')->middleware('cekRole:Admin,UPPS');

    Route::middleware('cekRole:Admin')->group(function () {
        Route::get('pengaturan/identitas-situs', 'SiteSettingController@edit')->name('site-settings.edit');
        Route::put('pengaturan/identitas-situs', 'SiteSettingController@update')->name('site-settings.update');
        Route::post('pengaturan/akreditasi/institusi', 'AkreditasiController@storeInstitution')
            ->name('akreditasi.institution.store');
        Route::put('pengaturan/akreditasi/institusi', 'AkreditasiController@updateInstitution')
            ->name('akreditasi.institution.update');
        Route::delete('pengaturan/akreditasi/institusi', 'AkreditasiController@destroyInstitution')
            ->name('akreditasi.institution.destroy');
        Route::get('pengaturan/akreditasi', 'AkreditasiController@index')->name('akreditasi.admin.index');
        Route::post('pengaturan/akreditasi', 'AkreditasiController@store')->name('akreditasi.admin.store');
        Route::put('pengaturan/akreditasi/{akreditasi}', 'AkreditasiController@update')
            ->name('akreditasi.admin.update');
        Route::delete('pengaturan/akreditasi/{akreditasi}', 'AkreditasiController@destroy')
            ->name('akreditasi.admin.destroy');
    });

    Route::middleware('cekRole:Admin')->group(function () {
        Route::get('users', 'AdminController@index')->name('users');
        Route::get('users/tambah/admin', 'AdminController@tambahAdmin')->name('tambah-admin');
        Route::get('users/tambah/ketua-lpm', 'AdminController@tambahLpm')->name('tambah-lpm');
        Route::get('users/tambah/ketua-program-studi', 'AdminController@tambahKaprodi')->name('tambah-kaprodi');
        Route::get('users/tambah/dosen', 'AdminController@tambahDosen')->name('tambah-dosen');
        Route::get('users/tambah/upps', 'AdminController@tambahUpps')->name('tambah-upps');
        Route::get('users/tambah/mahasiswa-alumni', 'AdminController@tambahMhsAlm')->name('tambah-mhsalm');
        Route::post('users/store', 'AdminController@store');
        Route::delete('users/hapus/{user}', 'AdminController@hapus');
        Route::get('users/edit/{user}', 'AdminController@edit');
        Route::put('users/put/{user}', 'AdminController@put');
    });

//DATA TARGET PENCAPAIAN
    Route::get('target', 'TargetController@index')->name('target');
    Route::get('target/{prodi:kode}', 'TargetController@detail');
    Route::post('target/create-target/{prodi:kode}', 'TargetController@createTarget')->name('target.create');
    Route::put('target/update/{target}', 'TargetController@update');

//DATA MAHASISWA
    Route::get('data/mahasiswa/{prodi:kode}', 'MahasiswaController@index');
    Route::get('data/mahasiswa/tambah/{prodi:kode}', 'MahasiswaController@tambah');
    Route::post('data/mahasiswa/store', 'MahasiswaController@store');

});

//Dropdown Ajax [Buat Element, Cari Berkas]
Route::post('dropdownlist/getJen', 'dropdownController@getJen')->name('getJen');
Route::post('dropdownlist/getPro', 'dropdownController@getPro')->name('getPro');
Route::post('dropdownlist/getIndikator', 'dropdownController@getIndikator')->name('getInd');
Route::post('dropdownlist/getScore', 'dropdownController@getScore')->name('getScore');
Route::post('dropdownlist/getl1', 'dropdownController@getL1')->name('l1');
Route::post('dropdownlist/getl2', 'dropdownController@getL2')->name('l2');
Route::post('dropdownlist/getl3', 'dropdownController@getL3')->name('l3');
Route::post('dropdownlist/getl4', 'dropdownController@getL4')->name('l4');

//NO MULTIPLE SAAT EDIT BERKAS
Route::post('dropdownlist/getl1ne', 'dropdownController@getL1ne')->name('l1ne')->middleware('auth');
Route::post('dropdownlist/getl2ne', 'dropdownController@getL2ne')->name('l2ne')->middleware('auth');
Route::post('dropdownlist/getl3ne', 'dropdownController@getL3ne')->name('l3ne')->middleware('auth');
Route::post('dropdownlist/getl4ne', 'dropdownController@getL4ne')->name('l4ne')->middleware('auth');

//NO MULTIPLE [Sub Butir L2 - L4]
Route::post('dropdownlist/getjn', 'dropdownController@getjn')->name('jn');
Route::post('dropdownlist/getl1n', 'dropdownController@getL1n')->name('l1n');
Route::post('dropdownlist/getl2n', 'dropdownController@getL2n')->name('l2n');
Route::post('dropdownlist/getl3n', 'dropdownController@getL3n')->name('l3n');
Route::post('dropdownlist/getl4n', 'dropdownController@getL4n')->name('l4n');

//NO MULTIPLE SAAT EDIT LEVEL [Sub Butir L2 - L4]
Route::post('dropdownlist/getjnu', 'dropdownController@getjnu')->name('jnu');
Route::post('dropdownlist/getl1nu', 'dropdownController@getL1nu')->name('l1nu');
Route::post('dropdownlist/getl2nu', 'dropdownController@getL2u')->name('l2nu');
Route::post('dropdownlist/getl3nu', 'dropdownController@getL3u')->name('l3nu');
Route::post('dropdownlist/getl4nu', 'dropdownController@getL4u')->name('l4nu');
