<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 dark:from-slate-900 dark:to-slate-800 py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-3xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mb-2">Request Shift Swap</h1>
            <p class="text-slate-600 dark:text-slate-400">Swap your scheduled shift with another employee</p>
        </div>

        <!-- Current Shift Card -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 p-6 rounded-lg border-2 border-blue-200 dark:border-blue-700 mb-8">
            <h3 class="font-semibold text-blue-900 dark:text-blue-100 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v2h16V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h12a1 1 0 100-2H6z" clip-rule="evenodd"></path></svg>
                Your Current Shift
            </h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white dark:bg-blue-700 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase mb-1">Date</p>
                    <p class="font-bold text-blue-900 dark:text-white text-lg">{{ $shift->shift_date->format('M d') }}</p>
                    <p class="text-xs text-blue-600 dark:text-blue-300">{{ $shift->shift_date->format('Y') }}</p>
                </div>
                <div class="bg-white dark:bg-blue-700 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase mb-1">Time</p>
                    <p class="font-bold text-blue-900 dark:text-white text-lg">{{ $shift->start_time }}</p>
                    <p class="text-xs text-blue-600 dark:text-blue-300">-{{ $shift->end_time }}</p>
                </div>
                <div class="bg-white dark:bg-blue-700 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase mb-1">Duration</p>
                    <p class="font-bold text-blue-900 dark:text-white">{{ number_format($shift->getDurationInHours(), 1) }}h</p>
                </div>
                <div class="bg-white dark:bg-blue-700 p-4 rounded-lg">
                    <p class="text-xs font-semibold text-blue-700 dark:text-blue-200 uppercase mb-1">Type</p>
                    <p class="font-bold text-blue-900 dark:text-white capitalize">{{ $shift->shift_type }}</p>
                </div>
            </div>
        </div>

        <!-- Swap Request Form -->
        <form wire:submit="submit" class="bg-white dark:bg-slate-800 rounded-lg shadow-md p-8 space-y-6">
            <!-- Available Shifts -->
            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-4">
                    Select a shift to swap with <span class="text-red-500">*</span>
                </label>

                @if($availableShifts->count())
                    <div class="space-y-3 p-4 border-2 border-slate-200 dark:border-slate-600 rounded-lg bg-slate-50 dark:bg-slate-700 max-h-96 overflow-y-auto">
                        @foreach($availableShifts as $availableShift)
                            <label class="flex items-start gap-4 p-4 bg-white dark:bg-slate-800 rounded-lg border-2 border-slate-200 dark:border-slate-600 hover:border-blue-400 dark:hover:border-blue-500 cursor-pointer transition">
                                <input type="radio" value="{{ $availableShift->id }}" wire:model="targetShiftId" class="w-5 h-5 mt-1 rounded text-blue-600 cursor-pointer flex-shrink-0" >
                                <div class="flex-1 min-w-0">
                                    <p class="font-semibold text-slate-900 dark:text-white">
                                        {{ $availableShift->employee->name }}
                                    </p>
                                    <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                        <span class="font-mono">{{ $availableShift->start_time }}-{{ $availableShift->end_time }}</span>
                                        <span class="mx-2">•</span>
                                        {{ $availableShift->shift_date->format('M d, Y') }}
                                    </p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                                        {{ number_format($availableShift->getDurationInHours(), 1) }}h • {{ ucfirst($availableShift->shift_type) }} shift
                                    </p>
                                </div>
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 font-semibold flex-shrink-0">
                                    Available
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('targetShiftId')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                @else
                    <div class="p-8 text-center bg-slate-50 dark:bg-slate-700 rounded-lg border-2 border-dashed border-slate-300 dark:border-slate-600">
                        <svg class="w-12 h-12 mx-auto text-slate-400 dark:text-slate-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-slate-600 dark:text-slate-400 font-medium">No other shifts available to swap with on this date</p>
                    </div>
                @endif
            </div>

            <!-- Reason -->
            <div>
                <label class="block text-sm font-semibold text-slate-900 dark:text-white mb-3">
                    Reason for swap <span class="text-red-500">*</span>
                </label>
                <textarea wire:model="reason" rows="5" placeholder="Tell us why you want to swap this shift... (personal reason, schedule conflict, etc.)"
                    class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-slate-700 dark:text-white transition text-base"></textarea>
                @error('reason')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex gap-4 pt-6 border-t border-slate-200 dark:border-slate-700">
                @if($availableShifts->count())
                    <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition transform hover:scale-105 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m0 0l4 4m10-4v12m0 0l4-4m0 0l-4-4"></path>
                        </svg>
                        Submit Swap Request
                    </button>
                @endif
                <a href="{{ route('shifts.my-shifts') }}" class="flex-1 px-6 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-900 dark:text-white font-semibold rounded-lg transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
