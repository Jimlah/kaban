<?php

namespace Database\Seeders;

use App\Models\Board;
use App\Models\Card;
use App\Models\Column;
use App\Models\User;
use Illuminate\Database\Seeder;

class BoardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::factory(3)->create();

        $users->each(function (User $user) {
            Board::factory(2)->create([
                'user_id' => $user->id,
            ])->each(function (Board $board) use ($user) {
                $columns = [
                    ['name' => 'To Do', 'position' => 0],
                    ['name' => 'In Progress', 'position' => 1],
                    ['name' => 'Done', 'position' => 2],
                ];

                foreach ($columns as $columnData) {
                    $column = Column::factory()->create([
                        'board_id' => $board->id,
                        'name' => $columnData['name'],
                        'position' => $columnData['position'],
                    ]);

                    Card::factory(rand(3, 8))->create([
                        'column_id' => $column->id,
                        'user_id' => rand(0, 1) ? $user->id : null,
                    ])->each(function (Card $card, int $index) {
                        $card->update(['position' => $index]);
                    });
                }
            });
        });
    }
}
