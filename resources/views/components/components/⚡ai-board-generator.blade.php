<?php

use Livewire\Component;
use App\Models\Board;
use App\Models\Column;
use App\Models\Card;
use Livewire\Attributes\Validate;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\StringSchema;

new class extends Component
{
    public bool $showModal = false;
    public bool $generating = false;
    public bool $generatingSample = false;

    #[Validate('required|string|min:10|max:1000')]
    public string $prompt = '';

    public function openModal()
    {
        $this->showModal = true;
    }

    public function generateSamplePrompt()
    {
        $this->generatingSample = true;

        try {
            // Use AI to generate a creative board idea
            $response = Prism::text()
                ->using(Provider::Ollama, 'gemma3:1b')
                ->withPrompt('Generate a creative and detailed kanban board idea. Include what the board is for, what columns it should have (3-5 columns), and what types of tasks it should include. Make it practical and useful. Keep it under 150 words. Examples: project management, event planning, content creation, personal goals, home improvement, business operations, etc. Be specific and creative.')
                ->asText();

            $this->prompt = $response->text;
            $this->generatingSample = false;

        } catch (\Exception $e) {
            $this->generatingSample = false;
            session()->flash('error', 'Failed to generate sample prompt: ' . $e->getMessage());
        }
    }

    public function generate()
    {
        $this->validate();
        $this->generating = true;

        try {
            // Get the authenticated user or first user for demo
            $userId = auth()->id() ?? \App\Models\User::first()->id;

            // Use Prism to generate board structure
            $response = Prism::structured()
                ->using(Provider::Ollama, 'gemma3:1b')
                ->withSystemPrompt('You are a helpful assistant that creates kanban board structures. Generate a board with appropriate columns and cards based on the user\'s request.')
                ->withPrompt("Create a kanban board structure for: {$this->prompt}. Include a board name, description, 3-5 columns with appropriate names, and 3-5 tasks/cards for each column with titles and descriptions.")
                ->withSchema(
                    new ObjectSchema(
                        name: 'board_structure',
                        description: 'A kanban board structure with columns and cards',
                        properties: [
                            new StringSchema(
                                name: 'board_name',
                                description: 'The name of the board',
                            ),
                            new StringSchema(
                                name: 'board_description',
                                description: 'A brief description of the board',
                            ),
                            new ArraySchema(
                                name: 'columns',
                                description: 'List of columns for the board',
                                items: new ObjectSchema(
                                    name: 'column',
                                    description: 'A column in the board',
                                    properties: [
                                        new StringSchema(
                                            name: 'name',
                                            description: 'The name of the column',
                                        ),
                                        new ArraySchema(
                                            name: 'cards',
                                            description: 'List of cards in this column',
                                            items: new ObjectSchema(
                                                name: 'card',
                                                description: 'A card/task in the column',
                                                properties: [
                                                    new StringSchema(
                                                        name: 'title',
                                                        description: 'The title of the card',
                                                    ),
                                                    new StringSchema(
                                                        name: 'description',
                                                        description: 'A brief description of the card',
                                                    ),
                                                ],
                                                requiredFields: ['title', 'description'],
                                            ),
                                        ),
                                    ],
                                    requiredFields: ['name', 'cards'],
                                ),
                            ),
                        ],
                        requiredFields: ['board_name', 'board_description', 'columns'],
                    )
                )
                ->asStructured();

            $data = $response->structured;

            // Create the board
            $board = Board::create([
                'user_id' => $userId,
                'name' => $data['board_name'],
                'description' => $data['board_description'] ?? '',
            ]);

            // Create columns and cards
            foreach ($data['columns'] as $position => $columnData) {
                $column = Column::create([
                    'board_id' => $board->id,
                    'name' => $columnData['name'],
                    'position' => $position,
                ]);

                foreach ($columnData['cards'] as $cardPosition => $cardData) {
                    Card::create([
                        'column_id' => $column->id,
                        'board_id' => $board->id,
                        'user_id' => $userId,
                        'title' => $cardData['title'],
                        'description' => $cardData['description'] ?? '',
                        'position' => $cardPosition,
                    ]);
                }
            }

            $this->reset(['prompt', 'showModal', 'generating']);
            $this->dispatch('board-created');
            session()->flash('message', 'AI-generated board created successfully!');

        } catch (\Exception $e) {
            $this->generating = false;
            session()->flash('error', 'Failed to generate board: ' . $e->getMessage());
        }
    }

    public function closeModal()
    {
        $this->reset(['prompt', 'showModal', 'generating']);
        $this->resetValidation();
    }
};
?>

