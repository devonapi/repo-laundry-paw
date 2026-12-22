@php
    $isEdit = isset($customer);
@endphp

<div class="mb-3">
    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
    <input type="text" id="name" name="name"
           value="{{ old('name', $customer->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label fw-semibold">Nomor HP</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $customer->phone ?? '') }}"
           inputmode="numeric" pattern="[0-9]{9,13}" maxlength="13"
           placeholder="Contoh: 0812345678901"
           oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 13);"
           class="form-control @error('phone') is-invalid @enderror" required>
    <small class="text-secondary">Hanya angka, maksimal 13 digit.</small>
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-semibold">Email (untuk Login)</label>
    <input type="email" id="email" name="email"
           value="{{ old('email', $customer->email ?? '') }}"
           placeholder="contoh@email.com"
           class="form-control @error('email') is-invalid @enderror" required>
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label fw-semibold">
        {{ $isEdit ? 'Password Baru (Opsional)' : 'Password' }}
    </label>
    <input type="password" id="password" name="password"
           class="form-control @error('password') is-invalid @enderror"
           {{ $isEdit ? '' : 'required' }}>
    <small class="text-secondary">
        {{ $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}
    </small>
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="password_confirmation" class="form-label fw-semibold">
        {{ $isEdit ? 'Konfirmasi Password Baru' : 'Konfirmasi Password' }}
    </label>
    <input type="password" id="password_confirmation" name="password_confirmation"
           class="form-control" {{ $isEdit ? '' : 'required' }}>
</div>

<div class="d-flex gap-2">
    <button type="submit" class="btn rl-btn-primary px-4">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pelanggan' }}
    </button>
    <a href="{{ route('customers.index') }}" class="btn btn-outline-secondary rounded-2">Batal</a>
</div>