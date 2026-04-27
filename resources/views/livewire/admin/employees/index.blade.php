<div class="" id="employees-container">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div>
            <div>
                    <div>
                        <flux:heading size="xl" level="1">
                            {{ __('Employees') }}
                        </flux:heading>
                        <flux:subheading size="lg" class="mb-6">
                            {{ __('Manage your employee records here.') }}
                        </flux:subheading>
                        <flux:separator variant="subtle"/>
                    </div>
            </div>
        </div>
@if (auth()->user()->isSuperAdmin() ||  
        auth()->user()->isAdmin())
    <div class="mt-8 flex justify-between items-center mb-4 mt-4">
        <div class="w-full max-w-sm">
            <input
                type="text"
                wire:model.live="search"
                placeholder="{{ __('Search by employee...') }}"
                class="w-full px-4 py-2 rounded-lg border border-zinc-300 dark:border-zinc-700 dark:bg-zinc-800"
            >
        </div>
        <a href="{{ route('employees.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-6 py-3 text-white font-semibold rounded-lg shadow-lg transition-all duration-200 transform hover:shadow-xl hover:-translate-y-0.5" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                {{ __('Add Employee') }}
        </a>
    </div>
    @endif
<div class="mt-8">
        @if($this->employees->isEmpty())
            <div class="rounded-lg border border-zinc-200 bg-white p-8 text-center text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800">
                {{ __('No Employee found.') }}
            </div>
        @else
        <!-- Employees Table Card -->
        <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg overflow-hidden transition-colors duration-300">
            @if($this->employees->count())
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-slate-200 dark:divide-slate-700">
                        <thead class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-700 dark:to-slate-600 transition-colors duration-300">
                            <tr>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">#</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Employee Name') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Designation') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Email') }}</span>
                                </th>
                                <th class="px-6 py-4 text-left">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Phone') }}</span>
                                </th>
                                <th class="px-6 py-4 text-center">
                                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Actions') }}</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                            @forelse($this->employees as $employee)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors duration-150 group">
                                    <!-- Serial Number -->
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-semibold text-slate-900 dark:text-white">
                                            {{ $this->employees->firstItem() + $loop->index }}
                                        </div>
                                    </td>

                                    <!-- Employee Name -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br text-purple-700 from-blue-400 to-indigo-500 flex items-center justify-center text-purple-700 font-bold text-sm flex-shrink-0 shadow-sm">
                                                {{ substr($employee->name, 0, 1) }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ $employee->name }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Designation -->
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-3 py-1  text-xs bg-purple-50 dark:bg-purple-900/30 rounded-full border border-purple-200 dark:border-purple-700">
                                            <p class="text-sm text-purple-700 dark:text-purple-300 truncate">{{ $employee->designation->name ?? __('N/A') }}</p>
                                        </span>
                                    </td>

                                    <!-- Email -->
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600 dark:text-slate-400 break-all">{{ $employee->email ?? __('N/A') }}</p>
                                    </td>

                                    <!-- Phone -->
                                    <td class="px-6 py-4">
                                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ $employee->phone ?? __('N/A') }}</p>
                                    </td>

                                    <!-- Actions -->
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('employees.edit', $employee->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-blue-500 dark:bg-blue-600 text-white hover:bg-blue-600 dark:hover:bg-blue-700 transition-colors duration-150 shadow-sm" title="{{ __('Edit') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                </svg>
                                            </a>
                                   @if (auth()->user()->isSuperAdmin() ||  
                                        auth()->user()->isAdmin())
                                            <button wire:click="delete({{ $employee->id }})" wire:confirm="{{ __('Are you sure you want to delete this employee?') }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-500 dark:bg-red-600 text-white hover:bg-red-600 dark:hover:bg-red-700 transition-colors duration-150 shadow-sm" title="{{ __('Delete') }}">
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                         @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center justify-center gap-4">
                                            <div class="h-16 w-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                                                <svg class="h-8 w-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM15 20H9m6 0h.01M9 20H3v-2a6 6 0 0112 0v2z"></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('No Employees Yet') }}</h3>
                                                <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">{{ __('Start by adding your first employee to the system') }}</p>
                                            </div>
                                            <a href="{{ route('employees.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-4 py-2 text-white text-sm font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:shadow-lg hover:-translate-y-0.5 mt-4" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                </svg>
                                                {{ __('Add First Employee') }}
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($this->employees->hasPages())
                    <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 transition-colors duration-300">
                        {{ $this->employees->links() }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center justify-center gap-4">
                        <div class="h-16 w-16 rounded-full bg-slate-100 dark:bg-slate-700 flex items-center justify-center">
                            <svg class="h-8 w-8 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10a3 3 0 11-6 0 3 3 0 016 0zM15 20H9m6 0h.01M9 20H3v-2a6 6 0 0112 0v2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white">{{ __('No Employees Yet') }}</h3>
                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-2">{{ __('Start by adding your first employee to the system') }}</p>
                        </div>
                        <a href="{{ route('employees.create') }}" style="background-color: #428bca;" class="inline-flex items-center justify-center gap-2 px-4 py-2 text-white text-sm font-semibold rounded-lg shadow-md transition-all duration-200 transform hover:shadow-lg hover:-translate-y-0.5 mt-4" onmouseover="this.style.backgroundColor='#3878b4';" onmouseout="this.style.backgroundColor='#428bca';">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            {{ __('Add First Employee') }}
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </div>
    @endif

<script>
    // Initialize Dark/Light Mode Theme Toggle
    function initThemeToggle() {
        const toggle = document.getElementById('theme-toggle');
        const container = document.getElementById('employees-container');
        const sunIcon = toggle.querySelector('.sun-icon');
        const moonIcon = toggle.querySelector('.moon-icon');

        // Get saved theme or use system preference
        const savedTheme = localStorage.getItem('employees-theme');
        const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const isDark = savedTheme ? savedTheme === 'dark' : systemDark;

        // Apply initial theme
        applyTheme(isDark);

        // Toggle on button click
        toggle.addEventListener('click', () => {
            const isCurrentlyDark = container.classList.contains('dark');
            applyTheme(!isCurrentlyDark);
            localStorage.setItem('employees-theme', !isCurrentlyDark ? 'dark' : 'light');
        });

        function applyTheme(dark) {
            if (dark) {
                container.classList.add('dark');
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            } else {
                container.classList.remove('dark');
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }
        }
    }

    function initEmployeeColorUI(){
        document.querySelectorAll('[data-color]').forEach(container=>{
            const hex = (container.dataset.color || '#CBD5E1').trim();
            const swatch = container.querySelector('.color-swatch');
            const label = container.querySelector('.color-label');
            if(swatch) swatch.style.backgroundColor = hex;
            if(label) label.textContent = hex === '#CBD5E1' ? '{{ __('Default') }}' : hex;

            // compute contrast for label (light/dark)
            try{
                const c = hex.replace('#','');
                if(c.length === 3){
                    // expand short form
                    const r = parseInt(c[0]+c[0],16);
                    const g = parseInt(c[1]+c[1],16);
                    const b = parseInt(c[2]+c[2],16);
                    var lum = (0.2126*r + 0.7152*g + 0.0722*b)/255;
                } else if(c.length === 6){
                    const r = parseInt(c.substr(0,2),16);
                    const g = parseInt(c.substr(2,2),16);
                    const b = parseInt(c.substr(4,2),16);
                    var lum = (0.2126*r + 0.7152*g + 0.0722*b)/255;
                } else {
                    var lum = 1;
                }
                if(label) label.style.color = lum > 0.6 ? '#000' : '#fff';
            }catch(e){/* ignore parsing errors */}
        });

        // attach copy handlers
        document.querySelectorAll('.color-copy-btn').forEach(btn=>{
            if(btn.dataset.bound) return; btn.dataset.bound = '1';
            btn.addEventListener('click', async (e)=>{
                const hex = btn.getAttribute('data-hex') || (btn.closest('[data-color]')?.dataset.color) || '#CBD5E1';
                try{
                    await navigator.clipboard.writeText(hex);
                    const old = btn.innerHTML;
                    btn.innerHTML = '✓';
                    setTimeout(()=> btn.innerHTML = old, 900);
                }catch(err){
                    // fallback: select & prompt
                    alert('Copy: ' + hex);
                }
            });
        });
    }

    document.addEventListener('livewire:load', () => { initThemeToggle(); initEmployeeColorUI(); });
    document.addEventListener('DOMContentLoaded', () => { initThemeToggle(); initEmployeeColorUI(); });
    document.addEventListener('livewire:update', initEmployeeColorUI);
</script>

