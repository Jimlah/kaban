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
};
?>

@php
    $title = $board->name;
@endphp

<div class="min-h-screen">
    <!-- Header -->
    <div class="sticky top-0 z-10 glass-effect border-b border-slate-200/80 dark:border-slate-700/80 backdrop-blur-xl">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a
                        href="{{ route('boards.index') }}"
                        class="group p-2.5 text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-white hover:bg-white/60 dark:hover:bg-slate-800/60 rounded-xl transition-all duration-200 hover:scale-105"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">{{ $board->name }}</h1>
                        @if($board->description)
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-0.5">{{ $board->description }}</p>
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
                class="mb-6 p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800 rounded-xl shadow-sm animate-fadeIn"
            >
                <div class="flex items-center">
                    <div class="shrink-0">
                        <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="ml-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ session('message') }}</p>
                </div>
            </div>
        @endif

        @if($board->columns->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 animate-fadeIn">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-linear-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 mb-6">
                    <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-slate-900 dark:text-white mb-2">No columns yet</h3>
                <p class="text-slate-600 dark:text-slate-400 mb-8 max-w-md mx-auto">
                    Get started by creating your first column to organize your tasks
                </p>
                <livewire:components.add-column-button :board="$board" />
            </div>
        @else
            <!-- Columns Container -->
            <div class="flex gap-4 overflow-x-auto pb-4" wire:sort="sortColumn">
                @foreach($board->columns as $column)
                    <div wire:sort:item="{{ $column->id }}" wire:key="column-wrapper-{{ $column->id }}" class="animate-slideIn">
                        <livewire:components.column-item :column="$column" :key="'column-'.$column->id" />
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
