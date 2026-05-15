<div class="min-h-screen bg-slate-50 py-10">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl p-8">

        <h1 class="text-2xl font-bold mb-6">Edit Payroll</h1>

        <!-- Employee -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Employee</label>
            <select wire:model="employee_id" class="w-full border rounded-lg p-2">
                <option value="">Select Employee</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}" @selected($emp->id === $employee_id)>{{ $emp->name }}</option>
                @endforeach
            </select>
            @error('employee_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Year & Month -->
        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium">Year</label>
                <input type="number" wire:model="year" class="w-full border rounded-lg p-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Month</label>
                <input type="number" wire:model="month" class="w-full border rounded-lg p-2">
            </div>
        </div>

        <!-- Salary Inputs -->
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div>
                <label>Basic Salary</label>
                <input type="number" wire:model.live="basic_salary" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label>Bonus</label>
                <input type="number" wire:model.live="bonus" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label>Deduction</label>
                <input type="number" wire:model.live="deduction" class="w-full border rounded-lg p-2">
            </div>
        </div>

        <!-- Net Salary -->
        <div class="mb-6 p-4 bg-green-50 rounded-lg border">
            <h2 class="text-lg font-semibold">
                Net Salary: {{ $net_salary }}
            </h2>
        </div>

        <!-- Button -->
        <button wire:click="save"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            Update Payroll
        </button>

    </div>
</div>