<div>
    <!-- Trigger Button -->
    <button
        wire:click="openModal"
        class="inline-flex items-center px-5 py-2.5 bg-linear-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105"
    >
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        AI Generate Board
    </button>

    <!-- Modal -->
    @if($showModal)
        <div
            class="fixed inset-0 z-50 overflow-y-auto animate-fadeIn"
            x-data
            x-init="document.body.style.overflow = 'hidden'"
            x-destroy="document.body.style.overflow = 'auto'"
        >
            <!-- Backdrop -->
            <div
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
                wire:click="closeModal"
            ></div>

            <!-- Modal Content -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div
                    class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-8 border border-slate-200/60 dark:border-slate-700/60"
                    @click.stop
                >
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white flex items-center">
                                <svg class="w-7 h-7 mr-2 text-violet-600 dark:text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                AI Board Generator
                            </h2>
                            <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">Describe your board and let AI create it</p>
                        </div>
                        <button
                            wire:click="closeModal"
                            class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-lg transition-all"
                            :disabled="$wire.generating"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Form -->
                    <form wire:submit="generate" class="space-y-5">
                        <!-- Prompt Field -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label for="prompt" class="block text-sm font-semibold text-slate-700 dark:text-slate-300">
                                    Describe Your Board <span class="text-red-500">*</span>
                                </label>
                                <button
                                    type="button"
                                    wire:click="generateSamplePrompt"
                                    class="inline-flex items-center px-3 py-1 text-xs font-medium text-violet-700 dark:text-violet-300 bg-violet-100 dark:bg-violet-900/30 hover:bg-violet-200 dark:hover:bg-violet-900/50 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                    :disabled="$wire.generating || $wire.generatingSample"
                                >
                                    @if($generatingSample)
                                        <svg class="animate-spin w-3.5 h-3.5 mr-1.5" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Generating...
                                    @else
                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                        </svg>
                                        Generate Sample
                                    @endif
                                </button>
                            </div>
                            <textarea
                                id="prompt"
                                wire:model="prompt"
                                rows="5"
                                class="w-full px-4 py-3 border border-slate-300 dark:border-slate-600 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-transparent bg-white dark:bg-slate-700 text-slate-900 dark:text-white placeholder-slate-400 resize-none transition-all"
                                placeholder="Example: Create a board for managing a software development project with columns for backlog, in progress, code review, testing, and done. Include tasks for user authentication, API development, and frontend design."
                                autofocus
                                :disabled="$wire.generating || $wire.generatingSample"
                            ></textarea>
                            @error('prompt')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Info Box -->
                        <div class="bg-violet-50 dark:bg-violet-900/20 border border-violet-200 dark:border-violet-800 rounded-xl p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-violet-600 dark:text-violet-400 mt-0.5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm text-violet-800 dark:text-violet-300">
                                    AI will create a board with columns and tasks based on your description. Be as specific as possible for best results.
                                </p>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end gap-3 pt-6">
                            <button
                                type="button"
                                wire:click="closeModal"
                                class="px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 rounded-xl transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                                :disabled="$wire.generating"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-5 py-2.5 bg-linear-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-sm font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center"
                                :disabled="$wire.generating"
                            >
                                @if($generating)
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Generating...
                                @else
                                    Generate Board
                                @endif
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
