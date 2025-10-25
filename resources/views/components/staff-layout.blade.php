<!DOCTYPE html>
<html lang="{{ str_replace('_', '_', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- x-cloak fix -->
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="font-sans antialiased">
<div 
    class="relative min-h-screen flex"
    x-data="{ open: JSON.parse(localStorage.getItem('sidebarOpen') ?? 'true') }"
    x-init="$watch('open', val => localStorage.setItem('sidebarOpen', JSON.stringify(val)))"
>

    <!-- Sidebar -->
    <aside 
        :class="open ? 'w-64' : 'w-0 md:w-0'"
        class="bg-blue-800 text-blue-100 transform transition-all duration-300 ease-in-out shadow-lg relative overflow-hidden"
    >
        <div 
            x-show="open" 
            x-transition.opacity.delay.200ms 
            class="absolute top-0 left-0 w-64 px-2 py-4"
        >
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <a href="#">
                        <x-application-logo class="block h-9 w-auto fill-current text-blue-100"/>
                    </a>
                   <div class="text-left"> <p class="text-xl font-bold text-white"> User Staff</p> 
                   <p class="text-sm text-gray-400">{{ Auth::user()->name }}</p> </div>
                </div>
                <button 
                    @click="open = false" 
                    class="p-2 rounded-md text-blue-100 hover:bg-blue-700 focus:outline-none"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <nav class="mt-4 space-y-1">
                <x-side-nav-link href="{{ route('staff.dashboard') }}" 
                    :active="request()->routeIs('staff.dashboard')">
                    Dashboard
                </x-side-nav-link>
                    <!-- User Management -->
                <div x-data="{ open: {{ request()->routeIs('staff.seniorhigh', 'staff.college') ? 'true' : 'false' }} }" class="relative">
                    <!-- Main Link -->
                    <button 
                        @click="open = !open" 
                        class="flex items-center justify-between w-full px-4 py-2 text-left hover:bg-blue-700 rounded"
                    ><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87V13a4 4 0 00-4-4h-1.09M7 20h5V8a2 2 0 00-2-2H7v14z" />
            </svg>
                        <span>Student Management</span>
                        <svg :class="{'rotate-180': open}" class="w-4 h-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu -->
                    <div 
                        x-show="open" 
                        x-transition 
                        class="ml-4 mt-1 space-y-1"
                    >
                        <x-side-nav-link href="{{ route('staff.seniorhigh') }}" 
                            :active="request()->routeIs('staff.seniorhigh')">
                            Senior High List
                        </x-side-nav-link>
                        <x-side-nav-link href="{{ route('staff.college') }}" 
                            :active="request()->routeIs('staff.college')">
                            College List
                        </x-side-nav-link>
                    </div>
                </div>
                  <x-side-nav-link href="{{ route('staff.announcement') }}" :active="request()->routeIs('staff.announcement')">
  <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 9H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h6m0-6v6m0-6 5.419-3.87A1 1 0 0 1 18 5.942v12.114a1 1 0 0 1-1.581.814L11 15m7 0a3 3 0 0 0 0-6M6 15h3v5H6v-5Z"/>
</svg>

Announcement
</x-side-nav-link>

            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 transition-all duration-300">
        <nav class="bg-blue-900 shadow-lg">
            <div class="mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative flex items-center justify-between md:justify-end h-16">
                    <div class="absolute inset-y-0 left-0 flex items-center">
                        <button 
                            @click="open = !open" 
                            class="p-2 rounded-md text-blue-100 hover:bg-blue-700 focus:outline-none"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" 
                                 viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                            </svg>
                        </button>
                    </div>

                    <div class="absolute inset-y-0 right-0 flex items-center">
                        <span class="text-sm text-white">
                            {{ \Carbon\Carbon::now()->format('F j, Y - h:i A') }}
                        </span>
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-100 hover:bg-blue-700 rounded-md focus:outline-none"
                                >
                                    <div>{{ Auth::user()->name }}</div>
                                    <svg class="ml-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" 
                                         viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" 
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" 
                                              clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <button
                                    @click="window.dispatchEvent(new CustomEvent('open-profile-modal'))"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 w-full text-left"
                                >
                                    {{ __('Profile') }}
                                </button>

                                <!-- Logout -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link 
                                        :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                    >
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            {{ $slot }}
        </main>
    </div>
