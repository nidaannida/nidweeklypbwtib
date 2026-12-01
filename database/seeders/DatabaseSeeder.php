<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Nette\Utils\Random;
use App\Models\Berita;
use Database\Seeders\MahasiswaSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
   public function run(): void
{
    Berita::factory(5)->create();

    $this->call([
        MahasiswaSeeder::class,
    ]);
        //DB::table('users')->insert([
            //'name' => 'Destya Chiara',
            //'email' => 'destyatedya@gmail.com',
            //'password' => Hash::make('destyaa'),
        //]);

        //User::factory()->create([
            //'name' => 'Test User',
            //'email' => 'test@example.com',
        //]);

        DB::table('beritas')->insert([
            'judul' => 'Kita Nggak Pernah Ada',
            'slug' => 'kita-nggak-pernah-ada',
            'penulis' => 'Destyatedya',
            'konten' => 'kita nggak pernah ada. lucunya, aku pernah menganggapmu sebagai rumah, tempat segala lelah ingin pulang. sementara bagimu, mungkin aku hanya persinggahan yang bahkan tak pernah benar-benar ingin kau tinggali. kita punya banyak cerita, tapi tak pernah punya nama. punya rasa, tapi tak pernah berani saling menggenggam. kita saling mendekat seolah ada masa depan yang menunggu, padahal sejak awal, mungkin hanya aku yang diam-diam membangun harapan. aku pernah mengira tatapanmu adalah jawaban, perhatianmu adalah pertanda, dan hadirmu adalah awal dari sesuatu yang akan bertahan lama. ternyata, aku hanya terlalu pandai menerjemahkan hal-hal sederhana menjadi sesuatu yang istimewa. dan sekarang, ketika semuanya perlahan menjauh, aku bahkan tak tahu harus menyebut kehilangan ini dengan apa. sebab bagaimana mungkin aku kehilangan seseorang yang tak pernah benar-benar menjadi milikku? tak ada perpisahan yang bisa kuceritakan, tak ada kenangan yang bisa kuakui di hadapan dunia, tak ada hubungan yang bisa kukenang sebagai sesuatu yang pernah kita perjuangkan bersama. sebab pada akhirnya, kita nggak pernah benar-benar ada. hanya dua manusia yang pernah saling menemukan, lalu membiarkan waktu memisahkan mereka tanpa pernah sepakat untuk bersama. dan mungkin, bagian paling menyedihkan dari semuanya bukanlah tentang kamu yang pergi, melainkan tentang aku yang harus belajar mengikhlaskan sesuatu yang bahkan tak pernah sempat kumiliki.sebab ternyata, ada cinta yang tak pernah selesai bukan karena kurang diperjuangkan, melainkan karena sejak awal, hanya satu hati yang menganggapnya sebagai cinta.'
        ]);
    }
}
