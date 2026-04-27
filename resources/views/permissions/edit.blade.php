<x-layouts.app>
<div class="container mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-bold mb-4">Edit Permission: {{ $permission->name }}</h1>
        <a href="{{ route('permissions.index') }}" class="text-blue-600 hover:text-blue-900">&larr; Back to Permissions</a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong>Please fix the following errors:</strong>
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="name" class="block text-gray-700 font-bold mb-2">Permission Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $permission->name) }}" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                    placeholder="e.g., create_users, delete_employees">
                @error('name')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-bold mb-2">Description</label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('description') border-red-500 @enderror"
                    placeholder="What does this permission allow?">{{ old('description', $permission->description) }}</textarea>
                @error('description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-4">Assign to Roles *</label>
                <div class="space-y-3">
                    @foreach(['super_admin' => 'Super Admin', 'admin' => 'Admin', 'hr_admin' => 'HR Admin', 'account_admin' => 'Account Admin', 'employee' => 'Employee'] as $value => $label)
                        <label class="flex items-center">
                            <input type="checkbox" name="roles[]" value="{{ $value }}"
                                {{ in_array($value, old('roles', $assignedRoles)) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-gray-700">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="hidden" name="is_visible" value="0">
                    <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $permission->is_visible) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    <span class="ml-2 text-gray-700 font-bold">Make Permission Visible</span>
                </label>
            </div>

            <div class="mb-6">
                <label class="flex items-center">
                    <input type="hidden" name="is_bad" value="0">
                    <input type="checkbox" name="is_bad" value="1" {{ old('is_bad', $permission->is_bad) ? 'checked' : '' }}
                        class="rounded border-gray-300 text-orange-600 shadow-sm focus:border-orange-300 focus:ring focus:ring-orange-200 focus:ring-opacity-50">
                    <span class="ml-2 text-orange-700 font-bold">Mark as Bad Permission</span>
                </label>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded">
                    Update Permission
                </button>
                <a href="{{ route('permissions.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
</x-layouts.app>
