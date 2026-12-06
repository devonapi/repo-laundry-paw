<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    private const ROLES = [
        'owner' => 'Pemilik',
        'staff' => 'Staf',
    ];

    public function index()
    {
        $users = User::whereIn('role', array_keys(self::ROLES))
            ->latest()
            ->paginate(10);

        return view('staff.index', ['users' => $users, 'roles' => self::ROLES]);
    }

    public function create()
    {
        return view('staff.create', ['roles' => self::ROLES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Password otomatis di-hash oleh cast 'hashed' di model User
        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        return redirect()->route('staff.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->ensureStaffOrOwner($user);

        return view('staff.edit', ['user' => $user, 'roles' => self::ROLES]);
    }

    public function update(Request $request, User $user)
    {
        $this->ensureStaffOrOwner($user);

        $data = $request->validate($this->rules($user->id, true), $this->messages());

        // Pemilik terakhir tidak boleh diubah jadi staf
        if ($user->role === 'owner' && $data['role'] !== 'owner' && $this->isLastOwner($user)) {
            return back()->withInput()
                ->with('error', 'Peran pemilik terakhir tidak bisa diubah.');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'];
        $user->role = $data['role'];

        // Password hanya diubah kalau diisi
        if (!empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return redirect()->route('staff.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->ensureStaffOrOwner($user);

        if ($user->id === auth()->id()) {
            return redirect()->route('staff.index')
                ->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if ($this->isLastOwner($user)) {
            return redirect()->route('staff.index')
                ->with('error', 'Pemilik terakhir tidak bisa dihapus.');
        }

        if ($user->ordersAsStaff()->exists()) {
            return redirect()->route('staff.index')
                ->with('error', 'Pengguna tidak bisa dihapus karena sudah mencatat pesanan.');
        }

        $user->delete();

        return redirect()->route('staff.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    private function ensureStaffOrOwner(User $user): void
    {
        abort_unless(in_array($user->role, array_keys(self::ROLES)), 404);
    }

    private function isLastOwner(User $user): bool
    {
        return $user->role === 'owner' && User::where('role', 'owner')->count() <= 1;
    }

    private function rules(?int $ignoreId = null, bool $isUpdate = false): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($ignoreId)],
            'phone' => [
                'required',
                'regex:/^[0-9]+$/',
                'min:9',
                'max:20',
                Rule::unique('users', 'phone')->ignore($ignoreId),
            ],
            'role' => ['required', Rule::in(array_keys(self::ROLES))],
            'password' => $isUpdate
                ? ['nullable', 'string', 'min:8', 'confirmed']
                : ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka.',
            'phone.min' => 'Nomor HP minimal 9 digit.',
            'phone.max' => 'Nomor HP maksimal 20 digit.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'role.required' => 'Peran wajib dipilih.',
            'role.in' => 'Peran tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}