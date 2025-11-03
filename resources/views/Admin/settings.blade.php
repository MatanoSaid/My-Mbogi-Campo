<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Settings - EventHub</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <style>
    /* Custom styles for settings page */
    .settings-sidebar {
      transition: all 0.3s ease;
    }
    .settings-tab {
      transition: all 0.2s ease;
    }
    .settings-tab:hover {
      transform: translateX(4px);
    }
    .settings-tab.active {
      background-color: rgba(59, 130, 246, 0.1);
      border-left: 4px solid #3b82f6;
    }
    .dark .settings-tab.active {
      background-color: rgba(59, 130, 246, 0.2);
      border-left-color: #60a5fa;
    }
    .settings-card {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .settings-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }
    .toggle-switch {
      position: relative;
      display: inline-block;
      width: 50px;
      height: 24px;
    }
    .toggle-switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }
    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 34px;
    }
    .slider:before {
      position: absolute;
      content: "";
      height: 16px;
      width: 16px;
      left: 4px;
      bottom: 4px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }
    input:checked + .slider {
      background-color: #3b82f6;
    }
    input:focus + .slider {
      box-shadow: 0 0 1px #3b82f6;
    }
    input:checked + .slider:before {
      transform: translateX(26px);
    }
    .dark .slider {
      background-color: #4b5563;
    }
    .dark input:checked + .slider {
      background-color: #60a5fa;
    }
    .color-picker {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      cursor: pointer;
      border: 2px solid #e5e7eb;
      transition: transform 0.2s ease;
    }
    .color-picker:hover {
      transform: scale(1.1);
    }
    .dark .color-picker {
      border-color: #4b5563;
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
    }
    
    /* Small mobile adjustments */
    @media (max-width: 480px) {
      .mobile-main {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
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
    
    /* Settings specific styles */
    .settings-content {
      transition: opacity 0.3s ease;
    }
    
    .settings-section {
      display: none;
    }
    
    .settings-section.active {
      display: block;
    }
    
    /* Form validation styles */
    .input-error {
      border-color: #ef4444;
    }
    
    .error-message {
      color: #ef4444;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
    
    .dark .error-message {
      color: #f87171;
    }
  </style>
</head>
<body 
  x-data="{ 
    darkMode: localStorage.getItem('darkMode') === 'true' || 
              (window.matchMedia('(prefers-color-scheme: dark)').matches && 
               localStorage.getItem('darkMode') !== 'false'),
    sidebarOpen: false,
    activeTab: 'general',
    notificationMessage: '',
    showNotification: false,
    userProfileOpen: false,
    notificationsOpen: false,
    
    // Form data
    generalSettings: {
      siteTitle: 'EventHub',
      siteDescription: 'Manage your events and view analytics',
      adminEmail: 'admin@eventhub.com',
      timezone: 'UTC',
      dateFormat: 'M d, Y',
      timeFormat: '12h'
    },
    
    emailSettings: {
      mailDriver: 'smtp',
      mailHost: 'smtp.example.com',
      mailPort: '587',
      mailUsername: 'user@example.com',
      mailPassword: 'password',
      mailEncryption: 'tls',
      mailFromAddress: 'noreply@eventhub.com',
      mailFromName: 'EventHub'
    },
    
    notificationSettings: {
      emailNotifications: true,
      eventReminders: true,
      newEventAlerts: true,
      registrationAlerts: true,
      systemAlerts: true
    },
    
    themeSettings: {
      primaryColor: '#3b82f6',
      sidebarCollapsed: false,
      compactMode: false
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
      
      // Set active tab from URL hash if available
      if (window.location.hash) {
        const tab = window.location.hash.substring(1);
        if (['general', 'email', 'notifications', 'theme'].includes(tab)) {
          this.activeTab = tab;
        }
      }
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
    
    // Save settings
    saveSettings() {
      // In a real application, this would send data to the server
      this.showSuccessNotification('Settings saved successfully!');
    },
    
    // Reset settings to default
    resetSettings() {
      if (confirm('Are you sure you want to reset all settings to default?')) {
        // Reset form data to default values
        this.generalSettings = {
          siteTitle: 'EventHub',
          siteDescription: 'Manage your events and view analytics',
          adminEmail: 'admin@eventhub.com',
          timezone: 'UTC',
          dateFormat: 'M d, Y',
          timeFormat: '12h'
        };
        
        this.emailSettings = {
          mailDriver: 'smtp',
          mailHost: 'smtp.example.com',
          mailPort: '587',
          mailUsername: 'user@example.com',
          mailPassword: 'password',
          mailEncryption: 'tls',
          mailFromAddress: 'noreply@eventhub.com',
          mailFromName: 'EventHub'
        };
        
        this.notificationSettings = {
          emailNotifications: true,
          eventReminders: true,
          newEventAlerts: true,
          registrationAlerts: true,
          systemAlerts: true
        };
        
        this.themeSettings = {
          primaryColor: '#3b82f6',
          sidebarCollapsed: false,
          compactMode: false
        };
        
        this.showSuccessNotification('Settings reset to default!');
      }
    },
    
    // Test email configuration
    testEmail() {
      // In a real application, this would send a test email
      this.showSuccessNotification('Test email sent successfully!');
    }
  }"
  :class="{ 'dark': darkMode }"
>
  <!-- Filament Container Structure -->
  <div class="filament-container">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:block filament-sidebar bg-white dark:bg-gray-800 p-6 shadow-xl">
      <div class="flex justify-between items-center mb-10">
        <h2 class="text-2xl font-bold text-blue-600 dark:text-blue-400 flex items-center">
          <i class="fas fa-cog mr-2"></i> Settings
        </h2>
        <button @click="darkMode = !darkMode" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
          <i class="fas" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon text-gray-600'"></i>
        </button>
      </div>
      
      <!-- Settings Navigation -->
      <nav class="space-y-1 mb-8">
        <button 
          @click="activeTab = 'general'" 
          :class="activeTab === 'general' ? 'active' : ''"
          class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
        >
          <i class="fas fa-cog mr-3 w-5 text-center"></i> 
          <span class="font-medium">General</span>
        </button>
        <button 
          @click="activeTab = 'email'" 
          :class="activeTab === 'email' ? 'active' : ''"
          class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
        >
          <i class="fas fa-envelope mr-3 w-5 text-center"></i> 
          <span class="font-medium">Email</span>
        </button>
        <button 
          @click="activeTab = 'notifications'" 
          :class="activeTab === 'notifications' ? 'active' : ''"
          class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
        >
          <i class="fas fa-bell mr-3 w-5 text-center"></i> 
          <span class="font-medium">Notifications</span>
        </button>
        <button 
          @click="activeTab = 'theme'" 
          :class="activeTab === 'theme' ? 'active' : ''"
          class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
        >
          <i class="fas fa-palette mr-3 w-5 text-center"></i> 
          <span class="font-medium">Theme</span>
        </button>
      </nav>
      
      <!-- Back to Dashboard -->
      <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
        <i class="fas fa-arrow-left mr-3 w-5 text-center"></i> 
        <span class="font-medium">Back to Dashboard</span>
      </a>
      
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
            <i class="fas fa-cog mr-2"></i> Settings
          </h2>
          <button @click="darkMode = !darkMode" class="p-2 bg-gray-100 dark:bg-gray-700 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
            <i class="fas" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon text-gray-600'"></i>
          </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav class="space-y-1 mb-6">
          <button 
            @click="activeTab = 'general'; sidebarOpen = false" 
            :class="activeTab === 'general' ? 'active' : ''"
            class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
          >
            <i class="fas fa-cog mr-3 w-5 text-center"></i> 
            <span class="font-medium">General</span>
          </button>
          <button 
            @click="activeTab = 'email'; sidebarOpen = false" 
            :class="activeTab === 'email' ? 'active' : ''"
            class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
          >
            <i class="fas fa-envelope mr-3 w-5 text-center"></i> 
            <span class="font-medium">Email</span>
          </button>
          <button 
            @click="activeTab = 'notifications'; sidebarOpen = false" 
            :class="activeTab === 'notifications' ? 'active' : ''"
            class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
          >
            <i class="fas fa-bell mr-3 w-5 text-center"></i> 
            <span class="font-medium">Notifications</span>
          </button>
          <button 
            @click="activeTab = 'theme'; sidebarOpen = false" 
            :class="activeTab === 'theme' ? 'active' : ''"
            class="settings-tab w-full flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400"
          >
            <i class="fas fa-palette mr-3 w-5 text-center"></i> 
            <span class="font-medium">Theme</span>
          </button>
        </nav>
        
        <!-- Back to Dashboard -->
        <a href="{{ url('/admin/events') }}" class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-700 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400">
          <i class="fas fa-arrow-left mr-3 w-5 text-center"></i> 
          <span class="font-medium">Back to Dashboard</span>
        </a>
        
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
      
      <!-- Settings Content -->
      <div class="p-6">
        <!-- Header -->
        <div class="mobile-header flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
          <div>
            <h1 class="text-2xl md:text-3xl font-bold text-blue-700 dark:text-blue-300 flex items-center">
              <i class="fas fa-cog mr-3"></i> System Settings
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">Configure your EventHub application settings</p>
          </div>
          
          <div class="header-right flex flex-wrap items-center gap-2 w-full md:w-auto">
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
                  <a href="{{ url('/admin/events') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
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
            
            <button @click="saveSettings()" class="btn-primary bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center">
              <i class="fas fa-save mr-2"></i> <span class="hidden md:inline">Save Changes</span>
            </button>
          </div>
        </div>
        
        <!-- Settings Content -->
        <div class="settings-content bg-white dark:bg-gray-800 shadow rounded-xl overflow-hidden border border-gray-100 dark:border-gray-700">
          <!-- General Settings -->
          <div class="settings-section" :class="{'active': activeTab === 'general'}">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-cog mr-2 text-blue-600 dark:text-blue-400"></i> General Settings
              </h2>
              <p class="text-gray-600 dark:text-gray-400 mt-1">Basic application configuration</p>
            </div>
            
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Title</label>
                  <input 
                    type="text" 
                    x-model="generalSettings.siteTitle" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Admin Email</label>
                  <input 
                    type="email" 
                    x-model="generalSettings.adminEmail" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div class="md:col-span-2">
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Description</label>
                  <textarea 
                    x-model="generalSettings.siteDescription" 
                    rows="3" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  ></textarea>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Timezone</label>
                  <select 
                    x-model="generalSettings.timezone" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                    <option value="UTC">UTC</option>
                    <option value="America/New_York">America/New_York</option>
                    <option value="America/Los_Angeles">America/Los_Angeles</option>
                    <option value="Europe/London">Europe/London</option>
                    <option value="Asia/Tokyo">Asia/Tokyo</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date Format</label>
                  <select 
                    x-model="generalSettings.dateFormat" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                    <option value="M d, Y">M d, Y (Jan 01, 2023)</option>
                    <option value="Y-m-d">Y-m-d (2023-01-01)</option>
                    <option value="d/m/Y">d/m/Y (01/01/2023)</option>
                    <option value="m/d/Y">m/d/Y (01/01/2023)</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Time Format</label>
                  <select 
                    x-model="generalSettings.timeFormat" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                    <option value="12h">12-hour (12:00 PM)</option>
                    <option value="24h">24-hour (12:00)</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Email Settings -->
          <div class="settings-section" :class="{'active': activeTab === 'email'}">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-envelope mr-2 text-blue-600 dark:text-blue-400"></i> Email Settings
              </h2>
              <p class="text-gray-600 dark:text-gray-400 mt-1">Configure email sending options</p>
            </div>
            
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Driver</label>
                  <select 
                    x-model="emailSettings.mailDriver" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                    <option value="smtp">SMTP</option>
                    <option value="mail">PHP Mail</option>
                    <option value="sendmail">Sendmail</option>
                    <option value="log">Log (for testing)</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Host</label>
                  <input 
                    type="text" 
                    x-model="emailSettings.mailHost" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Port</label>
                  <input 
                    type="text" 
                    x-model="emailSettings.mailPort" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Encryption</label>
                  <select 
                    x-model="emailSettings.mailEncryption" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                    <option value="tls">TLS</option>
                    <option value="ssl">SSL</option>
                    <option value="">None</option>
                  </select>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Username</label>
                  <input 
                    type="text" 
                    x-model="emailSettings.mailUsername" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mail Password</label>
                  <input 
                    type="password" 
                    x-model="emailSettings.mailPassword" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">From Address</label>
                  <input 
                    type="email" 
                    x-model="emailSettings.mailFromAddress" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">From Name</label>
                  <input 
                    type="text" 
                    x-model="emailSettings.mailFromName" 
                    class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  >
                </div>
              </div>
              
              <div class="mt-6 flex justify-end">
                <button @click="testEmail()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                  <i class="fas fa-paper-plane mr-2"></i> Send Test Email
                </button>
              </div>
            </div>
          </div>
          
          <!-- Notification Settings -->
          <div class="settings-section" :class="{'active': activeTab === 'notifications'}">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-bell mr-2 text-blue-600 dark:text-blue-400"></i> Notification Settings
              </h2>
              <p class="text-gray-600 dark:text-gray-400 mt-1">Configure notification preferences</p>
            </div>
            
            <div class="p-6">
              <div class="space-y-4">
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                  <div>
                    <h3 class="font-medium text-gray-800 dark:text-gray-200">Email Notifications</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Enable or disable email notifications</p>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" x-model="notificationSettings.emailNotifications">
                    <span class="slider"></span>
                  </label>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                  <div>
                    <h3 class="font-medium text-gray-800 dark:text-gray-200">Event Reminders</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Send reminders before events start</p>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" x-model="notificationSettings.eventReminders">
                    <span class="slider"></span>
                  </label>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                  <div>
                    <h3 class="font-medium text-gray-800 dark:text-gray-200">New Event Alerts</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Notify when new events are created</p>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" x-model="notificationSettings.newEventAlerts">
                    <span class="slider"></span>
                  </label>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                  <div>
                    <h3 class="font-medium text-gray-800 dark:text-gray-200">Registration Alerts</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Notify when users register for events</p>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" x-model="notificationSettings.registrationAlerts">
                    <span class="slider"></span>
                  </label>
                </div>
                
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                  <div>
                    <h3 class="font-medium text-gray-800 dark:text-gray-200">System Alerts</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Receive system notifications and updates</p>
                  </div>
                  <label class="toggle-switch">
                    <input type="checkbox" x-model="notificationSettings.systemAlerts">
                    <span class="slider"></span>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Theme Settings -->
          <div class="settings-section" :class="{'active': activeTab === 'theme'}">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
              <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 flex items-center">
                <i class="fas fa-palette mr-2 text-blue-600 dark:text-blue-400"></i> Theme Settings
              </h2>
              <p class="text-gray-600 dark:text-gray-400 mt-1">Customize the appearance of your application</p>
            </div>
            
            <div class="p-6">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Primary Color</label>
                  <div class="flex space-x-3">
                    <div 
                      @click="themeSettings.primaryColor = '#3b82f6'" 
                      class="color-picker" 
                      :style="{'background-color': '#3b82f6'}"
                      :class="{'ring-2 ring-offset-2 ring-blue-500': themeSettings.primaryColor === '#3b82f6'}"
                    ></div>
                    <div 
                      @click="themeSettings.primaryColor = '#10b981'" 
                      class="color-picker" 
                      :style="{'background-color': '#10b981'}"
                      :class="{'ring-2 ring-offset-2 ring-green-500': themeSettings.primaryColor === '#10b981'}"
                    ></div>
                    <div 
                      @click="themeSettings.primaryColor = '#8b5cf6'" 
                      class="color-picker" 
                      :style="{'background-color': '#8b5cf6'}"
                      :class="{'ring-2 ring-offset-2 ring-purple-500': themeSettings.primaryColor === '#8b5cf6'}"
                    ></div>
                    <div 
                      @click="themeSettings.primaryColor = '#ec4899'" 
                      class="color-picker" 
                      :style="{'background-color': '#ec4899'}"
                      :class="{'ring-2 ring-offset-2 ring-pink-500': themeSettings.primaryColor === '#ec4899'}"
                    ></div>
                    <div 
                      @click="themeSettings.primaryColor = '#f59e0b'" 
                      class="color-picker" 
                      :style="{'background-color': '#f59e0b'}"
                      :class="{'ring-2 ring-offset-2 ring-yellow-500': themeSettings.primaryColor === '#f59e0b'}"
                    ></div>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Dark Mode</label>
                  <div class="flex items-center">
                    <label class="toggle-switch mr-3">
                      <input type="checkbox" x-model="darkMode">
                      <span class="slider"></span>
                    </label>
                    <span class="text-gray-600 dark:text-gray-400" x-text="darkMode ? 'Enabled' : 'Disabled'"></span>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Sidebar Collapsed</label>
                  <div class="flex items-center">
                    <label class="toggle-switch mr-3">
                      <input type="checkbox" x-model="themeSettings.sidebarCollapsed">
                      <span class="slider"></span>
                    </label>
                    <span class="text-gray-600 dark:text-gray-400" x-text="themeSettings.sidebarCollapsed ? 'Enabled' : 'Disabled'"></span>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Compact Mode</label>
                  <div class="flex items-center">
                    <label class="toggle-switch mr-3">
                      <input type="checkbox" x-model="themeSettings.compactMode">
                      <span class="slider"></span>
                    </label>
                    <span class="text-gray-600 dark:text-gray-400" x-text="themeSettings.compactMode ? 'Enabled' : 'Disabled'"></span>
                  </div>
                </div>
              </div>
              
              <div class="mt-8 p-4 bg-gray-50 dark:bg-gray-750 rounded-lg">
                <h3 class="font-medium text-gray-800 dark:text-gray-200 mb-2">Theme Preview</h3>
                <div class="flex space-x-4">
                  <div class="p-4 rounded-lg border" :style="{'background-color': themeSettings.primaryColor}">
                    <span class="text-white">Primary Color</span>
                  </div>
                  <div class="p-4 rounded-lg border bg-gray-800">
                    <span class="text-white">Dark Mode</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Save and Reset Buttons -->
          <div class="p-6 bg-gray-50 dark:bg-gray-750 border-t border-gray-200 dark:border-gray-700 flex justify-between">
            <button @click="resetSettings()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 flex items-center">
              <i class="fas fa-undo mr-2"></i> Reset to Default
            </button>
            <button @click="saveSettings()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center">
              <i class="fas fa-save mr-2"></i> Save Changes
            </button>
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