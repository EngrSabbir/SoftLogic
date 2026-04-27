<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100 py-10">
    <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-900">My Profile</h1>
            <p class="text-slate-600 text-sm">Update your personal information</p>
        </div>

        @if ($employee)
        <!-- PROFILE FORM -->
        <div class="bg-white rounded-2xl shadow border p-6 mb-6">

            @if (session()->has('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-700">
                {{ session('success') }}
            </div>
            @endif

            <form wire:submit="updateProfile" class="space-y-6">

                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                    <input type="text" wire:model="name" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Your full name">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                    <input type="email" wire:model="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="your@email.com">
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                    <input type="text" wire:model="phone" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="+1 (555) 000-0000">
                    @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Address -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Address</label>
                    <textarea wire:model="address" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Your address"></textarea>
                    @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Info Box -->
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-blue-700">
                        <strong>Note:</strong> You can only edit your own personal information. Other details like designation and department are managed by administrators.
                    </p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-semibold transition">
                    Save Changes
                </button>

            </form>

        </div>

        <!-- ADDITIONAL INFO (Read-only) -->
        <div class="bg-white rounded-2xl shadow border p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Additional Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
                    <p class="text-xs text-slate-600 uppercase tracking-wide mb-1">Designation</p>
                    <p class="text-lg font-semibold text-slate-900">
                        {{ $employee->designation?->name ?? 'Not Assigned' }}
                    </p>
                </div>

                <div class="p-4 bg-slate-50 rounded-lg border border-slate-200">
                    <p class="text-xs text-slate-600 uppercase tracking-wide mb-1">Department</p>
                    <p class="text-lg font-semibold text-slate-900">
                        {{ $employee->department?->name ?? 'Not Assigned' }}
                    </p>
                </div>

            </div>

            <p class="text-sm text-slate-600 mt-4">Contact your administrator to change designation or department.</p>
        </div>

        @else

        <!-- NO EMPLOYEE RECORD -->
        <div class="bg-white rounded-2xl shadow border p-8 text-center">
            <p class="text-red-600 font-semibold mb-2">No Employee Record Found</p>
            <p class="text-slate-600">Your user account is not linked to an employee record. Please contact your administrator.</p>
        </div>

        @endif

    </div>
</div>
