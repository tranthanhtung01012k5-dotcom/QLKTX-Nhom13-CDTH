<?php

namespace Tests\Unit;

use App\Notifications\StudentActivityNotification;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class StudentActivityNotificationTest extends TestCase
{
    #[Test]
    public function via_bat_ky_notifiable_nao_chi_su_dung_kenh_database(): void
    {
        // Arrange
        $notification = new StudentActivityNotification(
            title: 'Có đơn đăng ký mới',
            message: 'Sinh viên SV001 vừa gửi đơn.',
            url: 'https://example.test/quan-ly/don-dang-ky',
        );

        // Act
        $channels = $notification->via(new \stdClass);

        // Assert
        $this->assertSame(['database'], $channels);
    }

    #[Test]
    public function to_database_du_lieu_hop_le_tra_ve_mang_dung_cau_truc(): void
    {
        // Arrange
        $notification = new StudentActivityNotification(
            title: 'Báo cáo sự cố mới',
            message: 'Phòng A101 hỏng đèn.',
            url: 'https://example.test/quan-ly/su-co',
        );

        // Act
        $payload = $notification->toDatabase(new \stdClass);

        // Assert
        $this->assertSame([
            'title' => 'Báo cáo sự cố mới',
            'message' => 'Phòng A101 hỏng đèn.',
            'url' => 'https://example.test/quan-ly/su-co',
        ], $payload);
    }
}
