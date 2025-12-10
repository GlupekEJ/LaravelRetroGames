<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Nintendo
        $nintendo = Category::create([
            'name' => 'Nintendo',
            'slug' => 'nintendo',
        ]);

        Subcategory::insert([
            ['name' => 'NES', 'slug' => 'nes', 'category_id' => $nintendo->id, 'image' => 'subcategories/nes.png'],
            ['name' => 'SNES', 'slug' => 'snes', 'category_id' => $nintendo->id, 'image' => 'subcategories/snes.png'],
            ['name' => 'Game Boy', 'slug' => 'gameboy', 'category_id' => $nintendo->id, 'image' => 'subcategories/gameboy.png'],
            ['name' => 'Nintendo 64', 'slug' => 'n64', 'category_id' => $nintendo->id, 'image' => 'subcategories/n64.png'],
            ['name' => 'GameCube', 'slug' => 'gamecube', 'category_id' => $nintendo->id, 'image' => 'subcategories/gamecube.png'],
        ]);

        // Sega
        $sega = Category::create([
            'name' => 'Sega',
            'slug' => 'sega',
        ]);

        Subcategory::insert([
            ['name' => 'Mega Drive', 'slug' => 'megadrive', 'category_id' => $sega->id, 'image' => 'subcategories/megadrive.png'],
            ['name' => 'Dreamcast', 'slug' => 'dreamcast', 'category_id' => $sega->id, 'image' => 'subcategories/dreamcast.png'],
            ['name' => 'Saturn', 'slug' => 'saturn', 'category_id' => $sega->id, 'image' => 'subcategories/saturn.png'],
        ]);

        // Xbox
        $xbox = Category::create([
            'name' => 'Xbox',
            'slug' => 'xbox',
        ]);

        Subcategory::insert([
            ['name' => 'Xbox', 'slug' => 'xbox-original', 'category_id' => $xbox->id, 'image' => 'subcategories/xbox.png'],
            ['name' => 'Xbox 360', 'slug' => 'xbox-360', 'category_id' => $xbox->id, 'image' => 'subcategories/xbox360.png'],
            ['name' => 'Xbox One', 'slug' => 'xbox-one', 'category_id' => $xbox->id, 'image' => 'subcategories/xboxone.png'],
        ]);

        // Playstation
        $playstation = Category::create([
            'name' => 'Playstation',
            'slug' => 'playstation',
        ]);

        Subcategory::insert([
            ['name' => 'PS1', 'slug' => 'ps1', 'category_id' => $playstation->id, 'image' => 'subcategories/ps1.png'],
            ['name' => 'PS2', 'slug' => 'ps2', 'category_id' => $playstation->id, 'image' => 'subcategories/ps2.png'],
            ['name' => 'PS3', 'slug' => 'ps3', 'category_id' => $playstation->id, 'image' => 'subcategories/ps3.png'],
            ['name' => 'PS4', 'slug' => 'ps4', 'category_id' => $playstation->id, 'image' => 'subcategories/ps4.png'],
        ]);

        // Other
        $other = Category::create([
            'name' => 'Other',
            'slug' => 'other',
        ]);

        Subcategory::insert([
            ['name' => 'Atari', 'slug' => 'atari', 'category_id' => $other->id, 'image' => 'subcategories/atari.png'],
            ['name' => 'Commodore', 'slug' => 'commodore', 'category_id' => $other->id, 'image' => 'subcategories/commodore.png'],
        ]);
    }
}
