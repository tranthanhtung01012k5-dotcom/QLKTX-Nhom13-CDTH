<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('quanly.partials.field', ['name' => 'tieu_de', 'label' => 'Tiêu đề', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'doi_tuong', 'label' => 'Đối tượng', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'ngay_gui', 'label' => 'Ngày gửi', 'type' => 'date'])
    @include('quanly.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'noi_dung', 'label' => 'Nội dung', 'type' => 'text'])
</div>