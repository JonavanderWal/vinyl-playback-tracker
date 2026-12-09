<?php

namespace Database\Seeders;

use App\Models\Listen;
use App\Models\Record;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Testdata uit het testplan: gebruiker A met een collectie en luistermomenten,
 * en gebruiker B om te controleren dat gebruikers elkaars gegevens niet zien.
 * Wachtwoord van beide gebruikers: password
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $a = User::factory()->create(['name' => 'Jona (test)', 'email' => 'jona@test.nl']);
        $b = User::factory()->create(['name' => 'Testgebruiker B', 'email' => 'test@test.nl']);

        $platen = collect([
            ['Thriller', 'Michael Jackson', 1982, 'Pop', 'goed'],
            ['Bad', 'Michael Jackson', 1987, 'Pop', 'zeer_goed'],
            ['Abbey Road', 'The Beatles', 1969, 'Rock', 'zeer_goed'],
            ['Rumours', 'Fleetwood Mac', 1977, 'Rock', 'redelijk'],
            ['Kind of Blue', 'Miles Davis', 1959, 'Jazz', 'goed'],
        ])->map(fn ($p) => Record::factory()->for($a)->create([
            'title' => $p[0], 'artist' => $p[1], 'release_year' => $p[2], 'genre' => $p[3], 'condition' => $p[4],
        ]));

        // ± 30 luistermomenten, verdeeld over de platen van gebruiker A
        foreach ([12, 3, 7, 6, 2] as $i => $aantal) {
            Listen::factory()->count($aantal)->for($a)->for($platen[$i])->create([
                'recognized_artist' => $platen[$i]->artist,
                'recognized_album' => $platen[$i]->title,
            ]);
        }

        Record::factory()->for($b)->create([
            'title' => 'Thriller', 'artist' => 'Michael Jackson', 'release_year' => 1982, 'genre' => 'Pop', 'condition' => 'nieuw',
        ]);
    }
}
