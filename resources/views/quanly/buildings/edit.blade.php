@extends('layoutmaster.layoutQuanLy')

@section('content')
<div class="toa-edit">
    <section class="card toa-card">
        <header class="toa-head">
            <h3>Sửa tòa nhà</h3>
            <p>Cập nhật thông tin cho <strong>{{ $toa->ten_toa }}</strong></p>
        </header>

        <form method="POST" action="{{ route('quanly.buildings.update', $toa) }}">
            @csrf
            @method('PUT')

            <div class="toa-grid">
                <div class="toa-field">
                    <label for="ma_toa">Mã tòa</label>
                    <input id="ma_toa" name="ma_toa" value="{{ old('ma_toa', $toa->ma_toa) }}" placeholder="TN01" required>
                    @error('ma_toa')
                    <small class="toa-error">{{ $message }}</small>
                    @else
                    <small class="toa-hint">Bắt đầu bằng "TN"</small>
                    @enderror
                </div>

                <div class="toa-field">
                    <label for="so_tang">Số tầng</label>
                    <input id="so_tang" type="number" min="1" name="so_tang" value="{{ old('so_tang', $toa->so_tang) }}" required>
                    @error('so_tang') <small class="toa-error">{{ $message }}</small> @enderror
                </div>

                <div class="toa-field toa-full">
                    <label for="ten_toa">Tên tòa</label>
                    <input id="ten_toa" name="ten_toa" value="{{ old('ten_toa', $toa->ten_toa) }}" required>
                    @error('ten_toa') <small class="toa-error">{{ $message }}</small> @enderror
                </div>

                <div class="toa-field toa-full">
                    <label for="trang_thai">Trạng thái</label>
                    <select id="trang_thai" name="trang_thai">
                        @foreach (['Dang hoat dong' => 'Đang hoạt động', 'Ngung hoat dong' => 'Ngừng hoạt động', 'Dang sua chua' => 'Đang sửa chữa'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('trang_thai', $toa->trang_thai) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('trang_thai') <small class="toa-error">{{ $message }}</small> @enderror
                </div>
            </div>

            <div class="toa-actions">
                <a class="toa-btn toa-btn-cancel" href="{{ route('quanly.buildings.index') }}">Hủy</a>
                <button class="toa-btn toa-btn-save" type="submit">Lưu thay đổi</button>
            </div>
        </form>
    </section>
</div>
@endsection

@push('styles')
<style>
    .toa-edit {
        display: flex;
        justify-content: center;
        padding: 24px 16px;
    }

    .toa-edit .toa-card {
        width: 100%;
        max-width: 640px;
        box-sizing: border-box;
        padding: 28px 32px;
        border: 1px solid rgba(148, 163, 184, .3);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .08);
    }

    .toa-edit .toa-head {
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid rgba(148, 163, 184, .25);
    }

    .toa-edit .toa-head h3 {
        margin: 0 0 4px;
        font-size: 22px;
    }

    .toa-edit .toa-head p {
        margin: 0;
        font-size: 14px;
        opacity: .7;
    }

    .toa-edit .toa-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .toa-edit .toa-full {
        grid-column: 1 / -1;
    }

    .toa-edit .toa-field label {
        display: block;
        margin-bottom: 6px;
        font-size: 14px;
        font-weight: 600;
    }

    .toa-edit input,
    .toa-edit select {
        width: 100%;
        height: 44px;
        box-sizing: border-box;
        padding: 0 14px;
        font: inherit;
        color: inherit;
        background: transparent;
        border: 1px solid rgba(148, 163, 184, .5);
        border-radius: 10px;
        outline: none;
        transition: border-color .15s, box-shadow .15s;
    }

    .toa-edit input:focus,
    .toa-edit select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .2);
    }

    .toa-edit option {
        color: #0f172a;
        background: #fff;
    }

    .toa-edit .toa-hint,
    .toa-edit .toa-error {
        display: block;
        margin-top: 5px;
        font-size: 12px;
    }

    .toa-edit .toa-hint {
        opacity: .6;
    }

    .toa-edit .toa-error {
        color: #ef4444;
    }

    .toa-edit .toa-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 28px;
    }

    .toa-edit .toa-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        box-sizing: border-box;
        padding: 0 22px;
        font: inherit;
        font-weight: 600;
        text-decoration: none;
        border-radius: 10px;
        cursor: pointer;
    }

    .toa-edit .toa-btn-cancel {
        color: inherit;
        background: transparent;
        border: 1px solid rgba(148, 163, 184, .5);
    }

    .toa-edit .toa-btn-cancel:hover {
        background: rgba(148, 163, 184, .15);
    }

    .toa-edit .toa-btn-save {
        color: #fff;
        background: #2563eb;
        border: 1px solid #2563eb;
    }

    .toa-edit .toa-btn-save:hover {
        background: #1d4ed8;
    }

    @media (max-width: 560px) {
        .toa-edit .toa-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush