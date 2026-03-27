<x-guest-layout>
    <!-- Logo Section -->
    <div class="logo-section">
        <div class="logo-icon">
            <i class="bi bi-key"></i>
        </div>
        <h1 class="logo-title">Lupa Password?</h1>
        <p class="logo-subtitle">Tidak masalah. Masukkan email Anda dan kami akan mengirimkan link untuk mereset password Anda.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="session-status">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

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
                       :value="old('email')" 
                       placeholder="Masukkan email Anda"
                       required 
                       autofocus />
            </div>
            @error('email')
                <div class="form-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-login">
            <i class="bi bi-send"></i>
            Kirim Link Reset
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