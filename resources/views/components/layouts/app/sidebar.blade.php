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

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Dashboard')" class="grid">
                    <flux:navlist.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>{{ __('Dashboard') }}</flux:navlist.item>
                </flux:navlist.group>

                <!-- Employee Only Features -->
                @if (auth()->user()->isEmployee())
                    <flux:navlist.group expandable :heading="__('My Information')" class="grid">
                        <flux:navlist.item icon="user" :href="route('employee.profile')" :current="request()->routeIs('employee.profile')" wire:navigate>{{ __('My Profile') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Attendance')" class="grid">
                        <flux:navlist.item icon="check" :href="route('attendances.index')" :current="request()->routeIs('attendances.index')" wire:navigate>{{ __('My Attendance') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Leave Management')" class="grid">
                        <flux:navlist.item icon="list-bullet" :href="route('leave-requests.index')" :current="request()->routeIs('leave-requests.index')" wire:navigate>{{ __('My Leave Requests') }}</flux:navlist.item>
                        <flux:navlist.item icon="calendar-days" :href="route('leave-balances.index')" :current="request()->routeIs('leave-balances.index')" wire:navigate>{{ __('Leave Balance') }}</flux:navlist.item>
                    </flux:navlist.group>
                @else
                    <!-- Super Admin & Admin Only -->
                    @if (auth()->user()->isAdmin())
                        <flux:navlist.group expandable :heading="__('Users')" class="grid">
                            <flux:navlist.item icon="users" :href="route('users.index')" :current="request()->routeIs('users.index')" wire:navigate>{{ __('List of Users') }}</flux:navlist.item>
                            <flux:navlist.item icon="plus-circle" :href="route('users.create')" :current="request()->routeIs('users.create')" wire:navigate>{{ __('Add User') }}</flux:navlist.item>
                        </flux:navlist.group>

                        <flux:navlist.group expandable :heading="__('Companies')" class="grid">
                            <flux:navlist.item icon="building-office" :href="route('companies.index')" :current="request()->routeIs('companies.index')" wire:navigate>{{ __('List of Company') }}</flux:navlist.item>
                            <flux:navlist.item icon="plus-circle" :href="route('companies.create')" :current="request()->routeIs('companies.create')" wire:navigate>{{ __('Add Company') }}</flux:navlist.item>
                        </flux:navlist.group>
                    @endif

                    <!-- All Roles (Except Employee) -->
                    <flux:navlist.group expandable :heading="__('Employees')" class="grid">
                        <flux:navlist.item icon="users" :href="route('employees.index')" :current="request()->routeIs('employees.index')" wire:navigate>{{ __('List of Employees') }}</flux:navlist.item>
                        <flux:navlist.item icon="plus-circle" :href="route('employees.create')" :current="request()->routeIs('employees.create')" wire:navigate>{{ __('Add Employee') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Departments')" class="grid">
                        <flux:navlist.item icon="briefcase" :href="route('departments.index')" :current="request()->routeIs('departments.index')" wire:navigate>{{ __('List of Departments') }}</flux:navlist.item>
                        <flux:navlist.item icon="plus-circle" :href="route('departments.create')" :current="request()->routeIs('departments.create')" wire:navigate>{{ __('Add Department') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Designations')" class="grid">
                        <flux:navlist.item icon="tag" :href="route('designations.index')" :current="request()->routeIs('designations.index')" wire:navigate>{{ __('List of Designations') }}</flux:navlist.item>
                        <flux:navlist.item icon="plus-circle" :href="route('designations.create')" :current="request()->routeIs('designations.create')" wire:navigate>{{ __('Add Designation') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Contracts')" class="grid">
                        <flux:navlist.item icon="document-text" :href="route('contracts.index')" :current="request()->routeIs('contracts.index')" wire:navigate>{{ __('List of Contracts') }}</flux:navlist.item>
                        <flux:navlist.item icon="plus-circle" :href="route('contracts.create')" :current="request()->routeIs('contracts.create')" wire:navigate>{{ __('Add Contract') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <flux:navlist.group expandable :heading="__('Payroll')" class="grid">
                        <flux:navlist.item icon="banknotes" :href="route('payrolls.index')" :current="request()->routeIs('payrolls.index')" wire:navigate>{{ __('Payroll List') }}</flux:navlist.item>
                        <flux:navlist.item icon="plus-circle" :href="route('payrolls.index')" :current="request()->routeIs('payrolls.show')" wire:navigate>{{ __('Generate Payroll') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <!-- HR Admin Only -->
                    @if (auth()->user()->isHrAdmin())
                        <flux:navlist.group expandable :heading="__('Shifts')" class="grid">
                            <flux:navlist.item icon="clock" :href="route('shifts.index')" :current="request()->routeIs('shifts.index')" wire:navigate>{{ __('List of Shifts') }}</flux:navlist.item>
                            <flux:navlist.item icon="plus-circle" :href="route('shifts.create')" :current="request()->routeIs('shifts.create')" wire:navigate>{{ __('Add Shift') }}</flux:navlist.item>
                        </flux:navlist.group>

                        <flux:navlist.group expandable :heading="__('Shift Assignments')" class="grid">
                            <flux:navlist.item icon="user-group" :href="route('shift-assignments.index')" :current="request()->routeIs('shift-assignments.index')" wire:navigate>{{ __('List Assignments') }}</flux:navlist.item>
                            <flux:navlist.item icon="plus-circle" :href="route('shift-assignments.create')" :current="request()->routeIs('shift-assignments.create')" wire:navigate>{{ __('Assign Shift') }}</flux:navlist.item>
                        </flux:navlist.group>
                    @endif

                    <!-- Attendance Management -->
                    <flux:navlist.group expandable :heading="__('Attendance')" class="grid">
                        <flux:navlist.item icon="check" :href="route('attendances.index')" :current="request()->routeIs('attendances.index')" wire:navigate>{{ __('Attendance Records') }}</flux:navlist.item>
                    </flux:navlist.group>

                    <!-- Leave Management -->
                    <flux:navlist.group expandable :heading="__('Leave Management')" class="grid">
                        @if (auth()->user()->isHrAdmin())
                            <flux:navlist.item icon="calendar-days" :href="route('leave-types.index')" :current="request()->routeIs('leave-types.index')" wire:navigate>{{ __('Leave Types') }}</flux:navlist.item>
                        @endif
                        <flux:navlist.item icon="list-bullet" :href="route('leave-requests.index')" :current="request()->routeIs('leave-requests.index')" wire:navigate>{{ __('Leave Requests') }}</flux:navlist.item>
                        @if (auth()->user()->isHrAdmin())
                            <flux:navlist.item icon="chart-bar" :href="route('leave-balances.index')" :current="request()->routeIs('leave-balances.index')" wire:navigate>{{ __('Leave Balances') }}</flux:navlist.item>
                        @endif
                    </flux:navlist.group>
                @endif

                @if (session('error'))
                    <p class="text-red-500 text-sm">{{ session('error') }}</p>
                @endif

            </flux:navlist>
            <flux:spacer />

            @if(auth()->user()->role === 'super_admin')
            <flux:dropdown>
                <flux:profile
                    :name="App\Models\Company::find(session('company_id'))->name ?? 'No Company Selected'"
                    :initials="App\Models\Company::find(session('company_id'))->initials ?? 'N/A'"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-company-button">
                </flux:profile>
                @php
                    $allCompanies = \App\Models\Company::all();
                @endphp
                <flux:menu>
                    @forelse ($allCompanies as $company)
                    <flux:menu.radio.group>
                        @livewire('company-switch', ['company'=> $company], key('company-switch-'.$company->id))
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
            <div class="px-4 py-3 rounded-lg bg-slate-100 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700">
                <p class="text-xs text-slate-600 dark:text-zinc-400 uppercase tracking-wide mb-1">Current Company</p>
                <p class="font-semibold text-slate-900 dark:text-white">
                    {{ App\Models\Company::find(session('company_id'))->name ?? 'No Company Selected' }}
                </p>
                <p class="text-xs text-slate-500 dark:text-zinc-500 mt-1">Only Super Admin can switch companies</p>
            </div>
            @endif


            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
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
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="power" class="w-full" data-test="logout-button">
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
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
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
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="power" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
