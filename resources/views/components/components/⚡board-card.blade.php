<?php

use Livewire\Component;
use App\Models\Board;
use Livewire\Attributes\Validate;

new class extends Component
{
    public Board $board;

    public bool $showEditModal = false;
    public bool $showMenu = false;

    #[Validate('required|string|max:255')]
    public string $name = '';

    #[Validate('nullable|string|max:1000')]
    public string $description = '';

    public function mount()
    {
        $this->name = $this->board->name;
        $this->description = $this->board->description ?? '';
    }

    public function toggleMenu()
    {
        $this->showMenu = !$this->showMenu;
    }

    public function editBoard()
    {
        $this->showEditModal = true;
        $this->showMenu = false;
    }

    public function update()
    {
        $this->validate();

        $this->board->update([
            'name' => $this->name,
            'description' => $this->description,
        ]);

        $this->showEditModal = false;

        $this->dispatch('board-updated');

        session()->flash('message', 'Board updated successfully!');
    }

    public function closeModal()
    {
        $this->name = $this->board->name;
        $this->description = $this->board->description ?? '';
        $this->showEditModal = false;
        $this->resetValidation();
    }

    public function deleteBoard()
    {
        $this->board->delete();

        $this->dispatch('board-deleted');

        session()->flash('message', 'Board deleted successfully!');
    }
};
?>

<div class="group relative bg-white dark:bg-slate-800 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-200/60 dark:border-slate-700/60 overflow-hidden card-hover">
    <!-- Gradient Accent -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-linear-to-r from-indigo-500 via-purple-500 to-pink-500"></div>

    <!-- Board Header -->
    <div class="p-6">
        <div class="flex items-start justify-between mb-4">
            <div class="grow min-w-0">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white truncate mb-1">
                    {{ $board->name }}
                </h3>
                @if($board->description)
                    <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2">
                        {{ $board->description }}
                    </p>
                @endif
            </div>
            <div class="ml-4 shrink-0 relative">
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
                            wire:click="editBoard"
                            class="w-full px-4 py-2.5 text-left text-sm text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-600 flex items-center transition-colors"
                        >
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit Board
                        </button>
                        <button
                            wire:click="deleteBoard"
                            wire:confirm="Are you sure you want to delete this board? This action cannot be undone."
                            class="w-full px-4 py-2.5 text-left text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 flex items-center transition-colors"
                        >
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete Board
                        </button>
                    </div>
                @endif
            </div>
        </div>

        <!-- Board Stats -->
        <div class="flex items-center gap-6 text-sm">
            <div class="flex items-center text-slate-600 dark:text-slate-400">
                <div class="p-1.5 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg mr-2">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                    </svg>
                </div>
                <span class="font-medium">{{ $board->columns->count() }} columns</span>
            </div>
            <div class="flex items-center text-slate-600 dark:text-slate-400">
                <div class="p-1.5 bg-purple-100 dark:bg-purple-900/30 rounded-lg mr-2">
                    <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <span class="font-medium">{{ $board->columns->sum(fn($col) => $col->cards->count()) }} cards</span>
            </div>
        </div>
    </div>

    <!-- Board Footer -->
    <div class="px-6 py-4 bg-slate-50/50 dark:bg-slate-900/30 border-t border-slate-200/60 dark:border-slate-700/60 flex items-center justify-between">
        <div class="flex items-center text-xs text-slate-500 dark:text-slate-400">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ $board->updated_at->diffForHumans() }}</span>
        </div>
        <a
            href="{{ route('boards.show', $board->id) }}"
            wire:navigate
            class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 transition-colors"
        >
            Open Board
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </a>
    </div>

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
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Board</h2>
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
                            <label for="edit-name-{{ $board->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Board Name <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="edit-name-{{ $board->id }}"
                                wire:model="name"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                placeholder="e.g., Product Development"
                            >
                            @error('name')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div>
                            <label for="edit-description-{{ $board->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Description
                            </label>
                            <textarea
                                id="edit-description-{{ $board->id }}"
                                wire:model="description"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white resize-none"
                                placeholder="What is this board for?"
                            ></textarea>
                            @error('description')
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
                                Update Board
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
