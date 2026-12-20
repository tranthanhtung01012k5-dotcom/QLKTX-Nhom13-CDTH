<div class="form-grid">
    {{-- TODO: điều chỉnh tên trường và kiểu dữ liệu theo migration/Model thực tế. --}}
    @include('manager.partials.field', ['name' => 'sinh_vien_id', 'label' => 'Sinh viên', 'type' => 'number'])
    @include('manager.partials.field', ['name' => 'loai_vi_pham', 'label' => 'Loại vi phạm', 'type' => 'text'])
    @include('manager.partials.field', ['name' => 'hinh_thuc', 'label' => 'Hình thức', 'type' => 'text'])
    @include('manager.partials.field', ['name' => 'ngay_ghi_nhan', 'label' => 'Ngày ghi nhận', 'type' => 'date'])
    @include('manager.partials.field', ['name' => 'trang_thai', 'label' => 'Trạng thái', 'type' => 'text'])
</div>
