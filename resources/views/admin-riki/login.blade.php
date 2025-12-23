<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Admin | E-Tamu BNNP Sulawesi Tenggara</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icons: Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @include('partials.admin.style')
    
<link rel="stylesheet" href="/index.css">
</head>
<body class="antialiased overflow-hidden selection:bg-blue-100 selection:text-blue-700">

    <div id="loginScreen" class="fixed inset-0 z-50 bg-slate-50 flex items-center justify-center bg-[url('https://source.unsplash.com/random/1920x1080?office,abstract')] bg-cover bg-center">
        <div class="absolute inset-0 bg-white/90 backdrop-blur-sm"></div>
        <div class="relative bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md border border-slate-100">
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <a href="{{ url('/') }}">
                        <img src="home-assets/img/Logo_bnn.png" alt="Logo BNN" class="w-full h-full object-contain">
                    </a>
                </div>

                <h1 class="text-2xl font-bold text-slate-800">Admin Portal</h1>
                <p class="text-slate-500 mt-1">Sistem Manajemen Buku Tamu Digital</p>
            </div>
            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Username
                    </label>
                    <div class="relative">
                        <i data-lucide="user"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="text"
                            name="username"
                            class="input-bright w-full pl-10 pr-4 py-2.5 rounded-xl"
                            placeholder="Masukkan username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <i data-lucide="lock"
                        class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>

                        <input
                            type="password"
                            name="password"
                            class="input-bright w-full pl-10 pr-4 py-2.5 rounded-xl"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-xl font-semibold hover:bg-blue-700 transition-all shadow-lg shadow-blue-200 hover:shadow-blue-300 active:scale-95">
                    Masuk Dashboard
                </button>
            </form>

            <p class="text-center text-xs text-slate-400 mt-8">&copy; 2025 BNNP Sultra</p>
        </div>
    </div>
   

    <!-- Toast Container -->
    <div id="toastContainer" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3 pointer-events-none"></div>

    <script type="module" src="/index.tsx"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>


</body>
</html>