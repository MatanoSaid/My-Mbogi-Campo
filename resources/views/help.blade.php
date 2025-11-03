<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventHub - Help Center</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    /* Custom styles for enhanced visibility */
    .sidebar-link {
      transition: all 0.2s ease;
    }
    .sidebar-link:hover {
      transform: translateX(4px);
    }
    .stat-card {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .event-row:hover {
      background-color: rgba(59, 130, 246, 0.05);
    }
    .dark .event-row:hover {
      background-color: rgba(59, 130, 246, 0.15);
    }
    .btn-primary {
      transition: all 0.2s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .notification-toast {
      animation: slideIn 0.3s ease-out;
    }
    @keyframes slideIn {
      from {
        transform: translateY(20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }
    .chart-container {
      position: relative;
      height: 300px;
    }
    .calendar-day {
      transition: all 0.2s ease;
      min-height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .calendar-day:hover {
      background-color: rgba(59, 130, 246, 0.1);
      transform: scale(1.05);
    }
    .calendar-day.has-event {
      position: relative;
    }
    .calendar-day.has-event::after {
      content: '';
      position: absolute;
      bottom: 4px;
      left: 50%;
      transform: translateX(-50%);
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background-color: #3b82f6;
    }
    .dark .calendar-day.has-event::after {
      background-color: #60a5fa;
    }
    .tag-input {
      display: flex;
      flex-wrap: wrap;
      gap: 0.25rem;
      min-height: 38px;
    }
    .tag {
      display: inline-flex;
      align-items: center;
      background-color: #e5e7eb;
      color: #1f2937;
      padding: 0.25rem 0.5rem;
      border-radius: 9999px;
      font-size: 0.75rem;
    }
    .dark .tag {
      background-color: #4b5563;
      color: #f9fafb;
    }
    .tag button {
      margin-left: 0.25rem;
      color: #6b7280;
      cursor: pointer;
    }
    .dark .tag button {
      color: #9ca3af;
    }
    
    /* Fixed layout for all screen sizes */
    body {
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    
    /* Desktop layout - proper Filament integration */
    @media (min-width: 768px) {
      .desktop-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: 16rem;
        z-index: 40;
        overflow-y: auto;
        border-right: 1px solid #e5e7eb;
      }
      
      .dark .desktop-sidebar {
        border-right-color: #374151;
      }
      
      .desktop-main {
        margin-left: 16rem;
        min-height: 100vh;
        width: calc(100% - 16rem);
      }
    }
    
    /* Mobile layout */
    @media (max-width: 767px) {
      .mobile-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 50;
        transform: translateX(-100%);
        transition: transform 0.3s ease-in-out;
        overflow-y: auto;
      }
      .mobile-sidebar.open {
        transform: translateX(0);
      }
      
      .mobile-main {
        width: 100%;
        padding-top: 3.5rem;
        padding-left: 1rem;
        padding-right: 1rem;
        margin-left: 0 !important;
      }
      
      /* Stats cards for mobile */
      .mobile-stats {
        grid-template-columns: 1fr;
      }
      
      /* Table for mobile */
      .mobile-table {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }
      .mobile-table table {
        min-width: 600px;
      }
      
      /* Header adjustments */
      .mobile-header {
        flex-direction: column;
        align-items: flex-start;
      }
      .mobile-header .header-right {
        width: 100%;
        justify-content: space-between;
        margin-top: 1rem;
      }
      
      /* Form adjustments */
      .mobile-form {
        grid-template-columns: 1fr;
      }
      
      /* Calendar adjustments */
      .mobile-calendar {
        font-size: 0.75rem;
      }
      .mobile-calendar .calendar-day {
        min-height: 2.5rem;
      }
      
      /* Chart adjustments */
      .mobile-chart {
        height: 200px;
      }
    }
    
    /* Small mobile adjustments */
    @media (max-width: 480px) {
      .mobile-main {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
      }
      
      .mobile-stats .stat-card {
        padding: 1rem;
      }
      
      .mobile-stats .stat-card p.text-3xl {
        font-size: 1.5rem;
      }
      
      .mobile-header .header-search {
        width: 100%;
      }
    }
    
    /* Improved overlay for mobile sidebar */
    .mobile-sidebar-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 45;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s ease;
    }
    
    .mobile-sidebar-overlay.active {
      opacity: 1;
      pointer-events: auto;
    }
    
    /* Better dropdown visibility */
    .dropdown-menu {
      background-color: white;
      border: 1px solid #e5e7eb;
      border-radius: 0.5rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    
    .dark .dropdown-menu {
      background-color: #1f2937;
      border-color: #374151;
    }
    
    /* Better table responsiveness */
    @media (max-width: 640px) {
      .mobile-table {
        font-size: 0.75rem;
      }
      
      .mobile-table th, .mobile-table td {
        padding: 0.5rem 0.25rem;
      }
      
      .mobile-table .btn-action {
        padding: 0.25rem;
      }
    }
    
    /* Ensure content stretches properly */
    .content-wrapper {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    
    .main-content {
      flex: 1;
    }
    
    /* Prevent body scroll when mobile sidebar is open */
    body.sidebar-open {
      overflow: hidden;
    }
    
    /* Filament admin panel integration */
    .filament-container {
      display: flex;
      min-height: 100vh;
    }
    
    .filament-sidebar {
      width: 16rem;
      flex-shrink: 0;
      border-right: 1px solid #e5e7eb;
      background-color: white;
      overflow-y: auto;
    }
    
    .dark .filament-sidebar {
      background-color: #1f2937;
      border-right-color: #374151;
    }
    
    .filament-content {
      flex-grow: 1;
      overflow-y: auto;
    }
    
    /* Calendar styling */
    .calendar-day.today {
      background-color: rgba(59, 130, 246, 0.2);
      font-weight: bold;
    }
    .dark .calendar-day.today {
      background-color: rgba(59, 130, 246, 0.3);
    }
    
    /* Notification styling */
    .notification-toast {
      z-index: 100;
    }
    
    /* Help page specific styles */
    .help-section {
      scroll-margin-top: 2rem;
    }
    .help-nav-link.active {
      background-color: rgba(59, 130, 246, 0.1);
      color: #3b82f6;
      border-left: 4px solid #3b82f6;
    }
    .dark .help-nav-link.active {
      background-color: rgba(59, 130, 246, 0.2);
      color: #60a5fa;
      border-left: 4px solid #60a5fa;
    }
    .step-number {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 2rem;
      height: 2rem;
      border-radius: 50%;
      background-color: #3b82f6;
      color: white;
      font-weight: bold;
      margin-right: 0.75rem;
    }
    .dark .step-number {
      background-color: #60a5fa;
    }
    .feature-card {
      transition: all 0.2s ease;
    }
    .feature-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body 
  x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true' || 
              (window.matchMedia('(prefers-color-scheme: dark)').matches && 
               localStorage.getItem('darkMode') !== 'false'),
    sidebarOpen: false,
    activeSection: 'getting-started',
    // Initialize dark mode on page load
    init() {
      this.$watch('darkMode', value => {
        localStorage.setItem('darkMode', value);
        if (value) {
          document.documentElement.classList.add('dark');
        } else {
          document.documentElement.classList.remove('dark');
        }
      });
      
      // Set initial dark mode
      if (this.darkMode) {
        document.documentElement.classList.add('dark');
      }
      
      // Watch sidebarOpen to add/remove class to body
      this.$watch('sidebarOpen', value => {
        if (value) {
          document.body.classList.add('sidebar-open');
        } else {
          document.body.classList.remove('sidebar-open');
        }
      });
      
      // Handle section visibility based on URL hash
      if (window.location.hash) {
        this.activeSection = window.location.hash.substring(1);
      }
      
      // Listen for hash changes
      window.addEventListener('hashchange', () => {
        if (window.location.hash) {
          this.activeSection = window.location.hash.substring(1);
        }
      });
    },
    setActiveSection(section) {
      this.activeSection = section;
      window.location.hash = section;
    }
  }" 
  x-init="init()"
  :class="darkMode ? 'dark bg-gray-900 text-gray-100' : 'bg-gray-50 text-gray-900'" 
  class="transition-colors duration-300">
  
  <!-- Filament Container Structure -->
  <div class="filament-container">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:block filament-sidebar bg-white dark:bg-gray-800 p-6 shadow-xl">
      <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold text-blue-600 dark:text-blue-400 flex items-center">
          <i class="fas fa-calendar-check mr-2"></i> EventHub
        </h2>
        <button @click="darkMode = !darkMode" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
          <i class="fas" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon text-gray-600'"></i>
        </button>
      </div>
      
      <!-- Filament Navigation -->
      <nav class="space-y-2 mb-8">
        <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Resources</h3>
        <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-calendar-alt mr-3 w-5 text-center"></i> 
          <span class="font-medium">Events Dashboard</span>
        </a>
        <a href="{{ url('/admin/members') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-users mr-3 w-5 text-center"></i> 
          <span class="font-medium">Members</span>
        </a>
        <a href="{{ url('/admin/event-types') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-tags mr-3 w-5 text-center"></i> 
          <span class="font-medium">Event Types</span>
        </a>
      </nav>
      
      <!-- Event Actions -->
      <nav class="space-y-2 mb-8">
        <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Event Actions</h3>
        <a href="{{ url('/admin/events/create') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-plus mr-3 w-5 text-center"></i> 
          <span class="font-medium">Add Event</span>
        </a>
        <a href="{{ url('/admin/analytics') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-chart-line mr-3 w-5 text-center"></i> 
          <span class="font-medium">Analytics</span>
        </a>
      </nav>
      
      <!-- System -->
      <nav class="space-y-2">
        <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">System</h3>
        <a href="{{ url('/admin/settings') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-cog mr-3 w-5 text-center"></i> 
          <span class="font-medium">Settings</span>
        </a>
        <a href="{{ url('/help') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
          <i class="fas fa-question-circle mr-3 w-5 text-center"></i> 
          <span class="font-medium">Help</span>
        </a>
        
        <!-- Logout in Desktop Sidebar -->
        <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          @csrf
          <button type="submit" class="flex items-center w-full text-left">
            <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
            <span class="font-medium">Sign out</span>
          </button>
        </form>
      </nav>
      
      <!-- User Profile Section -->
      <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center">
          <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
          </div>
          <div class="ml-3 min-w-0">
            <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
          </div>
        </div>
      </div>
    </aside>
    
    <!-- Main Content Area -->
    <main class="filament-content">
      <!-- Mobile Menu Button -->
      <button 
        @click="sidebarOpen = !sidebarOpen" 
        class="md:hidden fixed top-4 left-4 z-50 p-3 bg-white dark:bg-gray-800 rounded-full shadow-lg border border-gray-200 dark:border-gray-700">
        <i class="fas fa-bars text-gray-700 dark:text-gray-300"></i>
      </button>
      
      <!-- Mobile Sidebar -->
      <aside 
        x-show="sidebarOpen" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="-translate-x-full" 
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-300" 
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full" 
        class="mobile-sidebar bg-white dark:bg-gray-800 p-4 shadow-xl z-50"
        :class="{'open': sidebarOpen}">
        
        <div class="flex justify-between items-center mb-8">
          <h2 class="text-xl font-bold text-blue-600 dark:text-blue-400 flex items-center">
            <i class="fas fa-calendar-check mr-2"></i> EventHub
          </h2>
          <button @click="darkMode = !darkMode" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon text-gray-600'"></i>
          </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav class="space-y-2 mb-6">
          <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Resources</h3>
          <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-calendar-alt mr-3 w-5 text-center"></i> 
            <span class="font-medium">Events Dashboard</span>
          </a>
          <a href="{{ url('/admin/members') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-users mr-3 w-5 text-center"></i> 
            <span class="font-medium">Members</span>
          </a>
          <a href="{{ url('/admin/event-types') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-tags mr-3 w-5 text-center"></i> 
            <span class="font-medium">Event Types</span>
          </a>
        </nav>
        
        <nav class="space-y-2 mb-6">
          <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Event Actions</h3>
          <a href="{{ url('/admin/events/create') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-plus mr-3 w-5 text-center"></i> 
            <span class="font-medium">Add Event</span>
          </a>
          <a href="{{ url('/admin/analytics') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-chart-line mr-3 w-5 text-center"></i> 
            <span class="font-medium">Analytics</span>
          </a>
        </nav>
        
        <nav class="space-y-2">
          <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">System</h3>
          <a href="{{ url('/admin/settings') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            <i class="fas fa-cog mr-3 w-5 text-center"></i> 
            <span class="font-medium">Settings</span>
          </a>
          <a href="{{ url('/help') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
            <i class="fas fa-question-circle mr-3 w-5 text-center"></i> 
            <span class="font-medium">Help</span>
          </a>
          
          <!-- Logout in Mobile Sidebar -->
          <form method="POST" action="{{ route('filament.admin.auth.logout') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
            @csrf
            <button type="submit" class="flex items-center w-full text-left">
              <i class="fas fa-sign-out-alt mr-3 w-5 text-center"></i>
              <span class="font-medium">Sign out</span>
            </button>
          </form>
        </nav>
        
        <!-- User Profile Section -->
        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
          <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold">
              {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="ml-3 min-w-0">
              <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
            </div>
          </div>
        </div>
      </aside>
      
      <!-- Mobile Sidebar Overlay -->
      <div 
        x-show="sidebarOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="mobile-sidebar-overlay"
        @click="sidebarOpen = false"
        :class="{'active': sidebarOpen}">
      </div>
      
      <!-- Help Content -->
      <div class="p-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-blue-700 dark:text-blue-300 flex items-center">
              <i class="fas fa-question-circle mr-3"></i> Help Center
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Find answers to common questions and learn how to use EventHub</p>
          </div>
          
          <div class="flex items-center gap-2">
            <div class="relative">
              <input 
                type="text" 
                placeholder="Search help articles..." 
                class="w-full md:w-64 pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
              <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            <a href="{{ url('/admin/events') }}" class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center">
              <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
          </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
          <!-- Help Navigation -->
          <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-4 sticky top-6">
              <h3 class="font-semibold text-lg mb-4">Help Topics</h3>
              <nav class="space-y-1">
                <a @click="setActiveSection('getting-started')" :class="{'help-nav-link active': activeSection === 'getting-started', 'help-nav-link': activeSection !== 'getting-started'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-play-circle mr-2"></i> Getting Started
                </a>
                <a @click="setActiveSection('events-management')" :class="{'help-nav-link active': activeSection === 'events-management', 'help-nav-link': activeSection !== 'events-management'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-calendar-alt mr-2"></i> Events Management
                </a>
                <a @click="setActiveSection('members')" :class="{'help-nav-link active': activeSection === 'members', 'help-nav-link': activeSection !== 'members'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-users mr-2"></i> Members
                </a>
                <a @click="setActiveSection('event-types')" :class="{'help-nav-link active': activeSection === 'event-types', 'help-nav-link': activeSection !== 'event-types'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-tags mr-2"></i> Event Types
                </a>
                <a @click="setActiveSection('analytics')" :class="{'help-nav-link active': activeSection === 'analytics', 'help-nav-link': activeSection !== 'analytics'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-chart-bar mr-2"></i> Analytics & Reports
                </a>
                <a @click="setActiveSection('troubleshooting')" :class="{'help-nav-link active': activeSection === 'troubleshooting', 'help-nav-link': activeSection !== 'troubleshooting'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-wrench mr-2"></i> Troubleshooting
                </a>
                <a @click="setActiveSection('faq')" :class="{'help-nav-link active': activeSection === 'faq', 'help-nav-link': activeSection !== 'faq'}" class="block px-4 py-2 rounded-lg cursor-pointer">
                  <i class="fas fa-question mr-2"></i> FAQ
                </a>
              </nav>
              
              <div class="mt-8 pt-4 border-t border-gray-200 dark:border-gray-700">
                <h3 class="font-semibold text-lg mb-4">Need more help?</h3>
                <div class="space-y-3">
                  <a href="#" class="flex items-center text-blue-600 dark:text-blue-400 hover:underline">
                    <i class="fas fa-envelope mr-2"></i> Contact Support
                  </a>
                  <a href="#" class="flex items-center text-blue-600 dark:text-blue-400 hover:underline">
                    <i class="fas fa-book mr-2"></i> Knowledge Base
                  </a>
                  <a href="#" class="flex items-center text-blue-600 dark:text-blue-400 hover:underline">
                    <i class="fas fa-video mr-2"></i> Video Tutorials
                  </a>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Help Content -->
          <div class="lg:col-span-3">
            <!-- Getting Started Section -->
            <div x-show="activeSection === 'getting-started'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-play-circle mr-3 text-blue-600 dark:text-blue-400"></i> Getting Started with EventHub
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p class="lead">Welcome to EventHub! This guide will help you get familiar with the platform and start managing your events efficiently.</p>
                
                <h3>First Steps</h3>
                <ol class="steps">
                  <li class="mb-4 flex items-start">
                    <span class="step-number">1</span>
                    <div>
                      <strong>Set Up Your Account</strong>
                      <p>Complete your profile with your organization details and preferences in the Settings section.</p>
                    </div>
                  </li>
                  <li class="mb-4 flex items-start">
                    <span class="step-number">2</span>
                    <div>
                      <strong>Create Event Types</strong>
                      <p>Before creating events, set up your event types to categorize and organize your events effectively.</p>
                    </div>
                  </li>
                  <li class="mb-4 flex items-start">
                    <span class="step-number">3</span>
                    <div>
                      <strong>Add Your First Event</strong>
                      <p>Create your first event by clicking the "New Event" button on the dashboard or events page.</p>
                    </div>
                  </li>
                  <li class="mb-4 flex items-start">
                    <span class="step-number">4</span>
                    <div>
                      <strong>Invite Members</strong>
                      <p>Add team members to collaborate on event management and assign roles.</p>
                    </div>
                  </li>
                </ol>
                
                <h3>Dashboard Overview</h3>
                <p>Your dashboard provides an at-a-glance view of your events with key metrics:</p>
                <ul>
                  <li>Total events count</li>
                  <li>Upcoming events</li>
                  <li>Event types statistics</li>
                  <li>Member participation</li>
                  <li>Weekly/Monthly event calendar</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Use the dark mode toggle in the sidebar to switch between light and dark themes based on your preference or lighting conditions.</p>
                </div>
              </div>
            </div>
            
            <!-- Events Management Section -->
            <div x-show="activeSection === 'events-management'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-calendar-alt mr-3 text-blue-600 dark:text-blue-400"></i> Events Management
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Learn how to create, manage, and organize events in EventHub.</p>
                
                <h3>Creating Events</h3>
                <p>To create a new event:</p>
                <ol>
                  <li>Click on the "New Event" button from the dashboard or events page</li>
                  <li>Fill in the event details including title, description, date, time, and location</li>
                  <li>Select the appropriate event type from the dropdown</li>
                  <li>Add any relevant tags to help with categorization</li>
                  <li>Set the event status (draft, published, or cancelled)</li>
                  <li>Click "Save Event" to create your event</li>
                </ol>
                
                <h3>Editing Events</h3>
                <p>To edit an existing event:</p>
                <ol>
                  <li>Navigate to the Events page from the sidebar</li>
                  <li>Find the event you want to edit in the list</li>
                  <li>Click the "Edit" button (pencil icon) for that event</li>
                  <li>Make your changes to the event details</li>
                  <li>Click "Save Changes" to update the event</li>
                </ol>
                
                <h3>Managing Event Registrations</h3>
                <p>EventHub allows you to track and manage event registrations:</p>
                <ul>
                  <li>View all registered members for an event</li>
                  <li>Export registration lists as CSV files</li>
                  <li>Send email notifications to registered members</li>
                  <li>Track attendance during the event</li>
                </ul>
                
                <h3>Event Recurrence</h3>
                <p>For recurring events, you can set up schedules:</p>
                <ul>
                  <li>Daily, weekly, monthly, or yearly recurrence</li>
                  <li>Custom recurrence patterns</li>
                  <li>Set end dates for recurring events</li>
                  <li>Modify individual instances without affecting the series</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Use the bulk actions feature to update multiple events at once, such as changing the event type or status for several events simultaneously.</p>
                </div>
              </div>
            </div>
            
            <!-- Members Section -->
            <div x-show="activeSection === 'members'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-users mr-3 text-blue-600 dark:text-blue-400"></i> Members
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Manage your team members and their roles within EventHub.</p>
                
                <h3>Adding Members</h3>
                <p>To add a new member to your team:</p>
                <ol>
                  <li>Navigate to the Members page from the sidebar</li>
                  <li>Click the "Add Member" button</li>
                  <li>Enter the member's details including name and email</li>
                  <li>Assign an appropriate role (Admin, Manager, or Member)</li>
                  <li>Click "Save" to add the member</li>
                </ol>
                
                <h3>Member Roles and Permissions</h3>
                <p>EventHub uses a role-based permission system:</p>
                <ul>
                  <li><strong>Admin:</strong> Full access to all features and settings</li>
                  <li><strong>Manager:</strong> Can create and manage events, view analytics, and manage members</li>
                  <li><strong>Member:</strong> Can view events and register for them</li>
                </ul>
                
                <h3>Managing Member Profiles</h3>
                <p>You can update member information and permissions:</p>
                <ol>
                  <li>Go to the Members page</li>
                  <li>Find the member you want to update</li>
                  <li>Click the "Edit" button</li>
                  <li>Update their information or change their role</li>
                  <li>Save your changes</li>
                </ol>
                
                <h3>Member Activity Tracking</h3>
                <p>Monitor member engagement with:</p>
                <ul>
                  <li>Event registration history</li>
                  <li>Attendance records</li>
                  <li>Activity logs showing login times and actions</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Use the member search and filter options to quickly find specific members or groups of members based on their roles, activity, or event participation.</p>
                </div>
              </div>
            </div>
            
            <!-- Event Types Section -->
            <div x-show="activeSection === 'event-types'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-tags mr-3 text-blue-600 dark:text-blue-400"></i> Event Types
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Organize and categorize your events using event types.</p>
                
                <h3>Creating Event Types</h3>
                <p>To create a new event type:</p>
                <ol>
                  <li>Navigate to the Event Types page from the sidebar</li>
                  <li>Click the "Add Event Type" button</li>
                  <li>Enter a name for the event type</li>
                  <li>Add a description to explain what this type encompasses</li>
                  <li>Choose a color to represent this event type</li>
                  <li>Click "Save" to create the event type</li>
                </ol>
                
                <h3>Managing Event Types</h3>
                <p>Once created, you can manage your event types:</p>
                <ul>
                  <li>Edit existing event types to update their details</li>
                  <li>Delete event types that are no longer needed</li>
                  <li>Reorder event types to control their display sequence</li>
                </ul>
                
                <h3>Using Event Types Effectively</h3>
                <p>Best practices for event types:</p>
                <ul>
                  <li>Create clear, distinct categories for different kinds of events</li>
                  <li>Use consistent naming conventions</li>
                  <li>Assign colors that visually distinguish between types</li>
                  <li>Limit the number of types to avoid confusion</li>
                </ul>
                
                <h3>Default Event Types</h3>
                <p>EventHub comes with several default event types:</p>
                <ul>
                  <li>Conference</li>
                  <li>Workshop</li>
                  <li>Meeting</li>
                  <li>Seminar</li>
                  <li>Social Event</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>When creating event types, consider how you'll want to filter and report on your events later. Well-structured event types make analytics and reporting much more effective.</p>
                </div>
              </div>
            </div>
            
            <!-- Analytics & Reports Section -->
            <div x-show="activeSection === 'analytics'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-chart-bar mr-3 text-blue-600 dark:text-blue-400"></i> Analytics & Reports
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Track and analyze your event data with EventHub's comprehensive analytics tools.</p>
                
                <h3>Dashboard Analytics</h3>
                <p>The main dashboard provides key metrics:</p>
                <ul>
                  <li>Total number of events</li>
                  <li>Upcoming events count</li>
                  <li>Events by type distribution</li>
                  <li>Member engagement metrics</li>
                  <li>Recent activity timeline</li>
                </ul>
                
                <h3>Event Performance</h3>
                <p>Analyze individual and collective event performance:</p>
                <ul>
                  <li>Registration rates</li>
                  <li>Attendance statistics</li>
                  <li>Member feedback scores</li>
                  <li>Event popularity trends</li>
                </ul>
                
                <h3>Member Analytics</h3>
                <p>Track member engagement and participation:</p>
                <ul>
                  <li>Most active members</li>
                  <li>Event preferences by member</li>
                  <li>Attendance patterns</li>
                  <li>Registration drop-off analysis</li>
                </ul>
                
                <h3>Generating Reports</h3>
                <p>Create custom reports from your data:</p>
                <ol>
                  <li>Navigate to the Analytics page</li>
                  <li>Select the report type you want to generate</li>
                  <li>Set your desired date range</li>
                  <li>Apply any filters needed</li>
                  <li>Choose your export format (PDF, CSV, or Excel)</li>
                  <li>Click "Generate Report"</li>
                </ol>
                
                <h3>Custom Date Ranges</h3>
                <p>Focus your analytics on specific time periods:</p>
                <ul>
                  <li>Pre-defined ranges (Last 7 days, Last 30 days, etc.)</li>
                  <li>Custom date ranges</li>
                  <li>Compare periods to identify trends</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Schedule automated reports to be emailed to you or your team on a regular basis. This keeps everyone informed without requiring manual report generation.</p>
                </div>
              </div>
            </div>
            
            <!-- Troubleshooting Section -->
            <div x-show="activeSection === 'troubleshooting'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-wrench mr-3 text-blue-600 dark:text-blue-400"></i> Troubleshooting
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Find solutions to common issues you might encounter while using EventHub.</p>
                
                <h3>Login Issues</h3>
                <p>If you're having trouble logging in:</p>
                <ul>
                  <li>Verify you're using the correct email and password</li>
                  <li>Check if your account is active and not locked</li>
                  <li>Clear your browser cache and cookies</li>
                  <li>Try resetting your password</li>
                  <li>Ensure your browser is up to date</li>
                </ul>
                
                <h3>Event Creation Problems</h3>
                <p>If you can't create an event:</p>
                <ul>
                  <li>Verify you have the necessary permissions</li>
                  <li>Check that all required fields are filled</li>
                  <li>Ensure the event date is in the future</li>
                  <li>Try refreshing the page and trying again</li>
                </ul>
                
                <h3>Performance Issues</h3>
                <p>If EventHub is running slowly:</p>
                <ul>
                  <li>Check your internet connection</li>
                  <li>Close other tabs or applications that might be using bandwidth</li>
                  <li>Clear your browser cache</li>
                  <li>Try using a different browser</li>
                </ul>
                
                <h3>Email Notifications Not Working</h3>
                <p>If you're not receiving email notifications:</p>
                <ul>
                  <li>Check your spam or junk folder</li>
                  <li>Verify your email address is correct in your profile</li>
                  <li>Ensure email notifications are enabled in your settings</li>
                  <li>Contact your administrator to check system email settings</li>
                </ul>
                
                <h3>Data Export Issues</h3>
                <p>If you're having trouble exporting data:</p>
                <ul>
                  <li>Ensure you have permission to export the data</li>
                  <li>Check that your date range includes data</li>
                  <li>Try a smaller date range if the export is timing out</li>
                  <li>Verify you have sufficient disk space for the download</li>
                </ul>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Take screenshots of any error messages you encounter. This will help our support team diagnose and resolve your issue more quickly.</p>
                </div>
              </div>
            </div>
            
            <!-- FAQ Section -->
            <div x-show="activeSection === 'faq'" x-transition class="help-section bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6">
              <h2 class="text-2xl font-bold mb-6 flex items-center">
                <i class="fas fa-question mr-3 text-blue-600 dark:text-blue-400"></i> Frequently Asked Questions
              </h2>
              
              <div class="prose dark:prose-invert max-w-none">
                <p>Find answers to the most common questions about EventHub.</p>
                
                <h3>General Questions</h3>
                <div class="mb-6">
                  <h4 class="font-semibold">What is EventHub?</h4>
                  <p>EventHub is a comprehensive event management platform designed to help organizations create, manage, and track events efficiently. It provides tools for event creation, member management, analytics, and reporting.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">How much does EventHub cost?</h4>
                  <p>EventHub offers several pricing tiers to accommodate different organization sizes and needs. Please visit our pricing page or contact our sales team for detailed information about our plans.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">Is there a mobile app for EventHub?</h4>
                  <p>Yes, EventHub offers mobile apps for both iOS and Android devices. You can download them from the respective app stores. The mobile apps allow you to manage events and check analytics on the go.</p>
                </div>
                
                <h3>Account & Billing</h3>
                <div class="mb-6">
                  <h4 class="font-semibold">How do I change my subscription plan?</h4>
                  <p>You can upgrade or downgrade your subscription plan at any time from the Account Settings page. Changes will take effect at the start of your next billing cycle.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">Can I cancel my subscription?</h4>
                  <p>Yes, you can cancel your subscription at any time. Your access will continue until the end of your current billing period. There are no cancellation fees.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">What payment methods do you accept?</h4>
                  <p>We accept all major credit cards including Visa, Mastercard, and American Express. For enterprise customers, we also accept bank transfers and invoice payments.</p>
                </div>
                
                <h3>Technical Questions</h3>
                <div class="mb-6">
                  <h4 class="font-semibold">What browsers are supported?</h4>
                  <p>EventHub supports the latest versions of Chrome, Firefox, Safari, and Edge. We recommend keeping your browser updated to ensure the best experience.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">Is my data secure?</h4>
                  <p>Yes, we take data security very seriously. All data is encrypted in transit and at rest. We comply with industry standards including GDPR and SOC 2 Type II. Regular security audits ensure your data remains protected.</p>
                </div>
                
                <div class="mb-6">
                  <h4 class="font-semibold">Can I integrate EventHub with other tools?</h4>
                  <p>Yes, EventHub offers integrations with popular tools including calendar applications, email marketing platforms, and CRM systems. We also provide an API for custom integrations.</p>
                </div>
                
                <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg mt-6">
                  <h4 class="font-bold flex items-center">
                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i> Pro Tip
                  </h4>
                  <p>Can't find the answer you're looking for? Our support team is available 24/7 to help with any questions you might have. Contact us through the support portal for personalized assistance.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>
</html>