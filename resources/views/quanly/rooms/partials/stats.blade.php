@php
    $cards = [
        ['label' => 'Tổng số phòng', 'value' => $stats['total'], 'tone' => 'blue', 'icon' => '▦'],
        ['label' => 'Còn trống', 'value' => $stats['empty'], 'tone' => 'green', 'icon' => '○'],
        ['label' => 'Đang có người', 'value' => $stats['occupied'], 'tone' => 'cyan', 'icon' => '⌂'],
        ['label' => 'Đã đầy', 'value' => $stats['full'], 'tone' => 'amber', 'icon' => '↑'],
        ['label' => 'Sửa chữa / ngừng', 'value' => $stats['unavailable'], 'tone' => 'rose', 'icon' => '⚒'],
    ];
@endphp

<section class="rm-stats" aria-label="Tổng quan phòng">
    @foreach ($cards as $card)
        <article class="rm-stat-card">
            <div>
                <p>{{ $card['label'] }}</p>
                <strong>{{ number_format($card['value']) }}</strong>
                <span>phòng</span>
            </div>
            <span class="rm-stat-icon rm-tone-{{ $card['tone'] }}" aria-hidden="true">{{ $card['icon'] }}</span>
        </article>
    @endforeach
</section>