<?php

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

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\TransactionKategoriController;
use App\Http\Controllers\HalaqohController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengajarController;
// use App\Http\Controllers\PrometheusController;
use App\Http\Controllers\PSBController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SemesterController;

Auth::routes();

Route::group(['middleware' => []], function () {

	// Route::get('halo', function () {
	// 	return "Halo, Selamat Datang Di FHQ An-nashr";
	// });

	Route::get('/', 'HomeController@profile');
	Route::get('/home', 'HomeController@profile')->name('home');
	Route::get('/dashboard', 'HomeController@index')->name('dashboard')->middleware(['role:admin']);
	Route::get('/admin/clear-cache/{key?}', 'HomeController@clearCache')->name('clear.cache');


	Route::get('/rekap-nilai', [HomeController::class, 'rekapNilai'])->name('rekap.nilai')->middleware(['permission:rekap-nilai.view']);
	Route::get('/rekap-nilai/download', 'HomeController@exportRekapNilai')->name('rekap.nilai.download')->middleware(['permission:rekap-nilai.download']);
	
	Route::get('/rekap-kbm', 			'AbsensiController@rekapKBM')->name('rekap.kbm')->middleware(['permission:rekap-kbm.view']);
	Route::get('/rekap-kbm/download', 	'AbsensiController@exportRekapKBM')->name('rekap.kbm.download')->middleware(['permission:rekap-kbm.download']);

	Route::get('/rekap-kehadiran', 	'HomeController@rekapKehadiran')->name('rekap.kehadiran');//->middleware(['permission:rekap-nilai.view']);

	Route::get('/profile', 'HomeController@profile')->name('profile');
	Route::get('/profile/edit', 'HomeController@profile_edit')->name('profile.edit');
	Route::post('/profile/edit', 'HomeController@profile_edit_save')->name('profile.edit.save');

	/**
	 * Absensi KBM
	 */
	Route::get('/absensi', 			 	[AbsensiController::class, 'absensi'])->name('absensi');
	Route::get('/absensi/add', 		 	[AbsensiController::class, 'absensi_form'])->name('absensi.add');
	Route::post('/absensi/save', 	 	[AbsensiController::class, 'save'])->name('absensi.save');
	Route::get('/absensi/edit/{id}', 	[AbsensiController::class, 'edit'])->name('absensi.edit');
	Route::post('/absensi/update',	 	[AbsensiController::class, 'update'])->name('absensi.update');
	Route::get('/absensi/remove/{id}', 	[AbsensiController::class, 'remove'])->name('absensi.remove');
	Route::get('/absensi/{id}/reload',	[AbsensiController::class, 'reloadPeserta'])->name('absensi.reload');

	/**
	 * Lembaga
	 */
	Route::get('lembaga', 'LembagaController@index');
	Route::get('lembaga/add', 'LembagaController@showFormAdd');
	Route::post('lembaga/postadd', 'LembagaController@add');
	Route::delete('lembaga/remove/{id}', 'LembagaController@remove');
	Route::get('lembaga/detail/{id}', 'LembagaController@detail');
	Route::get('lembaga/{reference}/semester', 'SemesterController@index');

	/**
	 * Santri
	 */
	Route::get('santri', 'SantriController@index')->name('santri.index')->middleware(['permission:list-santri']);
	Route::get('santri/export', [SantriController::class, 'export'])->middleware(['permission:list-santri']);
	Route::get('santri/import/template', [SantriController::class, 'template'])->middleware(['permission:add-santri']);
	Route::post('santri/import', [SantriController::class, 'import'])->middleware(['permission:add-santri']);
	Route::get('santri/add', 'SantriController@add')->middleware(['permission:add-santri']);
	Route::get('santri/edit/{id}', 'SantriController@edit')->middleware(['permission:edit-santri']);
	Route::post('santri/save', 'SantriController@save')->middleware(['permission:edit-santri']);
	Route::get('santri/profile/{santriId}', 'SantriController@profile')->name('santri.profile');//->middleware(['permission:profile-santri']);

	Route::get('peserta/{pesertaId}', 'SantriController@mutabaah')->name('santri.mutabaah');//->middleware(['permission:profile-santri']);

	/**
	 * Pengajar
	 */
	Route::get('pengajar', 					[PengajarController::class, 'index'])->name('pengajar')->middleware(['permission:list-pengajar']);
	Route::get('pengajar/add', 				[PengajarController::class, 'add'])->name('pengajar.add')->middleware(['permission:add-pengajar']);
	Route::post('pengajar/add', 			[PengajarController::class, 'addPost'])->name('pengajar.add')->middleware(['permission:add-pengajar']);

	Route::get('pengajar/{id}', 			[PengajarController::class, 'show'])->middleware(['permission:detail-pengajar']);
	Route::get('pengajar/edit/{id}', 		[PengajarController::class, 'edit'])->middleware(['permission:edit-pengajar']);
	Route::post('pengajar/save', 			[PengajarController::class, 'save'])->middleware(['permission:add-pengajar']);
	Route::delete('pengajar/remove/{id}', 	[PengajarController::class, 'destroy'])->middleware(['permission:delete-pengajar']);

	/**
	 * Semester
	 */
	Route::get('semester', 'SemesterController@index')->name('semester')->middleware(['permission:list-semester']);
	Route::get('semester/add', 'SemesterController@add')->name('semester.add')->middleware(['permission:list-semester']);
	Route::get('semester/edit/{id}', 'SemesterController@edit')->name('semester.edit')->middleware(['permission:list-semester']);
	Route::post('semester/save', 'SemesterController@save')->name('semester.save')->middleware(['permission:list-semester']);
	Route::get('semester/{reference}/halaqoh', 'HalaqohController@lists');

	/**
	 * Program
	 */
	Route::get('program', 'ProgramController@index')->name('program.index')->middleware(['permission:list-program']);
	Route::get('program/add', 'ProgramController@add')->name('program.add')->middleware(['permission:list-program']);
	Route::post('program/store', 'ProgramController@store')->name('program.store')->middleware(['permission:list-program']);
	Route::get('program/edit/{id}', 'ProgramController@edit')->name('program.edit')->middleware(['permission:list-program']);
	Route::post('program/save', 'ProgramController@save')->name('program.save')->middleware(['permission:list-program']);
	Route::get('program/template/{id}', [ProgramController::class, 'downloadTemplate'])->name('program.template')->middleware(['permission:list-program']);
	Route::get('program/template-default/{id}', [ProgramController::class, 'downloadDefaultTemplate'])->name('program.template.default')->middleware(['permission:list-program']);
	Route::post('program/default-raport', [ProgramController::class, 'saveDefaultRaport'])->name('program.default.raport')->middleware(['permission:list-program']);
	Route::post('program/default-infaq', [ProgramController::class, 'saveDefaultInfaq'])->name('program.default.infaq')->middleware(['permission:list-program']);

	/**
	 * Halaqoh
	 */
	Route::get('halaqoh', 'HalaqohController@lists')->name('halaqoh.index')->middleware(['permission:list-halaqoh']);
	Route::delete('halaqoh/remove', 'HalaqohController@remove');
	Route::get('halaqoh/add', 'HalaqohController@add')->name('halaqoh.add');
	Route::get('halaqoh/manage', 'HalaqohController@manage')->name('halaqoh.manage');
	Route::get('halaqoh/manage/v2', 'HalaqohController@manage_v2')->name('halaqoh.manage.v2');
	Route::post('halaqoh/add', 'HalaqohController@save')->name('halaqoh.addPost');

	Route::get('halaqoh/{halaqohReference?}/edit-data', 'HalaqohController@editView')->name('halaqoh.edit');
	Route::post('halaqoh/{halaqohReference?}/edit-data', 'HalaqohController@editPost')->name('halaqoh.editPost');
	Route::delete('halaqoh/{halaqohReference}/delete', 'HalaqohController@deleteHalaqoh')->name('halaqoh.delete');

	Route::get('halaqoh/pindah/{halaqohId?}/{pesertaId?}', 'HalaqohController@pindah')->name('halaqoh.pindah')->middleware(['permission:edit-halaqoh']);
	Route::post('halaqoh/pindah', 'HalaqohController@pindahPost')->name('halaqoh.pindahPost')->middleware(['permission:edit-halaqoh']);

	Route::get('halaqoh/peserta/add/{halaqohId?}', 'HalaqohController@addPeserta')->name('halaqoh.peserta.add')->middleware(['permission:edit-halaqoh']);
	Route::post('halaqoh/peserta/add', 'HalaqohController@addPesertaPost')->name('halaqoh.peserta.addPost')->middleware(['permission:edit-halaqoh']);
	
	Route::get('halaqoh/peserta/cuti', 		[HalaqohController::class, 'cuti'])->name('halaqoh.peserta.cuti')->middleware(['permission:edit-halaqoh']);
	Route::post('halaqoh/peserta/cuti', 	[HalaqohController::class, 'cuti'])->middleware(['permission:edit-halaqoh']);
	Route::get('halaqoh/peserta/restore/{pesertaId?}', 	[HalaqohController::class, 'cutiRestore'])->name('halaqoh.peserta.cuti.restore')->middleware(['permission:edit-halaqoh']);

	Route::get('halaqoh/{reference}', 'HalaqohController@detail')->name('halaqoh.detail')->middleware(['permission:detail-halaqoh']);
	Route::get('halaqoh/{reference}/edit', 'HalaqohController@editDetail')->name('halaqoh.editNilai')->middleware(['permission:input-nilai']);
	Route::put('halaqoh/{reference}', 'HalaqohController@save');
	Route::post('halaqoh-detail/save', 'HalaqohController@saveDetail')->middleware(['permission:input-nilai']);
	Route::get('halaqoh/{reference}/peserta/{pesertaId}/evaluasi', [HalaqohController::class, 'evaluasi'])->name('halaqoh.peserta.evaluasi')->middleware(['permission:input-nilai']);
	Route::post('halaqoh/{reference}/peserta/{pesertaId}/evaluasi', [HalaqohController::class, 'saveEvaluasi'])->name('halaqoh.peserta.evaluasi.save')->middleware(['permission:input-nilai']);
	Route::post('halaqoh-detail/peserta/{pesertaId}/notes', [HalaqohController::class, 'saveNotes'])->name('halaqoh.peserta.notes')->middleware(['permission:input-nilai']);
	Route::post('halaqoh-detail/daftar-ulang', 'HalaqohController@saveDaftarUlang')->name('halaqoh.du.save')->middleware(['permission:input-nilai']);
	Route::post('halaqoh-detail/daftar-ulang/{id}/remove', 'HalaqohController@removeDaftarUlang')->name('halaqoh.du.remove')->middleware(['permission:input-nilai']);
	Route::get('/raport-peserta/{pesertaId?}', 'HalaqohController@viewRaport')->name('peserta.raport.print');

	/**
	 * Change Password
	 */
	Route::get('/change-password', 	[UserController::class, 'changePassword']);
	Route::post('/change-password', [UserController::class, 'changePasswordProcess']);


    /**
     * Role & Permission
     */
    Route::get('/role/{id?}', 'RolePermissionController@index')->name('role');
    Route::post('/role/save', 'RolePermissionController@save')->name('role.save');
    Route::post('/user-role/save', 'RolePermissionController@userRoleSave')->name('user-role.save')->middleware(['permission:user-role.save']);
	Route::get('/user-role/remove/{userId}/{roleId}', 'RolePermissionController@userRoleRemove')->name('user-role.remove')->middleware(['permission:user-role.remove']);
    Route::get('/permissions', 'RolePermissionController@permissions')->name('permissions');
    Route::view('/permissions/add', 'pages.permission.form')->name('permissions.add');
    Route::post('/permissions/save', 'RolePermissionController@permissionsPost')->name('permissions.save');

	Route::get('/users', 							[UserController::class, 'index'])->name('users')->middleware(['permission:users']);
	Route::get('/users/add', 						[UserController::class, 'add'])->name('users.add')->middleware(['permission:users']);
	Route::post('/users/add', 						[UserController::class, 'create'])->name('users.add')->middleware(['permission:users']);
	Route::get('/users/reset-password/{userId}',	[UserController::class, 'resetPassword'])->name('users.reset-password')->middleware(['permission:users.reset-password']);

	/**
	 * Settings
	 */
	Route::get('settings/{setting}/download', [SettingController::class, 'download'])->name('settings.download');
	Route::resource('settings', 'SettingController');

	/**
	 * Finance & Accounting (Kas Masuk & Keluar)
	 */
	if (env('FEATURE_FINANCE', false)) {
		Route::prefix('keuangan')->name('keuangan.')->group(function () {
			Route::get('', 				[FinanceController::class, 'index'])->name('index')->middleware(['permission:list-keuangan']);
			Route::get('export', 		[FinanceController::class, 'export'])->name('export')->middleware(['permission:list-keuangan']);
			Route::get('add', 			[FinanceController::class, 'create'])->name('create')->middleware(['permission:add-keuangan']);
			Route::post('add', 			[FinanceController::class, 'store'])->name('store')->middleware(['permission:add-keuangan']);
			Route::get('{id}/edit', 	[FinanceController::class, 'edit'])->name('edit')->middleware(['permission:edit-keuangan']);
			Route::put('{id}', 			[FinanceController::class, 'update'])->name('update')->middleware(['permission:edit-keuangan']);
			Route::delete('{id}', 		[FinanceController::class, 'destroy'])->name('destroy')->middleware(['permission:delete-keuangan']);

			// Manage Kategori
			Route::prefix('kategori')->name('kategori.')->group(function () {
				Route::get('',           [TransactionKategoriController::class, 'index'])->name('index')->middleware(['permission:list-keuangan-kategori']);
				Route::get('add',        [TransactionKategoriController::class, 'create'])->name('create')->middleware(['permission:add-keuangan-kategori']);
				Route::post('add',       [TransactionKategoriController::class, 'store'])->name('store')->middleware(['permission:add-keuangan-kategori']);
				Route::post('quick-add', [TransactionKategoriController::class, 'quickStore'])->name('quick-add')->middleware(['permission:add-keuangan-kategori']);
				Route::get('{id}/edit',  [TransactionKategoriController::class, 'edit'])->name('edit')->middleware(['permission:edit-keuangan-kategori']);
				Route::put('{id}',       [TransactionKategoriController::class, 'update'])->name('update')->middleware(['permission:edit-keuangan-kategori']);
				Route::delete('{id}',    [TransactionKategoriController::class, 'destroy'])->name('destroy')->middleware(['permission:delete-keuangan-kategori']);
			});
		});
	}

});

