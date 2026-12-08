<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Track;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TrackSeeder extends Seeder
{
    private array $tracks = [
        // Geolier - Dio lo sa
        ['title' => 'Dio lo sa', 'artist' => 'geolier', 'album' => 'dio-lo-sa', 'genre' => 'hip-hop', 'duration' => 213, 'track_number' => 1, 'plays' => 45000000, 'explicit' => true],
        ['title' => 'L\'ultima poesia', 'artist' => 'geolier', 'album' => 'dio-lo-sa', 'genre' => 'hip-hop', 'duration' => 198, 'track_number' => 2, 'plays' => 32000000, 'explicit' => false],
        ['title' => 'Il male che mi fai', 'artist' => 'geolier', 'album' => 'dio-lo-sa', 'genre' => 'hip-hop', 'duration' => 184, 'track_number' => 3, 'plays' => 28000000, 'explicit' => true],
        ['title' => 'La chiave', 'artist' => 'geolier', 'album' => 'dio-lo-sa', 'genre' => 'hip-hop', 'duration' => 207, 'track_number' => 4, 'plays' => 22000000, 'explicit' => false],
        ['title' => 'Per sempre', 'artist' => 'geolier', 'album' => 'dio-lo-sa', 'genre' => 'hip-hop', 'duration' => 225, 'track_number' => 5, 'plays' => 38000000, 'explicit' => false],

        // Sfera Ebbasta - X2VR
        ['title' => 'X2VR', 'artist' => 'sfera-ebbasta', 'album' => 'x2vr', 'genre' => 'trap', 'duration' => 195, 'track_number' => 1, 'plays' => 67000000, 'explicit' => true],
        ['title' => 'G63', 'artist' => 'sfera-ebbasta', 'album' => 'x2vr', 'genre' => 'trap', 'duration' => 210, 'track_number' => 2, 'plays' => 54000000, 'explicit' => true],
        ['title' => 'Ciao Bella', 'artist' => 'sfera-ebbasta', 'album' => 'x2vr', 'genre' => 'trap', 'duration' => 183, 'track_number' => 3, 'plays' => 48000000, 'explicit' => false],
        ['title' => 'Hoe', 'artist' => 'sfera-ebbasta', 'album' => 'x2vr', 'genre' => 'trap', 'duration' => 198, 'track_number' => 4, 'plays' => 36000000, 'explicit' => true],
        ['title' => 'Miami', 'artist' => 'sfera-ebbasta', 'album' => 'x2vr', 'genre' => 'trap', 'duration' => 215, 'track_number' => 5, 'plays' => 41000000, 'explicit' => true],

        // Sfera Ebbasta - Italiano
        ['title' => 'Italiano Anthem', 'artist' => 'sfera-ebbasta', 'album' => 'italiano', 'genre' => 'trap', 'duration' => 190, 'track_number' => 1, 'plays' => 89000000, 'explicit' => true],
        ['title' => 'Sparami', 'artist' => 'sfera-ebbasta', 'album' => 'italiano', 'genre' => 'trap', 'duration' => 203, 'track_number' => 2, 'plays' => 72000000, 'explicit' => true],
        ['title' => 'Mamma Mia', 'artist' => 'sfera-ebbasta', 'album' => 'italiano', 'genre' => 'trap', 'duration' => 187, 'track_number' => 3, 'plays' => 65000000, 'explicit' => false],

        // Lazza - Sirio
        ['title' => 'SIRIO', 'artist' => 'lazza', 'album' => 'sirio', 'genre' => 'hip-hop', 'duration' => 195, 'track_number' => 1, 'plays' => 55000000, 'explicit' => true],
        ['title' => 'Panico', 'artist' => 'lazza', 'album' => 'sirio', 'genre' => 'hip-hop', 'duration' => 210, 'track_number' => 2, 'plays' => 78000000, 'explicit' => true],
        ['title' => 'Alibi', 'artist' => 'lazza', 'album' => 'sirio', 'genre' => 'hip-hop', 'duration' => 193, 'track_number' => 3, 'plays' => 62000000, 'explicit' => true],
        ['title' => 'CENERE', 'artist' => 'lazza', 'album' => 'sirio', 'genre' => 'hip-hop', 'duration' => 220, 'track_number' => 4, 'plays' => 91000000, 'explicit' => false],
        ['title' => 'Piove', 'artist' => 'lazza', 'album' => 'sirio', 'genre' => 'hip-hop', 'duration' => 178, 'track_number' => 5, 'plays' => 43000000, 'explicit' => false],

        // Mahmood - Ghettolimpo
        ['title' => 'Inuyasha', 'artist' => 'mahmood', 'album' => 'ghettolimpo', 'genre' => 'pop', 'duration' => 214, 'track_number' => 1, 'plays' => 82000000, 'explicit' => false],
        ['title' => 'Klan', 'artist' => 'mahmood', 'album' => 'ghettolimpo', 'genre' => 'pop', 'duration' => 198, 'track_number' => 2, 'plays' => 65000000, 'explicit' => true],
        ['title' => 'Rapide', 'artist' => 'mahmood', 'album' => 'ghettolimpo', 'genre' => 'pop', 'duration' => 185, 'track_number' => 3, 'plays' => 54000000, 'explicit' => false],
        ['title' => 'Zero', 'artist' => 'mahmood', 'album' => 'ghettolimpo', 'genre' => 'pop', 'duration' => 203, 'track_number' => 4, 'plays' => 47000000, 'explicit' => false],

        // Blanco - Blu celeste
        ['title' => 'Blu celeste', 'artist' => 'blanco', 'album' => 'blu-celeste', 'genre' => 'pop', 'duration' => 192, 'track_number' => 1, 'plays' => 120000000, 'explicit' => false],
        ['title' => 'Notti in bianco', 'artist' => 'blanco', 'album' => 'blu-celeste', 'genre' => 'pop', 'duration' => 178, 'track_number' => 2, 'plays' => 95000000, 'explicit' => false],
        ['title' => 'Figli di puttana', 'artist' => 'blanco', 'album' => 'blu-celeste', 'genre' => 'pop', 'duration' => 205, 'track_number' => 3, 'plays' => 78000000, 'explicit' => true],
        ['title' => 'Paraocchi', 'artist' => 'blanco', 'album' => 'blu-celeste', 'genre' => 'pop', 'duration' => 183, 'track_number' => 4, 'plays' => 61000000, 'explicit' => false],

        // Måneskin - Rush!
        ['title' => 'OWN MY MIND', 'artist' => 'maneskin', 'album' => 'rush', 'genre' => 'rock', 'duration' => 191, 'track_number' => 1, 'plays' => 95000000, 'explicit' => false],
        ['title' => 'GOSSIP', 'artist' => 'maneskin', 'album' => 'rush', 'genre' => 'rock', 'duration' => 204, 'track_number' => 2, 'plays' => 142000000, 'explicit' => true],
        ['title' => 'SUPERMODEL', 'artist' => 'maneskin', 'album' => 'rush', 'genre' => 'rock', 'duration' => 179, 'track_number' => 3, 'plays' => 210000000, 'explicit' => false],
        ['title' => 'THE LONELIEST', 'artist' => 'maneskin', 'album' => 'rush', 'genre' => 'rock', 'duration' => 247, 'track_number' => 4, 'plays' => 185000000, 'explicit' => false],
        ['title' => 'LA FINE', 'artist' => 'maneskin', 'album' => 'rush', 'genre' => 'rock', 'duration' => 221, 'track_number' => 5, 'plays' => 78000000, 'explicit' => false],

        // Måneskin - Teatro d'ira - Vol. I
        ['title' => 'ZITTI E BUONI', 'artist' => 'maneskin', 'album' => 'teatro-dira', 'genre' => 'rock', 'duration' => 197, 'track_number' => 1, 'plays' => 450000000, 'explicit' => false],
        ['title' => 'CORALINE', 'artist' => 'maneskin', 'album' => 'teatro-dira', 'genre' => 'rock', 'duration' => 183, 'track_number' => 2, 'plays' => 320000000, 'explicit' => false],
        ['title' => 'I WANNA BE YOUR SLAVE', 'artist' => 'maneskin', 'album' => 'teatro-dira', 'genre' => 'rock', 'duration' => 193, 'track_number' => 3, 'plays' => 580000000, 'explicit' => true],

        // Angelina Mango - Voglia di vivere
        ['title' => 'La noia', 'artist' => 'angelina-mango', 'album' => 'voglia-di-vivere', 'genre' => 'pop', 'duration' => 191, 'track_number' => 1, 'plays' => 87000000, 'explicit' => false],
        ['title' => 'Fila indiana', 'artist' => 'angelina-mango', 'album' => 'voglia-di-vivere', 'genre' => 'pop', 'duration' => 185, 'track_number' => 2, 'plays' => 45000000, 'explicit' => false],
        ['title' => 'Facciamola finita', 'artist' => 'angelina-mango', 'album' => 'voglia-di-vivere', 'genre' => 'pop', 'duration' => 178, 'track_number' => 3, 'plays' => 34000000, 'explicit' => false],
        ['title' => 'Che t\'o dico a fa\'', 'artist' => 'angelina-mango', 'album' => 'voglia-di-vivere', 'genre' => 'pop', 'duration' => 201, 'track_number' => 4, 'plays' => 62000000, 'explicit' => false],

        // Annalisa - E poi siamo finiti nel vortice
        ['title' => 'Bellissima', 'artist' => 'annalisa', 'album' => 'vortice', 'genre' => 'pop', 'duration' => 253, 'track_number' => 1, 'plays' => 125000000, 'explicit' => false],
        ['title' => 'Mon amour', 'artist' => 'annalisa', 'album' => 'vortice', 'genre' => 'pop', 'duration' => 203, 'track_number' => 2, 'plays' => 95000000, 'explicit' => false],
        ['title' => 'Disco Paradise', 'artist' => 'annalisa', 'album' => 'vortice', 'genre' => 'pop', 'duration' => 215, 'track_number' => 3, 'plays' => 72000000, 'explicit' => false],
        ['title' => 'Ragazza sola', 'artist' => 'annalisa', 'album' => 'vortice', 'genre' => 'pop', 'duration' => 190, 'track_number' => 4, 'plays' => 48000000, 'explicit' => false],

        // Capo Plaza - Ferite
        ['title' => 'FEDELE', 'artist' => 'capo-plaza', 'album' => 'ferite', 'genre' => 'hip-hop', 'duration' => 205, 'track_number' => 1, 'plays' => 38000000, 'explicit' => true],
        ['title' => 'VETRI NERI', 'artist' => 'capo-plaza', 'album' => 'ferite', 'genre' => 'hip-hop', 'duration' => 192, 'track_number' => 2, 'plays' => 29000000, 'explicit' => true],
        ['title' => 'ALTA MUTANDA', 'artist' => 'capo-plaza', 'album' => 'ferite', 'genre' => 'hip-hop', 'duration' => 178, 'track_number' => 3, 'plays' => 36000000, 'explicit' => true],

        // Madame - L'amore
        ['title' => 'Il bene nel male', 'artist' => 'madame', 'album' => 'lamore', 'genre' => 'pop', 'duration' => 204, 'track_number' => 1, 'plays' => 42000000, 'explicit' => false],
        ['title' => 'Aranciata', 'artist' => 'madame', 'album' => 'lamore', 'genre' => 'pop', 'duration' => 213, 'track_number' => 2, 'plays' => 35000000, 'explicit' => false],
        ['title' => 'L\'amore', 'artist' => 'madame', 'album' => 'lamore', 'genre' => 'pop', 'duration' => 227, 'track_number' => 3, 'plays' => 31000000, 'explicit' => false],

        // Pinguini Tattici Nucleari - Fake News
        ['title' => 'Ricordi', 'artist' => 'pinguini-tattici-nucleari', 'album' => 'fake-news', 'genre' => 'pop', 'duration' => 223, 'track_number' => 1, 'plays' => 112000000, 'explicit' => false],
        ['title' => 'Giovani Wannabe', 'artist' => 'pinguini-tattici-nucleari', 'album' => 'fake-news', 'genre' => 'pop', 'duration' => 195, 'track_number' => 2, 'plays' => 85000000, 'explicit' => false],
        ['title' => 'Coca-Cola Zero', 'artist' => 'pinguini-tattici-nucleari', 'album' => 'fake-news', 'genre' => 'pop', 'duration' => 208, 'track_number' => 3, 'plays' => 67000000, 'explicit' => false],
        ['title' => 'Ridere', 'artist' => 'pinguini-tattici-nucleari', 'album' => 'fake-news', 'genre' => 'pop', 'duration' => 214, 'track_number' => 4, 'plays' => 54000000, 'explicit' => false],

        // Tananai - Rave, eclipse
        ['title' => 'Tango', 'artist' => 'tananai', 'album' => 'rave-eclipse', 'genre' => 'pop', 'duration' => 209, 'track_number' => 1, 'plays' => 95000000, 'explicit' => false],
        ['title' => 'Abissale', 'artist' => 'tananai', 'album' => 'rave-eclipse', 'genre' => 'pop', 'duration' => 195, 'track_number' => 2, 'plays' => 48000000, 'explicit' => false],
        ['title' => 'Sesso occasionale', 'artist' => 'tananai', 'album' => 'rave-eclipse', 'genre' => 'pop', 'duration' => 227, 'track_number' => 3, 'plays' => 62000000, 'explicit' => true],
        ['title' => 'Baby Goddamn', 'artist' => 'tananai', 'album' => 'rave-eclipse', 'genre' => 'pop', 'duration' => 188, 'track_number' => 4, 'plays' => 39000000, 'explicit' => true],

        // Elodie - OK. Respira
        ['title' => 'OK. Respira', 'artist' => 'elodie', 'album' => 'ok-respira', 'genre' => 'pop', 'duration' => 218, 'track_number' => 1, 'plays' => 27000000, 'explicit' => false],
        ['title' => 'A fari spenti', 'artist' => 'elodie', 'album' => 'ok-respira', 'genre' => 'pop', 'duration' => 192, 'track_number' => 2, 'plays' => 34000000, 'explicit' => false],
        ['title' => 'Purple in the Sky', 'artist' => 'elodie', 'album' => 'ok-respira', 'genre' => 'pop', 'duration' => 205, 'track_number' => 3, 'plays' => 21000000, 'explicit' => false],

        // Marracash - Persona
        ['title' => 'Persona', 'artist' => 'marracash', 'album' => 'persona', 'genre' => 'hip-hop', 'duration' => 235, 'track_number' => 1, 'plays' => 58000000, 'explicit' => true],
        ['title' => 'Sua maestà', 'artist' => 'marracash', 'album' => 'persona', 'genre' => 'hip-hop', 'duration' => 215, 'track_number' => 2, 'plays' => 46000000, 'explicit' => true],
        ['title' => 'Perdere tutto', 'artist' => 'marracash', 'album' => 'persona', 'genre' => 'hip-hop', 'duration' => 198, 'track_number' => 3, 'plays' => 41000000, 'explicit' => false],
        ['title' => 'Crudelia', 'artist' => 'marracash', 'album' => 'persona', 'genre' => 'hip-hop', 'duration' => 223, 'track_number' => 4, 'plays' => 38000000, 'explicit' => true],

        // Salmo - Flop
        ['title' => 'kumite', 'artist' => 'salmo', 'album' => 'flop', 'genre' => 'hip-hop', 'duration' => 213, 'track_number' => 1, 'plays' => 52000000, 'explicit' => true],
        ['title' => 'MILANO', 'artist' => 'salmo', 'album' => 'flop', 'genre' => 'hip-hop', 'duration' => 197, 'track_number' => 2, 'plays' => 44000000, 'explicit' => true],
        ['title' => '90MIN', 'artist' => 'salmo', 'album' => 'flop', 'genre' => 'hip-hop', 'duration' => 185, 'track_number' => 3, 'plays' => 35000000, 'explicit' => true],
        ['title' => 'ALTA MAREA', 'artist' => 'salmo', 'album' => 'flop', 'genre' => 'hip-hop', 'duration' => 208, 'track_number' => 4, 'plays' => 41000000, 'explicit' => false],
    ];

    public function run(): void
    {
        $artists = Artist::all()->keyBy('slug');
        $albums = Album::all()->keyBy('slug');
        $genres = Genre::all()->keyBy('slug');

        $trackIndex = 0;

        foreach ($this->tracks as $track) {
            $songNum = ($trackIndex % 16) + 1;
            $trackIndex++;

            Track::create([
                'title' => $track['title'],
                'slug' => \Str::slug($track['title']) . '-' . Str::random(4),
                'album_id' => $albums[$track['album']]->id ?? null,
                'artist_id' => $artists[$track['artist']]->id,
                'genre_id' => $genres[$track['genre']]->id ?? null,
                'duration' => $track['duration'],
                'track_number' => $track['track_number'],
                'plays_count' => $track['plays'],
                'file_path' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-' . $songNum . '.mp3',
                'cover' => $track['album'] ? ($albums[$track['album']]->cover ?? null) : null,
                'is_explicit' => $track['explicit'],
                'is_available' => true,
            ]);
        }
    }
}
