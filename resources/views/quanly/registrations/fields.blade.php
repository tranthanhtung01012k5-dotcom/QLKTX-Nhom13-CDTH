<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('manager.partials.field', ['name' => 'ma_don', 'label' => 'Mã đơn', 'type' => 'text'])
    @include('manager.partials.field', ['name' => 'sinh_vien_id', 'label' => 'Sinh viên', 'type' => 'number'])
    @include('manager.partials.field', ['name' => 'nguyen_vong', 'label' => 'Nguyện vọng', 'type' => 'text'])
    @include('manager.partials.field', ['name' => 'ngay_nop', 'label' => 'Ngày nộp', 'type' => 'date'])
    @include('manager.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
</div>
