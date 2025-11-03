@extends('layouts.dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-300">Manage Users</h1>

    {{-- Add User Button --}}
    <div class="flex justify-between items-center bg-white dark:bg-gray-700 shadow rounded p-6">
        <p class="text-gray-600 dark:text-gray-300">Manage all users associated with this project.</p>
        <a href="{{ route('admin.users.create') }}" 
           class="flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            {{-- Heroicon: Plus --}}
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 4v16m8-8H4"/>
            </svg>
            Add New User
        </a>
    </div>

    {{-- Users Table --}}
    <div class="bg-white dark:bg-gray-700 shadow rounded p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-600">
                    <th class="py-2 px-4">Name</th>
                    <th class="py-2 px-4">Email</th>
                    <th class="py-2 px-4">Role</th>
                    <th class="py-2 px-4">Status</th>
                    <th class="py-2 px-4">Joined At</th>
                    <th class="py-2 px-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr class="border-b border-gray-200 dark:border-gray-600">
                    <td class="py-2 px-4">{{ $user->name }}</td>
                    <td class="py-2 px-4">{{ $user->email }}</td>
                    <td class="py-2 px-4 capitalize">{{ $user->role }}</td>
                    <td class="py-2 px-4">
                        @if($user->is_active ?? true)
                            <span class="flex items-center text-green-600 dark:text-green-400 font-semibold">
                                {{-- Heroicon: Check Circle --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4"/>
                                </svg>
                                Active
                            </span>
                        @else
                            <span class="flex items-center text-red-600 dark:text-red-400 font-semibold">
                                {{-- Heroicon: X Circle --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="py-2 px-4">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="py-2 px-4 flex space-x-2">
                        {{-- Edit Button --}}
                        <a href="{{ route('admin.users.edit', $user) }}" class="text-blue-600 hover:underline flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                    d="M11 5h2M5 11h2m6 6h2M4 4l16 16"/>
                            </svg>
                            Edit
                        </a>

                        {{-- Delete Button --}}
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline flex items-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3"/>
                                </svg>
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
