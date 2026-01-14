<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;

class ArticleSeeder extends Seeder
{
    public function run()
    {
        Article::create([
            'judul' => 'Cara Membaca Buku dengan Efektif dan Menyenangkan',
            'isi' => 'Membaca buku bukan hanya tentang menyelesaikan halaman demi halaman, tapi tentang memahami dan menikmati prosesnya. Berikut tips membaca buku yang efektif:

1. Pilih Waktu yang Tepat
Tentukan waktu khusus untuk membaca, misalnya pagi hari sebelum beraktivitas atau malam hari sebelum tidur. Konsistensi adalah kunci!

2. Ciptakan Suasana Nyaman
Pilih tempat yang tenang dengan pencahayaan yang cukup. Bisa di kamar, taman, atau kafe favoritmu. Siapkan minuman hangat untuk menemani.

3. Buat Target Realistis
Tidak perlu memaksakan menyelesaikan banyak halaman. Mulai dengan 10-20 halaman per hari, yang penting konsisten.

4. Catat Hal Menarik
Siapkan notes untuk menulis kutipan favorit atau insight yang kamu dapatkan. Ini membantu mengingat dan merenungkan isi buku.

5. Diskusikan dengan Teman
Ajak teman untuk membaca buku yang sama dan diskusikan bersama. Ini membuat membaca jadi lebih seru!

6. Jangan Memaksakan Diri
Kalau buku terasa membosankan, tidak apa-apa untuk beralih ke buku lain. Reading should be enjoyable, not a chore!

Tips Bonus:
- Gunakan bookmark lucu agar semangat membaca
- Join komunitas baca online untuk rekomendasi buku
- Buat reading journal untuk track buku yang sudah dibaca
- Challenge diri sendiri dengan reading challenge tahunan

Happy reading! 📚✨',
            'penulis' => 'Book Lover',
            'tanggal_publikasi' => now()->subDays(2),
            'kategori' => 'Literasi',
        ]);

        Article::create([
            'judul' => '5 Tips Skincare Simpel untuk Pemula',
            'isi' => 'Baru mau mulai skincare tapi bingung harus mulai dari mana? Tenang! Berikut panduan simpel untuk pemulai:

1. Kenali Jenis Kulitmu
Apakah kulitmu kering, berminyak, kombinasi, atau sensitif? Ini penting untuk memilih produk yang tepat.

2. Mulai dengan 3 Produk Dasar
- Facial wash: bersihkan wajah 2x sehari
- Moisturizer: jaga kelembaban kulit
- Sunscreen: lindungi dari sinar UV (yang paling penting!)

3. Jangan Terburu-buru
Introduce produk baru satu per satu dengan jarak 1-2 minggu. Ini membantu mengidentifikasi jika ada produk yang tidak cocok.

4. Konsistensi adalah Kunci
Skincare butuh waktu minimal 28 hari untuk melihat hasil. Jadi sabar ya!

5. Less is More
Tidak perlu banyak-banyak produk. Fokus pada kualitas dan konsistensi.

Ingat: Skincare adalah self-care. Nikmati prosesnya dan jangan bandingkan kulitmu dengan orang lain! 💖',
            'penulis' => 'Skincare Enthusiast',
            'tanggal_publikasi' => now()->subDays(5),
            'kategori' => 'Kecantikan',
        ]);

        Article::create([
            'judul' => 'Productive Morning Routine untuk Memulai Hari',
            'isi' => 'Morning routine yang baik bisa menentukan produktivitas sepanjang hari. Yuk coba rutinitas pagi ini:

06:00 - Bangun Pagi
Bangun di waktu yang sama setiap hari. Set alarm jauh dari tempat tidur agar terpaksa bangun!

06:15 - Hydrate
Minum segelas air putih hangat dengan perasan lemon untuk detox alami.

06:30 - Gerakkan Tubuh
Yoga, stretching, atau jalan pagi 15-20 menit. Ini membuat tubuh lebih fresh!

07:00 - Mandi & Skincare
Mandi air hangat dan lakukan skincare routine. Me time yang menyenangkan!

07:30 - Sarapan Sehat
Jangan skip sarapan! Pilih menu bergizi seperti oatmeal, telur, atau smoothie bowl.

08:00 - Planning
Review to-do list hari ini. Prioritaskan 3 hal penting yang harus diselesaikan.

08:30 - Siap Beraktivitas
Mulai hari dengan pikiran positif dan energi penuh!

Tips: Hindari cek HP/sosmed 1 jam pertama setelah bangun. Trust me, it makes a huge difference! 🌅',
            'penulis' => 'Productivity Coach',
            'tanggal_publikasi' => now()->subDays(7),
            'kategori' => 'Lifestyle',
        ]);

        Article::create([
            'judul' => 'Journaling untuk Kesehatan Mental',
            'isi' => 'Journaling adalah salah satu cara terbaik untuk menjaga kesehatan mental. Manfaatnya luar biasa:

Manfaat Journaling:
- Mengurangi stress dan anxiety
- Meningkatkan self-awareness
- Membantu memproses emosi
- Meningkatkan kreativitas
- Tracking personal growth

Cara Memulai Journaling:

1. Pilih Media yang Nyaman
Bisa notebook fisik atau digital (notes app). Yang penting kamu nyaman!

2. Tidak Ada Aturan Baku
Tulis apapun yang ada di pikiran. Tidak perlu rapi atau terstruktur.

3. Konsisten Lebih Penting dari Panjang
Lebih baik 5 menit setiap hari daripada 1 jam seminggu sekali.

Ide Journaling Prompt:
- 3 hal yang aku syukuri hari ini
- Apa yang membuatku bahagia hari ini?
- Challenge apa yang aku hadapi dan bagaimana aku mengatasinya?
- Apa yang ingin aku capai minggu ini?
- Reflection: Apa yang aku pelajari hari ini?

Journaling Time:
- Pagi: untuk set intention hari ini
- Malam: untuk reflection dan gratitude

Start small, stay consistent! 📝💭',
            'penulis' => 'Mental Health Advocate',
            'tanggal_publikasi' => now()->subDays(10),
            'kategori' => 'Self Development',
        ]);
    }
}