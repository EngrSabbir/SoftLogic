<div>
    @if($company_name)
        <flux:heading size="lg" level="1">{{ __('Company Information') }}</flux:heading>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <!-- Company Logo -->
            <div class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-zinc-300 p-6 dark:border-zinc-600">
                <img src="{{ $company_logo }}" alt="{{ $company_name }}" class="h-24 w-24 rounded-lg object-cover">
                <p class="mt-2 text-sm text-zinc-500 dark:text-zinc-400">{{ __('Company Logo') }}</p>
            </div>

            <!-- Company Details -->
            <div class="lg:col-span-2 space-y-4">
                <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                    <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __('Company Name') }}</p>
                    <p class="mt-1 text-lg font-semibold text-zinc-900 dark:text-white">{{ $company_name }}</p>
                </div>

                <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                    <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</p>
                    <p class="mt-1 text-sm text-zinc-900 dark:text-white">
                        <a href="mailto:{{ $company_email }}" class="text-blue-600 hover:underline dark:text-blue-400">
                            {{ $company_email }}
                        </a>
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                    <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __('Website') }}</p>
                    <p class="mt-1 text-sm text-zinc-900 dark:text-white">
                        @if($company_website)
                            <a href="{{ $company_website }}" target="_blank" class="text-blue-600 hover:underline dark:text-blue-400">
                                {{ $company_website }}
                            </a>
                        @else
                            <span class="text-zinc-500 dark:text-zinc-400">{{ __('Not provided') }}</span>
                        @endif
                    </p>
                </div>

                <div class="rounded-lg bg-zinc-50 p-4 dark:bg-zinc-800">
                    <p class="text-xs uppercase tracking-wide text-zinc-500 dark:text-zinc-400">{{ __('Status') }}</p>
                    <div class="mt-1 flex items-center gap-2">
                        @if($company_is_active)
                            <flux:badge color="green" size="sm">{{ __('Active') }}</flux:badge>
                        @else
                            <flux:badge color="red" size="sm">{{ __('Inactive') }}</flux:badge>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="mt-8">
            <flux:heading size="md" level="2">{{ __('Company Statistics') }}</flux:heading>
            <div class="mt-4 grid gap-4 grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Departments') }}</p>
                    <p class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">
                        {{ $departments_count }}
                    </p>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Users') }}</p>
                    <p class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">
                        {{ $users_count }}
                    </p>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Employees') }}</p>
                    <p class="mt-1 text-2xl font-bold text-zinc-900 dark:text-white">
                        {{ $employees_count }}
                    </p>
                </div>

                <div class="rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
                    <p class="text-sm text-zinc-600 dark:text-zinc-400">{{ __('Created') }}</p>
                    <p class="mt-1 text-sm font-semibold text-zinc-900 dark:text-white">
                        {{ $company_created_at->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    @else
        <div class="mt-6 rounded-lg border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-800">
            <p class="text-center text-zinc-600 dark:text-zinc-400">{{ __('Company information not available') }}</p>
        </div>
    @endif
</div>
