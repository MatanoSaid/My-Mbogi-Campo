@extends('layouts.dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-300">Settings</h1>

    {{-- Tabs --}}
    <div x-data="{ tab: 'profile', darkMode: @json(auth()->user()->dark_mode ?? false) }" class="bg-white dark:bg-gray-700 shadow rounded p-6">
        <nav class="flex space-x-4 border-b border-gray-200 dark:border-gray-600 mb-4">
            <button @click="tab = 'profile'" 
                    :class="tab === 'profile' ? 'border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-600 dark:text-gray-300'"
                    class="px-3 py-2 font-medium border-b-2 flex items-center">
                <i class="fas fa-user w-5 h-5 mr-1"></i>
                Profile
            </button>
            <button @click="tab = 'password'" 
                    :class="tab === 'password' ? 'border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-600 dark:text-gray-300'"
                    class="px-3 py-2 font-medium border-b-2 flex items-center">
                <i class="fas fa-key w-5 h-5 mr-1"></i>
                Password
            </button>
            <button @click="tab = 'appearance'" 
                    :class="tab === 'appearance' ? 'border-blue-600 dark:border-blue-400 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-600 dark:text-gray-300'"
                    class="px-3 py-2 font-medium border-b-2 flex items-center">
                <i class="fas fa-sliders-h w-5 h-5 mr-1"></i>
                Appearance
            </button>
        </nav>

        {{-- Tab Contents --}}
        <div>
            {{-- Profile --}}
            <div x-show="tab === 'profile'" class="space-y-4">
                <h2 class="text-xl font-semibold mb-2">Update Profile</h2>
                <form action="{{ route('admin.settings.profile') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Name</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" 
                               class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" 
                               class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center">
                        <i class="fas fa-save w-5 h-5 mr-2"></i>
                        Save Profile
                    </button>
                </form>
            </div>

            {{-- Password --}}
            <div x-show="tab === 'password'" class="space-y-4">
                <h2 class="text-xl font-semibold mb-2">Change Password</h2>
                <form action="{{ route('admin.settings.password') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium mb-1">Current Password</label>
                        <input type="password" name="current_password" 
                               class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">New Password</label>
                        <input type="password" name="new_password" 
                               class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Confirm Password</label>
                        <input type="password" name="new_password_confirmation" 
                               class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center">
                        <i class="fas fa-lock w-5 h-5 mr-2"></i>
                        Change Password
                    </button>
                </form>
            </div>

            {{-- Appearance --}}
            <div x-show="tab === 'appearance'" class="space-y-4">
                <h2 class="text-xl font-semibold mb-2">Appearance Settings</h2>
                <div class="flex items-center space-x-4">
                    <span>Dark Mode:</span>
                    <button @click="darkMode = !darkMode; $nextTick(() => axios.post('{{ route('admin.settings.darkmode') }}', { dark_mode: darkMode, _token: '{{ csrf_token() }}' }))" 
                            class="px-4 py-2 bg-gray-200 dark:bg-gray-600 rounded flex items-center">
                        <i class="fas fa-moon w-5 h-5 mr-2"></i>
                        Toggle
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection