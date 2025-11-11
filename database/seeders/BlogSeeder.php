<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::create(
            // [
                [
                    "title" => "Mobil Listrik dan Masa Depan Transportasi Hijau",
                    "slug" => "mobil-listrik-dan-masa-depan-transportasi-hijau",
                    "author" => "EcoTech Journal",
                    "body" => "Mobil listrik kini menjadi simbol perubahan menuju energi bersih. Berbagai produsen otomotif besar berlomba-lomba menghadirkan model terbaru dengan daya jelajah yang semakin jauh dan waktu pengisian baterai yang singkat. Selain mengurangi polusi udara, kendaraan listrik juga dinilai lebih hemat biaya perawatan dibandingkan mobil konvensional. Pemerintah di banyak negara turut memberikan insentif pajak untuk mendorong masyarakat beralih ke transportasi ramah lingkungan. Namun, ketersediaan stasiun pengisian daya masih menjadi tantangan utama dalam memperluas adopsi teknologi ini.",
                    "published_at" => "2025-01-15"
                ]
            //     ,
            //     [
            //         "title" => "Inovasi Chip 3nm Membuka Era Baru Komputasi",
            //         "slug" => "inovasi-chip-3nm-membuka-era-baru-komputasi",
            //         "author" => "SiliconWorld",
            //         "body" => "Produsen semikonduktor global telah berhasil mengembangkan chip dengan ukuran 3 nanometer yang mampu meningkatkan performa hingga 35% dan efisiensi daya hingga 40% dibanding generasi sebelumnya. Teknologi ini akan digunakan pada smartphone premium, laptop, serta perangkat AI generasi baru. Dengan kepadatan transistor yang sangat tinggi, chip 3nm memungkinkan perangkat menjalankan aplikasi berat seperti pemrosesan gambar, simulasi 3D, dan pembelajaran mesin dengan lebih cepat. Meski demikian, biaya produksi yang tinggi masih menjadi kendala bagi produsen kecil untuk mengadopsinya.",
            //         "published_at" => "2025-01-18"
            //     ],
            //     [
            //         "title" => "Cloud Computing Jadi Fondasi Transformasi Digital",
            //         "slug" => "cloud-computing-fadi-fondasi-transformasi-digital",
            //         "author" => "DataInsight",
            //         "body" => "Layanan cloud computing kini menjadi tulang punggung bagi hampir semua industri modern. Dengan kemampuan penyimpanan dan komputasi berbasis internet, perusahaan tidak lagi perlu mengelola infrastruktur IT fisik yang mahal. Cloud juga memungkinkan kolaborasi jarak jauh dan akses data secara real time. Selain itu, teknologi ini berperan penting dalam mendukung pengembangan AI dan big data. Namun, isu keamanan data dan privasi pengguna masih menjadi perhatian utama. Solusinya adalah dengan mengimplementasikan sistem enkripsi dan kontrol akses yang ketat.",
            //         "published_at" => "2025-01-20"
            //     ],
            //     [
            //         "title" => "Kebangkitan Industri Game Melalui Teknologi VR",
            //         "slug" => "kebangkitan-industri-game-melalui-teknologi-vr",
            //         "author" => "GamerTech",
            //         "body" => "Teknologi Virtual Reality (VR) membawa industri game ke level yang benar-benar baru. Dengan headset canggih dan kontroler sensorik, pemain kini dapat merasakan pengalaman bermain yang imersif. Selain untuk hiburan, VR juga dimanfaatkan di sektor pendidikan dan pelatihan profesional. Banyak pengembang berlomba menciptakan dunia virtual dengan grafis realistis yang menantang batas kreativitas. Meskipun demikian, harga perangkat VR yang masih tinggi dan keterbatasan konten membuat adopsinya belum merata di seluruh dunia.",
            //         "published_at" => "2025-01-22"
            //     ],
            //     [
            //         "title" => "Internet of Things Membawa Rumah Jadi Lebih Pintar",
            //         "slug" => "internet-of-things-membawa-rumah-jadi-lebih-pintar",
            //         "author" => "SmartHome ID",
            //         "body" => "Konsep Internet of Things (IoT) telah mengubah cara manusia berinteraksi dengan lingkungan sekitarnya. Rumah kini bisa menjadi ‘pintar’ dengan bantuan perangkat terhubung seperti lampu otomatis, kamera keamanan, hingga kulkas yang mampu mendeteksi persediaan makanan. Semua perangkat dapat dikontrol melalui smartphone dengan mudah. Keunggulan utama IoT adalah efisiensi dan kenyamanan yang ditawarkan kepada pengguna. Namun, tantangan terbesar terletak pada keamanan data karena semakin banyak perangkat berarti semakin banyak potensi celah siber.",
            //         "published_at" => "2025-01-24"
            //     ],
            //     [
            //         "title" => "Perkembangan Robotika di Dunia Industri",
            //         "slug" => "perkembangan-robotika-di-dunia-industri",
            //         "author" => "TechFactory News",
            //         "body" => "Robot kini tidak hanya ditemukan di pabrik besar, tetapi juga di berbagai sektor seperti kesehatan, logistik, dan pertanian. Dengan dukungan kecerdasan buatan, robot modern dapat beradaptasi terhadap perubahan lingkungan dan bekerja berdampingan dengan manusia. Dalam industri manufaktur, penggunaan robot mampu meningkatkan produktivitas sekaligus mengurangi kesalahan produksi. Meski demikian, kekhawatiran mengenai hilangnya pekerjaan manusia akibat otomasi masih menjadi perdebatan panjang di banyak negara.",
            //         "published_at" => "2025-01-27"
            //     ],
            //     [
            //         "title" => "Keamanan Siber Jadi Prioritas di Era Digital",
            //         "slug" => "keamanan-siber-jadi-prioritas-di-era-digital",
            //         "author" => "CyberUpdate",
            //         "body" => "Dengan semakin banyaknya aktivitas digital, ancaman siber juga meningkat pesat. Serangan ransomware, phishing, dan kebocoran data kini menjadi tantangan utama bagi perusahaan dan individu. Oleh karena itu, keamanan siber tidak lagi dianggap sebagai pilihan, melainkan kebutuhan mutlak. Implementasi enkripsi, firewall cerdas, dan autentikasi multifaktor menjadi langkah wajib untuk melindungi data sensitif. Pemerintah di berbagai negara juga mulai memperketat regulasi untuk memastikan keamanan sistem digital nasional.",
            //         "published_at" => "2025-01-30"
            //     ],
            //     [
            //         "title" => "Kecerdasan Buatan Mengubah Masa Depan Industri",
            //         "slug" => "kecerdasan-buatan-mengubah-masa-depan-industri",
            //         "author" => "TechDaily ID",
            //         "body" => "Kecerdasan buatan (AI) kini menjadi salah satu teknologi yang paling berpengaruh di berbagai sektor industri. Mulai dari otomasi pabrik, analisis data, hingga pelayanan pelanggan, AI memberikan efisiensi tinggi dan hasil yang lebih akurat. Perusahaan besar seperti Google, Amazon, dan Tesla terus mengembangkan algoritma pembelajaran mesin untuk memahami perilaku pengguna dan mempercepat pengambilan keputusan. Meski begitu, banyak pihak juga memperingatkan potensi risiko seperti hilangnya lapangan pekerjaan dan bias algoritma. Oleh karena itu, penting untuk memastikan penerapan AI berjalan secara etis dan bertanggung jawab.",
            //         "published_at" => "2025-01-10"
            //     ],
            //     [
            //         "title" => "Revolusi Internet of Things di Rumah Tangga Modern",
            //         "slug" => "revolusi-internet-of-things-di-rumah-tangga-modern",
            //         "author" => "SmartTech News",
            //         "body" => "Internet of Things (IoT) semakin melekat dalam kehidupan sehari-hari, terutama di rumah tangga modern. Perangkat seperti lampu pintar, kamera keamanan, dan asisten virtual kini saling terhubung melalui jaringan internet untuk memberikan kenyamanan dan efisiensi. Misalnya, pemilik rumah dapat mengatur suhu ruangan atau menyalakan lampu hanya dengan perintah suara. Selain kemudahan, IoT juga memberikan manfaat dalam efisiensi energi dan keamanan data. Namun, penting untuk memperhatikan perlindungan privasi agar data pribadi tidak disalahgunakan oleh pihak yang tidak bertanggung jawab.",
            //         "published_at" => "2025-01-14"
            //     ],
            //     [
            //         "title" => "Perkembangan Mobil Otonom dan Tantangannya",
            //         "slug" => "Perkembangan-mobil-otonom-dan-tantangannya",
            //         "author" => "AutoTech Asia",
            //         "body" => "Mobil otonom atau self-driving car menjadi salah satu inovasi terbesar dalam industri otomotif. Teknologi ini menggunakan sensor, kamera, radar, dan kecerdasan buatan untuk mengemudi tanpa intervensi manusia. Meski menawarkan kenyamanan dan keamanan lebih tinggi, pengembang menghadapi tantangan besar, seperti keputusan etis saat terjadi kecelakaan dan kebutuhan regulasi yang ketat. Beberapa negara telah melakukan uji coba di jalan umum, namun penerapannya masih terbatas. Di masa depan, mobil otonom diharapkan dapat mengurangi kemacetan dan kecelakaan, serta mengubah cara manusia berpindah tempat.",
            //         "published_at" => "2025-01-18"
            //     ],
            //     [
            //         "title" => "Blockchain Bukan Hanya Tentang Kripto",
            //         "slug" => "blockchain-bukan-hanya-tentang-kripto",
            //         "author" => "TechInsider Indonesia",
            //         "body" => "Banyak orang mengenal blockchain hanya sebagai teknologi di balik mata uang kripto seperti Bitcoin. Namun, sebenarnya blockchain memiliki potensi lebih luas. Teknologi ini dapat digunakan dalam logistik, kesehatan, hingga sistem pemilu karena sifatnya yang transparan dan sulit dimanipulasi. Setiap transaksi yang tercatat dalam blockchain diverifikasi oleh banyak pihak, sehingga mengurangi risiko kecurangan. Dalam dunia bisnis, blockchain juga mampu mempercepat proses audit dan meningkatkan kepercayaan antar perusahaan. Tantangan terbesarnya adalah skalabilitas dan konsumsi energi yang tinggi.",
            //         "published_at" => "2025-01-22"
            //     ],
            //     [
            //         "title" => "Teknologi 6G Akan Ubah Dunia Komunikasi",
            //         "slug" => "teknologi-6g-akan-ubah-dunia-komunikasi",
            //         "author" => "FutureTech Asia",
            //         "body" => "Meskipun jaringan 5G baru mulai diterapkan di banyak negara, penelitian mengenai teknologi 6G sudah dimulai. Jaringan ini diharapkan mampu menghadirkan kecepatan internet hingga 100 kali lipat lebih cepat dibanding 5G. Dengan kapasitas sebesar itu, teknologi 6G akan membuka peluang baru bagi augmented reality, virtual reality, serta konektivitas perangkat cerdas dalam skala besar. Selain kecepatan, 6G juga berfokus pada efisiensi energi dan keamanan data. Namun, tantangan besar masih ada dalam hal infrastruktur dan biaya pengembangan yang sangat tinggi.",
            //         "published_at" => "2025-01-26"
            //     ],
            //     [
            //         "title" => "Cloud Computing Jadi Fondasi Ekonomi Digital",
            //         "slug" => "cloud-computing-jadi-fondasi-ekonomi-digital",
            //         "author" => "DataToday",
            //         "body" => "Cloud computing atau komputasi awan kini menjadi pondasi utama dalam dunia digital. Banyak bisnis beralih ke layanan cloud untuk menyimpan data dan menjalankan aplikasi tanpa perlu membeli server fisik. Selain menghemat biaya, cloud juga memberikan fleksibilitas dan keamanan data yang lebih baik. Platform besar seperti Amazon Web Services, Google Cloud, dan Microsoft Azure bersaing dalam menghadirkan layanan terbaik. Namun, penggunaan cloud juga menuntut pemahaman yang baik tentang privasi dan enkripsi data agar terhindar dari kebocoran informasi sensitif.",
            //         "published_at" => "2025-01-29"
            //     ],
            //     [
            //         "title" => "Peran Big Data dalam Pengambilan Keputusan Bisnis",
            //         "slug" => "peran-big-data-dalam-pengambilan-keputusan-bisnis",
            //         "author" => "Analytica Journal",
            //         "body" => "Big Data menjadi aset penting dalam dunia bisnis modern. Dengan mengolah data dalam jumlah besar, perusahaan dapat memahami perilaku konsumen, memprediksi tren pasar, dan mengoptimalkan strategi pemasaran. Teknologi seperti Hadoop dan Spark memungkinkan analisis data dilakukan lebih cepat dan efisien. Namun, pengelolaan big data tidak hanya soal teknologi, tetapi juga etika. Perusahaan harus memastikan bahwa data pelanggan digunakan secara aman dan sesuai regulasi. Investasi dalam sumber daya manusia yang memahami analitik data juga menjadi kunci keberhasilan transformasi digital.",
            //         "published_at" => "2025-02-02"
            //     ],
            //     [
            //         "title" => "Inovasi Chipset 3nm Tingkatkan Performa Smartphone",
            //         "slug" => "inovasi-chipset-3nm-tingkatkan-performa-smartphone",
            //         "author" => "GadgetWorld",
            //         "body" => "Perusahaan semikonduktor terkemuka telah memperkenalkan chipset terbaru berbasis teknologi 3 nanometer yang menjanjikan peningkatan performa hingga 30 persen dan efisiensi daya 40 persen lebih baik dibanding generasi sebelumnya. Teknologi ini memungkinkan smartphone menjalankan aplikasi berat seperti game dan AI tanpa lag. Selain itu, efisiensi daya yang meningkat membuat baterai bertahan lebih lama. Tantangan utama dalam produksi chip 3nm adalah biaya tinggi dan kompleksitas manufaktur. Namun, hal ini menjadi langkah besar menuju perangkat mobile yang lebih cepat dan hemat energi.",
            //         "published_at" => "2025-02-05"
            //     ],
            //     [
            //         "title" => "Keamanan Siber Jadi Prioritas di Era Digital",
            //         "slug" => "keamanan-siber-jadi-prioritas-di-era-digital",
            //         "author" => "CyberGuard ID",
            //         "body" => "Dengan meningkatnya aktivitas digital, ancaman keamanan siber juga meningkat pesat. Serangan ransomware, phishing, dan kebocoran data menjadi masalah utama bagi individu maupun perusahaan. Oleh karena itu, investasi dalam sistem keamanan siber sangat penting. Perusahaan perlu menerapkan enkripsi data, autentikasi ganda, serta pelatihan keamanan bagi karyawan. Pemerintah juga diharapkan membuat kebijakan yang melindungi data pribadi warga negara. Kesadaran masyarakat akan pentingnya keamanan digital menjadi kunci untuk menciptakan ekosistem internet yang aman dan terpercaya.",
            //         "published_at" => "2025-02-08"
            //     ],
            //     [
            //         "title" => "Perkembangan Robotika di Dunia Kesehatan",
            //         "slug" => "perkembangan-robotika-di-dunia-kesehatan",
            //         "author" => "HealthTech Media",
            //         "body" => "Teknologi robotika kini memainkan peran besar dalam dunia medis. Robot bedah mampu melakukan operasi dengan presisi tinggi dan risiko lebih rendah. Selain itu, robot juga digunakan untuk membantu rehabilitasi pasien dan mengantarkan obat di rumah sakit. Inovasi ini mengurangi beban tenaga medis dan meningkatkan kualitas pelayanan kesehatan. Namun, biaya investasi untuk teknologi ini masih tinggi, sehingga belum semua rumah sakit dapat mengadopsinya. Dengan kemajuan teknologi yang terus berlanjut, robotika diprediksi akan menjadi bagian integral dari dunia medis di masa depan.",
            //         "published_at" => "2025-02-12"
            //     ]
            // ]
        );
    }
}
