/**
 * Data konfigurasi terstruktur untuk halaman Panduan Penggunaan + utilitas pencarian & sorot teks
 */
(function (global) {
    'use strict';

    const GUIDE_TOPICS = [
        {
            id: 'guide-sec-alur',
            number: 1,
            title: 'Alur pemeriksaan harian',
            subtitle: 'Urutan langkah cepat bagi supervisor, team leader, dan QA setiap membuka dashboard.',
            kind: 'workflow',
            steps: [
                {
                    step: 1,
                    pageKey: 'dashboard',
                    title: 'Dashboard',
                    desc: 'Pantau total temuan awal, sebaran kategori, unit terbanyak, serta daftar agent untuk melihat status Improve atau Not improve.'
                },
                {
                    step: 2,
                    pageKey: 'breakdown',
                    title: 'Team Insights',
                    desc: 'Atur filter supervisor, team leader, atau unit lalu tekan {{Terapkan filter}} untuk memetakan agent prioritas coaching dan catatan solver.'
                },
                {
                    step: 3,
                    pageKey: 'breakdownKip',
                    title: 'KIP Insights',
                    desc: 'Atur filter lalu tekan {{Terapkan filter}} untuk mengetahui KIP paling sering menjadi temuan beserta ringkasan arahan perbaikan.'
                },
                {
                    step: 4,
                    pageKey: 'compare',
                    title: 'Perbandingan periode',
                    desc: 'Isi rentang tanggal serta dua bulan pembanding lalu tekan {{Bandingkan periode}} untuk mengevaluasi penurunan temuan antarbulan.'
                }
            ],
            tip: 'Lakukan alur ini setiap kali membuka dashboard, kira-kira 5 menit.'
        },
        {
            id: 'guide-sec-warna',
            number: 2,
            title: 'Arti warna dan cara membaca angka',
            subtitle: 'Setiap warna memiliki satu arti tetap agar kondisi tim dan perubahan angka langsung terbaca.',
            kind: 'colors',
            legends: [
                {
                    variant: 'is-maroon',
                    swatchClass: 'is-maroon',
                    title: 'Maroon (#8B1A3A)',
                    desc: 'Menandai **bad tiket** dan data **periode aktif** (bulan berjalan atau bulan pembanding), serta highlight utama di kartu hero dan grafik.'
                },
                {
                    variant: 'is-teal',
                    swatchClass: 'is-teal',
                    title: 'Teal (#0D9488)',
                    desc: 'Menandai **Sanggahan diterima** yang disetujui verifikator dan menjadi pengurang dari **Total temuan** awal.'
                },
                {
                    variant: 'is-gray',
                    swatchClass: 'is-gray',
                    title: 'Abu netral',
                    desc: 'Menandai **bulan acuan** pada grafik perbandingan, nilai **0**, serta perubahan status **● Stabil**.'
                }
            ],
            statusBadges: [
                { cls: 'is-down', text: '▼ Turun (Improve)', note: 'Jumlah bad tiket berkurang (perbaikan).' },
                { cls: 'is-up', text: '▲ Naik (Not improve)', note: 'Jumlah bad tiket bertambah (perlu pembinaan).' },
                { cls: 'is-flat', text: '● Stabil', note: 'Tidak ada selisih dari periode acuan.' }
            ],
            categories: [
                'KIP tidak sesuai',
                'Mandatory ticket',
                'Case tidak perlu dieskalasi',
                'Salah tujuan',
                'Double ticket',
                'Penggunaan nomer dummy'
            ],
            formula: {
                awal: 560,
                sanggahan: 33,
                bersih: 527,
                beforeCat: 430,
                afterCat: 139,
                catBadge: '▼ Turun 68% (-291 tiket)'
            },
            statusRows: [
                {
                    option: 'Semua temuan awal',
                    defaultBadge: 'SEMUA HALAMAN',
                    badgeCls: 'is-flat',
                    meaning: 'Menampilkan seluruh temuan sebelum dikurangi sanggahan, sambil tetap menampilkan rincian **Bad tiket bersih** dan **Sanggahan diterima**.'
                },
                {
                    option: 'Bad tiket bersih',
                    defaultBadge: 'Pilihan manual',
                    badgeCls: 'is-flat',
                    meaning: 'Hanya menghitung tiket valid yang tetap menjadi bad tiket setelah **Sanggahan diterima** dikeluarkan.'
                },
                {
                    option: 'Hanya sanggahan diterima',
                    defaultBadge: 'Pilihan manual',
                    badgeCls: 'is-flat',
                    meaning: 'Menampilkan khusus tiket yang sanggahannya disetujui oleh verifikator.'
                }
            ],
            tip: 'Angka terlihat berbeda antar halaman? Lihat badge {{Basis: Temuan awal}} atau {{Basis: Bad tiket bersih}} di atas halaman, lalu samakan pilihan {{Status sanggahan}}.'
        },
        {
            id: 'guide-sec-produk',
            number: 3,
            title: 'Produk Fixed dan Mobile',
            subtitle: 'Pemisahan dataset layanan dalam satu tampilan dengan filter dan grafik independen.',
            kind: 'products',
            products: [
                {
                    variant: 'is-fixed',
                    title: 'Layanan Fixed',
                    desc: 'Menampilkan temuan tiket layanan internet rumah, kabel optik, telepon tetap, dan infrastruktur jaringan tetap. Tekan tombol {{Fixed}} di bilah atas atau menu kiri untuk memilihnya.'
                },
                {
                    variant: 'is-mobile',
                    title: 'Layanan Mobile',
                    desc: 'Menampilkan temuan tiket layanan seluler dan Orbit. Saat tombol {{Mobile}} dipilih, seluruh filter, daftar kategori, dan grafik langsung beralih ke dataset Mobile.'
                }
            ]
        },
        {
            id: 'guide-sec-dashboard',
            number: 4,
            title: 'Cara membaca Dashboard',
            subtitle: 'Secara default menggunakan basis Semua temuan awal agar total temuan beserta sanggahan langsung terlihat.',
            kind: 'rows',
            rows: [
                {
                    title: 'Panel filter satu baris',
                    desc: 'Menampilkan chip filter aktif secara ringkas. Buka {{Filter lanjutan}} untuk mengatur tanggal, tahun, kategori, sumber, atau {{Status sanggahan}}, lalu tekan {{Terapkan filter}}.'
                },
                {
                    title: 'Hero gradient dan daftar kategori',
                    desc: 'Kartu hero menunjukkan angka utama **Total temuan** beserta badge **Sanggahan diterima** dan **Bad tiket bersih**. Di sisi kanan, klik salah satu baris kategori untuk menyaring grafik dan daftar agent.'
                },
                {
                    title: 'Analisis tren 3 tampilan',
                    desc: 'Bagian tren menyediakan tampilan bulanan (atau perbandingan antarunit bila satu bulan dipilih), pergerakan harian bertumpuk, serta komposisi antarunit lengkap dengan garis rata-rata.'
                },
                {
                    title: 'Pergerakan harian',
                    desc: 'Bagian batang berwarna **maroon** menunjukkan **Bad tiket bersih**, sedangkan puncak berwarna **teal** menandai **Sanggahan diterima**. Garis putus-putus menampilkan rata-rata harian.'
                },
                {
                    title: 'Daftar agent dan kolom Status',
                    desc: 'Agent diurutkan dari temuan terbanyak untuk prioritas pembinaan. Kolom **Status** membandingkan bulan berjalan dengan bulan sebelumnya menggunakan badge hijau **▼ Improve** atau merah **▲ Not improve**, dan klik angka tiket untuk melihat rinciannya.'
                }
            ]
        },
        {
            id: 'guide-sec-team',
            number: 5,
            title: 'Cara membaca Team Insights',
            subtitle: 'Default memakai Semua temuan awal. Atur filter yang diinginkan lalu tekan Terapkan filter.',
            kind: 'rows',
            rows: [
                {
                    title: 'Tanggal kumulatif',
                    desc: 'Memilih angka pada filter {{Tanggal (s.d.)}} (misalnya `20`) merangkum temuan dari **tanggal 1 hingga 20** pada bulan terpilih. Pilih `Semua tanggal` untuk mencakup sebulan penuh.'
                },
                {
                    title: 'Prioritas coaching dan TOP 5 KIP',
                    desc: 'Panel kiri pada **Pemetaan agent** menampilkan 10 agent dengan temuan terbanyak sebagai **Prioritas coaching**, berdampingan dengan 10 agent berjumlah paling sedikit. Kartu atas merangkum **TOP 5 KIP** serta **Rekomendasi improvement**.'
                },
                {
                    title: 'Rincian temuan dan catatan solver',
                    desc: 'Tabel ini menampilkan setiap tiket fisik ({{Per lembar tiket}}) lengkap dengan kategori, detail temuan, dan catatan solver. Gunakan kotak pencarian atau klik {{Unduh Excel}} untuk mengunduh data yang sedang tersaring.'
                },
                {
                    title: 'Perbandingan tren harian per agent',
                    desc: 'Bandingkan dua bulan per agent lengkap dengan sparkline **maroon**, selisih bersih/sanggahan, serta badge **▼ Turun** atau **▲ Naik**. Klik {{Lihat grafik}} untuk melihat perbandingan harian agent tersebut.'
                }
            ]
        },
        {
            id: 'guide-sec-kip',
            number: 6,
            title: 'Cara membaca KIP Insights',
            subtitle: 'Default memakai Semua temuan awal. Menampilkan akar masalah per KIP setelah menekan Terapkan filter.',
            kind: 'rows',
            rows: [
                {
                    title: 'TOP 10 KIP dan Bad Tiket per kategori',
                    desc: 'Daftar **TOP 10 KIP** memakai batang berwarna **maroon**. Klik salah satu KIP pada daftar tersebut untuk langsung memfokuskan tabel di bawahnya.'
                },
                {
                    title: 'Summary, catatan solver, dan salin rangkuman',
                    desc: 'Kartu **Summary** merangkum detail kesalahan berulang dan **Catatan solver** teratas. Klik {{Salin rangkuman}} di kanan atas untuk menyalin ringkasan siap kirim ke pesan koordinasi tim.'
                },
                {
                    title: 'Daftar tiket per KIP',
                    desc: 'Pada tabel **Daftar ketidaksesuaian KIP dan kategori**, klik pill {{Lihat tiket}} pada baris mana pun untuk membuka modal seluruh nomor tiket terkait atau tekan {{Unduh Excel}}.'
                }
            ]
        },
        {
            id: 'guide-sec-compare',
            number: 7,
            title: 'Cara membaca Perbandingan periode',
            subtitle: 'Membandingkan dua bulan pada rentang tanggal yang setara dengan basis default Semua temuan awal.',
            kind: 'rows',
            rows: [
                {
                    title: 'Kolom wajib kosong saat dibuka',
                    desc: 'Saat halaman dibuka, {{Dari tanggal}}, {{Sampai tanggal}}, {{Bulan pertama (acuan)}}, dan {{Bulan pembanding}} berawal kosong. Isi keempat kolom tersebut atau gunakan tombol pintasan periode, lalu tekan {{Bandingkan periode}}.'
                },
                {
                    title: 'Grafik harian berskala sama',
                    desc: 'Pada mode {{Dua grafik terpisah}}, bulan acuan memakai warna **abu**, bulan pembanding **maroon**, dan sanggahan **teal** di atas batang dengan skala sumbu Y yang disamakan dan angka total di atas setiap batang. Tersedia pula mode {{Grafik gabungan}} dan tombol unduh **PNG**.'
                },
                {
                    title: 'Tabel kategori dan pengaruh sanggahan',
                    desc: 'Tabel menampilkan angka basis utama beserta keterangan **Bersih** dan **Sanggahan**, dua batang perbandingan mini per baris, serta badge status **▼ Turun**, **▲ Naik**, atau **● Stabil**. Penurunan **Sanggahan diterima** memakai badge abu netral.'
                }
            ]
        },
        {
            id: 'guide-sec-keamanan',
            number: 8,
            title: 'Keamanan data dan tanya jawab',
            subtitle: 'Perlindungan privasi nomor pelanggan, proteksi akses, serta pertanyaan yang paling sering diajukan.',
            kind: 'security_faq',
            securityCards: [
                {
                    title: 'Penyensoran nomor pelanggan otomatis',
                    desc: 'Nomor pelanggan 10–12 digit serta kode KM pada catatan solver disensor 5 digit terakhirnya (contoh: `0813268*****` dan `KM342411*****`), baik pada tampilan web maupun berkas unduhan Excel.'
                },
                {
                    title: 'Proteksi sesi dan watermark',
                    desc: 'Sesi pengguna otomatis keluar setelah 15 menit tanpa aktivitas. Layar dashboard serta ekspor grafik PNG menyertakan watermark identitas akun dan waktu akses.'
                }
            ],
            faqs: [
                {
                    q: 'Mengapa angka berbeda antar halaman?',
                    a: 'Seluruh halaman kini memakai default {{Semua temuan awal}}. Perbedaan hanya muncul bila Anda mengubah filter {{Status sanggahan}} (misalnya ke {{Bad tiket bersih}}), atau memilih filter tanggal/unit yang berbeda. Periksa badge **Basis** di bagian atas lalu samakan pilihannya.'
                },
                {
                    q: 'Mengapa perubahan baru di Database belum langsung muncul?',
                    a: 'Data disimpan dalam cache sementara selama beberapa menit untuk menjaga kecepatan muat dan stabilitas kuota akses server. Muat ulang browser apabila Anda baru saja memperbarui data di database sumber.'
                },
                {
                    q: 'Mengapa total tiket berbeda dengan jumlah agent?',
                    a: '**Total temuan** menghitung jumlah seluruh tiket temuan fisik, sedangkan jumlah agent menghitung orang unik karena satu agent dapat memiliki lebih dari satu tiket temuan pada periode yang dipilih.'
                },
                {
                    q: 'Bagaimana cara menyimpan panduan atau laporan perbandingan sebagai PDF?',
                    a: 'Klik tombol {{Cetak atau simpan PDF}} di banner atas halaman Panduan atau di kanan atas halaman Perbandingan periode, lalu pilih **Save as PDF** pada dialog cetak browser. Menu samping, kotak pencarian, dan tombol aksi disembunyikan otomatis.'
                }
            ]
        }
    ];

    function escHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function escapeRegExp(s) {
        return String(s).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function highlightText(escapedHtmlText, query) {
        const q = String(query || '').trim();
        if (!q) return escapedHtmlText;
        const rx = new RegExp(`(${escapeRegExp(escHtml(q))})`, 'gi');
        return escapedHtmlText.replace(rx, '<mark class="guide-highlight">$1</mark>');
    }

    function stripFormattingTokens(str) {
        return String(str || '')
            .replace(/\{\{([^}]+)\}\}/g, '$1')
            .replace(/\*\*([^*]+)\*\*/g, '$1')
            .replace(/`([^`]+)`/g, '$1');
    }

    function filterTopics(topics, query) {
        const q = String(query || '').trim().toLowerCase();
        if (!q) return topics.slice();
        return topics.filter(t => {
            const chunks = [t.title, t.subtitle, t.tip || ''];
            if (Array.isArray(t.steps)) t.steps.forEach(s => chunks.push(s.title, s.desc));
            if (Array.isArray(t.legends)) t.legends.forEach(l => chunks.push(l.title, l.desc));
            if (Array.isArray(t.statusRows)) t.statusRows.forEach(r => chunks.push(r.option, r.defaultBadge, r.meaning));
            if (Array.isArray(t.categories)) t.categories.forEach(c => chunks.push(c));
            if (Array.isArray(t.products)) t.products.forEach(p => chunks.push(p.title, p.desc));
            if (Array.isArray(t.rows)) t.rows.forEach(r => chunks.push(r.title, r.desc));
            if (Array.isArray(t.securityCards)) t.securityCards.forEach(s => chunks.push(s.title, s.desc));
            if (Array.isArray(t.faqs)) t.faqs.forEach(f => chunks.push(f.q, f.a));
            const searchable = stripFormattingTokens(chunks.join(' ')).toLowerCase();
            return searchable.includes(q);
        });
    }

    global.GuideData = {
        topics: GUIDE_TOPICS,
        escHtml,
        highlightText,
        stripFormattingTokens,
        filterTopics
    };
})(typeof window !== 'undefined' ? window : globalThis);
