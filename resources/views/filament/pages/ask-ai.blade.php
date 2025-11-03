<x-filament-panels::page class="flex flex-col h-full">
    <!-- Stunning Header with vibrant gradient and new features -->
    <div class="flex items-center justify-between bg-gradient-to-r from-violet-600 via-fuchsia-600 to-rose-500 text-white px-6 py-4 rounded-xl shadow-2xl mb-6 backdrop-blur-sm">
        <div class="flex items-center space-x-4">
            <div class="bg-white/30 p-4 rounded-2xl shadow-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.97-4.477 9-10 9-1.237 0-2.415-.227-3.482-.639l-4.29 1.144a.75.75 0 01-.918-.918l1.144-4.29A8.962 8.962 0 013 12c0-4.97 4.477-9 10-9s10 4.03 10 9z" />
                </svg>
            </div>
            <div>
                <span class="font-bold text-3xl bg-clip-text text-transparent bg-gradient-to-r from-cyan-300 via-blue-300 to-purple-300">Ask AI</span>
                <p class="text-sm text-cyan-100">Your intelligent assistant</p>
            </div>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Dark Mode Toggle -->
            <button id="darkModeToggle" class="p-2 rounded-full bg-white/20 hover:bg-white/30 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
            </button>
            
            <!-- Settings Button -->
            <button class="p-2 rounded-full bg-white/20 hover:bg-white/30 transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </button>
            
            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white/30 backdrop-blur-sm">
                <span class="w-3 h-3 bg-emerald-300 rounded-full mr-2 animate-pulse shadow-lg"></span>
                Online
            </span>
            <div class="w-4 h-4 rounded-full bg-gradient-to-r from-emerald-400 to-cyan-400 animate-pulse shadow-xl"></div>
        </div>
    </div>
    
    <!-- Vibrant Conversation Area with new features -->
    <div class="flex-1 overflow-y-auto pr-2 space-y-6 mb-4 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 dark:from-gray-900 dark:via-violet-900/30 dark:to-pink-900/30 rounded-2xl p-6 shadow-2xl">
        <!-- Typing Indicator -->
        @if($isTyping ?? false)
        <div class="flex items-start space-x-3 mb-4">
            <div class="bg-gradient-to-r from-white to-gray-50 dark:from-gray-800 dark:to-gray-700/90 text-gray-900 dark:text-gray-100 rounded-2xl px-6 py-5 shadow-xl backdrop-blur-sm">
                <div class="flex space-x-2">
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0ms;"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 150ms;"></div>
                    <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 300ms;"></div>
                </div>
            </div>
        </div>
        @endif
        
        @forelse($conversation as $index => $message)
            @php $isUser = $message['type'] === 'user'; @endphp
            <div class="flex flex-col {{ $isUser ? 'items-end' : 'items-start' }}" wire:key="msg-{{ $index }}">
                <span class="text-xs text-gray-700 dark:text-gray-300 mb-2 px-4 py-1.5 rounded-full bg-white/90 dark:bg-gray-800/90 shadow-md">
                    {{ $isUser ? 'You' : 'Assistant' }} • {{ $message['timestamp'] }}
                </span>
                <div class="{{ $isUser ? 'bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-br-none shadow-2xl' : 'bg-gradient-to-r from-white to-gray-50 dark:from-gray-800 dark:to-gray-700/90 text-gray-900 dark:text-gray-100 rounded-bl-none shadow-xl' }} rounded-2xl px-6 py-5 max-w-[85%] relative backdrop-blur-sm">
                    <div class="prose prose-sm dark:prose-invert max-w-none">
                        {!! Str::of($message['content'])
                            ->markdown([
                                'html_input' => 'allow',
                                'allow_unsafe_links' => false,
                            ]) !!}
                    </div>
                    
                    <!-- Message Actions -->
                    <div class="flex items-center space-x-2 mt-3">
                        @unless($isUser)
                            <pre id="copy-{{ $index }}" class="sr-only whitespace-pre-wrap">{{ $message['content'] }}</pre>
                            <button
                                type="button"
                                class="text-xs px-3 py-1.5 rounded-lg bg-gradient-to-r from-cyan-500 to-blue-500 text-white hover:from-cyan-600 hover:to-blue-600 active:scale-95 transition-all shadow-md"
                                data-copy-target="copy-{{ $index }}"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                Copy
                            </button>
                            
                            <!-- Reaction Buttons -->
                            <div class="flex space-x-1">
                                <button class="reaction-btn p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all" data-reaction="👍" data-message="{{ $index }}">
                                    👍
                                </button>
                                <button class="reaction-btn p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all" data-reaction="👎" data-message="{{ $index }}">
                                    👎
                                </button>
                                <button class="reaction-btn p-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all" data-reaction="❤️" data-message="{{ $index }}">
                                    ❤️
                                </button>
                            </div>
                        @endunless
                        
                        @if($isUser)
                            <!-- Edit/Delete for user messages -->
                            <button class="text-xs px-3 py-1.5 rounded-lg bg-gradient-to-r from-amber-500 to-orange-500 text-white hover:from-amber-600 hover:to-orange-600 active:scale-95 transition-all shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>
                            <button class="text-xs px-3 py-1.5 rounded-lg bg-gradient-to-r from-red-500 to-rose-500 text-white hover:from-red-600 hover:to-rose-600 active:scale-95 transition-all shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        @endif
                    </div>
                </div>
                
                <!-- Reactions Display -->
                <div id="reactions-{{ $index }}" class="flex space-x-1 mt-1"></div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center text-gray-700 dark:text-gray-300 py-20">
                <div class="bg-gradient-to-r from-cyan-400 via-blue-500 to-purple-500 p-10 rounded-full mb-10 shadow-2xl border-4 border-white/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-28 h-28 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                    </svg>
                </div>
                <h3 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">How can I help you today?</h3>
                <p class="text-gray-800 dark:text-gray-300 text-center max-w-lg text-lg">Ask me anything and I'll do my best to assist you with accurate and helpful information!</p>
                
                <!-- Quick Start Suggestions -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-3 max-w-2xl">
                    <button class="suggestion-btn px-4 py-3 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-all text-left">
                        <span class="font-medium text-gray-800 dark:text-gray-200">Explain quantum computing</span>
                    </button>
                    <button class="suggestion-btn px-4 py-3 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-all text-left">
                        <span class="font-medium text-gray-800 dark:text-gray-200">Write a poem about AI</span>
                    </button>
                    <button class="suggestion-btn px-4 py-3 bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-lg transition-all text-left">
                        <span class="font-medium text-gray-800 dark:text-gray-200">Help me plan a trip</span>
                    </button>
                </div>
            </div>
        @endforelse
    </div>
    
    <!-- Beautiful Input Form with improved microphone button -->
    <div class="sticky bottom-0 bg-gradient-to-r from-white to-gray-50 dark:from-gray-900 dark:to-gray-800 pt-6 pb-4 rounded-t-2xl shadow-2xl backdrop-blur-sm">
        <x-filament-panels::form wire:submit="ask" id="ask-form" class="mt-3">
            <div class="flex space-x-4">
                <div class="flex-1">
                    <div class="relative">
                        {{ $this->form }}
                        <!-- Improved Voice Input Button with better positioning -->
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <button id="voiceBtn" type="button" class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-all mr-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                </svg>
                            </button>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col space-y-3">
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="h-full px-10 py-5 rounded-full bg-gradient-to-r from-violet-600 via-fuchsia-600 to-rose-500 text-white font-bold shadow-2xl hover:opacity-90 active:scale-95 transition-all transform flex items-center justify-center"
                    >
                        <span wire:loading.remove wire:target="ask" class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 mr-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Send
                        </span>
                        <span wire:loading wire:target="ask">
                            <svg class="animate-spin h-7 w-7" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                    </button>
                    @if(count($conversation) > 0)
                        <button
                            type="button"
                            wire:click="clearConversation"
                            class="h-full px-10 py-5 rounded-full bg-gradient-to-r from-gray-300 via-gray-400 to-gray-500 text-gray-800 font-bold shadow-xl hover:from-gray-400 hover:to-gray-600 active:scale-95 transition-all dark:from-gray-700 dark:via-gray-600 dark:to-gray-500 dark:text-gray-200"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 inline mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Clear
                        </button>
                    @endif
                </div>
            </div>
        </x-filament-panels::form>
        <div class="text-center mt-4 text-sm text-gray-700 dark:text-gray-400 font-semibold">
            Press Enter to send, Shift+Enter for new line
        </div>
    </div>
    
    <!-- Enhanced Scripts with new features -->
    <script>
        // Dark Mode Toggle
        const darkModeToggle = document.getElementById('darkModeToggle');
        const html = document.documentElement;
        
        // Check for saved dark mode preference or default to light mode
        const currentTheme = localStorage.getItem('theme') || 'light';
        if (currentTheme === 'dark') {
            html.classList.add('dark');
        }
        
        darkModeToggle.addEventListener('click', () => {
            html.classList.toggle('dark');
            const theme = html.classList.contains('dark') ? 'dark' : 'light';
            localStorage.setItem('theme', theme);
        });
        
        // Voice Input with improved styling
        const voiceBtn = document.getElementById('voiceBtn');
        const textarea = document.querySelector("textarea[name='data[question]']") || 
                         document.querySelector("textarea[data-question]") || 
                         document.querySelector(".filament-forms textarea") ||
                         document.querySelector("textarea");
        
        if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            const recognition = new SpeechRecognition();
            
            recognition.continuous = false;
            recognition.interimResults = false;
            recognition.lang = 'en-US';
            
            voiceBtn.addEventListener('click', () => {
                recognition.start();
                voiceBtn.classList.add('bg-red-500', 'text-white');
                voiceBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 10a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z" /></svg>';
            });
            
            recognition.onresult = (event) => {
                const transcript = event.results[0][0].transcript;
                textarea.value = transcript;
                textarea.focus();
                voiceBtn.classList.remove('bg-red-500', 'text-white');
                voiceBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>';
            };
            
            recognition.onerror = (event) => {
                console.error('Speech recognition error', event.error);
                voiceBtn.classList.remove('bg-red-500', 'text-white');
                voiceBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>';
            };
        } else {
            voiceBtn.style.display = 'none';
        }
        
        // Message Reactions
        const reactions = {};
        
        document.addEventListener('click', (e) => {
            if (e.target.closest('.reaction-btn')) {
                const btn = e.target.closest('.reaction-btn');
                const reaction = btn.getAttribute('data-reaction');
                const messageId = btn.getAttribute('data-message');
                
                if (!reactions[messageId]) {
                    reactions[messageId] = {};
                }
                
                if (reactions[messageId][reaction]) {
                    delete reactions[messageId][reaction];
                } else {
                    reactions[messageId][reaction] = true;
                }
                
                updateReactionsDisplay(messageId);
            }
        });
        
        function updateReactionsDisplay(messageId) {
            const container = document.getElementById(`reactions-${messageId}`);
            container.innerHTML = '';
            
            if (reactions[messageId]) {
                Object.keys(reactions[messageId]).forEach(reaction => {
                    const span = document.createElement('span');
                    span.className = 'px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded-full text-xs';
                    span.textContent = reaction;
                    container.appendChild(span);
                });
            }
        }
        
        // Quick Start Suggestions
        document.addEventListener('click', (e) => {
            if (e.target.closest('.suggestion-btn')) {
                const btn = e.target.closest('.suggestion-btn');
                const text = btn.querySelector('span').textContent;
                textarea.value = text;
                textarea.focus();
            }
        });
        
        // Original functionality remains
        document.addEventListener('keydown', function (e) {
            if (!textarea) return;
            
            if (e.key === 'Enter' && !e.shiftKey && document.activeElement === textarea) {
                e.preventDefault();
                
                const form = document.getElementById('ask-form') || 
                             document.querySelector('form[wire\\:submit="ask"]') ||
                             textarea.closest('form');
                
                if (form) {
                    form.dispatchEvent(new Event('submit', { 
                        cancelable: true, 
                        bubbles: true,
                        composed: true 
                    }));
                    
                    if (window.Livewire) {
                        window.Livewire.find(form.closest('[wire\\:id]')?.getAttribute('wire:id'))?.call('ask');
                    }
                }
            }
        });
        
        // Copy functionality
        async function copyText(text) {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.setAttribute('readonly', '');
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                }
                return true;
            } catch (e) {
                console.error('Copy failed:', e);
                return false;
            }
        }
        
        document.addEventListener('click', async (e) => {
            const btn = e.target.closest('[data-copy-target]');
            if (!btn) return;
            const id = btn.getAttribute('data-copy-target');
            const src = document.getElementById(id);
            const text = src ? src.textContent : '';
            
            btn.disabled = true;
            const originalHTML = btn.innerHTML;
            
            try {
                const success = await copyText(text);
                if (success) {
                    btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>Copied!';
                    btn.classList.add('bg-gradient-to-r', 'from-emerald-500', 'to-teal-500');
                } else {
                    throw new Error('Copy failed');
                }
            } catch (err) {
                btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>Failed';
                btn.classList.add('bg-gradient-to-r', 'from-rose-500', 'to-pink-500');
            }
            
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('bg-gradient-to-r', 'from-emerald-500', 'to-teal-500', 'from-rose-500', 'to-pink-500');
                btn.disabled = false;
            }, 2000);
        });
        
        // Message animations
        document.addEventListener('livewire:load', function() {
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.addedNodes.length) {
                        mutation.addedNodes.forEach(function(node) {
                            if (node.nodeType === 1 && node.classList.contains('flex')) {
                                node.style.opacity = '0';
                                node.style.transform = 'translateY(15px)';
                                setTimeout(() => {
                                    node.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                                    node.style.opacity = '1';
                                    node.style.transform = 'translateY(0)';
                                }, 10);
                            }
                        });
                    }
                });
            });
            
            const conversationContainer = document.querySelector('.flex-1.overflow-y-auto');
            if (conversationContainer) {
                observer.observe(conversationContainer, { childList: true });
            }
        });
        
        console.log('✨ Enhanced chat interface loaded successfully');
    </script>
</x-filament-panels::page>