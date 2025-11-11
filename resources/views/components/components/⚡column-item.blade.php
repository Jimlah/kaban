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
        <div wire:sort:handle class="absolute left-2 top-1/2 -translate-y-1/2 z-10 cursor-move text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
            </svg>
        </div>
        <livewire:components.column-header :column="$column" :key="'column-'.$column->id" />
    </div>

    <!-- Cards Container -->
    <div
        class="bg-gray-50 dark:bg-gray-900/50 border-l border-r border-b border-gray-200 dark:border-gray-700 rounded-b-lg p-4 space-y-3 min-h-[200px]"
        wire:sort="sortCard"
        wire:sort:group="board-cards"
        data-column-id="{{ $column->id }}"
    >
        @forelse($column->cards as $card)
            <div wire:sort:item="{{ $card->id }}" wire:key="card-{{ $card->id }}" data-card-column-id="{{ $column->id }}">
                <livewire:components.card-item :card="$card" :key="'card-'.$card->id" />
            </div>
        @empty
            <div class="text-center py-8 text-gray-500 dark:text-gray-400 text-sm">
                No cards yet
            </div>
        @endforelse
    </div>
</div>
