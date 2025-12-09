<div>
        <flux:heading size="xl" level="1">
            {{ __('Departments') }}
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
            {{ __('Manage your department records here.') }}
        </flux:subheading>
        <flux:separator variant="subtle"/>
<div class="mt-6">
    <div class="mb-6 flex justify-between items-center">
        <h3 class="text-lg font-semibold">{{ __('Department List') }}</h3>
        <flux:button href="{{ route('departments.create') }}" variant="primary">
            {{ __('Add Department') }}
        </flux:button>
    </div>

    @if ($departments->count())
        <table class="w-full border-collapse border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border border-gray-300 px-4 py-2 text-left">{{ __('Name') }}</th>
                    <th class="border border-gray-300 px-4 py-2 text-left">{{ __('Description') }}</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">{{ __('Actions') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-300">
                @foreach ($departments as $department)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2">{{ $department->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $department->description ?? '-' }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <flux:button href="{{ route('departments.edit', $department->id) }}" size="sm" variant="subtle">
                                {{ __('Edit') }}
                            </flux:button>
                            <flux:button wire:click="delete({{ $department->id }})" size="sm" variant="danger">
                                {{ __('Delete') }}
                            </flux:button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="text-center py-8 text-gray-500">
            {{ __('No departments found.') }}
        </div>
    @endif
</div>
