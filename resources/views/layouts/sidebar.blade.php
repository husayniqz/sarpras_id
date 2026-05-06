<aside class="w-64 min-h-screen bg-white shadow-xl border-r-4 border-primary-400 sticky top-0 h-screen flex flex-col">
    <!-- Logo -->
    <div class="p-6 border-b border-gray-100">
        <a href="{{ route('home') }}" class="flex items-center space-x-3">
            <div class="bg-primary-500 text-white p-2 rounded-lg shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
            </div>
            <span class="text-xl font-bold text-primary-700 tracking-tight">SARPRAS</span>
        </a>
    </div>

    <!-- Menu Navigasi -->
    <div class="flex-1 overflow-y-auto py-4">
        <nav class="px-4 space-y-2">
            @auth
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest px-2">Main Menu</p>
                
                @if(auth()->user()->isAdmin())
                    <!-- Admin Links -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-th-large w-5 text-center"></i>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.barang.index') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('admin.barang.*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-box w-5 text-center"></i>
                        <span class="font-medium text-sm">Barang</span>
                    </a>
                    <a href="{{ route('admin.peminjaman.index') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('admin.peminjaman.*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-hand-holding w-5 text-center"></i>
                        <span class="font-medium text-sm">Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.pengaduan.index') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('admin.pengaduan.*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-exclamation-circle w-5 text-center"></i>
                        <span class="font-medium text-sm">Pengaduan</span>
                    </a>
                @else
                    <!-- Siswa Links -->
                    <a href="{{ route('siswa.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('siswa.dashboard') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-home w-5 text-center"></i>
                        <span class="font-medium text-sm">Dashboard</span>
                    </a>
                    <a href="{{ route('siswa.peminjaman.index') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('siswa.peminjaman.*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-clipboard-list w-5 text-center"></i>
                        <span class="font-medium text-sm">Peminjaman</span>
                    </a>
                    <a href="{{ route('siswa.pengaduan.index') }}" class="flex items-center space-x-3 p-3 rounded-lg transition-all {{ request()->routeIs('siswa.pengaduan.*') ? 'bg-primary-500 text-white' : 'text-gray-600 hover:bg-primary-50' }}">
                        <i class="fas fa-comment-dots w-5 text-center"></i>
                        <span class="font-medium text-sm">Pengaduan</span>
                    </a>
                @endif
            @else
                <!-- Guest Links -->
                <a href="{{ route('login') }}" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-primary-50 transition-all">
                    <i class="fas fa-sign-in-alt w-5 text-center"></i>
                    <span class="font-medium text-sm">Login</span>
                </a>
            @endauth
        </nav>
    </div>

    <!-- Footer Sidebar (User Profile) -->
    @auth
    <div class="p-4 bg-primary-50 border-t border-primary-100">
        <div class="flex flex-col space-y-3">
            <div class="flex flex-col">
                <span class="text-sm font-bold text-primary-700 truncate">{{ auth()->user()->name }}</span>
                <span class="text-[10px] text-primary-500 font-semibold uppercase tracking-wider">
                    {{ auth()->user()->role }}
                </span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 py-2 px-4 bg-red-500 hover:bg-red-600 text-white rounded-md transition-colors text-sm font-medium">
                    <i class="fas fa-power-off"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>
    @endauth
</aside>