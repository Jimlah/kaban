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

<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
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

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">My Boards</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Manage and organize your kanban boards</p>
            </div>
            <livewire:components.create-board-button />
        </div>

        @if($boards->isEmpty())
            <!-- Empty State -->
            <div class="text-center py-16">
                <svg class="mx-auto h-24 w-24 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3 class="mt-4 text-xl font-medium text-gray-900 dark:text-white">No boards yet</h3>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Get started by creating your first kanban board</p>
                <div class="mt-6">
                    <livewire:components.create-board-button />
                </div>
            </div>
        @else
            <!-- Boards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($boards as $board)
                    <livewire:components.board-card :board="$board" :key="$board->id" />
                @endforeach
            </div>
        @endif
    </div>
</div>
