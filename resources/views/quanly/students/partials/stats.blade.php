@php
    $cards = [
        ['label' => 'Tổng sinh viên', 'value' => $stats['total'], 'icon' => '♙', 'tone' => 'blue'],
        ['label' => 'Đã xếp phòng', 'value' => $stats['assigned'], 'icon' => '⌂', 'tone' => 'green'],
        ['label' => 'Chưa xếp phòng', 'value' => $stats['unassigned'], 'icon' => '○', 'tone' => 'amber'],
        ['label' => 'Có tài khoản', 'value' => $stats['accounts'], 'icon' => '▣', 'tone' => 'cyan'],
    ];
@endphp

<section class="st-stats" aria-label="Tổng quan sinh viên">
    @foreach ($cards as $card)
        <article class="st-stat">
            <div>
                <p>{{ $card['label'] }}</p>
                <strong>{{ number_format($card['value']) }}</strong>
                <span>hồ sơ</span>
            </div>
            <span class="st-stat-icon st-tone-{{ $card['tone'] }}" aria-hidden="true">{{ $card['icon'] }}</span>
        </article>
    @endforeach
</section>