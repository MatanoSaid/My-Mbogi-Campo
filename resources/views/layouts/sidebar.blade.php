<aside class="w-64 bg-gray-900 text-white min-h-screen p-4">
    <h2 class="text-xl font-bold mb-6">Admin Panel</h2>

    <nav class="space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Dashboard</a>
        <a href="{{ route('admin.profile') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Profile</a>
        <a href="{{ route('admin.calendar') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Calendar</a>
        <a href="{{ route('admin.reports') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Reports</a>
        <a href="{{ route('admin.messages') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Messages</a>
        <a href="{{ route('admin.settings') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Settings</a>
        <a href="{{ route('admin.analytics') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Analytics</a>
        <a href="{{ route('admin.help') }}" class="block px-3 py-2 rounded hover:bg-gray-800">Help</a>
    </nav>
</aside>
