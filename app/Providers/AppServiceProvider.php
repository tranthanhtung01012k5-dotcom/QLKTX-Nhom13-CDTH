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
use Illuminate\Support\Facades\RateLimiter;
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

        // Sinh viên sidebar badges
        View::composer('sinhvien.partial.aside', function ($view) {

            $badge = [
                'hoaDon' => 0,
                'thongBao' => 0,
                'suCo' => 0,
            ];

            $taiKhoan = Auth::guard('tai_khoan')->user();

            if ($taiKhoan && (int) $taiKhoan->vai_tro === 2) {

                $idSinhVien = $taiKhoan->nguoi_dung_id;

                if (SinhVien::whereKey($idSinhVien)->exists()) {

                    $badge['hoaDon'] = HoaDon::where(
                        'sinh_vien_id',
                        $idSinhVien
                    )
                        ->whereIn(
                            'trang_thai',
                            HoaDon::TRANG_THAI_CAN_THANH_TOAN
                        )
                        ->count();

                    $badge['suCo'] = SuCo::where(
                        'sinh_vien_id',
                        $idSinhVien
                    )
                        ->whereNull('ngay_hoan_thanh')
                        ->count();

                    $badge['thongBao'] = ThongBao::choSinhVien()
                        ->where(function ($query) {
                            $query->where(
                                'ngay_tao',
                                '>=',
                                now()->subDays(7)
                            )->orWhere(function ($query2) {
                                $query2->whereNull('ngay_tao')
                                    ->where(
                                        'created_at',
                                        '>=',
                                        now()->subDays(7)
                                    );
                            });
                        })
                        ->count();
                }
            }

            $view->with('badge', $badge);
        });

        Paginator::defaultView('quanly.partials.pagination');
    }
}
