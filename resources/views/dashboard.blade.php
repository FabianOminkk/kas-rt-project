<!DOCTYPE html>
<html>
<head>
    <title>Dashboard KAS RT</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold border-b pb-4">Dashboard Fabian Project</h1>
        
        <div class="mt-6">
            <p class="text-lg">Selamat Datang, <strong>{{ auth()->user()->name }}</strong>!</p>
            <p>Role Anda saat ini: <span class="bg-yellow-200 px-2 py-1 rounded font-mono">{{ auth()->user()->role }}</span></p>
        </div>

        <div class="mt-8">
            @if(auth()->user()->role == 'admin')
                <div class="p-4 bg-red-100 text-red-700 border-l-4 border-red-500">
                    <h2 class="font-bold">MODUL ADMINISTRATOR</h2>
                    <p>Hak Akses: Kelola Data Warga & Atur Bendahara.</p>
                </div>
            @elseif(auth()->user()->role == 'bendahara')
                <div class="p-4 bg-green-100 text-green-700 border-l-4 border-green-500">
                    <h2 class="font-bold">MODUL BENDAHARA</h2>
                    <p>Hak Akses: Input Kas Masuk & Kas Keluar.</p>
                </div>
            @else
                <div class="p-4 bg-blue-100 text-blue-700 border-l-4 border-blue-500">
                    <h2 class="font-bold">MODUL WARGA</h2>
                    <p>Hak Akses: Lihat Saldo Transparan.</p>
                </div>
            @endif
        </div>

        <div class="mt-6">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-blue-500 underline">Logout dari Sistem</button>
            </form>
        </div>
    </div>
</body>
</html>