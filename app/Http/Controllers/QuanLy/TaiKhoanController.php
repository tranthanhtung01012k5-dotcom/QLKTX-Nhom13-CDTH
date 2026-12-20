<?php

namespace App\Http\Controllers\QuanLy;

use App\Http\Controllers\Controller;
use App\Models\QuanLy;
use App\Models\SinhVien;
use App\Models\TaiKhoan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TaiKhoanController extends Controller
{
    private const SUPER_MANAGER_CODE = 'TK_QL01';

    private const PERMISSIONS = [
        'assets' => 'Tài sản', 'rooms' => 'Cơ sở vật chất', 'students' => 'Sinh viên',
        'registrations' => 'Đăng ký', 'housing' => 'Chỗ ở / hợp đồng', 'finance' => 'Tài chính',
        'incidents' => 'Sự cố', 'discipline' => 'Kỷ luật', 'notices' => 'Thông báo',
        'reports' => 'Báo cáo', 'accounts' => 'Tài khoản',
    ];

    private const ACTIONS = ['view' => 'Xem', 'create' => 'Thêm', 'edit' => 'Sửa / duyệt', 'delete' => 'Xóa'];

    private function currentManagerAccount(): TaiKhoan
    {
        $account = Auth::guard('tai_khoan')->user();
        abort_unless($account instanceof TaiKhoan && (int) $account->vai_tro === 1, 403);

        return $account;
    }

    private function isSuperManager(TaiKhoan $account): bool
    {
        return mb_strtoupper(trim((string) $account->ma_tai_khoan)) === self::SUPER_MANAGER_CODE;
    }

    private function ensureCanManageAccount(TaiKhoan $current, TaiKhoan $target): void
    {
        abort_unless(
            $this->isSuperManager($current) || (int) $target->vai_tro === 2,
            403,
            'Quản lý này chỉ được thao tác tài khoản sinh viên.'
        );
    }

    public function profile(): View
    {
        $account = $this->currentManagerAccount();
        $manager = $account->quanLy()->firstOrFail();

        return view('quanly.accounts.index', compact('account', 'manager'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $account = $this->currentManagerAccount();
        $manager = $account->quanLy()->firstOrFail();
        $data = $request->validate([
            'ho_ten' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:120', Rule::unique('quan_ly', 'email')->ignore($manager->getKey())],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
        ], [
            'ho_ten.required' => 'Họ tên không được để trống.',
            'email.email' => 'Địa chỉ email chưa đúng định dạng.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng.',
        ]);

        $manager->fill($data)->save();

        return redirect()->route('quanly.profile.index')->with('status', 'Đã cập nhật hồ sơ tài khoản.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $account = $this->currentManagerAccount();
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'current_password.required' => 'Nhập mật khẩu hiện tại.',
            'password.min' => 'Mật khẩu mới cần có ít nhất 8 ký tự.',
            'password.confirmed' => 'Hai lần nhập mật khẩu mới chưa khớp.',
        ]);

        if (! Hash::check($data['current_password'], $account->getAuthPassword())) {
            throw ValidationException::withMessages([
                'current_password' => 'Mật khẩu hiện tại không chính xác.',
            ]);
        }

        $account->forceFill(['mat_khau' => $data['password']])->save();
        $request->session()->regenerate();

        return redirect()->route('quanly.profile.index')->with('status', 'Đã đổi mật khẩu.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $current = $this->currentManagerAccount();
        $isSuperManager = $this->isSuperManager($current);
        $accountQuery = TaiKhoan::withTrashed()->with(['quanLy', 'sinhVien'])->orderByDesc('id');
        if (! $isSuperManager) {
            $accountQuery->where('vai_tro', 2);
        }
        $accounts = $accountQuery->paginate(15);
        $permissionValues = $isSuperManager
            ? DB::table('tai_khoan_quyen')->get()->groupBy('tai_khoan_id')
            : collect();
        $permissionMatrix = $isSuperManager ? $this->permissionMatrix() : [];
        $studentIds = TaiKhoan::withTrashed()->where('vai_tro', 2)->whereNotNull('nguoi_dung_id')->pluck('nguoi_dung_id');
        $managerIds = TaiKhoan::withTrashed()->where('vai_tro', 1)->whereNotNull('nguoi_dung_id')->pluck('nguoi_dung_id');
        $students = SinhVien::query()->whereNotIn('id', $studentIds)->orderBy('ma_sinh_vien')->get(['id', 'ma_sinh_vien', 'ho_va_ten']);
        $managers = $isSuperManager
            ? QuanLy::query()->whereNotIn('id', $managerIds)->orderBy('ma_quan_ly')->get(['id', 'ma_quan_ly', 'ho_ten'])
            : collect();

        return view('quanly.accounts.manage', compact('accounts', 'students', 'managers', 'permissionValues', 'permissionMatrix', 'isSuperManager'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('quanly.accounts.index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $current = $this->currentManagerAccount();
        $allowedRoles = $this->isSuperManager($current) ? [1, 2] : [2];
        $data = $request->validate([
            'ten_dang_nhap' => ['required', 'string', 'max:100', Rule::unique('tai_khoan', 'ten_dang_nhap')],
            'vai_tro' => ['required', Rule::in($allowedRoles)],
            'profile_mode' => ['required', Rule::in(['existing', 'new'])],
            'nguoi_dung_id' => [Rule::requiredIf($request->input('profile_mode') === 'existing'), 'nullable', 'integer'],
            'ma_sinh_vien' => [
                Rule::requiredIf((int) $request->input('vai_tro') === 2 && $request->input('profile_mode') === 'new'),
                'nullable', 'string', 'max:50', Rule::unique('sinh_vien', 'ma_sinh_vien'),
            ],
            'ma_quan_ly' => [
                Rule::requiredIf((int) $request->input('vai_tro') === 1 && $request->input('profile_mode') === 'new'),
                'nullable', 'string', 'max:50', Rule::unique('quan_ly', 'ma_quan_ly'),
            ],
            'ho_va_ten' => [
                Rule::requiredIf($request->input('profile_mode') === 'new'),
                'nullable', 'string', 'max:120',
            ],
            'email' => ['nullable', 'email', 'max:120'],
            'so_dien_thoai' => ['nullable', 'string', 'max:20'],
            'lop' => ['nullable', 'string', 'max:50'],
            'khoa_hoc' => ['nullable', 'string', 'max:50'],
            'so_cccd' => ['nullable', 'string', 'max:20', Rule::unique('sinh_vien', 'so_cccd')],
            'dia_chi' => ['nullable', 'string', 'max:255'],
            'mat_khau' => ['required', 'string', Password::min(6)],
        ]);

        $role = (int) $data['vai_tro'];
        $profile = null;
        if ($data['profile_mode'] === 'existing') {
            $table = $role === 1 ? 'quan_ly' : 'sinh_vien';
            validator($data, ['nguoi_dung_id' => ['required', 'integer', 'exists:'.$table.',id']])->validate();
            $profile = $role === 1
                ? QuanLy::query()->findOrFail((int) $data['nguoi_dung_id'])
                : SinhVien::query()->findOrFail((int) $data['nguoi_dung_id']);

            if (TaiKhoan::withTrashed()->where('vai_tro', $role)->where('nguoi_dung_id', $profile->id)->exists()) {
                throw ValidationException::withMessages(['nguoi_dung_id' => 'Hồ sơ này đã có tài khoản. Hãy mở khóa hoặc khôi phục tài khoản trong danh sách bên dưới.']);
            }
        }

        $account = DB::transaction(function () use ($data, $role, $profile): TaiKhoan {
            if ($data['profile_mode'] === 'new') {
                if ($role === 1) {
                    $profile = (new QuanLy)->forceFill([
                        'ma_quan_ly' => mb_strtoupper(trim($data['ma_quan_ly'])),
                        'ho_ten' => trim($data['ho_va_ten']),
                        'email' => $data['email'] ?? null,
                        'so_dien_thoai' => $data['so_dien_thoai'] ?? null,
                    ]);
                    $profile->save();
                } else {
                    $profile = SinhVien::query()->create([
                        'ma_sinh_vien' => mb_strtoupper(trim($data['ma_sinh_vien'])),
                        'ho_va_ten' => trim($data['ho_va_ten']),
                        'email' => $data['email'] ?? null,
                        'so_dien_thoai' => $data['so_dien_thoai'] ?? null,
                        'lop' => $data['lop'] ?? null,
                        'khoa_hoc' => $data['khoa_hoc'] ?? null,
                        'so_cccd' => $data['so_cccd'] ?? null,
                        'dia_chi' => $data['dia_chi'] ?? null,
                    ]);
                }
            }

            $prefix = $role === 1 ? 'TK_QL' : 'TK_SV';
            $sequence = 1;
            do {
                $accountCode = $prefix.str_pad((string) $sequence, 2, '0', STR_PAD_LEFT);
                $sequence++;
            } while (TaiKhoan::withTrashed()->where('ma_tai_khoan', $accountCode)->exists());

            $account = new TaiKhoan;
            $account->forceFill([
                'ma_tai_khoan' => $accountCode,
                'ten_dang_nhap' => trim($data['ten_dang_nhap']),
                'mat_khau' => $data['mat_khau'],
                'vai_tro' => $role,
                'nguoi_dung_id' => $profile->id,
                'trang_thai' => 1,
            ])->save();

            return $account;
        });

        return redirect()->route('quanly.accounts.index')
            ->with('status', 'Đã tạo hồ sơ và tài khoản đăng nhập.')
            ->with('created_account_credentials', [
                'ma_tai_khoan' => $account->ma_tai_khoan,
                'ten_dang_nhap' => $account->ten_dang_nhap,
                'mat_khau' => $data['mat_khau'],
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(TaiKhoan $tai_khoan): RedirectResponse
    {
        return redirect()->route('quanly.accounts.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TaiKhoan $tai_khoan): RedirectResponse
    {
        return redirect()->route('quanly.accounts.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TaiKhoan $tai_khoan): RedirectResponse
    {
        $this->ensureCanManageAccount($this->currentManagerAccount(), $tai_khoan);
        $data = $request->validate([
            'ten_dang_nhap' => ['required', 'string', 'max:100', Rule::unique('tai_khoan', 'ten_dang_nhap')->ignore($tai_khoan->id)],
            'mat_khau' => ['nullable', 'string', Password::min(8)],
        ]);
        $tai_khoan->forceFill(['ten_dang_nhap' => trim($data['ten_dang_nhap'])]);
        if (filled($data['mat_khau'] ?? null)) {
            $tai_khoan->forceFill(['mat_khau' => $data['mat_khau']]);
        }
        $tai_khoan->save();

        return redirect()->route('quanly.accounts.index')->with('status', 'Đã cập nhật tài khoản.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TaiKhoan $tai_khoan): RedirectResponse
    {
        $current = $this->currentManagerAccount();
        $this->ensureCanManageAccount($current, $tai_khoan);
        if ((int) $current->id === (int) $tai_khoan->id) {
            throw ValidationException::withMessages(['tai_khoan' => 'Không thể tự xóa tài khoản đang đăng nhập.']);
        }
        if ((int) $tai_khoan->vai_tro === 1 && TaiKhoan::query()->where('vai_tro', 1)->where('trang_thai', 1)->count() <= 1) {
            throw ValidationException::withMessages(['tai_khoan' => 'Không thể xóa mềm tài khoản quản lý hoạt động cuối cùng.']);
        }
        $tai_khoan->delete();

        return redirect()->route('quanly.accounts.index')->with('status', 'Đã xóa tài khoản.');
    }

    public function updateStatus(Request $request, TaiKhoan $tai_khoan): RedirectResponse
    {
        $current = $this->currentManagerAccount();
        $this->ensureCanManageAccount($current, $tai_khoan);
        if ((int) $current->id === (int) $tai_khoan->id) {
            throw ValidationException::withMessages(['tai_khoan' => 'Không thể tự khóa tài khoản đang đăng nhập.']);
        }
        $tai_khoan->forceFill(['trang_thai' => (int) $tai_khoan->trang_thai === 1 ? 0 : 1])->save();

        return back()->with('status', (int) $tai_khoan->trang_thai === 1 ? 'Đã mở khóa tài khoản.' : 'Đã khóa tài khoản.');
    }

    public function restore(int $id): RedirectResponse
    {
        $current = $this->currentManagerAccount();
        $account = TaiKhoan::withTrashed()->findOrFail($id);
        $this->ensureCanManageAccount($current, $account);
        abort_unless($account->trashed(), 409, 'Tài khoản đang hoạt động.');
        $account->restore();
        $account->forceFill(['trang_thai' => 1])->save();

        return back()->with('status', 'Đã khôi phục tài khoản.');
    }

    public function updatePermissions(Request $request, int $id): RedirectResponse
    {
        $current = $this->currentManagerAccount();
        abort_unless($this->isSuperManager($current), 403, 'Chỉ tài khoản TK_QL01 được phân quyền cho quản lý.');
        $account = TaiKhoan::query()->findOrFail($id);
        abort_unless((int) $account->vai_tro === 1, 422, 'Chỉ có thể phân quyền module cho tài khoản quản lý.');
        $allowedKeys = collect(self::PERMISSIONS)->keys()->crossJoin(collect(self::ACTIONS)->keys())
            ->map(fn ($pair): string => $pair[0].'.'.$pair[1])->all();
        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['nullable', 'in:1'],
        ]);
        $selected = collect($data['permissions'] ?? [])->keys()->filter(fn (string $key): bool => in_array($key, $allowedKeys, true))->flip();
        if ((int) $account->id === (int) $current->id) {
            foreach (['accounts.view', 'accounts.create', 'accounts.edit', 'accounts.delete'] as $key) {
                $selected->put($key, true);
            }
        }

        DB::transaction(function () use ($account, $allowedKeys, $selected): void {
            DB::table('tai_khoan_quyen')->where('tai_khoan_id', $account->id)->delete();
            $now = now();
            DB::table('tai_khoan_quyen')->insert(collect($allowedKeys)->map(fn (string $key): array => [
                'tai_khoan_id' => $account->id,
                'ma_quyen' => $key,
                'duoc_phep' => $selected->has($key),
                'created_at' => $now,
                'updated_at' => $now,
            ])->all());
        });

        return back()->with('status', 'Đã cập nhật ma trận quyền module.');
    }

    public function permissionMatrix(): array
    {
        $matrix = [];
        foreach (self::PERMISSIONS as $module => $label) {
            $matrix[$module] = [
                'label' => $label,
                'actions' => [],
            ];

            foreach (self::ACTIONS as $action => $actionLabel) {
                $matrix[$module]['actions'][$module.'.'.$action] = $actionLabel;
            }
        }

        return $matrix;
    }
}
