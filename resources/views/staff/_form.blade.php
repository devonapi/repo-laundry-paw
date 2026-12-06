<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input type="text" id="name" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $user->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="text" id="email" name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $user->email ?? '') }}">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="phone" class="form-label">Nomor HP</label>
    <input type="text" id="phone" name="phone"
           class="form-control @error('phone') is-invalid @enderror"
           value="{{ old('phone', $user->phone ?? '') }}">
    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="role" class="form-label">Peran</label>
    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
        <option value="">-- Pilih peran --</option>
        @foreach ($roles as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $user->role ?? '') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password" class="form-label">Password</label>
    <input type="password" id="password" name="password"
           class="form-control @error('password') is-invalid @enderror">
    @if (isset($user))
        <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
    @endif
    @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('staff.index') }}" class="btn btn-secondary">Batal</a>