</div>

<!-- Profile Modal -->
<div  
    x-data="{ showProfileModal: false }"
    x-show="showProfileModal"
    x-cloak
    x-on:open-profile-modal.window="showProfileModal = true"
    x-on:close-profile-modal.window="showProfileModal = false"
    class="fixed inset-0 z-100 flex items-center justify-center bg-black bg-opacity-50"
>
    <div @click.away="showProfileModal = false"
         class="bg-white w-full max-w-lg p-6 rounded-2xl shadow-lg space-y-4">
        
        <!-- Header -->
        <div class="flex items-center justify-between">
        <!-- Left: Icon + Title -->
        <div class="flex items-center space-x-3">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM6 20v-2c0-2.21 3.58-4 6-4s6 1.79 6 4v2H6z" />
            </svg>
            <h2 class="text-2xl font-semibold text-gray-800">Update Profile</h2>
        </div>

        <!-- Right: Close Button -->
        <button 
            @click="showProfileModal = false" 
            class="text-gray-500 hover:text-gray-800 text-3xl font-bold"
        >
            &times;
        </button>
    </div>

        <!-- Form -->
        <form method="POST" action="{{ route('profile.update') }}"  class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-2 gap-3">
                <!-- ID / Number -->
                <div>
                    <label for="num" class="block text-sm font-medium text-gray-700">ID/Number</label>
                    <input type="text" name="num" id="num"
                           value="{{ old('num', auth()->user()->num) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none"
                           required>
                </div>

                <!-- First Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">First Name</label>
                    <input type="text" name="name" id="name"
                           value="{{ old('name', auth()->user()->name) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none"
                           required>
                </div>

                <!-- Middle Name -->
                <div>
                    <label for="middle_name" class="block text-sm font-medium text-gray-700">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name"
                           value="{{ old('middle_name', auth()->user()->middle_name) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none">
                </div>

                <!-- Last Name -->
                <div>
                    <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
                    <input type="text" name="last_name" id="last_name"
                           value="{{ old('last_name', auth()->user()->last_name) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none"
                           required>
                </div>

                <!-- Gender  -->
                <div>
                    <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
                    <input type="text" name="gender" id="gender"
                           value="{{ old('gender', auth()->user()->gender) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm bg-gray-100 text-gray-600"
                           Readonly>
                </div>

                <!-- Department/Year -->
                <div>
                    <label for="year" class="block text-sm font-medium text-gray-700">Department</label>
                    <input type="text" name="year" id="year"
                           value="{{ old('year', auth()->user()->year) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none">
                </div>

                <!-- Role -->
                 <div class="col-span-2">
    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
    <select id="role" name="role"
        class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm bg-gray-100 text-gray-600  focus:ring-0 focus:outline-none">
        <option>{{ old('role', auth()->user()->role) }}</option>
    </select>
</div>

                <!-- Email -->
                <div class="col-span-2">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" id="email"
                           value="{{ old('email', auth()->user()->email) }}"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none"
                           required>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" name="password" id="password"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none">
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="mt-1 w-full border rounded-md px-3 py-2 shadow-sm focus:ring focus:ring-blue-300 focus:outline-none">
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" @click="showProfileModal = false"
                        class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Page Transition Overlay -->
<div
    x-data="{ loading: false }"
    x-init="
        window.addEventListener('beforeunload', () => loading = true);
        document.addEventListener('turbo:visit', () => loading = true);
    "
    x-show="loading"
    x-transition.opacity
    class="fixed inset-0 bg-blue-800 z-50 flex items-center justify-center"
    style="display: none;"
>
    <div class="flex flex-col items-center space-y-4">
        <x-application-logo class="w-48 h-48 text-white" />
        <div class="text-white text-lg font-semibold">Loading...</div>
    </div>
</div>

</body>
</html>
