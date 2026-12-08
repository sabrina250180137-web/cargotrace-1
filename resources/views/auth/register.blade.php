<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — CargoTrace</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-full font-sans antialiased flex items-center justify-center p-6 bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950">
<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
    <h1 class="text-xl font-extrabold text-slate-900">Buat Akun Pelanggan</h1>
    <p class="text-xs text-slate-500 mt-1 mb-6">Lacak pengiriman global Anda dan terima notifikasi secara real-time.</p>

    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Dummy hidden fields to absorb browser autofill before the real inputs --}}
    <input type="text" name="_dummy_name" style="display:none" tabindex="-1" aria-hidden="true" autocomplete="name">
    <input type="email" name="_dummy_email" style="display:none" tabindex="-1" aria-hidden="true" autocomplete="email">
    <input type="password" name="_dummy_password" style="display:none" tabindex="-1" aria-hidden="true" autocomplete="current-password">

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4" autocomplete="off">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autocomplete="off" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="off" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Perusahaan</label>
                <input type="text" name="company_name" value="{{ old('company_name') }}" autocomplete="off" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" autocomplete="off" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
            <div class="relative">
                <input type="password" id="reg-password" name="password" required autocomplete="new-password"
                       class="w-full px-3.5 py-2 pr-11 rounded-lg border border-slate-300 text-sm">
                <button type="button" onclick="togglePassword('reg-password','reg-eye1-open','reg-eye1-closed')"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 transition" title="Tampilkan/Sembunyikan">
                    <svg id="reg-eye1-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="reg-eye1-closed" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-1.398 2.816M6.228 6.228L3 3m3.228 3.228l3.65 3.65M17.772 17.772l3.228 3.228m-3.228-3.228l-3.65-3.65"/>
                    </svg>
                </button>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <input type="password" id="reg-password-confirm" name="password_confirmation" required autocomplete="new-password"
                       class="w-full px-3.5 py-2 pr-11 rounded-lg border border-slate-300 text-sm">
                <button type="button" onclick="togglePassword('reg-password-confirm','reg-eye2-open','reg-eye2-closed')"
                        class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-slate-700 transition" title="Tampilkan/Sembunyikan">
                    <svg id="reg-eye2-open" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <svg id="reg-eye2-closed" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.223-3.592M6.228 6.228A9.956 9.956 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.956 9.956 0 01-1.398 2.816M6.228 6.228L3 3m3.228 3.228l3.65 3.65M17.772 17.772l3.228 3.228m-3.228-3.228l-3.65-3.65"/>
                    </svg>
                </button>
            </div>
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition">
            Buat Akun
        </button>
        <div class="text-center text-xs text-slate-500">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Masuk</a>
        </div>
    </form>
</div>
<script>
function togglePassword(inputId, eyeOpenId, eyeClosedId) {
    var input = document.getElementById(inputId);
    var eyeOpen = document.getElementById(eyeOpenId);
    var eyeClosed = document.getElementById(eyeClosedId);
    if (input.type === 'password') {
        input.type = 'text';
        eyeOpen.classList.add('hidden');
        eyeClosed.classList.remove('hidden');
    } else {
        input.type = 'password';
        eyeOpen.classList.remove('hidden');
        eyeClosed.classList.add('hidden');
    }
}
</script>
</body>
</html>
