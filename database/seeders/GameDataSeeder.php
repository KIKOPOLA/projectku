<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Character;
use App\Models\Item;

class GameDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Items
        $items = [
            ['name' => 'Wood', 'description' => 'A basic material.', 'buy_price' => 10, 'sell_price' => 5],
            ['name' => 'Stone', 'description' => 'A hard material.', 'buy_price' => 20, 'sell_price' => 10],
            ['name' => 'Iron Ore', 'description' => 'Used for crafting.', 'buy_price' => 50, 'sell_price' => 25],
            ['name' => 'Gold Nugget', 'description' => 'Shiny and valuable.', 'buy_price' => 200, 'sell_price' => 100],
            ['name' => 'Mana Crystal', 'description' => 'Radiates magic.', 'buy_price' => 500, 'sell_price' => 250],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }

        // Characters
        $characters = [
            // 1 Star
            ['name' => 'Peasant', 'rarity' => 1, 'base_hp' => 50, 'base_atk' => 5, 'base_def' => 5],
            ['name' => 'Goblin', 'rarity' => 1, 'base_hp' => 60, 'base_atk' => 7, 'base_def' => 3],
            ['name' => 'Slime', 'rarity' => 1, 'base_hp' => 40, 'base_atk' => 4, 'base_def' => 2],
            ['name' => 'Bandit', 'rarity' => 1, 'base_hp' => 55, 'base_atk' => 8, 'base_def' => 4],
            ['name' => 'Thief', 'rarity' => 1, 'base_hp' => 45, 'base_atk' => 9, 'base_def' => 2],
            // 2 Star
            ['name' => 'Footman', 'rarity' => 2, 'base_hp' => 150, 'base_atk' => 15, 'base_def' => 15],
            ['name' => 'Archer', 'rarity' => 2, 'base_hp' => 100, 'base_atk' => 25, 'base_def' => 5],
            ['name' => 'Spearman', 'rarity' => 2, 'base_hp' => 130, 'base_atk' => 18, 'base_def' => 12],
            ['name' => 'Acolyte', 'rarity' => 2, 'base_hp' => 90, 'base_atk' => 12, 'base_def' => 8],
            ['name' => 'Skeleton', 'rarity' => 2, 'base_hp' => 110, 'base_atk' => 20, 'base_def' => 5],
            // 3 Star
            ['name' => 'Knight', 'rarity' => 3, 'base_hp' => 300, 'base_atk' => 30, 'base_def' => 40],
            ['name' => 'Mage', 'rarity' => 3, 'base_hp' => 180, 'base_atk' => 50, 'base_def' => 10],
            ['name' => 'Cleric', 'rarity' => 3, 'base_hp' => 250, 'base_atk' => 20, 'base_def' => 30],
            ['name' => 'Assassin', 'rarity' => 3, 'base_hp' => 190, 'base_atk' => 60, 'base_def' => 15],
            ['name' => 'Berserker', 'rarity' => 3, 'base_hp' => 350, 'base_atk' => 55, 'base_def' => 20],
            // 4 Star
            ['name' => 'Dragon Knight', 'rarity' => 4, 'base_hp' => 600, 'base_atk' => 80, 'base_def' => 70],
            ['name' => 'Archmage', 'rarity' => 4, 'base_hp' => 400, 'base_atk' => 120, 'base_def' => 30],
            ['name' => 'Paladin', 'rarity' => 4, 'base_hp' => 700, 'base_atk' => 60, 'base_def' => 100],
            ['name' => 'Necromancer', 'rarity' => 4, 'base_hp' => 450, 'base_atk' => 110, 'base_def' => 40],
            ['name' => 'Sniper', 'rarity' => 4, 'base_hp' => 380, 'base_atk' => 130, 'base_def' => 20],
            // 5 Star
            ['name' => 'Arthur, The King', 'rarity' => 5, 'base_hp' => 1200, 'base_atk' => 150, 'base_def' => 120],
            ['name' => 'Iqbal Julianto', 'rarity' => 5, 'base_hp' => 9999, 'base_atk' => 999, 'base_def' => 999],
            ['name' => 'Merlin, The Wizard', 'rarity' => 5, 'base_hp' => 800, 'base_atk' => 250, 'base_def' => 80],
            ['name' => 'Valkyrie Queen', 'rarity' => 5, 'base_hp' => 1100, 'base_atk' => 180, 'base_def' => 100],
            ['name' => 'Demon Lord', 'rarity' => 5, 'base_hp' => 1500, 'base_atk' => 200, 'base_def' => 150],
        ];

        foreach ($characters as $char) {
            Character::create($char);
        }
    }
}
