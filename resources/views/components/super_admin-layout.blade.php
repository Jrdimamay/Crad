<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <style>[x-cloak] { display: none !important; }
       
    </style>
    
</head>

<body class="font-sans antialiased" style="background:#f3f4f6;">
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
<div 
    class="relative min-h-screen flex"
    x-data="{ open: JSON.parse(localStorage.getItem('sidebarOpen') ?? 'true') }"
    x-init="$watch('open', val => localStorage.setItem('sidebarOpen', JSON.stringify(val)))"
>
    <!-- Sidebar
      -->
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
                    <div class="text-left"> 
                        <p class="text-xl font-bold text-white">Super Admin</p> 
                        <p class="text-sm text-gray-400" id="sidebarUserName">
                            {{ Auth::user()->name }}
                    </div>
                </div>
                <button 
                    @click="open = false" 
                    class="p-2 rounded-md text-blue-100 hover:bg-blue-700 focus:outline-none"
                >
                    ✕
                </button>
            </div>

            <!-- Sidebar Links -->
            <nav class="mt-4 space-y-1">
               <x-side-nav-link href="{{ route('super_admin.dashboard') }}" 
    :active="request()->routeIs('super_admin.dashboard')">
<svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9.143 4H4.857A.857.857 0 0 0 4 4.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 10 9.143V4.857A.857.857 0 0 0 9.143 4Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 20 9.143V4.857A.857.857 0 0 0 19.143 4Zm-10 10H4.857a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286A.857.857 0 0 0 9.143 14Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286a.857.857 0 0 0-.857-.857Z"/>
</svg>

    Dashboard
</x-side-nav-link>
<x-side-nav-link href="{{ route('super_admin.payments') }}" :active="request()->routeIs('super_admin.payments')">
    <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-3 5h3m-6 0h.01M12 16h3m-6 0h.01M10 3v4h4V3h-4Z"/>
</svg>

    Payments
</x-side-nav-link>


                <!-- Dropdown Menu: Research Defense Schedule -->
               <div x-data="{ open: {{ request()->routeIs('super_admin.collegeclearance','super_admin.senior_highclearance') ? 'true' : 'false' }} }" class="space-y-1">
    <button @click="open = !open" class="flex items-center w-full text-left px-4 py-2 hover:bg-blue-700 rounded">
        <svg class="w-5 h- text-gray-100 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6h13v6H9zM9 5h13v4H9V5zM4 17v-4h4v4H4z" />
        </svg>
        Research Clearance
        <svg x-bind:class="{ 'rotate-180': open }" class="w-6 h-6 ml-auto transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>
    <div x-show="open" x-transition class="ml-4 mt-1 space-y-1">
        <x-side-nav-link href="{{ route('super_admin.collegeclearance') }}" :active="request()->routeIs('super_admin.collegeclearance')">
             <svg class="w-5 h-5 inline-block text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 0110 16h4a4 4 0 014.879 1.804M12 12a4 4 0 100-8 4 4 0 000 8z" />
    </svg>
            College Clearance
        </x-side-nav-link>
        <x-side-nav-link href="{{ route('super_admin.senior_highclearance') }}" :active="request()->routeIs('super_admin.senior_highclearance')">
            <svg class="w-5 h-5 inline-block text-gray-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A4 4 0 0110 16h4a4 4 0 014.879 1.804M12 12a4 4 0 100-8 4 4 0 000 8z" />
    </svg>
            Senior High Clearance
        </x-side-nav-link>
    </div>
</div>
<!-- Appointment -->
<x-side-nav-link href="{{ route('super_admin.appointment') }}" :active="request()->routeIs('super_admin.appointment')">
    <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-3 5h3m-6 0h.01M12 16h3m-6 0h.01M10 3v4h4V3h-4Z"/>
</svg>

    Appointment
</x-side-nav-link>

<!-- Research Publish -->
<x-side-nav-link href="{{ route('super_admin.approve_module') }}" :active="request()->routeIs('super_admin.approve_module')">
    <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 14H4m6.5 3L8 20m5.5-3 2.5 3M4.88889 17H19.1111c.4909 0 .8889-.4157.8889-.9286V4.92857C20 4.41574 19.602 4 19.1111 4H4.88889C4.39797 4 4 4.41574 4 4.92857V16.0714c0 .5129.39797.9286.88889.9286ZM13 14v-3h4v3h-4Z"/>
</svg>
    Research Publish
