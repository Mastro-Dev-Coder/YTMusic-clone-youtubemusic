<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class AlbumSeeder extends Seeder
{
    public function run(): void
    {
        $artists = Artist::all()->keyBy('slug');
        $genres = Genre::all()->keyBy('slug');

        $albums = [
            ['title' => 'Dio lo sa', 'slug' => 'dio-lo-sa', 'artist' => 'geolier', 'genre' => 'hip-hop', 'type' => 'album', 'year' => 2024, 'release_date' => '2024-06-07', 'cover' => 'https://coverartarchive.org/release/7ca2f692-e91a-4eca-a64d-0de8db00d2ee/front'],
            ['title' => 'X2VR', 'slug' => 'x2vr', 'artist' => 'sfera-ebbasta', 'genre' => 'trap', 'type' => 'album', 'year' => 2023, 'release_date' => '2023-11-17', 'cover' => 'https://coverartarchive.org/release/51030846-c9a0-42b2-8ff8-98c11e7cb026/front'],
            ['title' => 'Italiano', 'slug' => 'italiano', 'artist' => 'sfera-ebbasta', 'genre' => 'trap', 'type' => 'album', 'year' => 2022, 'release_date' => '2022-05-06', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music114/v4/bc/1b/ca/bc1bcae5-83cf-02e5-7ed0-bccefb6d9c00/20UMGIM46493.rgb.jpg/600x600bb.jpg'],
            ['title' => 'Sirio', 'slug' => 'sirio', 'artist' => 'lazza', 'genre' => 'hip-hop', 'type' => 'album', 'year' => 2022, 'release_date' => '2022-04-08', 'cover' => 'https://coverartarchive.org/release/d211bd4e-bdde-454e-a63d-b2540a91e4b7/front'],
            ['title' => 'Ghettolimpo', 'slug' => 'ghettolimpo', 'artist' => 'mahmood', 'genre' => 'pop', 'type' => 'album', 'year' => 2021, 'release_date' => '2021-06-11', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music125/v4/ce/af/3a/ceaf3a27-0823-99b1-e25d-afa912e032c2/21UMGIM40996.rgb.jpg/600x600bb.jpg'],
            ['title' => 'Blu celeste', 'slug' => 'blu-celeste', 'artist' => 'blanco', 'genre' => 'pop', 'type' => 'album', 'year' => 2021, 'release_date' => '2021-09-10', 'cover' => 'https://coverartarchive.org/release/3e80ee64-9b43-49fe-a28c-282db5ced770/front'],
            ['title' => 'Rush!', 'slug' => 'rush', 'artist' => 'maneskin', 'genre' => 'rock', 'type' => 'album', 'year' => 2023, 'release_date' => '2023-01-20', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music118/v4/e9/1a/75/e91a75f6-8508-618a-1319-a8e951b5c082/886447318348.jpg/600x600bb.jpg'],
            ['title' => 'Teatro d\'ira - Vol. I', 'slug' => 'teatro-dira', 'artist' => 'maneskin', 'genre' => 'rock', 'type' => 'album', 'year' => 2021, 'release_date' => '2021-03-19', 'cover' => 'https://archive.org/download/mbid-47590bfe-4c85-421b-a727-c5c89e5d47e3/mbid-47590bfe-4c85-421b-a727-c5c89e5d47e3-34683351947.jpg'],
            ['title' => 'Voglia di vivere', 'slug' => 'voglia-di-vivere', 'artist' => 'angelina-mango', 'genre' => 'pop', 'type' => 'album', 'year' => 2024, 'release_date' => '2024-05-17', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music126/v4/33/55/5a/33555a33-6af2-e3d9-26a3-da409cad8c82/4050538934281.jpg/600x600bb.jpg'],
            ['title' => 'E poi siamo finiti nel vortice', 'slug' => 'vortice', 'artist' => 'annalisa', 'genre' => 'pop', 'type' => 'album', 'year' => 2023, 'release_date' => '2023-09-29', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music116/v4/1e/7d/e8/1e7de8dc-8c53-e536-3c5b-22937fb8a37d/5054197756337.jpg/600x600bb.jpg'],
            ['title' => 'Ferite', 'slug' => 'ferite', 'artist' => 'capo-plaza', 'genre' => 'hip-hop', 'type' => 'album', 'year' => 2024, 'release_date' => '2024-04-19', 'cover' => 'https://coverartarchive.org/release/772ecb91-7c0a-4f1a-aa57-6edd473a34ec/front'],
            ['title' => 'L\'amore', 'slug' => 'lamore', 'artist' => 'madame', 'genre' => 'pop', 'type' => 'album', 'year' => 2023, 'release_date' => '2023-03-03', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music124/v4/70/04/dd/7004ddd1-0502-7574-7f48-39ec4375dfb6/825646262946.jpg/600x600bb.jpg'],
            ['title' => 'Fake News', 'slug' => 'fake-news', 'artist' => 'pinguini-tattici-nucleari', 'genre' => 'pop', 'type' => 'album', 'year' => 2022, 'release_date' => '2022-08-26', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music116/v4/e9/8e/6a/e98e6a20-3b09-5ea3-e672-cb63e7dcecfd/196871146449.jpg/600x600bb.jpg'],
            ['title' => 'Rave, eclissi', 'slug' => 'rave-eclipse', 'artist' => 'tananai', 'genre' => 'pop', 'type' => 'album', 'year' => 2022, 'release_date' => '2022-09-16', 'cover' => 'https://archive.org/download/mbid-9a4889db-23e7-4f40-b2de-cc1c1604bb59/mbid-9a4889db-23e7-4f40-b2de-cc1c1604bb59-40910617821.jpg'],
            ['title' => 'OK. Respira', 'slug' => 'ok-respira', 'artist' => 'elodie', 'genre' => 'pop', 'type' => 'album', 'year' => 2023, 'release_date' => '2023-03-10', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music116/v4/4f/94/f6/4f94f6a9-caa0-0301-7930-a8525ba84441/23UMGIM02531.rgb.jpg/600x600bb.jpg'],
            ['title' => 'Persona', 'slug' => 'persona', 'artist' => 'marracash', 'genre' => 'hip-hop', 'type' => 'album', 'year' => 2019, 'release_date' => '2019-10-31', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music118/v4/8b/59/3b/8b593bf6-aaf9-e4fa-d913-137d34244ef7/00602547966452.rgb.jpg/600x600bb.jpg'],
            ['title' => 'Flop', 'slug' => 'flop', 'artist' => 'salmo', 'genre' => 'hip-hop', 'type' => 'album', 'year' => 2021, 'release_date' => '2021-10-01', 'cover' => 'https://is1-ssl.mzstatic.com/image/thumb/Music125/v4/0e/b7/3a/0eb73aa6-c908-ef98-f23a-a7587c6cccda/886448786320.jpg/600x600bb.jpg'],
        ];

        foreach ($albums as $album) {
            Album::create([
                'title' => $album['title'],
                'slug' => $album['slug'],
                'artist_id' => $artists[$album['artist']]->id,
                'genre_id' => $genres[$album['genre']]->id,
                'cover' => $album['cover'],
                'type' => $album['type'],
                'year' => $album['year'],
                'release_date' => $album['release_date'],
            ]);
        }
    }
}