Route::get('halaqoh-25', 'PublicController@halaqoh25');
Route::get('halaqoh-26', 'PublicController@halaqoh26');
Route::get('halaqoh-27', 'PublicController@halaqoh27');
Route::get('halaqoh-28', 'PublicController@halaqoh28');
Route::get('halaqoh-29', 'PublicController@halaqoh29');
Route::get('halaqoh-30', 'PublicController@halaqoh30');
Route::get('halaqoh-31', 'PublicController@halaqoh31');
Route::get('halaqoh-32', 'PublicController@halaqoh32');
Route::get('halaqoh-33', 'PublicController@halaqoh33');

Route::get('halaqoh-info/{semesterId}', [PublicController::class, 'halaqohInfo']);
// Route::view('register', 'auth.register')->name('register');

Route::get('/version', function(){
	return env('APP_VERSION', '1.0.0');
});

// Route::get('/metrics', [PrometheusController::class, 'metrics']);

Route::any('/public/daftar-ulang/{semester}/{hash}', [PublicController::class, 'daftarUlang'])->name('public.du.form');
Route::get('/public/daftar-ulang/success', 		     [PublicController::class, 'daftarUlangSuccess'])->name('public.du.success');

Route::prefix('/daftar-ulang')->name('du')->group(function() {
	Route::get('', 				[PSBController::class, 'daftarUlang']);
	Route::get('/summary', 		[PSBController::class, 'daftarUlangSummary'])->name('.summary');
	Route::get('/pengaturan',	[PSBController::class, 'pengaturanDaftarUlang'])->name('.pengaturan')->middleware(['permission:rekap-nilai.view']);
	Route::post('/pengaturan',	[PSBController::class, 'savePengaturanDaftarUlang'])->name('.pengaturan.save')->middleware(['permission:rekap-nilai.view']);
	Route::post('/pengaturan/toggle', [PSBController::class, 'toggleDaftarUlang'])->name('.toggle')->middleware(['permission:rekap-nilai.view']);

	Route::match(['get', 'post'], '/{id}/edit', [PSBController::class, 'editDaftarUlang'])->name('.edit');
	Route::post('/{id}/remove', [PSBController::class, 'removeDaftarUlang'])->name('.remove');

	// Route::get('/add', 		[PSBController::class, 'formDaftarUlang'])->name('.add');
	Route::patch('/{id}/verify', 	 [PSBController::class, 'verify'])->name('.verify');
	Route::get('/sync-next-peserta', [PSBController::class, 'syncNextPesertDaftarUlang'])->name('.sync-next-peserta');
});

Route::prefix('/psb')->name('psb')->group(function() {
	Route::get('', 					 [PSBController::class, 'daftarCalonSantri']);
});