<?php

namespace Tests\Unit\Middleware;

use App\Http\Middleware\EnsureQuanLyRole;
use App\Models\TaiKhoan;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class EnsureQuanLyRoleTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    #[Test]
    public function handle_tai_khoan_quan_ly_goi_tiep_next_dung_mot_lan(): void
    {
        // Arrange
        $manager = (new TaiKhoan)->forceFill(['id' => 1, 'vai_tro' => 1]);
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
        $expectedResponse = new Response('OK', 200);
        $nextSpy->shouldReceive('__invoke')->once()->andReturn($expectedResponse);

        $middleware = new EnsureQuanLyRole;
        $request = Request::create('/quan-ly');

        // Act
        $response = $middleware->handle($request, fn (Request $req): Response => $nextSpy($req));

        // Assert
        $this->assertSame($expectedResponse, $response);
    }

    #[Test]
    public function handle_tai_khoan_sinh_vien_nem_ngoai_le403_va_khong_goi_next(): void
    {
        // Arrange
        $student = (new TaiKhoan)->forceFill(['id' => 2, 'vai_tro' => 2]);
        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturn($student);
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $nextSpy->shouldNotReceive('__invoke');

        $middleware = new EnsureQuanLyRole;
        $request = Request::create('/quan-ly');

        // Assert
        $this->expectException(HttpException::class);

        // Act
        $middleware->handle($request, fn (Request $req): Response => $nextSpy($req));
    }

    #[Test]
    public function handle_chua_dang_nhap_nem_ngoai_le403_va_khong_goi_next(): void
    {
        // Arrange
        $guard = Mockery::mock(Guard::class);
        $guard->shouldReceive('user')->once()->andReturnNull();
        Auth::shouldReceive('guard')->once()->with('tai_khoan')->andReturn($guard);

        $nextSpy = Mockery::mock(new class
        {
            public function __invoke(Request $request): Response
            {
                return new Response;
            }
        });
        $nextSpy->shouldNotReceive('__invoke');

        $middleware = new EnsureQuanLyRole;
        $request = Request::create('/quan-ly');

        // Assert
        $this->expectException(HttpException::class);

        // Act
        $middleware->handle($request, fn (Request $req): Response => $nextSpy($req));
    }
}
