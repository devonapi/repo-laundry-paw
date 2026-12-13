<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')
            ->latest()
            ->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        // Pelanggan walk-in hanya punya nama dan nomor HP,
        // jadi email dan password diisi otomatis (kolomnya wajib di ERD)
        User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['phone'] . '@pelanggan.local',
            'password' => Hash::make(Str::random(16)),
            'role' => 'customer',
        ]);

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(User $customer)
    {
        $this->ensureCustomer($customer);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $this->ensureCustomer($customer);

        $data = $request->validate($this->rules($customer->id), $this->messages());

        $customer->name = $data['name'];
        $customer->phone = $data['phone'];

        // Email otomatis ikut berubah hanya untuk pelanggan tanpa akun asli
        if (str_ends_with($customer->email, '@pelanggan.local')) {
            $customer->email = $data['phone'] . '@pelanggan.local';
        }

        $customer->save();

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(User $customer)
    {
        $this->ensureCustomer($customer);

        if ($customer->ordersAsCustomer()->exists()) {
            return redirect()->route('customers.index')
                ->with('error', 'Pelanggan tidak bisa dihapus karena masih memiliki pesanan.');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function ensureCustomer(User $user): void
    {
        abort_unless($user->role === 'customer', 404);
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'regex:/^[0-9]+$/',
                'min:9',
                'max:20',
                Rule::unique('users', 'phone')->ignore($ignoreId),
            ],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka.',
            'phone.min' => 'Nomor HP minimal 9 digit.',
            'phone.max' => 'Nomor HP maksimal 20 digit.',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
        ];
    }
}