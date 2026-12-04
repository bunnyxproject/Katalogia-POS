<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Katalogia - Sistem Ritel & Kasir Minimarket' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
          },
          colors: {
            primary: {
              50: '#eef2ff',
              100: '#e0e7ff',
              500: '#6366f1',
              600: '#4f46e5',
              700: '#4338ca',
            }
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    @media print {
      .no-print { display: none !important; }
      .print-only { display: block !important; }
      body { background: white !important; color: black !important; padding: 0 !important; }
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

  @auth
  <header class="no-print bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        
        <div class="flex items-center gap-8">
          <a href="{{ route('barang.index') }}" class="flex items-center gap-2.5 font-extrabold text-xl text-slate-900 group">
            <span class="w-10 h-10 rounded-xl bg-gradient-to-tr from-primary-700 to-indigo-500 text-white flex items-center justify-center shadow-md shadow-primary-500/25 group-hover:scale-105 transition transform">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
            </span>
            <span class="tracking-tight">Katalo<span class="text-primary-600">gia</span></span>
          </a>

          <nav class="hidden md:flex items-center gap-1.5 text-sm font-medium">
            <a href="{{ route('barang.index') }}" 
               class="px-3.5 py-2 rounded-lg transition flex items-center gap-2 {{ request()->routeIs('barang.*') ? 'bg-primary-50 text-primary-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
              </svg>
              Data Barang
            </a>
            <a href="{{ route('kasir.index') }}" 
               class="px-3.5 py-2 rounded-lg transition flex items-center gap-2 {{ request()->routeIs('kasir.index') ? 'bg-primary-50 text-primary-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
              </svg>
              Kasir POS
            </a>
            <a href="{{ route('kasir.riwayat') }}" 
               class="px-3.5 py-2 rounded-lg transition flex items-center gap-2 {{ request()->routeIs('kasir.riwayat') ? 'bg-primary-50 text-primary-600 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
              </svg>
              Riwayat Transaksi
            </a>
          </nav>
        </div>

        <div class="flex items-center gap-3">
          <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-xs font-medium text-slate-700">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            {{ auth()->user()->name }}
          </div>

          <form method="post" action="{{ route('logout') }}" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:text-rose-600 hover:border-rose-200 hover:bg-rose-50 transition cursor-pointer">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              Keluar
            </button>
          </form>
        </div>

      </div>
    </div>

    <!-- Mobile Nav -->
    <div class="md:hidden border-t border-slate-200 px-4 py-2 flex items-center justify-around text-xs font-medium bg-slate-50">
      <a href="{{ route('barang.index') }}" class="py-1.5 px-2.5 rounded-md flex flex-col items-center gap-1 {{ request()->routeIs('barang.*') ? 'text-primary-600 font-semibold' : 'text-slate-600' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
        Barang
      </a>
      <a href="{{ route('kasir.index') }}" class="py-1.5 px-2.5 rounded-md flex flex-col items-center gap-1 {{ request()->routeIs('kasir.index') ? 'text-primary-600 font-semibold' : 'text-slate-600' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
        Kasir POS
      </a>
      <a href="{{ route('kasir.riwayat') }}" class="py-1.5 px-2.5 rounded-md flex flex-col items-center gap-1 {{ request()->routeIs('kasir.riwayat') ? 'text-primary-600 font-semibold' : 'text-slate-600' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
        Riwayat
      </a>
    </div>
  </header>
  @endauth

  <main class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8">
    @if (session('success'))
      <div id="alert-success" class="no-print mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-xs">
        <div class="flex items-center gap-3">
          <span class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
          </span>
          <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
        <button onclick="document.getElementById('alert-success').remove()" class="text-emerald-500 hover:text-emerald-700 p-1 rounded-md transition cursor-pointer">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
      </div>
    @endif

    @if ($errors->any())
      <div id="alert-error" class="no-print mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 shadow-xs">
        <div class="flex items-start justify-between">
          <div class="flex items-start gap-3">
            <span class="w-8 h-8 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center shrink-0 mt-0.5">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
              </svg>
            </span>
            <div>
              <p class="text-sm font-semibold mb-1">Perhatian:</p>
              <ul class="text-xs space-y-1 list-disc list-inside">
                @foreach ($errors->all() as $e)
                  <li>{{ $e }}</li>
                @endforeach
              </ul>
            </div>
          </div>
          <button onclick="document.getElementById('alert-error').remove()" class="text-rose-500 hover:text-rose-700 p-1 rounded-md transition cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
      </div>
    @endif

    @yield('content')
  </main>

  <footer class="no-print mt-auto py-6 border-t border-slate-200 bg-white text-center text-xs text-slate-500">
    <div class="max-w-7xl mx-auto px-4">
      &copy; {{ date('Y') }} Katalogia &bull; Sistem Kasir & Manajemen Ritel
    </div>
  </footer>

</body>
</html>
