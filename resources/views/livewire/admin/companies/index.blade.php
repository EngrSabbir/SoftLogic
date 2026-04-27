<div class="min-h-screen bg-gradient-to-b from-slate-50 to-slate-100/50 py-6 sm:py-8 lg:py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="h-12 w-12 sm:h-14 sm:w-14 rounded-lg bg-gradient-to-br from-indigo-600 to-indigo-700 flex items-center justify-center shadow-md">
                        <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m12 0h2m-2 0h-5m-9 0H3m2 0h5m4 0v-4a1 1 0 011-1h2a1 1 0 011 1v4m-6 0h6" />
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">
                            {{ __('Companies') }}
                        </h1>
                        <p class="text-sm text-slate-600 mt-1">
                            {{ __('Manage your company records here.') }}
                        </p>
                    </div>
                </div>

                <div>
                    <a href="{{ route('companies.create') }}"
                        class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white py-3 px-5 rounded-xl font-semibold transition shadow-lg">
                        Create Company
                    </a>
                </div>

            </div>
        </div>

        <!-- Status Row -->
        <div class="mb-6 flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm text-slate-600">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>{{ __('Active Companies') }}</span>
            </div>
        </div>

        <hr class="border-slate-200 mb-6"/>

        <!-- Table -->
        @if($companies->count())
        <div class="overflow-x-auto rounded-lg border border-slate-200 shadow-sm bg-white">
            <table class="w-full border-collapse">

                <thead>
                    <tr class="bg-slate-100 border-b border-slate-200">
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase">{{ __('SN') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase">{{ __('Company Name') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase">{{ __('Status') }}</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-slate-700 uppercase">{{ __('Employees') }}</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-slate-700 uppercase">{{ __('Actions') }}</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($companies as $key => $company)
                    <tr class="hover:bg-slate-50 transition">

                        <!-- SN -->
                        <td class="px-6 py-4">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                {{ $key + 1 }}
                            </span>
                        </td>

                        <!-- Name -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="h-9 w-9 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold uppercase text-xs">
                                    {{ \Illuminate\Support\Str::substr($company->name, 0, 2) }}
                                </div>
                                <div class="font-semibold text-slate-900">
                                    {{ $company->name }}
                                </div>
                            </div>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">
                            <button
                                type="button"
                                class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold transition border
                                {{ $company->is_active ? 'bg-emerald-100 text-emerald-700 border-emerald-200 hover:bg-emerald-200' : 'bg-amber-100 text-amber-700 border-amber-200 hover:bg-amber-200' }}"
                                onclick="Livewire.dispatch('toggleCompanyStatus', { id: {{ $company->id }} })">

                                <span class="h-2 w-2 rounded-full {{ $company->is_active ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>

                                {{ $company->is_active ? __('Active') : __('Inactive') }}
                            </button>
                        </td>

                        <!-- Employees -->
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                                {{ $company->employees_count ?? 0 }} {{ __('employees') }}
                            </span>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{ route('companies.edit', $company->id) }}"
                                   class="px-3 py-2 text-xs font-semibold rounded-lg bg-blue-100 text-blue-700 hover:bg-blue-200 transition">
                                    Edit
                                </a>

                                <button
                                    onclick="if(confirm('{{ __('Delete this company?') }}')) { Livewire.dispatch('deleteCompany', { id: {{ $company->id }} }) }"
                                    class="px-3 py-2 text-xs font-semibold rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                    Delete
                                </button>

                            </div>
                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-10 text-slate-500">
                            {{ __('No companies found.') }}
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $companies->links() }}
        </div>

        @else
        <div class="text-center py-12 px-6 border border-dashed border-slate-200 rounded-xl bg-white">
            <p class="text-slate-500 font-medium">{{ __('No companies found.') }}</p>
        </div>
        @endif

    </div>
</div>