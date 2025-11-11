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
    public function refreshColumn()
    {
        $this->column->refresh();
        $this->column->load('cards');
    }

    public function sortCard($cardId, $position)
    {
        $card = $this->column->cards()->findOrFail($cardId);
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
