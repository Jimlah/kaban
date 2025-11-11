<?php

use Livewire\Component;
use App\Models\Card;
use Livewire\Attributes\Validate;

new class extends Component
{
    public Card $card;
    public bool $showEditModal = false;

    #[Validate('required|string|max:255')]
    public string $title = '';

    #[Validate('nullable|string|max:1000')]
    public string $description = '';

    #[Validate('nullable|date')]
    public ?string $due_date = null;

    public function mount()
    {
        $this->title = $this->card->title;
        $this->description = $this->card->description ?? '';
        $this->due_date = $this->card->due_date?->format('Y-m-d');
    }

    public function editCard()
    {
        $this->showEditModal = true;
    }

    public function update()
    {
        $this->validate();

        $this->card->update([
            'title' => $this->title,
            'description' => $this->description,
            'due_date' => $this->due_date,
        ]);

        $this->showEditModal = false;

        $this->dispatch('card-updated');

        session()->flash('message', 'Card updated successfully!');
    }

    public function closeModal()
    {
        $this->title = $this->card->title;
        $this->description = $this->card->description ?? '';
        $this->due_date = $this->card->due_date?->format('Y-m-d');
        $this->showEditModal = false;
        $this->resetValidation();
    }

    public function deleteCard()
    {
        $this->card->delete();

        $this->dispatch('card-deleted');

        session()->flash('message', 'Card deleted successfully!');
    }
};
?>

<div>
    <div
        wire:click="editCard"
        class="group bg-white dark:bg-slate-800 rounded-xl p-4 shadow-sm border border-slate-200/60 dark:border-slate-700/60 hover:shadow-md hover:border-indigo-300 dark:hover:border-indigo-700 transition-all duration-200 cursor-pointer card-hover"
    >
        <h4 class="font-semibold text-slate-900 dark:text-white mb-2 group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
            {{ $card->title }}
        </h4>
        @if($card->description)
            <p class="text-sm text-slate-600 dark:text-slate-400 line-clamp-2 mb-3">
                {{ $card->description }}
            </p>
        @endif
        @if($card->due_date)
            <div class="flex items-center text-xs font-medium">
                <div class="flex items-center px-2.5 py-1 rounded-lg bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400">
                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $card->due_date->format('M d, Y') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Edit Modal -->
    @if($showEditModal)
       @teleport('body')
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
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Card</h2>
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
                        <!-- Title Field -->
                        <div>
                            <label for="edit-card-title-{{ $card->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Title <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="edit-card-title-{{ $card->id }}"
                                wire:model="title"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                placeholder="e.g., Implement login feature"
                            >
                            @error('title')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description Field -->
                        <div>
                            <label for="edit-card-description-{{ $card->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Description
                            </label>
                            <textarea
                                id="edit-card-description-{{ $card->id }}"
                                wire:model="description"
                                rows="3"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white resize-none"
                                placeholder="Add more details about this card..."
                            ></textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Due Date Field -->
                        <div>
                            <label for="edit-card-due-date-{{ $card->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Due Date
                            </label>
                            <input
                                type="date"
                                id="edit-card-due-date-{{ $card->id }}"
                                wire:model="due_date"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                            >
                            @error('due_date')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between pt-4">
                            <button
                                type="button"
                                wire:click="deleteCard"
                                wire:confirm="Are you sure you want to delete this card?"
                                class="px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors"
                            >
                                Delete Card
                            </button>
                            <div class="flex items-center gap-3">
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
                                    Update Card
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
       @endteleport
    @endif
</div>
