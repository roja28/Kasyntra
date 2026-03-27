<x-guest-layout>
    <!-- Logo Section -->
    <div class="logo-section">
        <div class="logo-icon">
            <i class="bi bi-shield-lock"></i>
        </div>
        <h1 class="logo-title">Reset Password</h1>
        <p class="logo-subtitle">Masukkan password baru untuk akun Anda</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <label for="email" class="form-label">
                <i class="bi bi-envelope me-1"></i> Email
            </label>
            <div class="input-wrapper">
                <i class="bi bi-envelope input-icon"></i>
                <input id="email" 
                       class="form-input input-with-icon" 
                       type="email" 
                       name="email" 
                       :value="old('email', $request->email)" 
                       placeholder="Masukkan email Anda"
                       required 
                       autofocus 
                       autocomplete="username" />
            </div>
            @error('email')
                <div class="form-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">
                <i class="bi bi-lock me-1"></i> Password Baru
            </label>
            <div class="input-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input id="password" 
                       class="form-input input-with-icon"
                       type="password"
                       name="password"
                       placeholder="Masukkan password baru"
                       required 
                       autocomplete="new-password" />
            </div>
            @error('password')
                <div class="form-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">
                <i class="bi bi-lock-fill me-1"></i> Konfirmasi Password
            </label>
            <div class="input-wrapper">
                <i class="bi bi-lock-fill input-icon"></i>
                <input id="password_confirmation" 
                       class="form-input input-with-icon"
                       type="password"
                       name="password_confirmation"
                       placeholder="Konfirmasi password baru"
                       required 
                       autocomplete="new-password" />
            </div>
            @error('password_confirmation')
                <div class="form-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-login">
            <i class="bi bi-check-circle"></i>
            Reset Password
        </button>

        <!-- Footer Links -->
        <div class="form-footer">
            <a href="{{ route('login') }}">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali ke halaman login
            </a>
        </div>
    </form>
</x-guest-layout>