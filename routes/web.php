<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\QuanLy\BaoCaoController;
use App\Http\Controllers\QuanLy\DienNuocController;
use App\Http\Controllers\QuanLy\DonDangKyController;
use App\Http\Controllers\QuanLy\DotDangKyController;
use App\Http\Controllers\QuanLy\FileController as QuanLyFileController;
use App\Http\Controllers\QuanLy\HoaDonController;
use App\Http\Controllers\QuanLy\NotificationController as QuanLyNotificationController;
use App\Http\Controllers\QuanLy\PhongController;
use App\Http\Controllers\QuanLy\QuanLyController;
use App\Http\Controllers\QuanLy\QuanLySinhVienController;
use App\Http\Controllers\QuanLy\SuCoController;
use App\Http\Controllers\QuanLy\TaiKhoanController;
use App\Http\Controllers\QuanLy\TaiSanController;
use App\Http\Controllers\QuanLy\TangController;
use App\Http\Controllers\QuanLy\ThanhToanKyLuatController as QuanLyThanhToanKyLuatController;
use App\Http\Controllers\QuanLy\ThongBaoController;
use App\Http\Controllers\QuanLy\ToaController;
use App\Http\Controllers\QuanLy\ViPhamKiLuatController;
use App\Http\Controllers\QuanLy\YeuCauChuyenPhongController;
use App\Http\Controllers\QuanLy\YeuCauGiaHanController;
use App\Http\Controllers\QuanLy\YeuCauRoiKtxController;
use App\Http\Controllers\Student\FileController;
use App\Http\Controllers\Student\HoaDonController as StudentHoaDonController;
use App\Http\Controllers\Student\HoSoController;
use App\Http\Controllers\Student\KyLuatController;
use App\Http\Controllers\Student\PhongOController;
use App\Http\Controllers\Student\SinhVienController;
use App\Http\Controllers\Student\SuCoController as StudentSuCoController;
use App\Http\Controllers\Student\ThanhToanKyLuatController as StudentThanhToanKyLuatController;
use App\Http\Controllers\Student\ThongBaoController as StudentThongBaoController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $user = Auth::guard('tai_khoan')->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->vai_tro) {
        1 => redirect()->route('quanly.dashboard'),
        2 => redirect()->route('sinhvien.dashboard'),
        default => abort(403),
    };
});

// PHẦN 1: ĐĂNG NHẬP
Route::middleware('guest:tai_khoan')->group(function () {
    Route::get('/dang-nhap', [LoginController::class, 'show'])->name('login');
    Route::post('/dang-nhap', [LoginController::class, 'authenticate'])
        ->middleware('throttle:10,1') // Giới hạn 10 lần thử/phút chống brute-force
        ->name('login.authenticate');
});

Route::post('/dang-xuat', [LoginController::class, 'logout'])
    ->middleware('auth:tai_khoan')
    ->name('logout');