</x-side-nav-link>

<!-- Publish Repository -->
<x-side-nav-link href="{{ route('super_admin.publish_repository') }}" :active="request()->routeIs('super_admin.publish_repository')">
<svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3v4a1 1 0 0 1-1 1H5m8 7.5 2.5 2.5M19 4v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Zm-5 9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
</svg>


    Publish Repository
</x-side-nav-link>

                <!-- User Management -->
<x-side-nav-link href="{{ route('super_admin.role') }}" :active="request()->routeIs('super_admin.role')">
    <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-3 5h3m-6 0h.01M12 16h3m-6 0h.01M10 3v4h4V3h-4Z"/>
</svg>

    User Management
</x-side-nav-link>
<x-side-nav-link href="{{ route('super_admin.student') }}" :active="request()->routeIs('super_admin.student')">
    <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-3 5h3m-6 0h.01M12 16h3m-6 0h.01M10 3v4h4V3h-4Z"/>
</svg>

    Student Management
</x-side-nav-link>

    <x-side-nav-link href="{{ route('super_admin.announcement') }}" :active="request()->routeIs('super_admin.announcement')">
  <svg class="w-5 h-5 text-gray-100 inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 9H5a1 1 0 0 0-1 1v4a1 1 0 0 0 1 1h6m0-6v6m0-6 5.419-3.87A1 1 0 0 1 18 5.942v12.114a1 1 0 0 1-1.581.814L11 15m7 0a3 3 0 0 0 0-6M6 15h3v5H6v-5Z"/>
</svg>

Announcement
</x-side-nav-link>

              <x-side-nav-link href="{{ route('super_admin.archive') }}" :active="request()->routeIs('super_admin.archive')">
  <svg class="w-5 h-5 text-white inline-block" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
  <path stroke="currentColor" stroke-linejoin="round" stroke-width="1.6" d="M10 12v1h4v-1m4 7H6a1 1 0 0 1-1-1V9h14v9a1 1 0 0 1-1 1ZM4 5h16a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>
</svg>

    Archive Management
</x-side-nav-link>

            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 transition-all duration-300">
        <!-- Top Navbar -->
        <nav class="bg-blue-900 shadow-lg">
            <div class="mx-auto px-4 sm:px-6 lg:px-8">
                <div class="relative flex items-center justify-between md:justify-end h-16">
                    <!-- Sidebar Toggle -->
                    <div class="absolute inset-y-0 left-0 flex items-center">
                        <button 
                            @click="open = !open" 
                            class="p-2 rounded-md text-blue-100 hover:bg-blue-700 focus:outline-none"
                        >
                            ☰
                        </button>
                    </div>

                    <!-- Right Section -->
                    <div class="absolute inset-y-0 right-0 flex items-center">
                        <span class="text-sm text-white mr-4">
                            {{ \Carbon\Carbon::now()->format('F j, Y - h:i A') }}
                        </span>
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-100 hover:bg-blue-700 rounded-md focus:outline-none"
                                >
                                    <div id="navUserName">{{ Auth::user()->name }}</div>
                                    <svg class="ml-1 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" 
                                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" 
                                              clip-rule="evenodd"/>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <!-- Profile Button -->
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
    x-data="profileForm()" 
    x-show="showProfileModal"
    x-on:open-profile-modal.window="showProfileModal = true"
    x-cloak
    x-on:close-profile-modal.window="showProfileModal = false"
    class="fixed inset-0 z-100 flex items-center justify-center bg-black bg-opacity-50"
