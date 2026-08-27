<nav x-data="{ open: false }" class="dark:bg-blue-500 border-b border-gray-100 dark:border-blue-600">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Acceso y Seguridad Dropdown -->
                    <div class="flex items-center" x-data="{ openSeguridad: false }">
                        <div class="relative">
                            <button @click="openSeguridad = ! openSeguridad"
                                class="inline-flex items-center gap-1 px-1 py-2 text-sm font-medium border-b-2 transition ease-in-out duration-150
                                {{ request()->routeIs('roles.*') || request()->routeIs('users.*') || request()->routeIs('asignar-rol-usuario.*')
                                    ? 'border-blue-500 text-blue-600 dark:text-white'
                                    : 'border-transparent text-gray-500 dark:text-blue-100 hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }}">
                                Acceso y Seguridad
                                <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': openSeguridad }"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="openSeguridad"
                                @click.outside="openSeguridad = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-52 rounded-md shadow-lg bg-white dark:bg-blue-900 ring-1 ring-blue-200 dark:ring-blue-700 ring-opacity-50 z-50"
                                style="display: none;">
                                <div class="py-1">
                                    <div class="px-4 py-2 text-xs font-semibold text-gray-500 dark:text-blue-300 uppercase tracking-wider border-b border-gray-200 dark:border-blue-700">
                                        Gestión de Acceso
                                    </div>
                                    <a href="{{ route('roles.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('roles.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🏷️ Roles
                                    </a>
                                    <a href="{{ route('users.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('users.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        👥 Usuarios
                                    </a>
                                    <a href="{{ route('asignar-rol-usuario.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('asignar-rol-usuario.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🛡️ Asignar Rol
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Parametrización Dropdown -->
                    <div class="flex items-center" x-data="{ openParam: false }">
                        <div class="relative">
                            <button @click="openParam = ! openParam"
                                class="inline-flex items-center gap-1 px-1 py-2 text-sm font-medium border-b-2 transition ease-in-out duration-150
                                {{ request()->routeIs('categorias.*') || request()->routeIs('marcas.*') || request()->routeIs('proveedores.*') || request()->routeIs('clientes.*') || request()->routeIs('productos.*')
                                    ? 'border-blue-500 text-blue-600 dark:text-white'
                                    : 'border-transparent text-gray-500 dark:text-blue-100 hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }}">
                                Parametrización
                                <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': openParam }"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="openParam"
                                @click.outside="openParam = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-52 rounded-md shadow-lg bg-white dark:bg-blue-900 ring-1 ring-blue-200 dark:ring-blue-700 ring-opacity-50 z-50"
                                style="display: none;">
                                <div class="py-1">
                                    <div class="px-4 py-2 text-xs font-semibold text-gray-500 dark:text-blue-300 uppercase tracking-wider border-b border-gray-200 dark:border-blue-700">
                                        Gestión de Parámetros
                                    </div>
                                    <a href="{{ route('categorias.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('categorias.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        📂 Categorías
                                    </a>
                                    <a href="{{ route('marcas.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('marcas.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🏷️ Marcas
                                    </a>
                                    <a href="{{ route('proveedores.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('proveedores.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🚚 Proveedores
                                    </a>
                                    <a href="{{ route('clientes.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('clientes.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        👤 Clientes
                                    </a>
                                    <a href="{{ route('productos.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('productos.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        📦 Productos
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Parametrización Dropdown -->
                    <div class="flex items-center" x-data="{ openParam: false }">
                        <div class="relative">
                            <button @click="openParam = ! openParam"
                                class="inline-flex items-center gap-1 px-1 py-2 text-sm font-medium border-b-2 transition ease-in-out duration-150
                                {{ request()->routeIs('categorias.*') || request()->routeIs('marcas.*') || request()->routeIs('proveedores.*') || request()->routeIs('clientes.*') || request()->routeIs('productos.*')
                                    ? 'border-blue-500 text-blue-600 dark:text-white'
                                    : 'border-transparent text-gray-500 dark:text-blue-100 hover:text-gray-700 dark:hover:text-white hover:border-gray-300' }}">
                                Transaccional
                                <svg class="h-4 w-4 transition-transform duration-200" :class="{ 'rotate-180': openParam }"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="openParam"
                                @click.outside="openParam = false"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute left-0 mt-2 w-52 rounded-md shadow-lg bg-white dark:bg-blue-900 ring-1 ring-blue-200 dark:ring-blue-700 ring-opacity-50 z-50"
                                style="display: none;">
                                <div class="py-1">
                                    <div class="px-4 py-2 text-xs font-semibold text-gray-500 dark:text-blue-300 uppercase tracking-wider border-b border-gray-200 dark:border-blue-700">
                                        Gestión de Transaccional
                                    </div>
                                    <a href="{{ route('categorias.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('categorias.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        📂 Compras
                                    </a>
                                    <a href="{{ route('marcas.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('marcas.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🏷️ Ventas
                                    </a>
                                    <a href="{{ route('proveedores.index') }}"
                                        class="flex items-center gap-2 px-4 py-2 text-sm transition
                                        {{ request()->routeIs('proveedores.*') ? 'bg-blue-50 dark:bg-blue-800 text-blue-600 dark:text-blue-300 font-semibold' : 'text-gray-700 dark:text-blue-100 hover:bg-blue-50 dark:hover:bg-blue-800 hover:text-blue-600 dark:hover:text-white' }}">
                                        🚚 Servicios 
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-800 hover:text-gray-700 dark:hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-500 hover:text-gray-500 dark:hover:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none focus:bg-gray-100 dark:focus:bg-gray-900 focus:text-gray-500 dark:focus:text-gray-400 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <!-- Acceso y Seguridad responsive -->
            <div class="px-4 pt-2 pb-1 text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase tracking-wider">
                Acceso y Seguridad
            </div>
            <x-responsive-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.*')">
                🏷️ {{ __('Roles') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                👥 {{ __('Usuarios') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('asignar-rol-usuario.index')" :active="request()->routeIs('asignar-rol-usuario.*')">
                🛡️ {{ __('Asignar Rol') }}
            </x-responsive-nav-link>

            <!-- Parametrización responsive -->
            <div class="px-4 pt-2 pb-1 text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase tracking-wider">
                Parametrización
            </div>
            <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
                📂 {{ __('Categorías') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('marcas.index')" :active="request()->routeIs('marcas.*')">
                🏷️ {{ __('Marcas') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('proveedores.index')" :active="request()->routeIs('proveedores.*')">
                🚚 {{ __('Proveedores') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('clientes.index')" :active="request()->routeIs('clientes.*')">
                👤 {{ __('Clientes') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('productos.index')" :active="request()->routeIs('productos.*')">
                📦 {{ __('Productos') }}
            </x-responsive-nav-link>

            <!-- Parametrización responsive -->
            <div class="px-4 pt-2 pb-1 text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase tracking-wider">
                Transaccional
            </div>
            <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
                📂 {{ __('Compras') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('marcas.index')" :active="request()->routeIs('marcas.*')">
                🏷️ {{ __('Ventas') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('proveedores.index')" :active="request()->routeIs('proveedores.*')">
                🚚 {{ __('Servicios') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-blue-200 dark:border-blue-700">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-blue-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500 dark:text-blue-300">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>