Route::middleware(['auth:tai_khoan', 'tai_khoan.active', 'role.sinhvien'])
    ->prefix('sinh-vien')
    ->name('sinhvien.')
    ->group(function (): void {
        Route::get('/', [SinhVienController::class, 'dashboard'])->name('dashboard');

        Route::get('/phong-o', [PhongOController::class, 'index'])->name('rooms.index');
        Route::post('/phong-o/dang-ky/{dotDangKy}', [PhongOController::class, 'storeApplication'])
            ->middleware('throttle:10,1')
            ->name('rooms.applications.store');
        Route::post('/hop-dong/{hopDong}/xac-nhan', [PhongOController::class, 'signContract'])
            ->name('rooms.contracts.sign');
        Route::post('/phong-o/roi-ky-tuc-xa', [PhongOController::class, 'storeLeaveRequest'])
            ->middleware('throttle:5,1')
            ->name('rooms.leave-requests.store');
        Route::delete('/phong-o/roi-ky-tuc-xa/{id}', [PhongOController::class, 'cancelLeaveRequest'])
            ->whereNumber('id')->name('rooms.leave-requests.cancel');
        Route::post('/phong-o/chuyen-phong', [PhongOController::class, 'storeRoomTransferRequest'])
            ->middleware('throttle:5,1')->name('rooms.transfers.store');
        Route::post('/hop-dong/{hopDong}/gia-han', [PhongOController::class, 'storeExtensionRequest'])
            ->middleware('throttle:5,1')
            ->name('rooms.extension-requests.store');

        Route::get('/hoa-don', [StudentHoaDonController::class, 'index'])->name('invoices.index');
        Route::get('/hoa-don/{hoaDon}', [StudentHoaDonController::class, 'show'])
            ->whereNumber('hoaDon')->name('invoices.show');
        Route::post('/hoa-don/{hoaDon}/thanh-toan', [StudentHoaDonController::class, 'storePaymentReport'])
            ->middleware('throttle:5,1')
            ->name('invoices.payment.store');
        Route::get('/tep/{loai}/{id}', [FileController::class, 'show'])
            ->whereIn('loai', ['su-co', 'hoa-don', 'hoa-don-thanh-toan', 'ky-luat', 'ky-luat-thanh-toan'])
            ->whereNumber('id')
            ->name('files.show');

        Route::get('/su-co', [StudentSuCoController::class, 'index'])->name('incidents.index');
        Route::post('/su-co', [StudentSuCoController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('incidents.store');
        Route::get('/su-co/{id}', [StudentSuCoController::class, 'show'])->whereNumber('id')->name('incidents.show');
        Route::put('/su-co/{id}', [StudentSuCoController::class, 'update'])->whereNumber('id')->name('incidents.update');
        Route::delete('/su-co/{id}', [StudentSuCoController::class, 'destroy'])->whereNumber('id')->name('incidents.destroy');

        Route::get('/thong-bao', [StudentThongBaoController::class, 'index'])->name('notifications.index');
        Route::post('/thong-bao/{thongBao}/da-doc', [StudentThongBaoController::class, 'markRead'])
            ->name('notifications.read');

        Route::get('/ky-luat', [KyLuatController::class, 'index'])->name('discipline.index');
        Route::get('/ky-luat/thanh-toan', [StudentThanhToanKyLuatController::class, 'index'])->name('discipline.payments.index');
        Route::post('/ky-luat/{vi_pham_ki_luat}/thanh-toan', [StudentThanhToanKyLuatController::class, 'store'])
            ->whereNumber('vi_pham_ki_luat')->middleware('throttle:5,1')->name('discipline.payments.store');

        Route::get('/ho-so', [HoSoController::class, 'index'])->name('profile.index');
        Route::put('/ho-so', [HoSoController::class, 'update'])->name('profile.update');
        Route::put('/ho-so/mat-khau', [HoSoController::class, 'updatePassword'])
            ->middleware('throttle:5,1')
            ->name('profile.password.update');
    });

// PHẦN 3: QUẢN LÝ
Route::middleware(['auth:tai_khoan', 'tai_khoan.active', 'quanly.role', 'quanly.permission'])
    ->prefix('quan-ly')
    ->name('quanly.')
    ->group(function () {
        Route::get('/', [QuanLyController::class, 'dashboard'])->name('dashboard');
        Route::get('/thong-bao-cua-toi', [QuanLyNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/thong-bao-cua-toi/{notification}/da-doc', [QuanLyNotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/thong-bao-cua-toi/da-doc-het', [QuanLyNotificationController::class, 'markAllRead'])->name('notifications.read-all');
        Route::get('/tep/{loai}/{id}', [QuanLyFileController::class, 'show'])
            ->whereIn('loai', ['su-co', 'hoa-don', 'ky-luat'])
            ->whereNumber('id')
            ->name('files.show');
        Route::get('/bao-cao', [BaoCaoController::class, 'index'])->name('reports.index');
        Route::get('/bao-cao/xuat-csv', [BaoCaoController::class, 'exportCsv'])->name('reports.export');
        Route::get('/bao-cao/in', [BaoCaoController::class, 'printable'])->name('reports.print');
        Route::get('/bao-cao/xuat-word', [BaoCaoController::class, 'exportWord'])->name('reports.export-word');

        Route::resource('toa', ToaController::class)
            ->names('buildings')->parameters(['toa' => 'toa']);
        Route::resource('tang', TangController::class)
            ->names('floors')->parameters(['tang' => 'tang']);
        Route::resource('phong', PhongController::class)
            ->names('rooms')->parameters(['phong' => 'phong']);
        Route::get('/sinh-vien/tra-cuu', [QuanLySinhVienController::class, 'lookup'])->name('students.lookup');
        Route::resource('sinh-vien', QuanLySinhVienController::class)
            ->names('students')->parameters(['sinh-vien' => 'sinh_vien']);
        Route::resource('dot-dang-ky', DotDangKyController::class)
            ->names('registration-periods')->parameters(['dot-dang-ky' => 'dot_dang_ky']);
        Route::get('/don-dang-ky', [DonDangKyController::class, 'index'])->name('registrations.index');
        Route::get('/don-dang-ky/{don_dang_ky}', [DonDangKyController::class, 'show'])
            ->whereNumber('don_dang_ky')->name('registrations.show');
        Route::post('/don-dang-ky/{don_dang_ky}/phe-duyet', [DonDangKyController::class, 'approve'])
            ->whereNumber('don_dang_ky')->name('registrations.approve');
        Route::post('/don-dang-ky/{don_dang_ky}/tu-choi', [DonDangKyController::class, 'reject'])
            ->whereNumber('don_dang_ky')->name('registrations.reject');
        Route::get('/yeu-cau-roi-ktx', [YeuCauRoiKtxController::class, 'index'])->name('leave-requests.index');
        Route::get('/yeu-cau-gia-han', [YeuCauGiaHanController::class, 'index'])->name('extension-requests.index');
        Route::post('/yeu-cau-gia-han/{yeu_cau_gia_han}/duyet', [YeuCauGiaHanController::class, 'approve'])->name('extension-requests.approve');
        Route::post('/yeu-cau-gia-han/{yeu_cau_gia_han}/tu-choi', [YeuCauGiaHanController::class, 'reject'])->name('extension-requests.reject');
        Route::get('/yeu-cau-chuyen-phong', [YeuCauChuyenPhongController::class, 'index'])->name('room-transfers.index');
        Route::post('/yeu-cau-chuyen-phong/{yeu_cau_chuyen_phong}/duyet', [YeuCauChuyenPhongController::class, 'approve'])->name('room-transfers.approve');
        Route::post('/yeu-cau-chuyen-phong/{yeu_cau_chuyen_phong}/tu-choi', [YeuCauChuyenPhongController::class, 'reject'])->name('room-transfers.reject');
        Route::post('/yeu-cau-roi-ktx/{yeu_cau_roi_ktx}/xac-nhan', [YeuCauRoiKtxController::class, 'complete'])
            ->whereNumber('yeu_cau_roi_ktx')->name('leave-requests.complete');
        Route::post('/yeu-cau-roi-ktx/{yeu_cau_roi_ktx}/tu-choi', [YeuCauRoiKtxController::class, 'reject'])
            ->whereNumber('yeu_cau_roi_ktx')->name('leave-requests.reject');
        Route::get('/dien-nuoc', [DienNuocController::class, 'index'])->name('meters.index');
        Route::post('/dien-nuoc', [DienNuocController::class, 'store'])->middleware('throttle:30,1')->name('meters.store');

        Route::get('/hoa-don', [HoaDonController::class, 'index'])->name('invoices.index');
        Route::get('/hoa-don/{hoa_don}/chung-tu', [HoaDonController::class, 'proof'])
            ->whereNumber('hoa_don')->name('invoices.proof');
        Route::post('/hoa-don/{hoa_don}/xac-nhan', [HoaDonController::class, 'confirm'])->whereNumber('hoa_don')->name('invoices.confirm');
        Route::post('/hoa-don/{hoa_don}/tu-choi', [HoaDonController::class, 'reject'])->whereNumber('hoa_don')->name('invoices.reject');
        Route::get('/thanh-toan-tien-phat', [QuanLyThanhToanKyLuatController::class, 'index'])->name('fine-payments.index');
        Route::get('/thanh-toan-tien-phat/{thanh_toan_ky_luat}/chung-tu', [QuanLyThanhToanKyLuatController::class, 'proof'])->name('fine-payments.proof');
        Route::post('/thanh-toan-tien-phat/{thanh_toan_ky_luat}/xac-nhan', [QuanLyThanhToanKyLuatController::class, 'confirm'])->name('fine-payments.confirm');
        Route::post('/thanh-toan-tien-phat/{thanh_toan_ky_luat}/tu-choi', [QuanLyThanhToanKyLuatController::class, 'reject'])->name('fine-payments.reject');
        Route::get('/tai-san', [TaiSanController::class, 'index'])->name('assets.index');
        Route::post('/tai-san', [TaiSanController::class, 'store'])->name('assets.store');
        Route::put('/tai-san/{tai_san}', [TaiSanController::class, 'update'])->whereNumber('tai_san')->name('assets.update');
        Route::delete('/tai-san/{tai_san}', [TaiSanController::class, 'destroy'])->whereNumber('tai_san')->name('assets.destroy');
        Route::patch('/su-co/{su_co}/trang-thai', [SuCoController::class, 'updateStatus'])
            ->whereNumber('su_co')->name('incidents.status');
        Route::get('/su-co/{su_co}/anh', [SuCoController::class, 'attachment'])
            ->whereNumber('su_co')->name('incidents.attachment');
        Route::resource('su-co', SuCoController::class)
            ->names('incidents')->parameters(['su-co' => 'su_co']);
        Route::patch('/vi-pham-ki-luat/{vi_pham_ki_luat}/trang-thai', [ViPhamKiLuatController::class, 'updateStatus'])
            ->whereNumber('vi_pham_ki_luat')->name('violations.status');
        Route::resource('vi-pham-ki-luat', ViPhamKiLuatController::class)
            ->names('violations')->parameters(['vi-pham-ki-luat' => 'vi_pham_ki_luat']);
        Route::patch('/thong-bao/{thong_bao}/trang-thai', [ThongBaoController::class, 'updateStatus'])
            ->whereNumber('thong_bao')->name('notices.status');
        Route::patch('/thong-bao/{thong_bao}/gui', [ThongBaoController::class, 'send'])
            ->whereNumber('thong_bao')->name('notices.send');
        Route::resource('thong-bao', ThongBaoController::class)
            ->names('notices')->parameters(['thong-bao' => 'thong_bao']);
        Route::controller(TaiKhoanController::class)->prefix('ho-so')->name('profile.')->group(function () {
            Route::get('/', 'profile')->name('index');
            Route::put('/', 'updateProfile')->name('update');
            Route::put('/mat-khau', 'updatePassword')->middleware('throttle:sv-matkhau')->name('password');
        });
        Route::patch('/tai-khoan/{tai_khoan}/trang-thai', [TaiKhoanController::class, 'updateStatus'])->whereNumber('tai_khoan')->name('accounts.status');
        Route::post('/tai-khoan/{id}/khoi-phuc', [TaiKhoanController::class, 'restore'])->whereNumber('id')->name('accounts.restore');
        Route::put('/tai-khoan/{id}/quyen', [TaiKhoanController::class, 'updatePermissions'])->whereNumber('id')->name('accounts.permissions');
        Route::resource('tai-khoan', TaiKhoanController::class)
            ->names('accounts')->parameters(['tai-khoan' => 'tai_khoan']);
    });
