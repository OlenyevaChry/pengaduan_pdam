<x-guest-layout>

    {{-- ✅ Background + hilangkan abu-abu Breeze + tampilkan logo & teks --}}
    <style>
      /* Background gambar pada body */
      body{
        background: url('{{ asset('portal/assets/img/bg-login.jpg') }}') center center / cover fixed no-repeat;
        min-height: 100vh;
      }

      /* Breeze wrapper abu-abu → transparan */
      .bg-gray-100{ background-color: transparent !important; }

      /* Hilangkan logo Laravel default */
      .min-h-screen > div:first-child{ display:none !important; }

      /* Logo dan teks di atas form */
      .logo-login{
        display:flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        margin-bottom: 1.5rem;
        text-align:center;
      }

      /* 🔹 Ubah tinggi logo di sini */
      .logo-login img{
        height: 120px;  /* kamu bisa ubah: 100px, 150px, dll */
        width: auto;
        display:block;
        margin-bottom: .5rem;
      }

      /* Teks judul */
      .logo-login h1{
        font-size: 1.8rem;
        font-weight: 800;
        color: #0f2a4a;
        letter-spacing: .5px;
        margin: 0;
        line-height: 1.2;
      }
      .logo-login h1 span{
        color: #1f6fb2; /* biru untuk "DAM" */
      }

      /* Subjudul */
      .logo-login p{
        font-size: .95rem;
        color: #1f6fb2;
        font-weight: 600;
        margin-top: 2px;
      }

      /* Responsif */
      @media (max-width: 600px) {
        .logo-login img{ height: 90px; }
        .logo-login h1{ font-size: 1.5rem; }
        .logo-login p{ font-size: .9rem; }
      }
    </style>

    {{-- 🔹 Logo & teks --}}
    <div class="logo-login">
      <img src="{{ asset('portal/assets/img/logo-sippdam.png') }}" alt="Logo" onerror="this.style.display='none'">
      <h1>SIPP<span>DAM</span></h1>
      <p>Sistem Informasi Pengaduan di PDAM</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
