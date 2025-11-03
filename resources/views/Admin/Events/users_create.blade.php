@extends('layouts.dashboard')

@section('content')
<div class="p-6 bg-white dark:bg-gray-700 shadow rounded space-y-6">
    <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-300">Add New User</h1>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-semibold mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Password</label>
            <input type="password" name="password" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white" required>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Role</label>
            <input type="text" name="role" value="{{ old('role') }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white" required>
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add User</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>
@endsection
