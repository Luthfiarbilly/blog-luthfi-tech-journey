
<?php
$nama = "Raden Mochammad Luthfi Arbilly Ismail Poetra";
$kampus = "Universitas Teknologi Bandung";
$jurusan = "Teknik Informatika";
$tahun = "2026";

$projects = [
    [
        "icon" => "📱",
        "title" => "Hardware Service Management",
        "category" => "Android Development",
        "description" => "Mempelajari proses pembuatan aplikasi Android untuk mengelola data perangkat, pemilik, kerusakan, dan status perbaikan. Dalam prosesnya, saya mengenal Kotlin, struktur aplikasi, dan RecyclerView."
    ],
    [
        "icon" => "🎨",
        "title" => "UI/UX Design with Figma",
        "category" => "UI/UX Design",
        "description" => "Belajar membuat rancangan antarmuka aplikasi, menyusun layout, menentukan warna, membuat wireframe, dan memahami alur pengguna (user flow) agar aplikasi lebih mudah digunakan."
    ],
    [
        "icon" => "💻",
        "title" => "Website Development",
        "category" => "Web Development",
        "description" => "Mengenal proses pembuatan website, struktur halaman, pengelolaan tampilan, serta bagaimana sebuah website dapat membantu menyampaikan informasi secara terstruktur."
    ],
    [
        "icon" => "🧊",
        "title" => "3D & Augmented Reality",
        "category" => "Unity & Blender",
        "description" => "Mencoba membuat objek 3D menggunakan Blender dan mengintegrasikannya ke Unity untuk mengembangkan proyek katalog berbasis Augmented Reality."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Luthfi's Tech Journey | My Coding Story</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        .profile-image {
                width: 150px;
                height: 150px;
                object-fit: cover;
                border-radius: 50%;
                border: 3px solid #818cf8;
                margin-bottom: 20px;
            }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #080d19;
            color: #e5e7eb;
            line-height: 1.8;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .container {
            width: 88%;
            max-width: 1150px;
            margin: auto;
        }

        /* NAVBAR */

        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(8,13,25,0.93);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid #202b40;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0;
        }

        .logo {
            font-size: 21px;
            font-weight: 800;
            color: white;
        }

        .logo span {
            color: #818cf8;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            font-size: 13px;
            color: #aab4c5;
        }

        .nav-links a:hover {
            color: #818cf8;
        }

        /* HERO */

        .hero {
            padding: 110px 0 100px;
            background:
            radial-gradient(circle at 80% 30%, #25245c 0%, transparent 35%),
            radial-gradient(circle at 15% 70%, #102b51 0%, transparent 35%);
        }

        .hero-content {
            max-width: 850px;
        }

        .tag {
            display: inline-block;
            padding: 8px 16px;
            background: #1c2541;
            border: 1px solid #39446b;
            border-radius: 30px;
            color: #a5b4fc;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(38px, 6vw, 65px);
            line-height: 1.2;
            color: white;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #818cf8;
        }

        .hero p {
            color: #aab4c5;
            font-size: 16px;
            max-width: 680px;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background: #6366f1;
            color: white;
            padding: 13px 25px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn:hover {
            background: #818cf8;
            transform: translateY(-3px);
        }

        /* GENERAL SECTION */

        section {
            padding: 85px 0;
        }

        .section-label {
            color: #818cf8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .section-title {
            color: white;
            font-size: 32px;
            margin-bottom: 20px;
        }

        .section-description {
            color: #9ca9bb;
            max-width: 750px;
            margin-bottom: 35px;
        }

        /* ABOUT */

        .about-card {
            background: #111a2b;
            border: 1px solid #26334b;
            border-radius: 15px;
            padding: 35px;
        }

        .about-card p {
            color: #b5c0d0;
            margin-bottom: 17px;
            text-align: justify;
        }

        .about-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 25px;
        }

        .info-item {
            background: #18243a;
            padding: 15px;
            border-radius: 9px;
        }

        .info-item small {
            color: #818cf8;
            display: block;
            font-size: 11px;
        }

        .info-item strong {
            color: white;
            font-size: 14px;
        }

        /* JOURNEY */

        #journey {
            background: #0c1424;
        }

        .story-box {
            border-left: 3px solid #6366f1;
            padding: 5px 0 5px 25px;
            margin-bottom: 35px;
        }

        .story-box h3 {
            color: #c7d2fe;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .story-box p {
            color: #aab4c5;
            text-align: justify;
            margin-bottom: 12px;
        }

        .story-number {
            color: #818cf8;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        /* PROJECTS */

        .project-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .project-card {
            background: #111a2b;
            border: 1px solid #26334b;
            padding: 27px;
            border-radius: 13px;
            transition: 0.3s;
        }

        .project-card:hover {
            transform: translateY(-5px);
            border-color: #6366f1;
        }

        .project-icon {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .project-category {
            color: #818cf8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .project-card h3 {
            color: white;
            font-size: 19px;
            margin: 7px 0 12px;
        }

        .project-card p {
            color: #9ca9bb;
            font-size: 13px;
        }

        /* LESSON */

        #lessons {
            background: #0c1424;
        }

        .lesson-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .lesson-card {
            background: #111a2b;
            border: 1px solid #26334b;
            border-radius: 12px;
            padding: 25px;
        }

        .lesson-card h3 {
            color: #c7d2fe;
            margin-bottom: 12px;
        }

        .lesson-card p {
            color: #9ca9bb;
            font-size: 13px;
        }

        /* FUTURE */

        .future-card {
            background: linear-gradient(120deg, #1b2450, #142b43);
            border: 1px solid #39446b;
            border-radius: 15px;
            padding: 40px;
        }

        .future-card p {
            color: #c4cce0;
            text-align: justify;
            margin-bottom: 15px;
        }

        /* FOOTER */

        footer {
            border-top: 1px solid #26334b;
            padding: 30px 0;
            text-align: center;
            color: #8491a5;
            font-size: 12px;
        }

        footer strong {
            color: #a5b4fc;
        }

        /* RESPONSIVE */

        @media(max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero {
                padding: 75px 0;
            }

            .project-grid,
            .lesson-grid,
            .about-info {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 26px;
            }

            .about-card,
            .future-card {
                padding: 23px;
            }
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->
<nav>
    <div class="container navbar">
        <div class="logo">LUTHFI<span>.</span>ARBILLY</div>

        <div class="nav-links">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#journey">Journey</a>
            <a href="#projects">Projects</a>
            <a href="#lessons">Lessons</a>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="hero" id="home">
    <div class="container hero-content">

        <div class="tag">
            ✦ MY PERSONAL LEARNING JOURNEY
        </div>

        <h1>
            From Zero to <span>Digital Creator.</span>
        </h1>

        <p>
            Sebuah cerita tentang perjalanan saya sebagai mahasiswa
            Teknik Informatika dalam mengenal dunia teknologi,
            mempelajari coding, membangun aplikasi, merancang desain,
            dan terus berkembang melalui setiap proses pembelajaran.
        </p>

        <a href="#journey" class="btn">
            Explore My Journey →
        </a>

    </div>
</header>

<!-- ABOUT -->
<section id="about">
    <div class="container">

        <div class="section-label">01 / About Me</div>

        <h2 class="section-title">
            Hello, I'm Luthfi!
        </h2>

        <div class="about-card">

        <img src="assets/images/foto_luthfi.jpeg"
         alt="Foto Luthfi"
         class="profile-image">

            <p>
                Perkenalkan, nama saya
                <strong><?php echo $nama; ?></strong>.
                Saya merupakan mahasiswa program studi
                <?php echo $jurusan; ?> di
                <?php echo $kampus; ?>.
            </p>

            <p>
                Saya memilih untuk mempelajari Teknik Informatika
                karena tertarik dengan perkembangan teknologi dan
                bagaimana sebuah ide dapat diwujudkan menjadi sesuatu
                yang bermanfaat melalui komputer dan pemrograman.
            </p>

            <p>
                Selama menjalani perkuliahan, saya mulai mengenal
                berbagai bidang teknologi, mulai dari pemrograman,
                pengembangan aplikasi, pembuatan website, desain
                antarmuka menggunakan Figma, hingga eksplorasi
                teknologi 3D dan Augmented Reality.
            </p>

            <p>
                Saya menyadari bahwa perjalanan belajar di bidang
                teknologi tidak selalu mudah. Ada banyak hal yang
                membutuhkan waktu untuk dipahami. Namun, setiap
                tugas dan proyek memberikan pengalaman baru yang
                membantu saya berkembang.
            </p>

            <div class="about-info">

                <div class="info-item">
                    <small>NAME</small>
                    <strong>Luthfi</strong>
                </div>

                <div class="info-item">
                    <small>UNIVERSITY</small>
                    <strong>Universitas Teknologi Bandung</strong>
                </div>

                <div class="info-item">
                    <small>MAJOR</small>
                    <strong>Teknik Informatika</strong>
                </div>

                <div class="info-item">
                    <small>INTEREST</small>
                    <strong>Programming & Technology</strong>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- LEARNING JOURNEY -->
<section id="journey">
    <div class="container">

        <div class="section-label">02 / My Story</div>

        <h2 class="section-title">
            My Learning Journey
        </h2>

        <p class="section-description">
            Setiap proses belajar memiliki tantangannya sendiri.
            Berikut adalah beberapa pengalaman yang saya temui
            selama mempelajari dunia Teknik Informatika.
        </p>

        <div class="story-box">

            <div class="story-number">THE BEGINNING</div>

            <h3>Awal Mengenal Dunia Coding</h3>

            <p>
                Ketika pertama kali mempelajari pemrograman,
                saya berpikir bahwa coding hanya tentang menulis
                baris-baris perintah di komputer. Namun, setelah
                mulai mengikuti perkuliahan, saya menyadari bahwa
                pemrograman membutuhkan logika, ketelitian,
                dan kemampuan memecahkan masalah.
            </p>

            <p>
                Pada awalnya saya cukup kesulitan memahami struktur
                kode, fungsi, variabel, hingga bagaimana sebuah
                program dapat berjalan. Terkadang saya harus
                membaca ulang materi dan mencoba contoh kode
                beberapa kali sampai memahami alurnya.
            </p>

            <p>
                Dari pengalaman tersebut, saya belajar bahwa
                memahami konsep jauh lebih penting daripada
                sekadar menyalin kode agar program bisa berjalan.
            </p>

        </div>

        <div class="story-box">

            <div class="story-number">DISCOVERING PROGRAMMING</div>

            <h3>Mencoba Membuat Aplikasi Pertama</h3>

            <p>
                Salah satu pengalaman yang cukup menarik adalah
                ketika saya mulai mengembangkan proyek aplikasi
                Android bertema Hardware Service Management.
                Ide aplikasi ini adalah membantu pengelolaan
                data perangkat yang sedang menjalani proses
                perbaikan.
            </p>

            <p>
                Dalam proses pembuatannya, saya mempelajari
                Kotlin, mengenal struktur project Android,
                membuat tampilan aplikasi, serta memahami
                bagaimana data perangkat seperti nama,
                pemilik, kerusakan, dan status dapat ditampilkan.
            </p>

            <p>
                Tantangan muncul ketika saya harus menghubungkan
                tampilan dengan data serta memahami fungsi
                tambah, edit, dan hapus. Beberapa kali saya
                menemukan kesalahan pada kode yang membuat
                aplikasi tidak berjalan sesuai harapan.
            </p>

            <p>
                Saya mulai belajar untuk tidak langsung menyerah
                ketika menemukan error. Saya mencoba membaca
                pesan kesalahan, mencari referensi, dan
                memperbaiki bagian kode secara bertahap.
            </p>

        </div>

        <div class="story-box">

            <div class="story-number">CREATIVE EXPERIENCE</div>

            <h3>Belajar Desain Menggunakan Figma</h3>

            <p>
                Selain pemrograman, saya juga mendapatkan
                pengalaman mempelajari UI/UX Design. Awalnya
                saya menganggap desain aplikasi hanya berkaitan
                dengan pemilihan warna dan tampilan yang menarik.
            </p>

            <p>
                Namun, melalui Figma saya mulai memahami bahwa
                desain juga harus memperhatikan kenyamanan
                pengguna, konsistensi tampilan, navigasi,
                dan bagaimana pengguna berinteraksi dengan
                sebuah aplikasi.
            </p>

            <p>
                Saya mencoba membuat wireframe, menyusun
                komponen, menentukan layout, serta menggambarkan
                user flow. Pengalaman ini membuat saya memahami
                bahwa proses pembuatan aplikasi tidak hanya
                dimulai dari coding, tetapi juga membutuhkan
                perencanaan yang baik.
            </p>

        </div>

        <div class="story-box">

            <div class="story-number">EXPANDING MY SKILLS</div>

            <h3>Mengeksplorasi Website dan Teknologi 3D</h3>

            <p>
                Seiring berjalannya waktu, saya juga mulai
                mengeksplorasi pengembangan website serta
                teknologi 3D. Saya tertarik memahami bagaimana
                sebuah website disusun dan bagaimana teknologi
                dapat memberikan pengalaman interaktif kepada
                pengguna.
            </p>

            <p>
                Saya juga pernah mencoba menggunakan Blender
                untuk membuat objek 3D dan mengintegrasikannya
                ke Unity dalam sebuah proyek katalog berbasis
                Augmented Reality.
            </p>

            <p>
                Salah satu tantangan yang saya temui adalah
                ketika objek 3D yang sudah dibuat tidak langsung
                muncul sesuai harapan saat dimasukkan ke Unity.
                Saya harus memeriksa format file, pengaturan
                objek, dan proses build aplikasi.
            </p>

            <p>
                Dari pengalaman tersebut saya menyadari bahwa
                kesalahan teknis merupakan bagian dari proses
                belajar. Justru melalui proses troubleshooting,
                saya mendapatkan pemahaman baru.
            </p>

        </div>

    </div>
</section>

<!-- PROJECTS -->
<section id="projects">
    <div class="container">

        <div class="section-label">03 / My Exploration</div>

        <h2 class="section-title">
            Things I've Learned & Built
        </h2>

        <p class="section-description">
            Beberapa bidang dan proyek yang pernah saya
            eksplorasi selama menjalani perkuliahan.
        </p>

        <div class="project-grid">

            <?php foreach ($projects as $project): ?>

                <div class="project-card">

                    <div class="project-icon">
                        <?php echo $project["icon"]; ?>
                    </div>

                    <div class="project-category">
                        <?php echo $project["category"]; ?>
                    </div>

                    <h3>
                        <?php echo $project["title"]; ?>
                    </h3>

                    <p>
                        <?php echo $project["description"]; ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- LESSONS -->
<section id="lessons">
    <div class="container">

        <div class="section-label">04 / What I Learned</div>

        <h2 class="section-title">
            Lessons Behind Every Process
        </h2>

        <p class="section-description">
            Bukan hanya keterampilan teknis, ada beberapa
            hal penting yang saya pelajari dari setiap
            pengalaman selama kuliah.
        </p>

        <div class="lesson-grid">

            <div class="lesson-card">
                <h3>01. Problem Solving</h3>
                <p>
                    Belajar memahami masalah terlebih dahulu
                    sebelum mencoba mencari solusi, terutama
                    ketika menemukan error dalam pemrograman.
                </p>
            </div>

            <div class="lesson-card">
                <h3>02. Never Stop Learning</h3>
                <p>
                    Teknologi terus berkembang. Karena itu,
                    saya perlu terus belajar, mencoba hal baru,
                    dan memperluas pengetahuan.
                </p>
            </div>

            <div class="lesson-card">
                <h3>03. Consistency</h3>
                <p>
                    Kemampuan tidak terbentuk dalam satu malam.
                    Dibutuhkan latihan, kesabaran, dan proses
                    yang konsisten untuk berkembang.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- FUTURE GOALS -->
<section id="future">
    <div class="container">

        <div class="section-label">05 / What's Next?</div>

        <h2 class="section-title">
            My Future Goals
        </h2>

        <div class="future-card">

            <p>
                Perjalanan saya di dunia Teknik Informatika
                masih panjang. Saya menyadari bahwa kemampuan
                yang saya miliki saat ini masih perlu banyak
                dikembangkan, khususnya dalam memahami logika
                pemrograman dan membangun aplikasi secara
                mandiri.
            </p>

            <p>
                Ke depannya, saya ingin lebih mendalami
                pengembangan aplikasi dan website, meningkatkan
                kemampuan dalam berbagai bahasa pemrograman,
                serta memahami bagaimana teknologi dapat
                menyelesaikan permasalahan dalam kehidupan
                sehari-hari.
            </p>

            <p>
                Saya juga ingin membangun lebih banyak proyek
                sebagai portofolio, sehingga setiap proses
                belajar tidak hanya berhenti pada tugas
                perkuliahan, tetapi dapat menjadi pengalaman
                yang bermanfaat untuk masa depan.
            </p>

            <p>
                <strong>
                    "I may not know everything today, but
                    every line of code I write is a step
                    closer to what I want to become."
                </strong>
            </p>

        </div>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">

        <p>
            © <?php echo $tahun; ?>
            <strong>Luthfi's Tech Journey</strong>
        </p>

        <p>
            A Student's Story of Learning, Exploring,
            and Growing in Technology.
        </p>

    </div>
</footer>

</body>
</html>
