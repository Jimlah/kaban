<?php

use Livewire\Component;
use App\Models\Board;
use App\Models\Column;
use Livewire\Attributes\Validate;

new class extends Component
{
    public Board $board;
    public bool $showModal = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    public function addColumn()
    {
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        // Get the next position
        $nextPosition = $this->board->columns()->max('position') + 1;

        Column::create([
            'board_id' => $this->board->id,
            'name' => $this->name,
            'position' => $nextPosition,
        ]);

        $this->reset(['name', 'showModal']);

        $this->dispatch('column-created');

        session()->flash('message', 'Column created successfully!');
    }

    public function closeModal()
    {
        $this->reset(['name', 'showModal']);
        $this->resetValidation();
    }
};
?>

<div>
    <!-- Trigger Button -->
    <button
        wire:click="addColumn"
        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors"
    >
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Add Column
    </button>

    <!-- Modal -->
    @if($showModal)
        <div
            class="fixed inset-0 z-50 overflow-y-auto"
            x-data
            x-init="document.body.style.overflow = 'hidden'"
            x-destroy="document.body.style.overflow = 'auto'"
        >
            <!-- Backdrop -->
            <div
                class="fixed inset-0 bg-black/50 transition-opacity"
                wire:click="closeModal"
            ></div>

            <!-- Modal Content -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full p-6"
                    @click.stop
                >
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Add New Column</h2>
                        <button
                            wire:click="closeModal"
                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Form -->
                    <form wire:submit="save" class="space-y-4">
                        <!-- Name Field -->
                        <div>
                            <label for="column-name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Column Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="column-name"
                                wire:model="name"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                placeholder="e.g., To Do, In Progress, Done"
                                autofocus
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end gap-3 pt-4">
                            <button
                                type="button"
                                wire:click="closeModal"
                                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition-colors"
                            >
                                Add Column
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
