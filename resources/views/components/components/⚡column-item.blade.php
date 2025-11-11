<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Column;

new class extends Component
{
    public Column $column;

    public function mount(Column $column)
    {
        $this->column = $column->load('cards');
    }

    #[On('card-created')]
    #[On('card-updated')]
    #[On('card-deleted')]
    #[On('card-moved')]
    public function refreshColumn()
    {
        $this->column->refresh();
        $this->column->load('cards');
    }

    public function sortCard($cardId, $position)
    {
        $card = \App\Models\Card::findOrFail($cardId);

        // Check if the card is being moved to a different column
        if ($card->column_id != $this->column->id) {
            $this->moveCardToColumn($card, $position);
        } else {
            $this->reorderCardInSameColumn($card, $position);
        }
    }

    protected function moveCardToColumn($card, $position)
    {
        $oldColumnId = $card->column_id;
        $oldPosition = $card->position;

        // Shift cards down in the new column to make space
        $this->column->cards()
            ->where('position', '>=', $position)
            ->increment('position');

        // Update the card's column and position
        $card->update([
            'column_id' => $this->column->id,
            'position' => $position,
        ]);

        // Shift cards up in the old column to fill the gap
        \App\Models\Card::where('column_id', $oldColumnId)
            ->where('position', '>', $oldPosition)
            ->decrement('position');

        // Dispatch event to refresh all columns
        $this->dispatch('card-moved');
    }

    protected function reorderCardInSameColumn($card, $position)
    {
        $oldPosition = $card->position;

        if ($oldPosition === $position) {
            return;
        }

        // Only reorder cards within the same column
        if ($position < $oldPosition) {
            // Moving up - shift cards down
            $this->column->cards()
                ->whereBetween('position', [$position, $oldPosition - 1])
                ->increment('position');
        } else {
            // Moving down - shift cards up
            $this->column->cards()
                ->whereBetween('position', [$oldPosition + 1, $position])
                ->decrement('position');
        }

        $card->update(['position' => $position]);
        $this->refreshColumn();
    }
};
?>

<div class="shrink-0 w-80">
    <!-- Column Header with Drag Handle -->
    <div class="relative">
        <div wire:sort:handle class="absolute left-3 top-1/2 -translate-y-1/2 z-10 cursor-grab active:cursor-grabbing text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 p-1.5 hover:bg-white/80 dark:hover:bg-slate-800/80 rounded-lg transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
            </svg>
        </div>
        <livewire:components.column-header :column="$column" :key="'column-'.$column->id" />
    </div>

    <!-- Cards Container -->
    <div
        class="bg-white/40 dark:bg-slate-900/40 backdrop-blur-sm border border-slate-200/60 dark:border-slate-700/60 rounded-b-2xl p-4 space-y-3 min-h-[200px] shadow-sm"
        wire:sort="sortCard"
        wire:sort:group="board-cards"
        data-column-id="{{ $column->id }}"
    >
        @forelse($column->cards as $card)
            <div wire:sort:item="{{ $card->id }}" wire:key="card-{{ $card->id }}" data-card-column-id="{{ $column->id }}">
                <livewire:components.card-item :card="$card" :key="'card-'.$card->id" />
            </div>
        @empty
            <div class="text-center py-10">
                <svg class="mx-auto w-12 h-12 text-slate-300 dark:text-slate-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                </svg>
                <p class="text-slate-500 dark:text-slate-400 text-sm font-medium">No cards yet</p>
                <p class="text-slate-400 dark:text-slate-500 text-xs mt-1">Drag cards here or add new ones</p>
            </div>
        @endforelse
    </div>
</div>
