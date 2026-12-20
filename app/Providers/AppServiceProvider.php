<?php

namespace App\Providers;

use App\Models\HoaDon;
use App\Models\SinhVien;
use App\Models\SuCo;
use App\Models\ThongBao;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
// Models
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
// use Nette\Utils\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Rate limiter
        $theoTaiKhoan = fn (Request $request) => 'sv:'.(Auth::guard('tai_khoan')->id() ?? $request->ip());

        RateLimiter::for(
            'sv-ghi',
            fn (Request $request) => Limit::perMinute(30)->by($theoTaiKhoan($request))
        );

        RateLimiter::for(
            'sv-matkhau',
            fn (Request $request) => Limit::perMinute(5)->by($theoTaiKhoan($request))
        );

        // Blade directives
        Blade::directive(
            'vnd',
            fn ($expression) => "<?php echo e(\\App\\Support\\Fmt::vnd({$expression})); ?>"
        );

        Blade::directive(
            'ngay',
            fn ($expression) => "<?php echo e(\\App\\Support\\Fmt::date({$expression})); ?>"
        );

        Blade::directive(
            'ngaygio',
            fn ($expression) => "<?php echo e(\\App\\Support\\Fmt::datetime({$expression})); ?>"
        );

        Blade::directive(
            'trangthai',
            fn ($expression) => "<?php echo \\App\\Support\\TrangThai::pill({$expression}); ?>"
        );

        // Student portal badges
        View::composer('layoutmaster.layoutSinhVien', function ($view): void {
            $badge = [
                'hoaDon' => 0,
                'thongBao' => 0,
                'suCo' => 0,
            ];
            $sinhVien = null;

            $taiKhoan = Auth::guard('tai_khoan')->user();

            if ($taiKhoan && (int) $taiKhoan->vai_tro === 2 && $taiKhoan->nguoi_dung_id) {
                $idSinhVien = (int) $taiKhoan->nguoi_dung_id;
                $sinhVien = SinhVien::query()->with('phong')->find($idSinhVien);

                if ($sinhVien) {
                    $badge['hoaDon'] = HoaDon::where('sinh_vien_id', $idSinhVien)
                        ->whereIn('trang_thai', HoaDon::TRANG_THAI_CAN_THANH_TOAN)
                        ->count();

                    $badge['suCo'] = SuCo::where('sinh_vien_id', $idSinhVien)
                        ->whereNull('ngay_hoan_thanh')
                        ->count();

                    $badge['thongBao'] = ThongBao::choSinhVien($idSinhVien)
                        ->leftJoin('thong_bao_da_doc', function ($join) use ($idSinhVien): void {
                            $join->on('thong_bao_da_doc.thong_bao_id', '=', 'thong_bao.id')
                                ->where('thong_bao_da_doc.sinh_vien_id', '=', $idSinhVien);
                        })
                        ->whereNull('thong_bao_da_doc.id')
                        ->count('thong_bao.id');
                }
            }

            $view->with('sinhVien', $sinhVien)
                ->with('badge', $badge)
                ->with('unreadNotificationsCount', $badge['thongBao']);
        });

        View::composer(['quanly.partial.header', 'quanly.partial.aside'], function ($view): void {
            $taiKhoan = Auth::guard('tai_khoan')->user();
            $unreadManagerNotificationsCount = $taiKhoan && (int) $taiKhoan->vai_tro === 1
                ? $taiKhoan->unreadNotifications()->count()
                : 0;
            $managerPermissionValues = $taiKhoan && $taiKhoan->ma_tai_khoan !== 'TK_QL01'
                ? DB::table('tai_khoan_quyen')
                    ->where('tai_khoan_id', $taiKhoan->id)
                    ->pluck('duoc_phep', 'ma_quyen')
                : collect();

            $view->with('unreadManagerNotificationsCount', $unreadManagerNotificationsCount)
                ->with('managerPermissionValues', $managerPermissionValues);
        });

        Paginator::defaultView('quanly.partials.pagination');
    }
}
