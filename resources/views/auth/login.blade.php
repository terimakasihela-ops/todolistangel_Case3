<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - To-Do List DKP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-100 via-sky-50 to-indigo-100 flex items-center justify-center min-h-screen p-4 font-sans">
    <div class="bg-white/90 backdrop-blur-md p-8 rounded-3xl shadow-xl border border-sky-100 w-full max-w-md transform transition-all hover:shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 bg-sky-200 text-sky-700 rounded-2xl shadow-inner mb-3 transform hover:rotate-6 transition duration-300">
                <i class="fa-solid fa-cloud text-2xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Selamat Datang</h2>
            <p class="text-xs text-slate-500 mt-1 font-medium">Silakan masuk ke akun ToDo kamu</p>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3 rounded-2xl mb-4 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-600 p-3 rounded-2xl mb-4 text-xs flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-regular fa-envelope"></i>
                    </span>
                    <input type="username" name="username" required placeholder="Masukkan Username" class="w-full pl-11 pr-4 py-3 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-600 mb-1.5 uppercase tracking-wider">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-sky-400">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="loginPassword" name="password" required placeholder="••••••••" class="w-full pl-11 pr-11 py-3 bg-sky-50/50 border border-sky-100 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700 transition duration-200 placeholder-slate-400">
                    <button type="button" onclick="togglePassword('loginPassword', 'eyeIcon')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-sky-400 hover:text-sky-600 focus:outline-none active:scale-75 transition duration-150">
                        <i id="eyeIcon" class="fa-regular fa-eye-slash"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full bg-sky-400 hover:bg-sky-500 active:bg-sky-600 active:scale-95 text-white font-bold py-3 rounded-2xl shadow-md shadow-sky-200 hover:shadow-lg hover:shadow-sky-300 transition duration-150 mt-2 flex items-center justify-center gap-2">
                <span>Masuk</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-sky-500 hover:text-sky-600 font-bold hover:underline transition">Daftar sekarang</a>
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