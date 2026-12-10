<?php

/*
|--------------------------------------------------------------------------
| Konten portofolio Evi Fauziah (dua bahasa)
|--------------------------------------------------------------------------
| Teks dua bahasa ditulis ['en' => '...', 'id' => '...'].
| Teks yang sama di kedua bahasa cukup ditulis sebagai string biasa.
| Path gambar & video relatif terhadap folder public/.
*/

return [

    // true = tampilkan label ukuran poster (rasio + piksel yang disarankan) di tiap card proyek.
    // Ubah ke false kalau semua poster sudah selesai dibuat.
    'show_size' => false,

    'ui' => [
        'menu' => 'Menu',
        'hint' => ['en' => 'Click here', 'id' => 'Klik di sini'],
        'project' => ['en' => 'Projects', 'id' => 'Proyek'],
        'about' => ['en' => 'About Me', 'id' => 'Tentang Saya'],
        'contact' => ['en' => 'Contact', 'id' => 'Kontak'],
        'theme' => ['en' => 'Theme', 'id' => 'Tema'],
        'language' => ['en' => 'Language', 'id' => 'Bahasa'],
        'worked_with' => ['en' => 'Learning and Growing With:', 'id' => 'Belajar dan Tumbuh Bersama:'],
        'all' => ['en' => 'All', 'id' => 'Semua'],
        'website' => 'Website',
        'uiux' => 'UI/UX',
        'ml' => 'Machine Learning',
        'tools' => ['en' => 'Tools', 'id' => 'Alat'],
        'back' => ['en' => 'Back', 'id' => 'Kembali'],
        'all_projects' => ['en' => 'All Projects', 'id' => 'Semua Proyek'],
        'download_cv' => ['en' => 'View CV', 'id' => 'Lihat CV'],
        'description' => ['en' => 'Description', 'id' => 'Deskripsi'],
        'problem' => ['en' => 'Problem', 'id' => 'Masalah'],
        'solution' => ['en' => 'Solution', 'id' => 'Solusi'],
        'result' => ['en' => 'Result', 'id' => 'Hasil'],
        'client_label' => ['en' => 'Client', 'id' => 'Tempat / Klien'],
        'tools_label' => ['en' => 'tools:', 'id' => 'tools:'],
        'links_label' => 'Links',
        'screens_label' => 'Gallery',
        'watch_demo' => ['en' => 'Watch the demo!', 'id' => 'Tonton demo-nya!'],
        'video_placeholder' => ['en' => 'Demo video — 16:9', 'id' => 'Video demo — 16:9'],
        'next_project' => ['en' => 'next project', 'id' => 'proyek berikutnya'],
    ],

    'profile' => [
        'name' => 'Evi Fauziah',
        'title' => 'Evi Fauziah — Portfolio',
        'intro' => [
            'en' => 'Hi, I’m Evi, an Informatics Engineering graduate open to opportunities in data, design, software development, and the wider world of information technology.',
            'id' => 'Hai, aku Evi. Lulusan Teknik Informatika yang terbuka untuk peluang di bidang data, desain, pengembangan perangkat lunak, dan dunia teknologi informasi secara luas.',
        ],
        'city' => 'Bandung',
        'country' => 'Indonesia',
        'cv' => 'assets/CV.pdf',
    ],

    // url null = otomatis memakai profile.cv
    'contacts' => [
        ['label' => 'LinkedIn',    'url' => 'https://www.linkedin.com/in/evi-fauziah', 'mono' => 'in'],
        ['label' => 'GitHub',      'url' => 'https://github.com/Sparklight15',         'mono' => 'GH'],
        ['label' => 'Email',       'url' => 'mailto:evifauziah2022@gmail.com',         'mono' => '@'],
        ['label' => ['en' => 'View CV', 'id' => 'Lihat CV'], 'url' => null,            'mono' => 'CV'],
    ],

    // Marquee "Belajar Bersama" (logo = light mode, logo_dark = dark mode, url = link tujuan)
    'brands' => [
        [
            'name' => 'RSUD Bandung Kiwari',
            'logo' => 'assets/about/rsud-bandung-kiwari.png',
            'logo_dark' => 'assets/about/rsud-bandung-kiwari-white.png',
            'abbr' => 'RS',
            'url' => 'https://rsudbandungkiwari.or.id/',
        ],
        [
            'name' => ['en' => 'Bangkit Academy Led by Google, GoTo, and Traveloka', 'id' => 'Bangkit Academy Led by Google, GoTo, dan Traveloka'],
            'logo' => 'assets/about/bangkit-academy.png',
            'logo_dark' => 'assets/about/bangkit-academy-white.png',
            'abbr' => 'B',
            'url' => 'https://id.wikipedia.org/wiki/Bangkit_Academy',
        ],
        [
            'name' => 'Keluarga Paduan Angklung (KEPANG)',
            'logo' => 'assets/about/kepang.png',
            'logo_dark' => 'assets/about/kepang-white.png',
            'abbr' => 'KP',
            'url' => 'https://www.instagram.com/kepang_utb/',
        ],
        [
            'name' => 'Universitas Teknologi Bandung (UTB)',
            'logo' => 'assets/about/utb.png',
            'logo_dark' => 'assets/about/utb-white.png',
            'abbr' => 'UTB',
            'url' => 'https://utb-univ.id/',
        ],
    ],

    // Gradasi kartu proyek. Index 0 dan 4 = gradasi terang (teks gelap).
    'gradients' => [
        'linear-gradient(160deg,#FBD6E6,#F7A6CB)',
        'linear-gradient(160deg,#2E2452,#160F22)',
        'linear-gradient(160deg,#B592FF,#6D3FD6)',
        'linear-gradient(160deg,#F7A6CB,#E8559A)',
        'linear-gradient(160deg,#E6DEFB,#B592FF)',
        'linear-gradient(160deg,#6D3FD6,#2A1450)',
    ],

    // Daftar Proyek
    // Ringkasan di halaman detail (rata tengah) membaca: logo/logo_dark + client, role, time, tools, links.
    // 'logo' dan 'logo_dark' boleh dihapus kalau project tidak punya logo.
    'projects' => [
        [
            'cat' => 'uiux',
            'title' => [
                'en' => 'Redesain * UIUX Design',
                'id' => 'Redesain * UIUX Design',
            ],
            'sub' => [
                'en' => 'Redesign concept for the RSUD Bandung Kiwari online registration page and service schedule with light and dark modes as well as responsive layouts for desktop, iPad, and mobile.',
                'id' => 'Perancangan ide redesain halaman pendaftaran online dan jadwal layanan RSUD Bandung Kiwari dengan mode light & dark serta tata letak responsif untuk desktop, iPad, dan mobile.',
            ],
            'place_label' => ['en' => 'Place', 'id' => 'Tempat'],
            'client' => 'RSUD Bandung Kiwari',
            'logo' => 'assets/about/rsud-bandung-kiwari.png',
            'logo_dark' => 'assets/about/rsud-bandung-kiwari-white.png',
            'time' => ['en' => '01 October – 31 October 2025', 'id' => '01 Oktober – 31 Oktober 2025'],
            'year' => 'Oct 2025',
            'role' => 'UI/UX Designer Internship',
            'ratio' => '4/3',
            'grad' => 0,
            'tag' => 'UI/UX',
            'image' => 'assets/projects/thumb-redesain.jpeg',
            'figma_url' => 'https://www.figma.com/design/jocFHWuxgA2ugR8A5RlLC9/canvas?node-id=0-1&p=f&t=W749295ZKVakw3bF-0',
            'url' => 'https://www.figma.com/design/jocFHWuxgA2ugR8A5RlLC9/canvas?node-id=0-1&p=f&t=W749295ZKVakw3bF-0',
            'video' => null,
            'hide_video' => true,
            'tools' => ['Figma'],
            'links' => [
                [
                    'label' => ['en' => 'Project Link', 'id' => 'Link Project'],
                    'url' => 'https://drive.google.com/file/d/15VT3jKdpfe5GK3xjwFtKhiqKbbvCG5We/view?usp=sharing',
                ],
            ],
            'screens' => [
                [
                    'image' => 'assets/projects/redesain/Beranda - Pallete 1 Light Mode - Ipad View.png',
                    'caption' => 'Home · iPad',
                ],
                [
                    'image' => 'assets/projects/redesain/Calendar - Pallete 1 Dark Mode - Dekstop View.png',
                    'caption' => 'Calendar · Desktop',
                ],
                [
                    'image' => 'assets/projects/redesain/Calendar - Pallete 1 Dark Mode - Ipad View.png',
                    'caption' => 'Calendar · iPad',
                ],
                [
                    'image' => 'assets/projects/redesain/Calendar - Pallete 1 Light Mode - Dekstop View.png',
                    'caption' => 'Calendar · Light Desktop',
                ],
                [
                    'image' => 'assets/projects/redesain/Calendar - Pallete 1 Light Mode - Ipad View.png',
                    'caption' => 'Calendar · Light iPad',
                ],
                [
                    'image' => 'assets/projects/redesain/Jadwal Dokter - Pallete A  Dark Mode - Dekstop View.png',
                    'caption' => 'Doctor Schedule · Dark Desktop',
                ],
                [
                    'image' => 'assets/projects/redesain/Jadwal Dokter - Pallete A  Light Mode - Dekstop View.png',
                    'caption' => 'Doctor Schedule · Light Desktop',
                ],
                [
                    'image' => 'assets/projects/redesain/Jadwal Dokter - Pallete A Dark Mode - Mobile View.png',
                    'caption' => 'Doctor Schedule · Dark Mobile',
                ],
                [
                    'image' => 'assets/projects/redesain/Jadwal Dokter - Pallete A Light Mode - Mobile View.png',
                    'caption' => 'Doctor Schedule · Light Mobile',
                ],
                [
                    'image' => 'assets/projects/redesain/SideBar - Pallete A Light Mode - Mobile  View.png',
                    'caption' => 'Sidebar · Mobile',
                ],
            ],
        ],
        [
            'cat' => 'web',
            'title' => [
                'en' => 'Jobtracker * Website',
                'id' => 'Jobtracker * Website',
            ],
            'sub' => [
                'en' => 'Helps organize job application history in one place, complete with a tracking dashboard to monitor application progress.',
                'id' => 'Membantu merapikan riwayat lamaran kerja dalam satu tempat, dilengkapi dashboard tracking untuk memantau perkembangan lamaran.',
            ],
            'place_label' => ['en' => 'Project', 'id' => 'Proyek'],
            'client' => ['en' => 'Personal Productivity Application', 'id' => 'Aplikasi Produktivitas Pribadi'],
            'time' => ['en' => 'October – December 2026', 'id' => 'Oktober – Desember 2026'],
            'year' => '2026',
            'role' => 'Full stack Developer',
            'ratio' => '4/5',
            'grad' => 2,
            'tag' => 'Website',
            'image' => 'assets/projects/thumb-jobtracker.mp4',
            'figma_url' => null,
            'url' => null,
            'video' => 'assets/projects/jobtracker/jobtacker-showcase.mp4',
            'hide_video' => false,
            'tools' => [
                'Tailwind',
                'Javascript',
                'PHP',
                'Laravel',
                'Laragon',
                'Vscode',
                'MySql',
            ],
            'links' => [
                [
                    'label' => ['en' => 'Project Link', 'id' => 'Link Project'],
                    'url' => 'https://github.com/Sparklight15/jobtracker',
                ],
            ],
            'screens' => [
                [
                    'image' => 'assets/projects/jobtracker/jobtacker-showcase.mp4',
                    'caption' => 'Showcase Video',
                ],
                [
                    'image' => 'assets/projects/jobtracker/dashboard-1.png',
                    'caption' => 'Dashboard 1',
                ],
                [
                    'image' => 'assets/projects/jobtracker/dashboard-2.png',
                    'caption' => 'Dashboard 2',
                ],
                [
                    'image' => 'assets/projects/jobtracker/dashboard-3.png',
                    'caption' => 'Dashboard 3',
                ],
                [
                    'image' => 'assets/projects/jobtracker/dashboard-4.png',
                    'caption' => 'Dashboard 4',
                ],
                [
                    'image' => 'assets/projects/jobtracker/dashboard-5.png',
                    'caption' => 'Dashboard 5',
                ],
                [
                    'image' => 'assets/projects/jobtracker/kanban-1.png',
                    'caption' => 'Kanban 1',
                ],
                [
                    'image' => 'assets/projects/jobtracker/kanban-2.png',
                    'caption' => 'Kanban 2',
                ],
                [
                    'image' => 'assets/projects/jobtracker/login.png',
                    'caption' => 'Login',
                ],
                [
                    'image' => 'assets/projects/jobtracker/masterdata-1.png',
                    'caption' => 'Master Data 1',
                ],
                [
                    'image' => 'assets/projects/jobtracker/masterdata-2.png',
                    'caption' => 'Master Data 2',
                ],
            ],
        ],
    ],

    'tools' => [
        ['name' => 'Figma',            'desc' => ['en' => 'RSUD redesign, light & dark', 'id' => 'Desain ulang RSUD, mode terang & gelap'],        'image' => 'assets/projects/logo-figma.png'],
        ['name' => 'Laragon',          'desc' => ['en' => 'Local web development environment', 'id' => 'Lingkungan pengembangan web lokal'],        'image' => 'assets/projects/logo-laragon.png'],
        ['name' => 'MySql',            'desc' => ['en' => 'Relational database management', 'id' => 'Manajemen basis data relasional'],             'image' => 'assets/projects/logo-mysql.png'],
        ['name' => 'PHP',              'desc' => ['en' => 'Web development', 'id' => 'Pengembangan web'],                                          'image' => 'assets/projects/logo-php.png'],
        ['name' => 'Vscode',           'desc' => ['en' => 'Code editor & workflow', 'id' => 'Editor kode & alur kerja'],                           'image' => 'assets/projects/logo-vscode.png'],
        ['name' => 'Tailwind',         'desc' => ['en' => 'Utility-first CSS styling', 'id' => 'Styling antarmuka berbasis utilitas'],             'image' => 'assets/projects/logo-tailwind.png'],
        ['name' => 'Javascript',       'desc' => ['en' => 'Interactive UI behavior', 'id' => 'Interaksi dan logika antarmuka'],                 'image' => 'assets/projects/logo-javascript.png'],
        ['name' => 'Google Workspace', 'desc' => ['en' => 'Docs, Sheets, Drive & collaboration', 'id' => 'Docs, Sheets, Drive & kolaborasi'],      'image' => 'assets/projects/logo-googleworkspace.png'],
        ['name' => 'Microsoft Office', 'desc' => ['en' => 'Word, Excel, PowerPoint & documentation', 'id' => 'Word, Excel, PowerPoint & dokumentasi'], 'image' => 'assets/projects/logo-microsoftoffice.png'],
    ],

    // Narasi halaman About Me. Boleh memakai <span class="i|k|h"> (i = miring, k = tebal, h = tulisan tangan pink).
    'story' => [
        [
            'en' => 'Hi, I’m <span class="i">Evi Fauziah</span>, a recent <span class="k">Informatics Engineering</span> graduate from <span class="k">Universitas Teknologi Bandung</span>.',
            'id' => 'Halo, saya <span class="i">Evi Fauziah</span>, lulusan baru <span class="k">Teknik Informatika</span> dari <span class="k">Universitas Teknologi Bandung</span>.',
        ],
        [
            'en' => 'I’m interested in <span class="k">data, design</span>, and how technology can make everyday work easier.',
            'id' => 'Saya tertarik pada <span class="k">data, desain</span>, dan cara teknologi membantu pekerjaan sehari-hari.',
        ],
        [
            'en' => 'I graduated <span class="i">cum laude</span> with a <span class="k">3.87 GPA</span> and was honored as <span class="k">Best Graduate</span> of the <span class="k">Informatics Engineering program in the Faculty of Creative Industries</span>.',
            'id' => 'Saya lulus dengan predikat <span class="i">cum laude</span> (<span class="k">IPK 3,87</span>) dan dinobatkan sebagai <span class="k">wisudawan terbaik</span> <span class="k">Program Studi Teknik Informatika, Fakultas Industri Kreatif</span>.',
        ],
        [
            'en' => 'Alongside my studies, I joined <span class="k">Bangkit Academy</span>, a program led by <span class="k">Google, GoTo, Tokopedia, and Traveloka</span>, where I focused on the Machine Learning.',
            'id' => 'Di sela perkuliahan, saya mengikuti <span class="k">Bangkit Academy</span>, program yang diinisiasi <span class="k">Google, GoTo, Tokopedia, dan Traveloka</span>, dengan fokus Machine Learning. Saya juga menjalani magang di <span class="k">RSUD Bandung Kiwari</span> dengan fokus <span class="k">UI/UX design</span>.',
        ],
        [
            'en' => 'Outside of class, I was active in <span class="k">Keluarga Paduan Angklung (KEPANG)</span>, a campus arts organization, where I worked as <span class="k">secretary</span> and later as <span class="k">president</span>.',
            'id' => 'Di luar akademik, saya aktif di <span class="k">Keluarga Paduan Angklung (KEPANG)</span>, organisasi kesenian kampus, sebagai <span class="k">staf sekretaris</span> hingga menjabat sebagai <span class="k">ketua umum</span>.',
        ],
        [
            'en' => 'Right now, I’m open to opportunities in <span class="k">data analysis, data mining, administration, and software development</span>. <span class="h">Still Learning, Always</span>',
            'id' => 'Saat ini saya terbuka untuk peluang di bidang <span class="k">analisis data, data mining, administrasi, dan pengembangan perangkat lunak</span>. <span class="h">Masih belajar, selalu.</span>',
        ],
    ],

    // Halaman About Me. 'photos' = daftar path foto dokumentasi (boleh kosong).
    // Foto ditaruh di public/assets/about/ dan tampil dengan rasio aslinya.
    'sections' => [
        [
            'heading' => ['en' => 'Experience', 'id' => 'Pengalaman'],
            'entries' => [
                [
                    'time' => ['en' => 'Oct 2025', 'id' => 'Okt 2025'],
                    'title' => 'UI/UX Designer · RSUD Bandung Kiwari',
                    'desc' => [
                        'en' => 'Created a redesign concept for the hospital’s online registration page and service schedule, with light and dark modes and responsive layouts for desktop, iPad, and mobile.',
                        'id' => 'Perancangan ide redesain halaman pendaftaran online dan jadwal layanan RSUD Bandung Kiwari dengan mode light & dark serta tata letak responsif untuk desktop, iPad, dan mobile.',
                    ],
                    'photos' => ['assets/about/rsud-1.jpg', 'assets/about/rsud-2.jpg'],
                ],
                [
                    'time' => ['en' => 'Sep – Dec 2024', 'id' => 'Sep – Des 2024'],
                    'title' => 'Machine Learning · Bangkit Academy 2024 (MSIB)',
                    'desc' => [
                        'en' => 'Completed an intensive program led by Google, GoTo, and Traveloka, focusing on Machine Learning. Earned Full Graduate status with an average score of 85.30 (Grade A).',
                        'id' => 'Mengikuti pelatihan intensif yang diinisiasi Google, GoTo, dan Traveloka dengan fokus pada Machine Learning. Lulus penuh (Full Graduate) dengan nilai rata-rata 85,30 (Grade A).',
                    ],
                    'photos' => ['assets/about/bangkit-1.jpg', 'assets/about/bangkit-2.png'],
                ],
                [
                    'time' => '2024',
                    'title' => ['en' => 'President · KEPANG (Student Activity Unit)', 'id' => 'Ketua Umum · Unit Kegiatan Mahasiswa (KEPANG)'],
                    'desc' => [
                        'en' => 'Led all KEPANG activities for the 2024 period, including planning and overseeing work programs, running regular rehearsals, preparing performances on campus and for external invitations, mentoring members, and serving as the main contact for outside parties.',
                        'id' => 'Memimpin dan mengoordinasikan seluruh kegiatan UKM KEPANG periode 2024. Tanggung jawab mencakup menyusun dan mengawal program kerja, memimpin latihan rutin, menyiapkan pementasan di kampus maupun undangan eksternal, membina anggota, serta menjadi penghubung dengan pihak eksternal.',
                    ],
                    'photos' => ['assets/about/kepang-ketua-1.jpg', 'assets/about/kepang-2.jpg'],
                ],
                [
                    'time' => '2023',
                    'title' => ['en' => 'Secretary · KEPANG (Student Activity Unit)', 'id' => 'Sekretaris · Unit Kegiatan Mahasiswa (KEPANG)'],
                    'desc' => [
                        'en' => 'Managed KEPANG’s administration for the 2023 period, including writing event proposals and reports and handling internal and external correspondence.',
                        'id' => 'Mengelola administrasi organisasi UKM KEPANG periode 2023. Tanggung jawab mencakup menyusun proposal dan laporan kegiatan, serta mengelola surat-menyurat internal dan eksternal.',
                    ],
                    'photos' => ['assets/about/kepang-sekretaris-1.jpg', 'assets/about/kepang-sekretaris-2.jpg'],
                ],
            ],
        ],
        [
            'heading' => ['en' => 'Education', 'id' => 'Pendidikan'],
            'entries' => [
                [
                    'time' => '2022 – 2026',
                    'title' => 'Universitas Teknologi Bandung',
                    'desc' => [
                        'en' => 'Bachelor of Computer Science (S.Kom.) in Informatics Engineering, GPA 3.87/4.00, with a concentration in Creative Information Development (CID).',
                        'id' => 'Sarjana Komputer (S.Kom.), Teknik Informatika, IPK 3,87/4,00, Konsentrasi Creative Information Development (CID).',
                    ],
                    'photos' => ['assets/about/kampus-2.jpg'],
                ],
                [
                    'time' => '2019 – 2022',
                    'title' => 'SMAN 1 Ciawi, Tasikmalaya',
                    'desc' => [
                        'en' => 'Science major, with an average score of 91.17/100.',
                        'id' => 'Jurusan MIPA, nilai rata-rata 91,17 / 100.',
                    ],
                    'photos' => ['assets/about/SMA.jpg'],
                ],
            ],
        ],
        [
            'heading' => ['en' => 'Certifications', 'id' => 'Sertifikasi'],
            'entries' => [
                ['time' => '2026', 'title' => 'Android Development Associate',                         'desc' => 'Logical Operations', 'photos' => ['assets/about/sertifikat-android-1.png']],
                ['time' => '2026', 'title' => 'Project Integration Methodology of Excellence (PRIME)', 'desc' => 'Logical Operations', 'photos' => ['assets/about/sertifikat-prime-1.png']],
                ['time' => '2026', 'title' => 'TOEFL',                                                 'desc' => 'Yayasan Bianglala Prima Edukasi', 'photos' => ['assets/about/sertifikat-toefl-1.png']],
            ],
        ],
        [
            'heading' => ['en' => 'Achievements', 'id' => 'Pencapaian'],
            'entries' => [
                [
                    'time' => '2026',
                    'title' => ['en' => 'Best Graduate, S1 Informatics Engineering', 'id' => 'Wisudawan Terbaik, S1 Teknik Informatika'],
                    'desc' => [
                        'en' => 'Assessed based on GPA, length of study, academic and organizational involvement, ethics, and final project.',
                        'id' => 'Dinilai berdasarkan IPK, masa studi, keaktifan akademik, keaktifan organisasi, etika, dan tugas akhir.',
                    ],
                    'photos' => ['assets/about/lulusan-terbaik-1.png', 'assets/about/utb-1.jpg', 'assets/about/Certificate-Wisudawan-Terbaik.jpg'],
                ],
                [
                    'time' => '2026',
                    'title' => ['en' => 'Cum Laude Graduate', 'id' => 'Lulusan Cum Laude'],
                    'desc' => [
                        'en' => 'Awarded for a GPA of 3.87/4.00.',
                        'id' => 'Dinilai berdasarkan IPK, dengan perolehan 3,87/4,00.',
                    ],
                    'photos' => ['assets/about/cumlaude-1.png'],
                ],
                [
                    'time' => '2025',
                    'title' => ['en' => 'Bangkit Academy Full Graduate (Grade A)', 'id' => 'Full Graduate Bangkit Academy (Grade A)'],
                    'desc' => [
                        'en' => 'Completed Bangkit 2024 Batch 2 focusing on Machine Learning as a Full Graduate, with an average score of 85.30 (Grade A).',
                        'id' => 'Menyelesaikan program Bangkit 2024 Batch 2 pada fokus Machine Learning sebagai Full Graduate dengan nilai rata-rata 85,30 (Grade A).',
                    ],
                    'photos' => ['assets/about/bangkit-certificate.jpg', 'assets/about/bangkit-transcript.jpg'],
                ],
            ],
        ],
    ],
];
