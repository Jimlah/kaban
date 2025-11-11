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
    public function refreshBoard()
    {
        $this->board->refresh();
        $this->board->load(['columns.cards']);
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
            <div class="flex gap-4 overflow-x-auto pb-4">
                @foreach($board->columns as $column)
                    <div class="shrink-0 w-80">
                        <!-- Column Header -->
                        <div class="bg-white dark:bg-gray-800 rounded-t-lg border border-gray-200 dark:border-gray-700 p-4">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="font-semibold text-gray-900 dark:text-white">
                                    {{ $column->name }}
                                    <span class="ml-2 text-sm text-gray-500 dark:text-gray-400">({{ $column->cards->count() }})</span>
                                </h3>
                                <button class="p-1 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/>
                                    </svg>
                                </button>
                            </div>
                            <button class="w-full py-2 px-3 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 transition-colors flex items-center justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Add Card
                            </button>
                        </div>

                        <!-- Cards Container -->
                        <div class="bg-gray-50 dark:bg-gray-900/50 border-l border-r border-b border-gray-200 dark:border-gray-700 rounded-b-lg p-4 space-y-3 min-h-[200px]">
                            @forelse($column->cards as $card)
                                <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow cursor-pointer">
                                    <h4 class="font-medium text-gray-900 dark:text-white mb-2">{{ $card->title }}</h4>
                                    @if($card->description)
                                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $card->description }}</p>
                                    @endif
                                    @if($card->due_date)
                                        <div class="mt-3 flex items-center text-xs text-gray-500 dark:text-gray-400">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            {{ $card->due_date->format('M d, Y') }}
                                        </div>
                                    @endif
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
