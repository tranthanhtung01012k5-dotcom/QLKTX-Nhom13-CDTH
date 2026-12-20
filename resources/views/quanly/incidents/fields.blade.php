<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('quanly.partials.field', ['name' => 'ma_su_co', 'label' => 'Mã sự cố', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'phong_id', 'label' => 'Phòng', 'type' => 'number'])
    @include('quanly.partials.field', ['name' => 'loai_su_co', 'label' => 'Loại sự cố', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'mo_ta', 'label' => 'Mô tả', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'muc_do_uu_tien', 'label' => 'Mức độ ưu tiên', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
</div>