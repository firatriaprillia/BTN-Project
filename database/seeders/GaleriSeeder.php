<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galeriList = [
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczMWS6w5XRFh68i0nykMXILvyqH_-ytKazUlcjX6y2TkmC39I-xBEx8EvnbP-v2DmRICkXxQw4gptYDh6HBgfj105MRwafXZZmRXCVfa4zZGvtrHLk-ch8_CC2dDlb8Qe0gi4GjeuRPUs9H0ajHzKcf3=w809-h1011-s-no-gm?authuser=0'
            ],
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczOO_a7J668FBNDMZww9zjKXGlyvfp7wCt4Eg7NZGfZGrczUHz_sH1L5idmf4KNqtUvlUIzoWcPoONIeSKd7ZUxd-s2zxHeCKgfA1ClgbKWDKPL0yx2wU7hcsw2KPJ_RKUAcpDYkjluPWz57eZjo4v96=w809-h1011-s-no-gm?authuser=0'
            ],
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczP3I8YscypumzqzCvsMx_45BCzPFBknFST2wzxjZq2qK7GIaUIMerYNElqtZsXyTJadDiQWsGaeHSQ8aEKrecESypg-nIRJWQqc9IbgF_x5xX-sXSIFXUxrYOmgtGPB7Y4H99N3L0YOCZJrvxiIB4Oi=w809-h1011-s-no-gm?authuser=0'
            ],
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczNzUB7Qo17KgUyvEz9U5L3JxmvINwUOVpzMjp-_ORdXlDx_MX_iFPNfYq22OLOhKv6l-ZNuILwMp3egAIHsBFcJ2hS-vtpHQEjdICMsbhNYFarhpI8LId0rF-IvvOMagQW8OT6UgBSOkIUdIAlBnCYa=w809-h1011-s-no-gm?authuser=0'
            ],
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczMQMOp_kGGeM3mSzOweJnCd9OtlM5mPhrOcAz1d9no_Sr8pKST_gF6lR46__Wk8-fElcS2EXablvK0MfpLkVPcsBHAAiCdduP09XVPTZytdbfAnUX-fi4ccPG3XsiuFSpSD68Gi-fZs6O1mxxGBNMzE=w809-h1011-s-no-gm?authuser=0'
            ],
            [
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczO_PvenDnF-Fc0vD5DVehAwVT3fhQUe2t9FED_8-7gMk3XVjLO88wM3dFCkA1j__8S4iebTPKY60UsuYtIdQEDbM1YQHsRunM8HmRRafVQiZ2_ZEnLeoDPmxrijj4l89GwFhifvW-uhHym9OBcNvgi2=w809-h1011-s-no-gm?authuser=0'
            ]
            ];

            DB::table('galeris')->insert($galeriList);
    }
}
