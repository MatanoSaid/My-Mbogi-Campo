<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Event Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
  </style>
</head>
<body 
  x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true' || 
              (window.matchMedia('(prefers-color-scheme: dark)').matches && 
               localStorage.getItem('darkMode') !== 'false'),
    sidebarOpen: false,
    selectedEvent: null,
    notificationMessage: '',
    showNotification: false,
    // New features
    globalSearch: '',
    userProfileOpen: false,
    notificationsOpen: false,
    selectedEvents: [],
    allSelected: false,
    tags: ['Conference', 'Workshop', 'Networking'],
    newTag: '',
    calendarEvents: [],
    calendarMonth: new Date(),
    viewMode: 'table', // 'table' or 'calendar'
    showAdvancedFilters: false,
    dateRange: {
      start: '',
      end: ''
    },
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
      
      this.initCalendar();
    },
    // Initialize calendar
    initCalendar() {
      this.$nextTick(() => {
        this.generateCalendar();
      });
    },
    // Generate calendar days
    generateCalendar() {
      const calendarGrid = document.getElementById('calendar-grid');
      if (!calendarGrid) return;
      
      const year = this.calendarMonth.getFullYear();
      const month = this.calendarMonth.getMonth();
      
      // First day of month
      const firstDay = new Date(year, month, 1).getDay();
      
      // Days in month
      const daysInMonth = new Date(year, month + 1, 0).getDate();
      
      // Clear existing calendar
      calendarGrid.innerHTML = '';
      
      // Add empty cells for days before month starts
      for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.className = 'p-2';
        calendarGrid.appendChild(emptyDay);
      }
      
      // Add days of month
      const today = new Date();
      for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.className = 'calendar-day p-2 text-center rounded-lg cursor-pointer';
        dayElement.textContent = day;
        
        // Check if this day has events (demo logic)
        const hasEvent = Math.random() > 0.7;
        if (hasEvent) {
          dayElement.classList.add('has-event');
          
          // Add click event to show events for this day
          dayElement.addEventListener('click', () => {
            this.showDayEvents(day, month, year);
          });
        }
        
        // Highlight today
        if (year === today.getFullYear() && month === today.getMonth() && day === today.getDate()) {
          dayElement.classList.add('today');
        }
        
        calendarGrid.appendChild(dayElement);
      }
    },
    // Show events for a specific day
    showDayEvents(day, month, year) {
      const dateStr = new Date(year, month, day).toLocaleDateString();
      this.notificationMessage = `Events for ${dateStr}`;
      this.showNotification = true;
      
      // Hide notification after 3 seconds
      setTimeout(() => {
        this.showNotification = false;
      }, 3000);
    },
    // Show notification
    showSuccessNotification(message) {
      this.notificationMessage = message;
      this.showNotification = true;
      
      // Hide notification after 3 seconds
      setTimeout(() => {
        this.showNotification = false;
      }, 3000);
    },
    // Add a new tag
    addTag() {
      if (this.newTag.trim() && !this.tags.includes(this.newTag.trim())) {
        this.tags.push(this.newTag.trim());
        this.newTag = '';
      }
    },
    // Remove a tag
    removeTag(index) {
      this.tags.splice(index, 1);
    },
    // Select all events
    toggleSelectAll() {
      if (this.allSelected) {
        // Get all event IDs from the table
        const eventCheckboxes = document.querySelectorAll('input[type=\"checkbox\"][x-model=\"selectedEvents\"]');
        this.selectedEvents = Array.from(eventCheckboxes).map(checkbox => 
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
        <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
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
        <a href="{{ url('/help') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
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
          <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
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
          <a href="{{ url('/help') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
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
      
      <!-- Dashboard Content -->
      <div class="p-6">
        <!-- Header -->
        <div class="mobile-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-blue-700 dark:text-blue-300 flex items-center">
              <i class="fas fa-tachometer-alt mr-3"></i> Dashboard Overview
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Manage your events and view analytics</p>
          </div>
          
          <div class="header-right flex flex-wrap items-center gap-2 w-full md:w-auto">
            <!-- Global Search -->
            <div class="header-search relative flex-grow md:flex-grow-0">
              <input 
                type="text" 
                x-model="globalSearch" 
                placeholder="Search events..." 
                class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              >
              <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
            </div>
            
            <!-- Notifications -->
            <div class="relative" x-data="{ notifications: 3 }">
              <button 
                @click="notificationsOpen = !notificationsOpen" 
                class="p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors relative"
              >
                <i class="fas fa-bell text-gray-700 dark:text-gray-300"></i>
                <span x-show="notifications > 0" class="absolute top-0 right-0 w-4 h-4 bg-red-500 text-white text-xs rounded-full flex items-center justify-center" x-text="notifications"></span>
              </button>
              
              <!-- Notifications Dropdown -->
              <div 
                x-show="notificationsOpen" 
                @click.away="notificationsOpen = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="dropdown-menu absolute right-0 mt-2 w-80 z-50"
              >
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                  <h3 class="font-semibold text-gray-900 dark:text-white">Notifications</h3>
                </div>
                <div class="max-h-96 overflow-y-auto">
                  <div class="p-4 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750 cursor-pointer">
                    <div class="flex items-start">
                      <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-full mr-3">
                        <i class="fas fa-calendar text-blue-600 dark:text-blue-400"></i>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">New event starting soon</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Summer Conference starts in 2 hours</p>
                        <p class="text-xs text-gray-400 mt-1">10 minutes ago</p>
                      </div>
                    </div>
                  </div>
                  <div class="p-4 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-750 cursor-pointer">
                    <div class="flex items-start">
                      <div class="bg-green-100 dark:bg-green-900/30 p-2 rounded-full mr-3">
                        <i class="fas fa-user-plus text-green-600 dark:text-green-400"></i>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">New registration</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">5 new attendees for Tech Workshop</p>
                        <p class="text-xs text-gray-400 mt-1">1 hour ago</p>
                      </div>
                    </div>
                  </div>
                  <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-750 cursor-pointer">
                    <div class="flex items-start">
                      <div class="bg-yellow-100 dark:bg-yellow-900/30 p-2 rounded-full mr-3">
                        <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400"></i>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">Event reminder</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Networking Meetup needs confirmation</p>
                        <p class="text-xs text-gray-400 mt-1">Yesterday</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="p-3 bg-gray-50 dark:bg-gray-750 text-center">
                  <a href="#" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">View all notifications</a>
                </div>
              </div>
            </div>
            
            <!-- User Profile Dropdown -->
            <div class="relative">
              <button 
                @click="userProfileOpen = !userProfileOpen" 
                class="flex items-center space-x-2 p-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors"
              >
                <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-sm">
                  {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <i class="fas fa-chevron-down text-gray-700 dark:text-gray-300 text-xs hidden md:block"></i>
              </button>
              
              <!-- User Profile Dropdown -->
              <div 
                x-show="userProfileOpen" 
                @click.away="userProfileOpen = false"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform scale-95"
                x-transition:enter-end="opacity-100 transform scale-100"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform scale-100"
                x-transition:leave-end="opacity-0 transform scale-95"
                class="dropdown-menu absolute right-0 mt-2 w-56 z-50"
              >
                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                  <p class="font-medium text-gray-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                  <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <div class="py-1">
                  <a href="{{ url('/admin/profile') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user mr-2"></i> Profile
                  </a>
                  <a href="{{ url('/admin/settings') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-cog mr-2"></i> Settings
                  </a>
                  <a href="{{ url('/help') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-question-circle mr-2"></i> Help
                  </a>
                </div>
                <div class="py-1 border-t border-gray-200 dark:border-gray-700">
                  <!-- Fixed Logout Form - Using Filament Logout Route -->
                  <form method="POST" action="{{ route('filament.admin.auth.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                      <i class="fas fa-sign-out-alt mr-2"></i> Sign out
                    </button>
                  </form>
                </div>
              </div>
            </div>
            
            <a href="{{ url('/admin/events/create') }}" class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center">
              <i class="fas fa-plus mr-2"></i> <span class="hidden md:inline">New Event</span>
            </a>
          </div>
        </div>
        
        <!-- Stats -->
        <div class="mobile-stats grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Events</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">{{ App\Models\Event::count() }}</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 12% from last month
                </p>
              </div>
              <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-full">
                <i class="fas fa-calendar text-blue-600 dark:text-blue-400 text-xl"></i>
              </div>
            </div>
          </div>
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Upcoming Events</p>
                <p class="text-3xl font-bold text-green-500 mt-1">{{ App\Models\Event::where('start_date', '>=', now())->count() }}</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 8% from last month
                </p>
              </div>
              <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-full">
                <i class="fas fa-clock text-green-500 text-xl"></i>
              </div>
            </div>
          </div>
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Event Types</p>
                <p class="text-3xl font-bold text-purple-600 mt-1">{{ App\Models\EventType::count() }}</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 3 new types
                </p>
              </div>
              <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-full">
                <i class="fas fa-tags text-purple-600 text-xl"></i>
              </div>
            </div>
          </div>
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Members</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1">{{ App\Models\Member::count() }}</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 24% from last month
                </p>
              </div>
              <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 rounded-full">
                <i class="fas fa-users text-yellow-600 text-xl"></i>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Alerts -->
        <div class="bg-white dark:bg-gray-800 shadow rounded p-4 mb-6">
          <h3 class="font-semibold mb-2">🔔 Upcoming This Week</h3>
          <ul class="list-disc list-inside space-y-1">
            @forelse(App\Models\Event::whereBetween('start_date', [now()->startOfWeek(), now()->endOfWeek()])->get() as $event)
              <li>{{ $event->start_date->format('M d') }} — {{ $event->title }}</li>
            @empty
              <li>No upcoming events in the next week.</li>
            @endforelse
          </ul>
        </div>
        
        <!-- Filter Form -->
        <div class="bg-white dark:bg-gray-800 shadow rounded p-6 mb-6">
          <form method="GET" action="{{ url()->current() }}" class="mobile-form grid grid-cols-1 md:grid-cols-6 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..." class="col-span-2 rounded border-gray-300 dark:bg-gray-600 dark:text-white p-2" />
            <select name="type" class="rounded border-gray-300 dark:bg-gray-600 dark:text-white p-2">
              <option value="">All Types</option>
              @foreach(App\Models\EventType::all() as $type)
                <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
              @endforeach
            </select>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="rounded border-gray-300 dark:bg-gray-600 dark:text-white p-2" />
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="rounded border-gray-300 dark:bg-gray-600 dark:text-white p-2" />
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
            <a href="{{ route('events.export', request()->all()) }}" class="col-span-full md:col-span-1 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-center">Export CSV</a>
          </form>
        </div>
        
        <!-- View Toggle -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
          <div class="flex space-x-2">
            <button 
              @click="viewMode = 'table'" 
              :class="viewMode === 'table' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300'"
              class="px-4 py-2 rounded-lg flex items-center"
            >
              <i class="fas fa-table mr-2"></i> Table View
            </button>
            <button 
              @click="viewMode = 'calendar'" 
              :class="viewMode === 'calendar' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300'"
              class="px-4 py-2 rounded-lg flex items-center"
            >
              <i class="fas fa-calendar-alt mr-2"></i> Calendar View
            </button>
          </div>
          <button 
            @click="showAdvancedFilters = !showAdvancedFilters" 
            class="text-sm text-blue-600 dark:text-blue-400 flex items-center"
          >
            <i class="fas fa-filter mr-1"></i> 
            <span x-text="showAdvancedFilters ? 'Hide Advanced Filters' : 'Show Advanced Filters'"></span>
          </button>
        </div>
        
        <!-- Advanced Filters -->
        <div x-show="showAdvancedFilters" x-transition class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6 border border-gray-100 dark:border-gray-700">
          <h3 class="font-semibold text-lg mb-4 flex items-center">
            <i class="fas fa-filter mr-2 text-gray-600 dark:text-gray-400"></i> Advanced Filters
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tags</label>
              <div class="tag-input border border-gray-300 dark:border-gray-600 rounded-lg p-2 min-h-[38px] dark:bg-gray-700">
                <template x-for="(tag, index) in tags" :key="index">
                  <span class="tag">
                    <span x-text="tag"></span>
                    <button @click="removeTag(index)" type="button">
                      <i class="fas fa-times"></i>
                    </button>
                  </span>
                </template>
                <input 
                  type="text" 
                  x-model="newTag" 
                  @keydown.enter.prevent="addTag()"
                  placeholder="Add tag..." 
                  class="flex-1 min-w-[100px] bg-transparent border-0 focus:ring-0 text-sm"
                >
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
              <select class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Statuses</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="cancelled">Cancelled</option>
                <option value="completed">Completed</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Location</label>
              <input type="text" placeholder="Filter by location..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Organizer</label>
              <select class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Organizers</option>
                @foreach(App\Models\Member::all() as $member)
                  <option value="{{ $member->id }}">{{ $member->names }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="mt-4 flex justify-end space-x-2">
            <button class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600">
              Reset Filters
            </button>
            <button class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
              Apply Filters
            </button>
          </div>
        </div>
        
        <!-- Table View -->
        <div x-show="viewMode === 'table'" x-transition class="bg-white dark:bg-gray-800 shadow rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700 mb-6">
          <div class="mobile-table overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-750">
                <tr>
                  <th class="px-6 py-4 text-left w-10">
                    <input 
                      type="checkbox" 
                      x-model="allSelected" 
                      @change="toggleSelectAll()"
                      class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500"
                    >
                  </th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Title</th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Start</th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">End</th>
                  <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Organizer</th>
                  <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody id="eventsTable" class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @php
                  $events = App\Models\Event::with(['eventType', 'organizer'])
                    ->when(request('search'), fn($q) => $q->where('title','like','%'.request('search').'%'))
                    ->when(request('type'), fn($q) => $q->where('event_type_id', request('type')))
                    ->when(request('start_date'), fn($q) => $q->where('start_date','>=',request('start_date')))
                    ->when(request('end_date'), fn($q) => $q->where('end_date','<=',request('end_date')))
                    ->latest()->paginate(10);
                @endphp
                @forelse($events as $event)
                  <tr class="event-row transition-colors duration-150">
                    <td class="px-6 py-4">
                      <input 
                        type="checkbox" 
                        :value="{{ $event->id }}" 
                        x-model="selectedEvents"
                        class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500"
                      >
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900 dark:text-gray-100">{{ $event->title }}</td>
                    <td class="px-6 py-4">
                      <span class="px-3 py-1 text-xs font-semibold text-white rounded-full" style="background-color:{{ $event->eventType->color ?? '#6b7280' }}">
                        {{ $event->eventType->name ?? 'N/A' }}
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">{{ $event->start_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">{{ $event->end_date ? $event->end_date->format('M d, Y') : 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">{{ $event->organizer->names ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-right space-x-3">
                      <a href="{{ url('/admin/events/' . $event->id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 transition-colors btn-action" title="View">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="{{ url('/admin/events/' . $event->id . '/edit') }}" class="text-indigo-600 hover:text-indigo-800 dark:text-indigo-400 dark:hover:text-indigo-300 transition-colors btn-action" title="Edit">
                        <i class="fas fa-edit"></i>
                      </a>
                      <form method="POST" action="{{ url('/admin/events/' . $event->id) }}" class="inline" onsubmit="return confirm('Delete this event?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors btn-action" title="Delete">
                          <i class="fas fa-trash"></i>
                        </button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="7" class="py-8 text-center text-gray-500 dark:text-gray-400">
                      <i class="fas fa-calendar-times text-3xl mb-2 block text-gray-300 dark:text-gray-600"></i>
                      No events found.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          
          <!-- Bulk Actions -->
          <div x-show="selectedEvents.length > 0" x-transition class="px-6 py-3 bg-gray-50 dark:bg-gray-750 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
            <p class="text-sm text-gray-700 dark:text-gray-300">
              <span x-text="selectedEvents.length"></span> event(s) selected
            </p>
            <div class="flex space-x-2">
              <button @click="exportSelectedEvents()" class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-600">
                Export Selected
              </button>
              <button @click="deleteSelectedEvents()" class="px-3 py-1 bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400 rounded text-sm hover:bg-red-200 dark:hover:bg-red-900/50">
                Delete Selected
              </button>
            </div>
          </div>
          
          <div class="px-6 py-4 bg-gray-50 dark:bg-gray-750 border-t border-gray-200 dark:border-gray-700 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-700 dark:text-gray-300">
              Showing <span class="font-medium">1</span> to <span class="font-medium">10</span> of <span class="font-medium">{{ $events->total() }}</span> results
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-sm text-gray-700 dark:text-gray-300">Items per page:</span>
              <select class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-1 text-sm">
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
              </select>
            </div>
            <div class="flex space-x-1">
              <button class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-600">
                <i class="fas fa-chevron-left"></i>
              </button>
              <button class="px-3 py-1 bg-blue-600 text-white rounded text-sm">1</button>
              <button class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-600">2</button>
              <button class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-600">3</button>
              <button class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm hover:bg-gray-300 dark:hover:bg-gray-600">
                <i class="fas fa-chevron-right"></i>
              </button>
            </div>
          </div>
        </div>
        
        <!-- Calendar View -->
        <div x-show="viewMode === 'calendar'" x-transition class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 mb-6 border border-gray-100 dark:border-gray-700">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold flex items-center">
              <i class="fas fa-calendar-alt mr-2 text-blue-600 dark:text-blue-400"></i> 
              <span x-text="new Date(calendarMonth).toLocaleString('default', { month: 'long', year: 'numeric' })"></span>
            </h3>
            <div class="flex space-x-2">
              <button @click="prevMonth()" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-chevron-left"></i>
              </button>
              <button @click="goToToday()" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 text-sm">
                Today
              </button>
              <button @click="nextMonth()" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-chevron-right"></i>
              </button>
            </div>
          </div>
          
          <div class="grid grid-cols-7 gap-1 mb-2 mobile-calendar">
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Sun</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Mon</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Tue</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Wed</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Thu</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Fri</div>
            <div class="text-center text-sm font-medium text-gray-500 dark:text-gray-400 py-2">Sat</div>
          </div>
          
          <div class="grid grid-cols-7 gap-1 mobile-calendar" id="calendar-grid">
            <!-- Calendar days will be generated by JavaScript -->
          </div>
          
          <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
            <h4 class="font-medium text-gray-900 dark:text-white mb-3">Events this month</h4>
            <div class="space-y-3 max-h-60 overflow-y-auto">
              @foreach($events->take(5) as $event)
                <div class="flex items-start">
                  <div class="w-3 h-3 rounded-full mt-1.5 mr-3" style="background-color:{{ $event->eventType->color ?? '#6b7280' }}"></div>
                  <div>
                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $event->title }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $event->start_date->format('M d, Y') }} • {{ $event->location ?? 'Online' }}</p>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
        
        <!-- Chart -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold flex items-center">
              <i class="fas fa-chart-bar mr-2 text-blue-600 dark:text-blue-400"></i> Events per Type
            </h3>
            <div class="flex space-x-2">
              <button class="px-3 py-1 bg-gray-100 dark:bg-gray-700 rounded text-sm hover:bg-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-download mr-1"></i> Export
              </button>
              <button class="px-3 py-1 bg-gray-100 dark:bg-gray-700 rounded text-sm hover:bg-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-expand mr-1"></i> Fullscreen
              </button>
            </div>
          </div>
          <div class="chart-container mobile-chart">
            <canvas id="chart"></canvas>
          </div>
        </div>
      </div>
    </main>
    
    <!-- Notification Toast -->
    <div 
      x-show="showNotification" 
      x-transition:enter="transition ease-out duration-300"
      x-transition:enter-start="opacity-0 transform translate-y-4"
      x-transition:enter-end="opacity-100 transform translate-y-0"
      x-transition:leave="transition ease-in duration-300"
      x-transition:leave-start="opacity-100 transform translate-y-0"
      x-transition:leave-end="opacity-0 transform translate-y-4"
      class="notification-toast fixed bottom-4 md:bottom-6 right-4 md:right-6 bg-green-500 text-white px-4 md:px-6 py-3 md:py-4 rounded-lg shadow-lg flex items-center z-50"
      style="display: none;"
    >
      <i class="fas fa-check-circle mr-3 text-xl"></i>
      <div>
        <p class="font-bold">Success!</p>
        <p class="text-sm" x-text="notificationMessage"></p>
      </div>
    </div>
  </div>
  
  <!-- JS -->
  <script>
    const eventTypes = @json(App\Models\EventType::withCount('events')->get());
    const chartData = {
      labels: eventTypes.map(type => type.name),
      datasets: [{
        label: 'Events',
        data: eventTypes.map(type => type.events_count),
        backgroundColor: eventTypes.map(type => type.color || '#6b7280')
      }]
    };
    
    // Configure chart for better visibility
    const ctx = document.getElementById('chart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: chartData,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { 
          legend: { display: false },
          tooltip: {
            backgroundColor: 'rgba(0, 0, 0, 0.8)',
            titleFont: {
              size: 14,
              weight: 'bold'
            },
            bodyFont: {
              size: 13
            },
            padding: 12,
            cornerRadius: 8
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: {
              color: 'rgba(0, 0, 0, 0.05)'
            },
            ticks: {
              font: {
                size: 12
              }
            }
          },
          x: {
            grid: {
              display: false
            },
            ticks: {
              font: {
                size: 12
              }
            }
          }
        }
      }
    });
  </script>
</body>
</html>