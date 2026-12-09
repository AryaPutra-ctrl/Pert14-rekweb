<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo / Nama Aplikasi -->
                <div class="shrink-0 flex items-center">
                    <a href="/">
                        <span class="text-xl font-bold text-gray-700">
                            Laravel
                        </span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:ms-10 sm:flex">
                    <x-nav-link
                        :href="route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link
                        :href="route('mahasiswa.index')"
                        :active="request()->routeIs('mahasiswa.index')">
                        Mahasiswa
                    </x-nav-link>
                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.index')">
                        Product
                    </x-nav-link>
                    <x-nav-link
                        :href="route('client.products.index')"
                        :active="request()->routeIs('client.products.*')">
                        Product (API)
                    </x-nav-link>
                    @auth
                        <x-nav-link
                            :href="route('about-admin')"
                            :active="request()->routeIs('about-admin')">
                            About
                        </x-nav-link>

                        {{-- Khusus admin: langsung ke halaman edit profil --}}
                        @if (Auth::user()->role === 'admin')
                            <x-nav-link
                                :href="route('profile.edit')"
                                :active="request()->routeIs('profile.*')">
                                Profil Admin
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Menu Akun (kanan) -->
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                    {{-- Role ditampilkan sebagai ikon: tameng + gerigi = admin, orang = user --}}
                    @php $isAdminRole = Auth::user()->role === 'admin'; @endphp
                    <span class="nav-role text-gray-800" role="img"
                          title="{{ $isAdminRole ? 'Administrator' : 'User' }}"
                          aria-label="{{ $isAdminRole ? 'Administrator' : 'User' }}">
                        @if ($isAdminRole)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 2.9a12 12 0 0 1-8.6 3.1A12 12 0 0 0 3 9c0 5.6 3.8 10.3 9 11.6 5.2-1.3 9-6 9-11.6 0-1-.1-2.1-.4-3A12 12 0 0 1 12 2.9z" />
                                <circle cx="12" cy="12" r="2" />
                                <path d="M12 7.6v1.4M12 15v1.4M7.6 12H9M15 12h1.4M8.9 8.9l1 1M14.1 14.1l1 1M15.1 8.9l-1 1M9.9 14.1l-1 1" />
                            </svg>
                        @else
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z" />
                            </svg>
                        @endif
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                title="Logout"
                                aria-label="Logout"
                                class="nav-logout p-2 rounded-md text-gray-700 hover:text-gray-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700">Masuk</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
