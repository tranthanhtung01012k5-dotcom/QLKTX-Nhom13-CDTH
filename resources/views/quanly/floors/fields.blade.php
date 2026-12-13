<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('quanly.partials.field', ['name' => 'toa_nha_id', 'label' => 'Tòa nhà', 'type' => 'number'])
    @include('quanly.partials.field', ['name' => 'tang', 'label' => 'Tầng', 'type' => 'number'])
    @include('quanly.partials.field', ['name' => 'so_phong', 'label' => 'Số phòng', 'type' => 'number'])
    @include('quanly.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
</div>
