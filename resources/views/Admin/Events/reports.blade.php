@extends('layouts.dashboard')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-blue-700 dark:text-blue-300">Reports</h1>

    {{-- Filters --}}
    <div class="bg-white dark:bg-gray-700 shadow rounded p-6 flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
        <div class="flex items-center space-x-4">
            <input type="date" name="from_date" class="p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
            <input type="date" name="to_date" class="p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
            <select name="event_type" class="p-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white">
                <option value="">All Event Types</option>
                <option value="conference">Conference</option>
                <option value="webinar">Webinar</option>
                <option value="workshop">Workshop</option>
            </select>
        </div>
        <button class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 flex items-center">
            <i class="fas fa-filter w-5 h-5 mr-2"></i>
            Apply Filters
        </button>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-700 shadow rounded p-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-300">Total Events</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">120</p>
            </div>
            <i class="fas fa-calendar-alt h-8 w-8 text-blue-600"></i>
        </div>
        <div class="bg-white dark:bg-gray-700 shadow rounded p-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-300">Attendees</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">1,250</p>
            </div>
            <i class="fas fa-users h-8 w-8 text-green-600"></i>
        </div>
        <div class="bg-white dark:bg-gray-700 shadow rounded p-6 flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-300">Revenue</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white">$32,450</p>
            </div>
            <i class="fas fa-dollar-sign h-8 w-8 text-yellow-500"></i>
        </div>
    </div>

    {{-- Charts --}}
    <div class="bg-white dark:bg-gray-700 shadow rounded p-6">
        <h2 class="text-xl font-semibold mb-4">Event Analytics</h2>
        <div id="report-chart" class="h-64 w-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center text-gray-400 dark:text-gray-500">
            Chart Placeholder (Integrate with Chart.js or Livewire)
        </div>
    </div>

    {{-- Reports Table --}}
    <div class="bg-white dark:bg-gray-700 shadow rounded p-6 overflow-x-auto">
        <h2 class="text-xl font-semibold mb-4">Event Reports</h2>
        <table class="min-w-full table-auto divide-y divide-gray-200 dark:divide-gray-600">
            <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Event Name</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Date</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Type</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Attendees</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Revenue</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700 dark:text-gray-300">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
                <tr>
                    <td class="px-4 py-2">Tech Conference 2025</td>
                    <td class="px-4 py-2">2025-09-12</td>
                    <td class="px-4 py-2">Conference</td>
                    <td class="px-4 py-2">350</td>
                    <td class="px-4 py-2">$12,000</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="#" class="text-blue-600 hover:underline">View</a>
                        <a href="#" class="text-red-600 hover:underline">Delete</a>
                    </td>
                </tr>
                <tr>
                    <td class="px-4 py-2">Webinar on AI</td>
                    <td class="px-4 py-2">2025-09-20</td>
                    <td class="px-4 py-2">Webinar</td>
                    <td class="px-4 py-2">200</td>
                    <td class="px-4 py-2">$5,000</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="#" class="text-blue-600 hover:underline">View</a>
                        <a href="#" class="text-red-600 hover:underline">Delete</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection