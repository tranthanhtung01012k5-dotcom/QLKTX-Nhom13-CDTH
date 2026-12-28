<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\EnsureTaiKhoanActive;
use App\Models\TaiKhoan;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class EnsureTaiKhoanActiveTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    #[Test]
    public function handle_tai_khoan_hoat_dong_goi_tiep_next_dung_mot_lan(): void
    {
        // Arrange
        $activeAccount = (new TaiKhoan)->forceFill(['id' => 5, 'trang_thai' => 1]);
        $guard = Mockery::mock(StatefulGuard::class);
        $guard->shouldReceive('user')->once()->andReturn($activeAccount);
        $guard->shouldNotReceive('logout');
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $expectedResponse = new Response('Active', 200);
        $nextSpy->shouldReceive('__invoke')->once()->andReturn($expectedResponse);

        $middleware = new EnsureTaiKhoanActive;

        // Act
        $response = $middleware->handle(Request::create('/sinh-vien'), fn (Request $req): Response => $nextSpy($req));

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    #[Test]
    public function handle_tai_khoan_bi_khoa_dang_xuat_huy_session_va_chuyen_huong_dang_nhap(): void
    {
        // Arrange
        $lockedAccount = (new TaiKhoan)->forceFill(['id' => 6, 'trang_thai' => 0]);
        $guard = Mockery::mock(StatefulGuard::class);
        $guard->shouldReceive('user')->once()->andReturn($lockedAccount);
        $guard->shouldReceive('logout')->once();
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $session = Mockery::mock(Session::class);
        $session->shouldReceive('invalidate')->once();
        $session->shouldReceive('regenerateToken')->once();

        $request = Request::create('/sinh-vien');
        $request->setLaravelSession($session);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $nextSpy->shouldNotReceive('__invoke');

        $middleware = new EnsureTaiKhoanActive;

        // Act
        $response = $middleware->handle($request, fn (Request $req): Response => $nextSpy($req));

        // Assert
        $this->assertInstanceOf(RedirectResponse::class, $response);
        $this->assertSame(route('login'), $response->getTargetUrl());
    }
}
