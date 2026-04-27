<x-layouts.app>
    <div class="p-6 max-w-2xl mx-auto">
        <h1 class="text-2xl sm:text-3xl font-bold mb-6 dark:text-white">Edit User</h1>

        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @error('name')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @error('email')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Role</label>
                    <select name="role" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="employee" {{ $user->role === 'employee' ? 'selected' : '' }}>Employee</option>
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="hr_admin" {{ $user->role === 'hr_admin' ? 'selected' : '' }}>HR Admin</option>
                        <option value="account_admin" {{ $user->role === 'account_admin' ? 'selected' : '' }}>Account Admin</option>
                        @if(auth()->user()->isSuperAdmin())
                            <option value="super_admin" {{ $user->role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                        @endif
                    </select>
                    @error('role')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                @if(auth()->user()->isSuperAdmin())
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Companies</label>
                    <select name="companies[]" multiple class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ in_array($company->id, $userCompanies) ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('companies')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Hold Ctrl (or Cmd on Mac) to select multiple companies</p>
                </div>
                @endif

                <div class="mt-6 flex gap-3">
                    <button type="submit" class="flex-1 px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 font-medium">Update User</button>
                    <a href="{{ route('users.index') }}" class="flex-1 px-4 py-2 bg-gray-200 dark:bg-zinc-800 text-gray-800 dark:text-white rounded hover:bg-gray-300 text-center">Cancel</a>
                </div>
            </form>
        </div>

        <!-- Password Reset Section -->
        <div class="bg-white dark:bg-zinc-900 rounded-lg shadow p-6 mt-6">
            <h2 class="text-xl font-bold mb-4 dark:text-white">Reset Password</h2>
            <form method="POST" action="{{ route('users.resetPassword', $user->id) }}">
                @csrf
                @method('PUT')
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Set a new password for this user.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">New Password</label>
                        <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @error('password')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-600 rounded-lg bg-white dark:bg-zinc-800 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        @error('password_confirmation')
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="mt-4 flex gap-3">
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-700 font-medium">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
