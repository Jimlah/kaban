<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Models\Board;

new class extends Component
{
    #[On('board-created')]
    #[On('board-updated')]
    #[On('board-deleted')]
    public function refreshBoards()
    {
        // This will trigger a re-render
    }

    public function with(): array
    {
        return [
            'boards' => Board::with('user', 'columns')
                ->latest()
                ->get(),
        ];
    }
};
?>

@php
    $title = 'Boards';
@endphp

<div class="min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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

        <!-- Error Message -->
        @if (session()->has('error'))
            <div
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 5000)"
                class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl shadow-sm animate-fadeIn"
            >
                <div class="flex items-center">
                    <div class="shrink-0">
                        <svg class="w-5 h-5 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="ml-3 text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <!-- Header -->
        <div class="mb-8 animate-fadeIn">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold bg-linear-to-r from-slate-900 to-slate-700 dark:from-white dark:to-slate-300 bg-clip-text text-transparent">
                        My Boards
                    </h1>
                    <p class="mt-2 text-base text-slate-600 dark:text-slate-400">Manage and organize your kanban boards</p>
                </div>
                <div class="flex items-center gap-3">
                    <livewire:components.ai-board-generator />
                    <livewire:components.create-board-button />
                </div>
            </div>
        </div>

        @if($boards->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-20 animate-fadeIn">
                <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-linear-to-br from-indigo-100 to-purple-100 dark:from-indigo-900/30 dark:to-purple-900/30 mb-6">
                    <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-slate-900 dark:text-white mb-2">No boards yet</h3>
                <p class="text-slate-600 dark:text-slate-400 mb-8 max-w-md mx-auto">
                    Get started by creating your first kanban board to organize your tasks and workflow
                </p>
                <div class="flex items-center justify-center gap-3">
                    <livewire:components.ai-board-generator />
                    <livewire:components.create-board-button />
                </div>
            </div>
        @else
            <!-- Boards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-fadeIn">
                @foreach($boards as $board)
                    <livewire:components.board-card :board="$board" :key="$board->id" />
                @endforeach
            </div>
        @endif
    </div>
</div>
