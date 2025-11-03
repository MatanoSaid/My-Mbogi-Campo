@extends('layouts.dashboard')

@section('content')
<div class="p-6 bg-white dark:bg-gray-700 shadow rounded space-y-6">
    <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-300">Edit User</h1>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold mb-1">Name</label>
            <input type="text" name="name" value="{{ $user->name }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-1">Role</label>
            <input type="text" name="role" value="{{ $user->role }}" 
                   class="w-full p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
        </div>

        <div class="flex space-x-2">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 rounded hover:bg-gray-400">Cancel</a>
        </div>
    </form>
</div>
@endsection
