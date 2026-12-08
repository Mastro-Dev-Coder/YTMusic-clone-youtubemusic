<?php

namespace Database\Seeders;

use App\Models\Artist;
use Illuminate\Database\Seeder;

class ArtistSeeder extends Seeder
{
    public function run(): void
    {
        $artists = [
            ['name' => 'Geolier', 'slug' => 'geolier', 'bio' => 'Emanuele Palumbo, noto come Geolier, è un rapper italiano di Secondigliano, Napoli. Campione di Sanremo Giovani 2024.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/b/b5/Geolier_RadioBruno_Sanremo_2024_%282%29.png', 'verified' => true, 'followers_count' => 5200000],
            ['name' => 'Sfera Ebbasta', 'slug' => 'sfera-ebbasta', 'bio' => 'Gionata Boschetti, noto come Sfera Ebbasta, è un rapper e produttore discografico italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/b/b6/Sfera_Lloret.jpg/960px-Sfera_Lloret.jpg', 'verified' => true, 'followers_count' => 7800000],
            ['name' => 'Lazza', 'slug' => 'lazza', 'bio' => 'Jacopo Lazzarini, noto come Lazza, è un rapper e produttore discografico italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/7/79/Lazza_during_an_interview_for_Radio_Bruno_in_2023.png', 'verified' => true, 'followers_count' => 4100000],
            ['name' => 'Mahmood', 'slug' => 'mahmood', 'bio' => 'Alessandro Mahmoud, noto come Mahmood, è un cantautore italiano di origini egiziane.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/a/a9/Mahmood_%28Feb_2024%3B_02%29_%28cropped%29.png', 'verified' => true, 'followers_count' => 3400000],
            ['name' => 'Blanco', 'slug' => 'blanco', 'bio' => 'Riccardo Fabbriconi, noto come Blanco, è un cantautore italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/5/53/Blanco_during_an_interview_for_Radio_Bruno_in_2022.png', 'verified' => true, 'followers_count' => 3600000],
            ['name' => 'Måneskin', 'slug' => 'maneskin', 'bio' => 'I Måneskin sono un gruppo musicale rock italiano formato a Roma nel 2016. Vincitori del Festival di Sanremo 2021 e dell\'Eurovision Song Contest 2021.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3b/Maneskin_2018.jpg/960px-Maneskin_2018.jpg', 'verified' => true, 'followers_count' => 9200000],
            ['name' => 'Angelina Mango', 'slug' => 'angelina-mango', 'bio' => 'Angelina Mango è una cantautrice italiana, vincitrice del Festival di Sanremo 2024.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/db/Angelina_Mango_01_%28cropped%29.jpg/960px-Angelina_Mango_01_%28cropped%29.jpg', 'verified' => true, 'followers_count' => 2800000],
            ['name' => 'Annalisa', 'slug' => 'annalisa', 'bio' => 'Annalisa Scarrone, nota come Annalisa, è una cantautrice italiana.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/84/Annalisa_al_suo_concerto_al_Forum_di_Milano_%28cropped%29.jpg/960px-Annalisa_al_suo_concerto_al_Forum_di_Milano_%28cropped%29.jpg', 'verified' => true, 'followers_count' => 3900000],
            ['name' => 'Capo Plaza', 'slug' => 'capo-plaza', 'bio' => 'Luca D\'Orso, noto come Capo Plaza, è un rapper italiano di Salerno.', 'image' => 'https://cdn-images.dzcdn.net/images/artist/7e53caad5d69e73742fbbb48533d73fe/1000x1000-000000-80-0-0.jpg', 'verified' => true, 'followers_count' => 3200000],
            ['name' => 'Madame', 'slug' => 'madame', 'bio' => 'Francesca Calearo, nota come Madame, è una cantautrice e rapper italiana.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/4/4e/Madame_RadioBruno_Festival_di_Sanremo_2023.jpg', 'verified' => true, 'followers_count' => 2100000],
            ['name' => 'Pinguini Tattici Nucleari', 'slug' => 'pinguini-tattici-nucleari', 'bio' => 'I Pinguini Tattici Nucleari sono un gruppo musicale pop rock italiano formato a Bergamo.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/Pinguini_Tattici_Nucleari_in_Assago_Forum%2C_2022-07-04_%281%29.jpg/960px-Pinguini_Tattici_Nucleari_in_Assago_Forum%2C_2022-07-04_%281%29.jpg', 'verified' => true, 'followers_count' => 3300000],
            ['name' => 'The Kolors', 'slug' => 'the-kolors', 'bio' => 'I The Kolors sono un gruppo musicale pop rock italiano formato a Milano. Vincitori di Amici 14.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/e/eb/The_Kolors_RadioBruno_Sanremo2024.png/960px-The_Kolors_RadioBruno_Sanremo2024.png', 'verified' => true, 'followers_count' => 2500000],
            ['name' => 'Tananai', 'slug' => 'tananai', 'bio' => 'Alberto Cotta Ramusino, noto come Tananai, è un cantautore italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/8/85/Tananai_%28Feb_2023%29_%28cropped%29.png', 'verified' => true, 'followers_count' => 1800000],
            ['name' => 'Elodie', 'slug' => 'elodie', 'bio' => 'Elodie Di Patrizi, nota come Elodie, è una cantante e modella italiana.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/3e/Elodie-7993.jpg/960px-Elodie-7993.jpg', 'verified' => true, 'followers_count' => 2700000],
            ['name' => 'Marracash', 'slug' => 'marracash', 'bio' => 'Fabio Bartolo Rizzo, noto come Marracash, è un rapper e produttore discografico italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/2/29/Marracash_m2o.jpg/960px-Marracash_m2o.jpg', 'verified' => true, 'followers_count' => 3500000],
            ['name' => 'Emma', 'slug' => 'emma', 'bio' => 'Emmeta Marrone, nota come Emma, è una cantante italiana. Vincitrice di Amici 9.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/a/a4/Emma_%28Oct_2023%29_%28cropped%29.png', 'verified' => true, 'followers_count' => 3100000],
            ['name' => 'Guè', 'slug' => 'gue', 'bio' => 'Cosimo Fini, noto come Guè, è un rapper e produttore discografico italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/d/d5/Gu%C3%A8_Celebrity_Hunted_4_2024.png/330px-Gu%C3%A8_Celebrity_Hunted_4_2024.png', 'verified' => true, 'followers_count' => 2900000],
            ['name' => 'Fedez', 'slug' => 'fedez', 'bio' => 'Federico Leonardo Lucia, noto come Fedez, è un rapper e conduttore televisivo italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/3/39/Fedez_crop%2C_Grugliasco_%28TO%29%2C_2015-07-18.jpg/960px-Fedez_crop%2C_Grugliasco_%28TO%29%2C_2015-07-18.jpg', 'verified' => true, 'followers_count' => 4800000],
            ['name' => 'Rkomi', 'slug' => 'rkomi', 'bio' => 'Mirko Manuele, noto come Rkomi, è un rapper e cantautore italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/9/9b/Rkomi_%28Feb_2025%29.png', 'verified' => true, 'followers_count' => 1900000],
            ['name' => 'Salmo', 'slug' => 'salmo', 'bio' => 'Mauro Arnaudo, noto come Salmo, è un rapper e produttore discografico italiano.', 'image' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/8/8d/Salmo_%2813267007173%29.jpg/960px-Salmo_%2813267007173%29.jpg', 'verified' => true, 'followers_count' => 3100000],
        ];

        foreach ($artists as $artist) {
            Artist::create($artist);
        }
    }
}
