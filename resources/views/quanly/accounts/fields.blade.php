<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('quanly.partials.field', ['name' => 'ten_dang_nhap', 'label' => 'Tên đăng nhập', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'ho_ten', 'label' => 'Họ tên', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'vai_tro', 'label' => 'Vai trò', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
    @include('quanly.partials.field', ['name' => 'mat_khau', 'label' => 'Mật khẩu', 'type' => 'password'])
</div>