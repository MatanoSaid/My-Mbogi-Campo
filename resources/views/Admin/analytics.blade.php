<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Analytics Dashboard - EventHub</title>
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
    
    /* Fixed layout for all screen sizes */
    body {
      transition: background-color 0.3s ease, color 0.3s ease;
    }
    
    /* Desktop layout */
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
      
      /* Chart adjustments */
      .mobile-chart {
        height: 200px;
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
    
    /* Notification styling */
    .notification-toast {
      z-index: 100;
    }
    
    /* Analytics specific styles */
    .progress-bar {
      height: 8px;
      border-radius: 4px;
      overflow: hidden;
      background-color: #e5e7eb;
    }
    
    .dark .progress-bar {
      background-color: #374151;
    }
    
    .progress-fill {
      height: 100%;
      border-radius: 4px;
    }
  </style>
</head>
<body 
  x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true' || 
              (window.matchMedia('(prefers-color-scheme: dark)').matches && 
               localStorage.getItem('darkMode') !== 'false'),
    sidebarOpen: false,
    notificationMessage: '',
    showNotification: false,
    // New features
    globalSearch: '',
    userProfileOpen: false,
    notificationsOpen: false,
    dateRange: 'month',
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
      
      this.initCharts();
    },
    // Initialize charts
    initCharts() {
      this.$nextTick(() => {
        this.renderCharts();
      });
    },
    // Render all charts
    renderCharts() {
      // Attendance Trend Chart
      const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
      new Chart(attendanceCtx, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          datasets: [{
            label: 'Attendance',
            data: [65, 59, 80, 81, 56, 72, 95, 82, 105, 76, 91, 110],
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.3,
            fill: true
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(0, 0, 0, 0.05)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
      
      // Event Type Performance Chart
      const performanceCtx = document.getElementById('performanceChart').getContext('2d');
      new Chart(performanceCtx, {
        type: 'doughnut',
        data: {
          labels: ['Conferences', 'Workshops', 'Networking', 'Webinars'],
          datasets: [{
            data: [35, 25, 20, 20],
            backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6']
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'bottom'
            }
          }
        }
      });
      
      // Revenue Chart
      const revenueCtx = document.getElementById('revenueChart').getContext('2d');
      new Chart(revenueCtx, {
        type: 'bar',
        data: {
          labels: ['Q1', 'Q2', 'Q3', 'Q4'],
          datasets: [{
            label: 'Revenue',
            data: [12500, 19000, 15200, 22400],
            backgroundColor: '#10b981'
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                color: 'rgba(0, 0, 0, 0.05)'
              }
            },
            x: {
              grid: {
                display: false
              }
            }
          }
        }
      });
    },
    // Show notification
    showSuccessNotification(message) {
      this.notificationMessage = message;
      this.showNotification = true;
      
      // Hide notification after 3 seconds
      setTimeout(() => {
        this.showNotification = false;
      }, 3000);
    }
  }"
  x-init="init()"
  :class="{'dark': darkMode}"
  class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200"
>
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
        <a href="{{ url('/admin/analytics') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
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
          <a href="{{ url('/admin/analytics') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 bg-blue-50 dark:bg-gray-700 text-blue-600 dark:text-blue-400">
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
      
      <!-- Analytics Content -->
      <div class="p-6">
        <!-- Header -->
        <div class="mobile-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-blue-700 dark:text-blue-300 flex items-center">
              <i class="fas fa-chart-line mr-3"></i> Analytics & Reports
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Detailed insights and event performance metrics</p>
          </div>
          
          <div class="header-right flex flex-wrap items-center gap-2 w-full md:w-auto">
            <!-- Date Range Selector -->
            <select x-model="dateRange" class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-2">
              <option value="week">Last 7 days</option>
              <option value="month" selected>Last 30 days</option>
              <option value="quarter">Last 90 days</option>
              <option value="year">This year</option>
            </select>
            
            <!-- Export Button -->
            <button class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center">
              <i class="fas fa-download mr-2"></i> Export Report
            </button>
          </div>
        </div>
        
        <!-- Stats -->
        <div class="mobile-stats grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
          <!-- Attendance Rate -->
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Attendance Rate</p>
                <p class="text-3xl font-bold text-green-500 mt-1">78%</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 5% from last month
                </p>
              </div>
              <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-full">
                <i class="fas fa-user-check text-green-500 text-xl"></i>
              </div>
            </div>
          </div>
          
          <!-- Revenue Generated -->
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Revenue</p>
                <p class="text-3xl font-bold text-blue-600 mt-1">$12,450</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 15% from last month
                </p>
              </div>
              <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-full">
                <i class="fas fa-dollar-sign text-blue-600 text-xl"></i>
              </div>
            </div>
          </div>
          
          <!-- Avg. Satisfaction -->
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg. Satisfaction</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1">4.7/5</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 0.2 from last month
                </p>
              </div>
              <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 rounded-full">
                <i class="fas fa-star text-yellow-600 text-xl"></i>
              </div>
            </div>
          </div>
          
          <!-- New Members -->
          <div class="stat-card bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">New Members</p>
                <p class="text-3xl font-bold text-purple-600 mt-1">42</p>
                <p class="text-xs text-green-500 mt-1">
                  <i class="fas fa-arrow-up mr-1"></i> 8 from last month
                </p>
              </div>
              <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-full">
                <i class="fas fa-users text-purple-600 text-xl"></i>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <!-- Attendance Trend Chart -->
          <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold mb-4 flex items-center">
              <i class="fas fa-users mr-2 text-blue-500"></i> Attendance Trend
            </h3>
            <div class="chart-container mobile-chart">
              <canvas id="attendanceChart"></canvas>
            </div>
          </div>
          
          <!-- Event Type Performance -->
          <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold mb-4 flex items-center">
              <i class="fas fa-chart-pie mr-2 text-green-500"></i> Performance by Event Type
            </h3>
            <div class="chart-container mobile-chart">
              <canvas id="performanceChart"></canvas>
            </div>
          </div>
        </div>
        
        <!-- Additional Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <!-- Revenue Chart -->
          <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold mb-4 flex items-center">
              <i class="fas fa-dollar-sign mr-2 text-green-500"></i> Revenue Overview
            </h3>
            <div class="chart-container mobile-chart">
              <canvas id="revenueChart"></canvas>
            </div>
          </div>
          
          <!-- Top Events -->
          <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-bold mb-4 flex items-center">
              <i class="fas fa-trophy mr-2 text-yellow-500"></i> Top Performing Events
            </h3>
            <div class="space-y-4">
              <!-- Event 1 -->
              <div>
                <div class="flex justify-between items-center mb-1">
                  <span class="font-medium">Annual Conference</span>
                  <span class="text-sm font-semibold text-green-500">92% attendance</span>
                </div>
                <div class="progress-bar">
                  <div class="progress-fill bg-green-500" style="width: 92%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                  <span>250 attendees</span>
                  <span>$5,200 revenue</span>
                </div>
              </div>
              
              <!-- Event 2 -->
              <div>
                <div class="flex justify-between items-center mb-1">
                  <span class="font-medium">Tech Workshop</span>
                  <span class="text-sm font-semibold text-blue-500">85% attendance</span>
                </div>
                <div class="progress-bar">
                  <div class="progress-fill bg-blue-500" style="width: 85%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                  <span>120 attendees</span>
                  <span>$3,800 revenue</span>
                </div>
              </div>
              
              <!-- Event 3 -->
              <div>
                <div class="flex justify-between items-center mb-1">
                  <span class="font-medium">Networking Meetup</span>
                  <span class="text-sm font-semibold text-purple-500">78% attendance</span>
                </div>
                <div class="progress-bar">
                  <div class="progress-fill bg-purple-500" style="width: 78%"></div>
                </div>
                <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                  <span>85 attendees</span>
                  <span>$1,200 revenue</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Detailed Analytics Table -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 border border-gray-100 dark:border-gray-700">
          <h3 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-table mr-2 text-gray-500"></i> Event Performance Details
          </h3>
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-750">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Event</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Attendance</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Revenue</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Satisfaction</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Annual Conference</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Jun 15, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">250/270 (92%)</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">$5,200</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">4.8/5</td>
                </tr>
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Tech Workshop</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Jul 22, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">120/140 (85%)</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">$3,800</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">4.6/5</td>
                </tr>
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Networking Meetup</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Aug 10, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">85/110 (78%)</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">$1,200</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">4.5/5</td>
                </tr>
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">Web Development Bootcamp</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">Sep 5, 2023</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">65/80 (81%)</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">$2,100</td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">4.7/5</td>
                </tr>
              </tbody>
            </table>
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
</body>
</html>