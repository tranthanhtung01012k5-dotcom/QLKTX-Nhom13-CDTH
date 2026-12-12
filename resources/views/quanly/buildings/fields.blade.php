<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('quanly.partials.field', ['name' => 'ma_toa', 'label' => 'Mã tòa nhà', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'ten_toa', 'label' => 'Tên tòa nhà', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'so_tang', 'label' => 'Số tầng', 'type' => 'number'])
    @include('quanly.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
</div>