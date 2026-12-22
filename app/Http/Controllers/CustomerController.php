<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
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
        $data = $request->validate($this->storeRules(), $this->messages());

        User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => strtolower(trim($data['email'])),
            'password' => Hash::make($data['password']),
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

        $data = $request->validate($this->updateRules($customer->id), $this->messages());

        $customer->name = $data['name'];
        $customer->phone = $data['phone'];
        $customer->email = strtolower(trim($data['email']));

        if (!empty($data['password'])) {
            $customer->password = Hash::make($data['password']);
        }

        $customer->save();

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(User $customer)
    {
        $this->ensureCustomer($customer);

        $hasUnfinishedOrder = $customer->ordersAsCustomer()
            ->where(function ($query) {
                $query->where('laundry_status', '!=', 'picked_up')
                    ->orWhere('payment_status', '!=', 'paid');
            })
            ->exists();

        if ($hasUnfinishedOrder) {
            return redirect()->route('customers.index')
                ->with('error', 'Pelanggan tidak bisa dihapus karena masih ada pesanan yang belum "Sudah Diambil" atau belum "Lunas".');
        }

        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function ensureCustomer(User $user): void
    {
        abort_unless($user->role === 'customer', 404);
    }

    private function storeRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'regex:/^[0-9]{9,13}$/',
                Rule::unique('users', 'phone'),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email'),
            ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function updateRules(int $ignoreId): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => [
                'required',
                'regex:/^[0-9]{9,13}$/',
                Rule::unique('users', 'phone')->ignore($ignoreId),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($ignoreId),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama maksimal 100 karakter.',
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka (9–13 digit).',
            'phone.unique' => 'Nomor HP sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}