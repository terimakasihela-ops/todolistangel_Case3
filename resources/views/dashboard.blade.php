<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - To-Do List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @livewireStyles
</head>
<body class="bg-gradient-to-br from-blue-100 via-sky-50 to-indigo-100 min-h-screen p-3 sm:p-8 font-sans">
    <div class="max-w-3xl mx-auto bg-white/90 backdrop-blur-md p-4 sm:p-8 rounded-3xl shadow-xl border border-sky-100 overflow-hidden">
        <!-- Header Responsif -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6 pb-6 border-b border-sky-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-sky-200 text-sky-700 font-extrabold text-lg sm:text-xl rounded-2xl flex items-center justify-center shadow-inner flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-bold text-slate-800 truncate">Halo, {{ Auth::user()->name }}! ✨</h1>
                    <p class="text-xs text-slate-400 font-medium">Kelola tugas harianmu dengan menyenangkan.</p>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="self-start sm:self-auto">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 bg-rose-50 hover:bg-rose-100 active:bg-rose-200 active:scale-90 text-rose-500 px-3.5 py-1.5 rounded-xl text-xs font-bold transition duration-150 border border-rose-100">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                </button>
            </form>
        </div>

        <!-- Pemanggilan Komponen Livewire -->
        <livewire:todo-list />
    </div>

    @livewireScripts
</body>
</html>