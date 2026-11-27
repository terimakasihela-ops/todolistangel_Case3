<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - To-Do List DKP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-100 via-sky-50 to-indigo-100 flex items-center justify-center min-h-screen p-4 font-sans">
    <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-xl border border-sky-100 w-full max-w-md my-8 transform transition-all hover:shadow-2xl">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-sky-200 text-sky-700 rounded-2xl shadow-inner mb-3 transform hover:-rotate-6 transition duration-300">
                <i class="fa-solid fa-user-plus text-xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Buat Akun Baru</h2>
            <p class="text-xs text-slate-500 mt-1 font-medium">Bergabung bersama kami sekarang</p>
        </div>

        <form action="{{ url('/register') }}" method="POST" class="space-y-3.5">
            @csrf
            
            <!-- Kolom Nama Lengkap -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Nama Lengkap</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-regular fa-id-card"></i>
                    </span>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Lengkap Anda" class="w-full pl-11 pr-4 py-2.5 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                </div>
                @error('name')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kolom Username -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-regular fa-user"></i>
                    </span>
                    <input type="text" name="username" value="{{ old('username') }}" required placeholder="Masukkan Username" class="w-full pl-11 pr-4 py-2.5 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                </div>
                @error('username')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kolom Password -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="regPassword" name="password" required placeholder="••••••••" class="w-full pl-11 pr-11 py-2.5 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                    <button type="button" onclick="togglePassword('regPassword', 'eyeRegIcon')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-sky-400 hover:text-sky-600 focus:outline-none active:scale-75 transition duration-150">
                        <i id="eyeRegIcon" class="fa-regular fa-eye-slash"></i>
                    </button>
                </div>
                @error('password')
                    <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Kolom Konfirmasi Password -->
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1 uppercase tracking-wider">Konfirmasi Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-solid fa-shield-halved"></i>
                    </span>
                    <input type="password" id="confirmPassword" name="password_confirmation" required placeholder="••••••••" class="w-full pl-11 pr-11 py-2.5 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                    <button type="button" onclick="togglePassword('confirmPassword', 'eyeConfirmIcon')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-sky-400 hover:text-sky-600 focus:outline-none active:scale-75 transition duration-150">
                        <i id="eyeConfirmIcon" class="fa-regular fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-sky-400 hover:bg-sky-500 active:bg-sky-600 active:scale-95 text-white font-bold py-3 rounded-2xl shadow-md shadow-sky-200 hover:shadow-lg hover:shadow-sky-300 transition duration-150 mt-2">
                Daftar Akun
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Sudah punya akun? <a href="{{ url('/login') }}" class="text-sky-500 hover:text-sky-600 font-bold hover:underline transition">Login di sini</a>
        </p>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            }
        }
    </script>
</body>
</html>