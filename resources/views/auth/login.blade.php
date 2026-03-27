<x-guest-layout>
    <!-- Logo Section -->
    <div class="logo-section">
        <div class="logo-icon">
            <i class="bi bi-display"></i>
        </div>
        <h1 class="logo-title">Kasyntra</h1>
        <p class="logo-subtitle">Kasir Sentral — Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="session-status">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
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
                <i class="bi bi-lock me-1"></i> Password
            </label>
            <div class="input-wrapper">
                <i class="bi bi-lock input-icon"></i>
                <input id="password" 
                       class="form-input input-with-icon"
                       type="password"
                       name="password"
                       placeholder="Masukkan password Anda"
                       required 
                       autocomplete="current-password" />
            </div>
            @error('password')
                <div class="form-error">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="checkbox-group">
            <input id="remember_me" 
                   type="checkbox" 
                   class="checkbox-input" 
                   name="remember">
            <label for="remember_me" class="checkbox-label">
                Ingat saya
            </label>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Masuk
        </button>

        <!-- Footer Links -->
        <div class="form-footer">
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">
                    <i class="bi bi-question-circle me-1"></i>
                    Lupa password?
                </a>
            @endif
        </div>
    </form>
    
    <!-- Credit -->
    <div style="text-align:center;margin-top:24px;font-size:12px;color:var(--text3)">
        Made with ❤️ by <strong style="color:var(--accent)">Roja Firmanda</strong>
    </div>
</x-guest-layout>
