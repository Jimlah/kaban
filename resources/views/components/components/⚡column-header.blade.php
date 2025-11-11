<?php

use Livewire\Component;
use App\Models\Column;
use Livewire\Attributes\Validate;

new class extends Component
{
    public Column $column;
    public bool $showEditModal = false;
    public bool $showMenu = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    public function mount()
    {
        $this->name = $this->column->name;
    }

    public function toggleMenu()
    {
        $this->showMenu = !$this->showMenu;
    }

    public function editColumn()
    {
        $this->showEditModal = true;
        $this->showMenu = false;
    }

    public function update()
    {
        $this->validate();

        $this->column->update([
            'name' => $this->name,
        ]);

        $this->showEditModal = false;

        $this->dispatch('column-updated');

        session()->flash('message', 'Column updated successfully!');
    }

    public function closeModal()
    {
        $this->name = $this->column->name;
        $this->showEditModal = false;
        $this->resetValidation();
    }

    public function deleteColumn()
    {
        $this->column->delete();

        $this->dispatch('column-deleted');

        session()->flash('message', 'Column deleted successfully!');
    }
};
?>

<div class="bg-white dark:bg-slate-800 rounded-t-2xl border border-slate-200/60 dark:border-slate-700/60 p-5 shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h3 class="font-semibold text-slate-900 dark:text-white text-base pl-10">
            {{ $column->name }}
            <span class="ml-2 inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300">
                {{ $column->cards->count() }}
            </span>
        </h3>
        <div class="relative">
            <button
                wire:click="toggleMenu"
                class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                </svg>
            </button>

            <!-- Dropdown Menu -->
            @if($showMenu)
                <div
                    class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-700 rounded-xl shadow-xl border border-slate-200 dark:border-slate-600 py-1 z-10 animate-fadeIn"
                    x-data
                    @click.outside="$wire.showMenu = false"
                >
                    <button
                        wire:click="editColumn"
                        class="w-full px-4 py-2.5 text-left text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 flex items-center transition-colors"
                    >
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Column
                    </button>
                    <button
                        wire:click="deleteColumn"
                        wire:confirm="Are you sure you want to delete this column? All cards in this column will also be deleted."
                        class="w-full px-4 py-2.5 text-left text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center transition-colors"
                    >
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Column
                    </button>
                </div>
            @endif
        </div>
    </div>

    <livewire:components.add-card-button :column="$column" :key="'add-card-'.$column->id" />

    <!-- Edit Modal -->
    @if($showEditModal)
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
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Column</h2>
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
                    <form wire:submit="update" class="space-y-4">
                        <!-- Name Field -->
                        <div>
                            <label for="edit-column-name-{{ $column->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Column Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="edit-column-name-{{ $column->id }}"
                                wire:model="name"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                placeholder="e.g., To Do, In Progress, Done"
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
                                Update Column
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