>
   <div @click.away="showProfileModal = false"
         class="bg-white w-full max-w-xl  rounded-2xl shadow-lg max-h-90">
        
        <!-- Header -->
        <div class="flex items-center max-w-xl text-white rounded-t-2xl justify-between bg-blue-700 p-3 pb-6 ">
        <!-- Left: Icon + Title -->
        <div class="flex items-center space-x-3">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM6 20v-2c0-2.21 3.58-4 6-4s6 1.79 6 4v2H6z" />
            </svg>
            <h2 class="text-2xl font-semibold text-white">Update Profile</h2>
        </div>

        <!-- Right: Close Button -->
        <button 
            @click="showProfileModal = false" 
            class="text-white hover:bg-blue-500 text-3xl font-bold"
        >
            &times;
        </button>
    </div>
        <!-- FORM -->
        <form @submit.prevent="updateProfile" class=" p-6">
            <div class="grid grid-cols-2 gap-4">

                <!-- Num -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">ID/Number</label>
                    <input type="text" x-model="form.num" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.num"></span>
                </div>

                <!-- First Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">First Name</label>
                    <input type="text" x-model="form.name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.name"></span>
                </div>

                <!-- Last Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">Last Name</label>
                    <input type="text" x-model="form.last_name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.last_name"></span>
                </div>

                <!-- Middle Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">Middle Name</label>
                    <input type="text" x-model="form.middle_name" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.middle_name"></span>
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">Gender</label>
                    <select x-model="form.gender" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                    <span class="text-red-500 text-xs" x-text="errors.gender"></span>
                </div>

                <!-- Year -->
                <div>
                    <label class="block text-sm font-medium text-gray-600">Department</label>
                    <input type="text" x-model="form.year" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.year"></span>
                </div>

                <!-- Email -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-600">Email</label>
                    <input type="email" x-model="form.email" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <span class="text-red-500 text-xs" x-text="errors.email"></span>
                </div>

                <!-- Role -->
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-600">Role</label>
                    <select x-model="form.role" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Select Role</option>
                        <option value="super_admin">Super Admin</option>
                        <option value="senior_high">Senior High</option>
                        <option value="dept_head">Department Head</option>
                        <option value="coordinator">Coordinator</option>
                        <option value="college">College</option>
                        <option value="teacher">Teacher</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                    <span class="text-red-500 text-xs" x-text="errors.role"></span>
                </div>
             <!-- Password -->
<div class="w-full">
    <label class="block text-sm font-medium text-gray-600">New Password (optional)</label>
    <div class="relative">
        <input 
            :type="showPassword ? 'text' : 'password'" 
            x-model="form.password" 
            class="w-full border border-gray-300 rounded-lg p-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none"
        >
        <!-- Toggle Icon -->
        <button type="button" 
            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-800"
            @click="showPassword = !showPassword">
            <template x-if="!showPassword">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </template>
            <template x-if="showPassword">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18M10.5 10.5a3 3 0 104.5 4.5" />
                </svg>
            </template>
        </button>
    </div>
    <span class="text-red-500 text-xs" x-text="errors.password"></span>
</div>

<!-- Confirm Password -->
<div class="w-full">
    <label class="block text-sm font-medium text-gray-600">Confirm Password</label>
     <div class="relative">
        <input 
            :type="showConfirmPassword ? 'text' : 'password'" 
            x-model="form.password_confirmation" 
            class="w-full border border-gray-300 rounded-lg p-2 pr-10 focus:ring-2 focus:ring-blue-500 focus:outline-none"
        >
        <!-- Toggle Icon -->
        <button type="button" 
            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-800"
            @click="showConfirmPassword = !showConfirmPassword">
            <template x-if="!showConfirmPassword">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12s3.75-7.5 9.75-7.5S21.75 12 21.75 12s-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
            </template>
            <template x-if="showConfirmPassword">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18M10.5 10.5a3 3 0 104.5 4.5" />
                </svg>
            </template>
        </button>
     </div>
     <span class="text-red-500 text-xs" x-text="errors.password_confirmation"></span>


            <!-- ACTION BUTTONS -->
            <div class="mt-6 flex justify-end gap-4">
                <button type="button" 
                        @click="showProfileModal = false" 
                        class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                    Cancel
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>


 
<script>
function profileForm() {
    return {
        showProfileModal: false,
        showPassword: false,
        showConfirmPassword: false,
        form: {
            num: "{{ Auth::user()->num }}",
            name: "{{ Auth::user()->name }}",
            last_name: "{{ Auth::user()->last_name }}",
            middle_name: "{{ Auth::user()->middle_name }}",
            gender: "{{ Auth::user()->gender }}",
            year: "{{ Auth::user()->year }}",
            email: "{{ Auth::user()->email }}",
            role: "{{ Auth::user()->role }}",
            password: "",
            password_confirmation: ""
        },
        errors: {},
        async updateProfile() {
            this.errors = {};
            try {
                const response = await fetch("{{ route('profile.update') }}", {
                    method: "PATCH",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();

                if (!response.ok) {
                    this.errors = data.errors || {};
                } else {
                    alert(data.message);
                    this.showProfileModal = false;
                    window.location.reload();
                }
            } catch (err) {
                console.error("Update failed", err);
            }
        }
    }
}

</script>


</body>
</html>
