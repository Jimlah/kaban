<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Board;

new class extends Component
{
    public Board $board;

    public function mount($id)
    {
        $this->board = Board::with(['columns.cards'])->findOrFail($id);
    }

    #[On('column-created')]
    #[On('column-updated')]
    #[On('column-deleted')]
    #[On('card-created')]
    #[On('card-updated')]
    #[On('card-deleted')]
    public function refreshBoard()
    {
        $this->board->refresh();
        $this->board->load(['columns.cards']);
    }

    public function sortColumn($columnId, $position)
    {
        $column = $this->board->columns()->findOrFail($columnId);
        $oldPosition = $column->position;

        if ($oldPosition === $position) {
            return;
        }

        if ($position < $oldPosition) {
            // Moving left - shift columns right
            $this->board->columns()
                ->whereBetween('position', [$position, $oldPosition - 1])
                ->increment('position');
        } else {
            // Moving right - shift columns left
            $this->board->columns()
                ->whereBetween('position', [$oldPosition + 1, $position])
                ->decrement('position');
        }

        $column->update(['position' => $position]);
        $this->refreshBoard();
    }

    public function sortCard($cardId, $position)
    {
        $card = $this->board->cards()->findOrFail($cardId);
        $oldPosition = $card->position;

        if ($oldPosition === $position) {
            return;
        }

        // Only reorder cards within the same column
        if ($position < $oldPosition) {
            // Moving up - shift cards down
            $card->column->cards()
                ->whereBetween('position', [$position, $oldPosition - 1])
                ->increment('position');
        } else {
            // Moving down - shift cards up
            $card->column->cards()
                ->whereBetween('position', [$oldPosition + 1, $position])
                ->decrement('position');
        }

        $card->update(['position' => $position]);
        $this->refreshBoard();
    }
};
?>

@php
    $title = $board->name;
@endphp

<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a
                        href="{{ route('boards.index') }}"
                        class="p-2 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $board->name }}</h1>
                        @if($board->description)
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $board->description }}</p>
                        @endif
                    </div>
                </div>
                <livewire:components.add-column-button :board="$board" />
            </div>
        </div>
    </div>

    <!-- Board Content -->
    <div class="p-4 sm:p-6 lg:p-8">
        <!-- Success Message -->
        @if (session()->has('message'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 3000)"
                class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg"
            >
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('message') }}</p>
                </div>
            </div>
        @endif

        @if($board->columns->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="mx-auto h-24 w-24 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                </svg>
                <h3 class="mt-4 text-xl font-medium text-gray-900 dark:text-white">No columns yet</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Get started by creating your first column</p>
                <div class="mt-6">
                    <livewire:components.add-column-button :board="$board" />
                </div>
            </div>
        @else
            <!-- Columns Container -->
            <div class="flex gap-4 overflow-x-auto pb-4" wire:sort="sortColumn">
                @foreach($board->columns as $column)
                    <div class="shrink-0 w-80" wire:sort:item="{{ $column->id }}" wire:key="column-{{ $column->id }}">
                        <!-- Column Header -->
                        <livewire:components.column-header :column="$column" :key="'column-'.$column->id" />

                        <!-- Cards Container -->
                        <div class="bg-gray-50 dark:bg-gray-900/50 border-l border-r border-b border-gray-200 dark:border-gray-700 rounded-b-lg p-4 space-y-3 min-h-[200px]" wire:sort="sortCard" wire:sort:group="cards">
                            @forelse($column->cards as $card)
                                <div wire:sort:item="{{ $card->id }}" wire:key="card-{{ $card->id }}">
                                    <livewire:components.card-item :card="$card" :key="'card-'.$card->id" />
                                </div>
                            @empty
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-sm">
                                    No cards yet
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
