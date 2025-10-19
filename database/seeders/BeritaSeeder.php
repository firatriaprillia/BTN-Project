<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $beritaList = [
            [
                'judul' => 'Perayaan HUT RI yang ke-80',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczNYNn2lImNNgIwMgFJdrP-xre00E4rOEpVdseBnRB4P70fz8G1x2e1IM8M6A_Tywmh4wadSjGMfjVP5CEzBHWd2Q2dOCH-0ryA6vc1BqNHIoGO6T7nn-mbqNmF_vmUZN1xaVoJLdF0GDueI1rilUrlM=w1797-h1011-s-no-gm?authuser=0',
                'isi' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repudiandae voluptate ducimus laborum asperiores deleniti error laudantium. Cum corporis repellendus, nemo alias praesentium eum vel ipsum quibusdam voluptatibus? Doloribus molestiae voluptatum delectus magni voluptatibus. Quasi deserunt corrupti reiciendis, laudantium quae eveniet nulla vero id, at nesciunt quaerat laborum, mollitia amet illum? ujang eti kodir hajar dudung atip uu dede anas suroh ndad topik'
            ],
            [
                'judul' => 'Talkshow With Internship Students From America',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczNl5robEV9FwR6I4PYOoF4s-Ky2fZTU2k7EPGDd1iZBsoEHeTjGpzy6GBljpDPRqSQrpnlCzg0Lk3VUko9USh7norqDhWf5eLmDATPJMTjC2TTSF832xtW1b8NJj7d1zSkPE2v74h3Ic-8Rje3AfDLm=w1797-h1011-s-no-gm?authuser=0',
                'isi' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repudiandae voluptate ducimus laborum asperiores deleniti error laudantium. Cum corporis repellendus, nemo alias praesentium eum vel ipsum quibusdam voluptatibus? Doloribus molestiae voluptatum delectus magni voluptatibus. Quasi deserunt corrupti reiciendis, laudantium quae eveniet nulla vero id, at nesciunt quaerat laborum, mollitia amet illum?'
            ],
            [
                'judul' => 'Aksi Ekologi MPLS',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczN8jddED_lBSmyPBULZL0FJdxhp2suSvnKddaeeElqBAY5tzf3K97BpkoUd5npr8ze1TLFguQoQ4ME6gmD4eDbSgN9PHpRVzxat4SbokQzOseVnPDheKkGzHf0rg2PY8AAmItJ0RHndB02Y9zscfxQt=w1349-h1011-s-no-gm?authuser=0',
                'isi' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repudiandae voluptate ducimus laborum asperiores deleniti error laudantium. Cum corporis repellendus, nemo alias praesentium eum vel ipsum quibusdam voluptatibus? Doloribus molestiae voluptatum delectus magni voluptatibus. Quasi deserunt corrupti reiciendis, laudantium quae eveniet nulla vero id, at nesciunt quaerat laborum, mollitia amet illum?'
            ],
            [
                'judul' => 'Kegiatan MBG Setiap Pagi di SMKN 4 Tasikmalaya',
                'gambar' => 'https://lh3.googleusercontent.com/pw/AP1GczPa1-QlkjMXc45KFZ0GaDES1m2YzLxRRt1oIdd5kULq0h4jL8Cz97oj57hMh8Tt5UWmDRkgKz3FpF3e4fBmxU4OOAN_w6LMJoH1UwUhPkrS8oIfKRDRfd6ad_SoyEOe5XIogAmmH-VtJOCcamdQ_Rs5=w1797-h1011-s-no-gm?authuser=0',
                'isi' => 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Repudiandae voluptate ducimus laborum asperiores deleniti error laudantium. Cum corporis repellendus, nemo alias praesentium eum vel ipsum quibusdam voluptatibus? Doloribus molestiae voluptatum delectus magni voluptatibus. Quasi deserunt corrupti reiciendis, laudantium quae eveniet nulla vero id, at nesciunt quaerat laborum, mollitia amet illum?'
            ]
            ];

            DB::table('beritas')->insert($beritaList);
    }
}
