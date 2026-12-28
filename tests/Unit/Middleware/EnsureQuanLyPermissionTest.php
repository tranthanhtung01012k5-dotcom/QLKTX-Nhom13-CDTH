<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\EnsureQuanLyPermission;
use App\Models\TaiKhoan;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class EnsureQuanLyPermissionTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private function makeRequestWithRouteName(string $routeName): Request
    {
        $request = Request::create('/quan-ly/test');
        $route = Mockery::mock(Route::class);
        $route->shouldReceive('getName')->andReturn($routeName);
        $request->setRouteResolver(fn () => $route);

        return $request;
    }

    #[Test]
    public function handle_tai_khoan_super_manager_tkq_l01_bo_qua_kiem_tra_quyen_va_goi_next(): void
    {
        // Arrange
        $superManager = (new TaiKhoan)->forceFill([
            'id' => 1,
            'ma_tai_khoan' => 'TK_QL01',
            'vai_tro' => 1,
        ]);

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($superManager);
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);
        DB::shouldReceive('table')->never();

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $expected = new Response('Allowed', 200);
        $nextSpy->shouldReceive('__invoke')->once()->andReturn($expected);

        $middleware = new EnsureQuanLyPermission;

        // Act
        $response = $middleware->handle(
            $this->makeRequestWithRouteName('quanly.accounts.permissions'),
            fn (Request $req): Response => $nextSpy($req),
        );

        // Assert
        $this->assertSame($expected, $response);
    }

    #[Test]
    public function handle_quan_ly_thuong_truy_cap_phan_quyen_nem_ngoai_le403_va_khong_goi_next(): void
    {
        // Arrange
        $manager = (new TaiKhoan)->forceFill([
            'id' => 2,
            'ma_tai_khoan' => 'TK_QL02',
            'vai_tro' => 1,
        ]);

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($manager);
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $nextSpy->shouldNotReceive('__invoke');

        $middleware = new EnsureQuanLyPermission;

        // Assert
        $this->expectException(HttpException::class);

        // Act
        $middleware->handle(
            $this->makeRequestWithRouteName('quanly.accounts.permissions'),
            fn (Request $req): Response => $nextSpy($req),
        );
    }

    #[Test]
    public function handle_quan_ly_duoc_cap_quyen_xem_phong_goi_next_dung_mot_lan(): void
    {
        // Arrange
        $manager = (new TaiKhoan)->forceFill([
            'id' => 2,
            'ma_tai_khoan' => 'TK_QL02',
            'vai_tro' => 1,
        ]);

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($manager);
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $query = Mockery::mock(Builder::class);
        $query->shouldReceive('where')->once()->with('tai_khoan_id', 2)->andReturnSelf();
        $query->shouldReceive('where')->once()->with('ma_quyen', 'rooms.view')->andReturnSelf();
        $query->shouldReceive('value')->once()->with('duoc_phep')->andReturn(1);
        DB::shouldReceive('table')->once()->with('tai_khoan_quyen')->andReturn($query);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $expected = new Response('Rooms OK', 200);
        $nextSpy->shouldReceive('__invoke')->once()->andReturn($expected);

        $middleware = new EnsureQuanLyPermission;

        // Act
        $response = $middleware->handle(
            $this->makeRequestWithRouteName('quanly.rooms.index'),
            fn (Request $req): Response => $nextSpy($req),
        );

        // Assert
        $this->assertSame($expected, $response);
    }

    #[Test]
    public function handle_quan_ly_khong_co_quyen_xoa_su_co_nem_ngoai_le403_va_khong_goi_next(): void
    {
        // Arrange
        $manager = (new TaiKhoan)->forceFill([
            'id' => 3,
            'ma_tai_khoan' => 'TK_QL03',
            'vai_tro' => 1,
        ]);

        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($manager);
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $query = Mockery::mock(Builder::class);
        $query->shouldReceive('where')->once()->with('tai_khoan_id', 3)->andReturnSelf();
        $query->shouldReceive('where')->once()->with('ma_quyen', 'incidents.delete')->andReturnSelf();
        $query->shouldReceive('value')->once()->with('duoc_phep')->andReturn(0);
        DB::shouldReceive('table')->once()->with('tai_khoan_quyen')->andReturn($query);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $nextSpy->shouldNotReceive('__invoke');

        $middleware = new EnsureQuanLyPermission;

        // Assert
        $this->expectException(HttpException::class);

        // Act
        $middleware->handle(
            $this->makeRequestWithRouteName('quanly.incidents.destroy'),
            fn (Request $req): Response => $nextSpy($req),
        );
    }
}
