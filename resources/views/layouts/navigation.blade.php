<nav x-data="{ open: false }" class="bg-[#1e1e2e] border-b border-[#313244]">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('images/kiu.jpg') }}" alt="KIU Logo" class="h-9 w-auto object-contain transition-all">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('dashboard') ? 'border-[#89b4fa] text-[#cdd6f4]' : 'border-transparent text-[#9399b2]' }} text-sm font-medium leading-5 hover:text-[#cdd6f4] hover:border-[#45475a] focus:outline-none transition duration-150 ease-in-out">
                        $ cd ~/dashboard
                    </a>
                    <a href="{{ route('tasks.index') }}"
                       class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('tasks.*') ? 'border-[#89b4fa] text-[#cdd6f4]' : 'border-transparent text-[#9399b2]' }} text-sm font-medium leading-5 hover:text-[#cdd6f4] hover:border-[#45475a] focus:outline-none transition duration-150 ease-in-out">
                        $ ./task-manager
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[#313244] text-sm leading-4 font-medium rounded md text-[#cdd6f4] bg-[#11111b] hover:text-[#b4befe] hover:bg-[#1e1e2e] focus:outline-none transition ease-in-out duration-150">
                            <div>user: <span class="text-[#89b4fa]">{{ Auth::user()->name }}</span></div>

                            <div class="ms-1 text-[#9399b2]">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#1e1e2e] border border-[#313244] rounded shadow-md overflow-hidden">
                            <x-dropdown-link :href="route('profile.edit')" class="block px-4 py-2 text-sm text-[#cdd6f4] hover:bg-[#313244] hover:text-[#b4befe]">
                                {{ __('Profile Settings') }}
                            </x-dropdown-link>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 class="block px-4 py-2 text-sm text-[#f38ba8] hover:bg-[#313244]"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Terminate Session') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-[#9399b2] hover:text-[#cdd6f4] hover:bg-[#313244] focus:outline-none focus:bg-[#313244] focus:text-[#cdd6f4] transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
		</div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#1e1e2e] border-t border-[#313244]">
		<div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block ps-3 pr-4 py-2 border-l-4 {{ request()->routeIs('dashboard') ? 'border-[#89b4fa] text-[#cdd6f4] bg-[#313244]' : 'border-transparent text-[#9399b2]' }} text-base font-medium">
                Dashboard
            </a>
            <a href="{{ route('tasks.index') }}" class="block ps-3 pr-4 py-2 border-l-4 {{ request()->routeIs('tasks.*') ? 'border-[#89b4fa] text-[#cdd6f4] bg-[#313244]' : 'border-transparent text-[#9399b2]' }} text-base font-medium">
                Task Manager
            </a>
		</div>

		<!-- Responsive Settings Options -->
		<div class="pt-4 pb-1 border-t border-[#313244]">
			<div class="px-4">
				<div class="font-medium text-base text-[#cdd6f4]">{{ Auth::user()->name }}</div>
				<div class="font-medium text-sm text-[#9399b2]">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" class="block ps-3 pr-4 py-2 text-base font-medium text-[#a6adc8] hover:text-[#cdd6f4] hover:bg-[#313244]">
                    Profile
                </a>

				<!-- Authentication -->
				<form method="POST" action="{{ route('logout') }}">
					@csrf
                    <a href="{{ route('logout') }}"
                       class="block ps-3 pr-4 py-2 text-base font-medium text-[#f38ba8] hover:bg-[#313244]"
                       onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </a>
				</form>
			</div>
		</div>
    </div>
</nav>
