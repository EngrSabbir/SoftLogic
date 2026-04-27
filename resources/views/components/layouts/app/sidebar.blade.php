<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">

<head>
    @include('partials.head')
</head>

<body class="min-h-screen bg-white dark:bg-zinc-800">
    <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <a href="{{ route('dashboard') }}" class="me-5 flex items-center space-x-2 rtl:space-x-reverse" wire:navigate>
            <x-app-logo />
        </a>

        <flux:navlist variant="outline" :expandable="true">
            <flux:navlist.group :heading="__('Dashboard')" class="grid">
                <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                    wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
            </flux:navlist.group>

            @if (auth()->user()->isSuperAdmin())
                <flux:navlist.group expandable :heading="__('Companies')" class="grid">
                    <flux:navlist.item icon="building-office" :href="route('companies.index')"
                        :current="request()->routeIs('companies.index')" wire:navigate>{{ __('List of Company') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('companies.create')"
                        :current="request()->routeIs('companies.create')" wire:navigate>{{ __('Add Company') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            @if (auth()->user()->isSuperAdmin() ||
                    auth()->user()->isAdmin() ||
                    auth()->user()->isHrAdmin() ||
                    auth()->user()->isEmployee())
                <flux:navlist.group expandable :heading="__('Employees')" class="grid">
                    <flux:navlist.item icon="users" :href="route('employees.index')"
                        :current="request()->routeIs('employees.index')" wire:navigate>{{ __('List of Employees') }}
                    </flux:navlist.item>
                    @if (!auth()->user()->isEmployee())
                        <flux:navlist.item icon="plus-circle" :href="route('employees.create')"
                            :current="request()->routeIs('employees.create')" wire:navigate>{{ __('Add Employee') }}
                        </flux:navlist.item>
                    @endif
                </flux:navlist.group>
            @endif
            @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || auth()->user()->isHrAdmin())
                <flux:navlist.group expandable :heading="__('Departments')" class="grid">
                    <flux:navlist.item icon="briefcase" :href="route('departments.index')"
                        :current="request()->routeIs('departments.index')" wire:navigate>
                        {{ __('List of Departments') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('departments.create')"
                        :current="request()->routeIs('departments.create')" wire:navigate>{{ __('Add Department') }}
                    </flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group expandable :heading="__('Designations')" class="grid">
                    <flux:navlist.item icon="tag" :href="route('designations.index')"
                        :current="request()->routeIs('designations.index')" wire:navigate>
                        {{ __('List of Designations') }}</flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('designations.create')"
                        :current="request()->routeIs('designations.create')" wire:navigate>{{ __('Add Designation') }}
                    </flux:navlist.item>
                </flux:navlist.group>

                <flux:navlist.group expandable :heading="__('Contracts')" class="grid">
                    <flux:navlist.item icon="document-text" :href="route('contracts.index')"
                        :current="request()->routeIs('contracts.index')" wire:navigate>{{ __('List of Contracts') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('contracts.create')"
                        :current="request()->routeIs('contracts.create')" wire:navigate>{{ __('Add Contract') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            @if (auth()->user()->isSuperAdmin() ||
                    auth()->user()->isAdmin() ||
                    auth()->user()->isAccountAdmin() ||
                    auth()->user()->isEmployee())
                <flux:navlist.group expandable :heading="__('Payroll')" class="grid">
                    <flux:navlist.item icon="banknotes" :href="route('payrolls.index')"
                        :current="request()->routeIs('payrolls.index')" wire:navigate>{{ __('Payroll List') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('payrolls.index')"
                        :current="request()->routeIs('payrolls.show')" wire:navigate>{{ __('Generate Payroll') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            <flux:navlist.group expandable :heading="__('Attendance')" class="grid">
                @if (auth()->user()->isEmployee())
                    <form method="POST" action="{{ route('attendance.checkin') }}">
                        @csrf
                        <flux:navlist.item as="button" type="submit" icon="arrow-down-left" class="w-full">
                            {{ __('Check In') }}</flux:navlist.item>
                    </form>

                    <form method="POST" action="{{ route('attendance.checkout') }}">
                        @csrf
                        <flux:navlist.item as="button" type="submit" icon="arrow-up-right" class="w-full">
                            {{ __('Check Out') }}</flux:navlist.item>
                    </form>

                    <flux:navlist.item icon="clock" :href="route('attendance.index')"
                        :current="request()->routeIs('attendance.index')" wire:navigate>{{ __('My Attendance') }}
                    </flux:navlist.item>
                @else
                    <flux:navlist.item icon="clock" :href="route('attendance.index')"
                        :current="request()->routeIs('attendance.index')" wire:navigate>{{ __('Attendance') }}
                    </flux:navlist.item>
                @endif
            </flux:navlist.group>

            @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || auth()->user()->isHrAdmin() || auth()->user()->isEmployee())
                <flux:navlist.group expandable :heading="__('Leave Management')" class="grid">
                    <flux:navlist.item icon="calendar" :href="route('leaves.index')"
                        :current="request()->routeIs('leaves.index')" wire:navigate>{{ __('Leave Requests') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || auth()->user()->isHrAdmin())
                <flux:navlist.group expandable :heading="__('Shift Scheduling')" class="grid">
                    <flux:navlist.item icon="calendar-days" :href="route('shifts.index')"
                        :current="request()->routeIs('shifts.index')" wire:navigate>{{ __('Shifts') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('shifts.create')"
                        :current="request()->routeIs('shifts.create')" wire:navigate>{{ __('Create Shift') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="square-3-stack-3d" :href="route('shifts.templates.index')"
                        :current="request()->routeIs('shifts.templates.index')" wire:navigate>{{ __('Shift Templates') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="arrows-right-left" :href="route('shifts.swaps.index')"
                        :current="request()->routeIs('shifts.swaps.index')" wire:navigate>{{ __('Shift Swaps') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @elseif (auth()->user()->isEmployee())
                <flux:navlist.group expandable :heading="__('My Shifts')" class="grid">
                    <flux:navlist.item icon="calendar-days" :href="route('shifts.my-shifts')"
                        :current="request()->routeIs('shifts.my-shifts')" wire:navigate>{{ __('My Shifts') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="arrows-right-left" :href="route('shifts.swaps.index')"
                        :current="request()->routeIs('shifts.swaps.index')" wire:navigate>{{ __('Swap Requests') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            @if (auth()->user()->isSuperAdmin() ||
                    auth()->user()->isAdmin())
                <flux:navlist.group expandable :heading="__('User Management')" class="grid">
                    <flux:navlist.item icon="users" :href="route('users.index')"
                        :current="request()->routeIs('users.index')" wire:navigate>{{ __('All Users') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('users.create')"
                        :current="request()->routeIs('users.create')" wire:navigate>{{ __('Add User') }}
                    </flux:navlist.item>
                </flux:navlist.group>
            @endif

            @if (auth()->user()->isSuperAdmin())
                <flux:navlist.group expandable :heading="__('Permissions')" class="grid">
                    <flux:navlist.item icon="shield-check" :href="route('permissions.index')"
                        :current="request()->routeIs('permissions.index')" wire:navigate>{{ __('All Permissions') }}
                    </flux:navlist.item>
                    <flux:navlist.item icon="plus-circle" :href="route('permissions.create')"
                        :current="request()->routeIs('permissions.create')" wire:navigate>
                        {{ __('Create Permissions') }}</flux:navlist.item>
                </flux:navlist.group>
            @endif
            @if (session('error'))
                <p class="text-red-500 text-sm">{{ session('error') }}</p>
            @endif

        </flux:navlist>
        <flux:spacer />

        @if (auth()->user()->isSuperAdmin())
            <flux:dropdown>
                <flux:profile :name="App\Models\Company::find(session('company_id'))->name ?? 'No Company Selected'"
                    :initials="App\Models\Company::find(session('company_id'))->initials ?? 'N/A'"
                    icon:trailing="chevrons-up-down" data-test="sidebar-company-button">
                </flux:profile>
                @php
                    $allCompanies = \App\Models\Company::all();
                @endphp
                <flux:menu>
                    @forelse ($allCompanies as $company)
                        <flux:menu.radio.group>
                            @livewire('company-switch', ['company' => $company], key('company-switch-' . $company->id))
                        </flux:menu.radio.group>
                    @empty
                        <div class="px-3 py-2 text-sm text-zinc-500">
                            {{ __('No companies yet. Please create one.') }}
                        </div>
                        <flux:menu.item :href="route('companies.create')" icon="plus-circle" wire:navigate>
                            {{ __('Add Company') }}
                        </flux:menu.item>
                    @endforelse
                </flux:menu>
            </flux:dropdown>
        @else
            <flux:profile :name="App\Models\Company::find(session('company_id'))->name ?? 'No Company Selected'"
                :initials="App\Models\Company::find(session('company_id'))->initials ?? 'N/A'"
                data-test="sidebar-company-button">
            </flux:profile>
        @endif


        <!-- Desktop User Menu -->
        <flux:dropdown class="hidden lg:block" position="top" align="start">
            <flux:profile :name="auth()->user()->name" :initials="auth()->user()->initials()"
                icon:trailing="chevrons-up-down" data-test="sidebar-menu-button" />

            <flux:menu class="w-[220px]">
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full"
                        data-test="logout-button">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    <!-- Mobile User Menu -->
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <flux:dropdown position="top" align="end">
            <flux:profile :initials="auth()->user()->initials()" icon-trailing="chevron-down" />

            <flux:menu>
                <flux:menu.radio.group>
                    <div class="p-0 text-sm font-normal">
                        <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                            <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                <span
                                    class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white">
                                    {{ auth()->user()->initials() }}
                                </span>
                            </span>

                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                            </div>
                        </div>
                    </div>
                </flux:menu.radio.group>

                <flux:menu.separator />

                <flux:menu.radio.group>
                    <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}
                    </flux:menu.item>
                </flux:menu.radio.group>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full"
                        data-test="logout-button">
                        {{ __('Log Out') }}
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    {{ $slot }}

    @fluxScripts

    <script>
        // Handle exclusive expandable menu groups in sidebar
        function setupExclusiveMenus() {
            const sidebar = document.querySelector('body > flux\\:sidebar, [data-flux-sidebar]') ||
                           document.querySelector('flux\\:sidebar') ||
                           document.querySelector('[sticky][stashable]');

            if (!sidebar) {
                console.warn('Sidebar element not found');
                return;
            }

            // Get all details elements (expandable menu groups)
            const details = sidebar.querySelectorAll('details');

            if (details.length === 0) {
                console.warn('No details elements found in sidebar');
                return;
            }

            details.forEach(detail => {
                detail.addEventListener('click', function(e) {
                    if (e.target.tagName === 'DETAILS' || this === e.target) {
                        // Delay to let the toggle happen
                        setTimeout(() => {
                            if (this.open) {
                                details.forEach(otherDetail => {
                                    if (otherDetail !== this && otherDetail.open) {
                                        otherDetail.open = false;
                                    }
                                });
                            }
                        }, 0);
                    }
                });

                // Also listen to toggle event
                detail.addEventListener('toggle', function() {
                    if (this.open) {
                        details.forEach(otherDetail => {
                            if (otherDetail !== this && otherDetail.open) {
                                otherDetail.open = false;
                            }
                        });
                    }
                });
            });
        }

        // Run when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupExclusiveMenus);
        } else {
            setupExclusiveMenus();
        }

        // Also run after Alpine boots if it's present
        if (window.Alpine) {
            window.Alpine.nextTick(() => setupExclusiveMenus());
        }

        // And run after a delay for async components
        setTimeout(setupExclusiveMenus, 100);
        setTimeout(setupExclusiveMenus, 500);
        setTimeout(setupExclusiveMenus, 1000);

        // Re-setup on Livewire updates
        if (window.Livewire) {
            Livewire.hook('morph.updated', () => setupExclusiveMenus());
        }
    </script>

</body>

</html>
