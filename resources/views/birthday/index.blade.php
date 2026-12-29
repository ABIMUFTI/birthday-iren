@extends('layouts.app')

@section('content')

{{-- Audio Latar (hanya diputar setelah tombol ditekan) --}}
<audio id="bgMusic" preload="none" loop>
    <source src="{{ asset('assets/music/birthday.mp3') }}" type="audio/mpeg">
</audio>

{{-- Tombol Kontrol Musik Mengambang --}}
<button type="button" class="music-toggle d-none" id="musicToggle" aria-label="Putar atau jeda musik">
    <span class="music-icon" id="musicIcon">♪</span>
    <span class="music-label" id="musicLabel">Musik</span>
</button>

{{-- 1. OPENING SCREEN (TIRAI MERAH PENUH + FOTO 1) --}}
<section class="opening" id="opening">
    <div class="curtain-panel curtain-left" id="curtainLeft" aria-hidden="true"></div>
    <div class="curtain-panel curtain-right" id="curtainRight" aria-hidden="true"></div>
    <div class="curtain-vignette" aria-hidden="true"></div>

    <span class="sparkle sp-1" aria-hidden="true">✦</span>
    <span class="sparkle sp-2" aria-hidden="true">💖</span>
    <span class="sparkle sp-3" aria-hidden="true">🎀</span>
    <span class="sparkle sp-4" aria-hidden="true">✨</span>
    <span class="sparkle sp-5" aria-hidden="true">🌸</span>
    <span class="sparkle sp-6" aria-hidden="true">💗</span>
    <span class="sparkle sp-7" aria-hidden="true">⭐</span>
    <span class="sparkle sp-8" aria-hidden="true">🎂</span>

    <div class="opening-stage" id="openingContent">
        <div class="stage-portrait-wrap">
            <span class="stage-crown" aria-hidden="true">👑</span>
            <div class="stage-portrait">
                <img src="{{ asset('assets/images/foto-1.jpg') }}" alt="Potret spesial di pembuka cerita">
            </div>
        </div>

        <p class="stage-date">5 Januari 2027 · Menuju Usia 18</p>
        <h1 class="stage-title">Sebuah Cerita Tentang Dirimu</h1>
        <p class="stage-subtitle">Hadiah kecil yang dibuat khusus untuk hari bahagiamu. 💌</p>

        <button type="button" class="gift-button stage-btn" id="openGift">
            Buka Hadiahku 🎁
        </button>
    </div>
</section>

{{-- KONTEN UTAMA (muncul di balik tirai) --}}
<main class="story-wrapper" id="storyWrapper">

    {{-- 2. HALAMAN UCAPAN: BUKU SCRAPBOOK TERBUKA 2 HALAMAN (FOTO 2) --}}
    <section class="birthday-page" id="birthdayPage">
        <span class="section-float sf-tl" aria-hidden="true">🎈</span>
        <span class="section-float sf-tr" aria-hidden="true">✨</span>
        <span class="section-float sf-bl" aria-hidden="true">🌸</span>
        <span class="section-float sf-br" aria-hidden="true">💖</span>

        <div class="page-container">
            <div class="scrapbook-book">

                {{-- Halaman Kiri --}}
                <div class="book-page book-left">
                    <span class="book-sticker sticker-cake" aria-hidden="true">🎂</span>
                    <div class="book-big-num">18</div>
                    <p class="book-year">Tahun · 5 Januari 2027</p>
                    <p class="book-message">
                        Selamat ulang tahun yang ke-18 untuk seseorang yang paling spesial.
                        Delapan belas tahun kamu tumbuh, belajar, tertawa, dan bertahan
                        sampai hari ini. Terima kasih sudah hadir dan membuat setiap cerita
                        terasa jauh lebih hangat. Tetap bersinar, tetap tersenyum, dan jangan
                        pernah lupa betapa berharganya dirimu. 💗
                    </p>
                    <span class="book-mini-deco" aria-hidden="true">✨ 🌷 🤍 🎀</span>
                </div>

                {{-- Ring Penjilid di Tengah Buku --}}
                <div class="book-rings" aria-hidden="true">
                    <span class="ring-bind"></span>
                    <span class="ring-bind"></span>
                    <span class="ring-bind"></span>
                </div>

                {{-- Halaman Kanan --}}
                <div class="book-page book-right">
                    <span class="book-sticker sticker-ribbon" aria-hidden="true">🎀</span>
                    <div class="book-fav-label">Orang Favorit 🥺</div>

                    <figure class="book-polaroid">
                        <span class="washi-tape" aria-hidden="true"></span>
                        <div class="book-photo-box">
                            <img src="{{ asset('assets/images/foto-2.jpg') }}" alt="Foto orang favorit">
                        </div>
                        <figcaption class="book-polaroid-cap">5 Januari 2027 · Bab 18 ✨</figcaption>
                    </figure>

                    <div class="book-right-stars" aria-hidden="true">💖 ⭐ 🎀</div>

                    <button type="button" class="book-next-btn" id="startButton">
                        Mulai Cerita ↓
                    </button>
                </div>

            </div>
        </div>
    </section>

    {{-- 3. KARTU "LAGU KITA" (FOTO 3) --}}
    <section class="story-section song-section" id="songSection">
        <span class="section-float sf-tl" aria-hidden="true">🎶</span>
        <span class="section-float sf-tr" aria-hidden="true">🎀</span>
        <span class="section-float sf-ml" aria-hidden="true">💖</span>
        <span class="section-float sf-mr" aria-hidden="true">✨</span>
        <span class="section-float sf-bl" aria-hidden="true">🧸</span>
        <span class="section-float sf-br" aria-hidden="true">🌸</span>

        <div class="page-container">
            <div class="song-polaroid reveal">
                <span class="washi-tape" aria-hidden="true"></span>
                <span class="card-cute-sticker cs-tr" aria-hidden="true">🎧</span>
                <span class="card-cute-sticker cs-bl" aria-hidden="true">💗</span>

                <div class="song-grid">
                    <div class="song-disc-col">
                        <div class="vinyl-wrap">
                            <div class="vinyl-disc" id="vinylDisc">
                                <img src="{{ asset('assets/images/foto-3.jpg') }}" alt="Sampul lagu kita">
                                <span class="vinyl-hole" aria-hidden="true"></span>
                            </div>
                        </div>
                    </div>
                    <div class="song-info-col">
                        <span class="song-eyebrow">🎵 LAGU KITA</span>
                        <h2 class="song-title">Melodi untuk Hari Bahagiamu</h2>
                        <p class="song-desc">
                            Putar lagu ini sambil membaca perlahan ke bawah—biar setiap foto,
                            cerita, dan doa di halaman ini terasa makin hangat dan hidup. ✨
                        </p>
                        <div class="song-controls">
                            <button type="button" class="song-play-btn" id="songPlayBtn">
                                <span id="songPlayIcon">▶</span>
                                <span id="songPlayText">Putar Lagu</span>
                            </button>
                            <div class="equalizer" id="equalizer" aria-hidden="true">
                                <span></span><span></span><span></span><span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. COUNTDOWN MENUJU 5 JANUARI 2027 --}}
    <section class="story-section countdown-section" id="countdownSection">
        <span class="section-float sf-tl" aria-hidden="true">⏳</span>
        <span class="section-float sf-tr" aria-hidden="true">🎉</span>
        <span class="section-float sf-bl" aria-hidden="true">🎀</span>
        <span class="section-float sf-br" aria-hidden="true">✨</span>

        <div class="page-container">
            <div class="section-header reveal">
                <span class="scrapbook-badge">⏰ HITUNG MUNDUR</span>
                <h2 class="section-title" id="countdownTitle">Menuju Hari Bahagiamu</h2>
                <p class="section-subtitle" id="countdownSubtitle">
                    Sebentar lagi tepat 5 Januari 2027—hari di mana kamu resmi membuka lembaran usia 18! 🎂💖
                </p>
            </div>

            <div class="countdown-grid reveal" id="countdownGrid">
                <div class="countdown-box">
                    <span class="countdown-emoji" aria-hidden="true">📅</span>
                    <span class="countdown-number" id="days">00</span>
                    <span class="countdown-label">Hari</span>
                </div>
                <div class="countdown-box">
                    <span class="countdown-emoji" aria-hidden="true">🕰️</span>
                    <span class="countdown-number" id="hours">00</span>
                    <span class="countdown-label">Jam</span>
                </div>
                <div class="countdown-box">
                    <span class="countdown-emoji" aria-hidden="true">⏳</span>
                    <span class="countdown-number" id="minutes">00</span>
                    <span class="countdown-label">Menit</span>
                </div>
                <div class="countdown-box">
                    <span class="countdown-emoji" aria-hidden="true">💓</span>
                    <span class="countdown-number" id="seconds">00</span>
                    <span class="countdown-label">Detik</span>
                </div>
            </div>

            <p class="countdown-note reveal">
                Setiap detik yang berjalan membawa lebih banyak hal baik menuju harimu. 🌸✨
            </p>
        </div>
    </section>

    {{-- 5. GALERI 10 FOTO KENANGAN (FOTO 4 S.D. FOTO 13) --}}
    <section class="story-section gallery-section" id="gallerySection">
        <span class="section-float sf-tl" aria-hidden="true">📸</span>
        <span class="section-float sf-tr" aria-hidden="true">🎀</span>
        <span class="section-float sf-bl" aria-hidden="true">🌷</span>
        <span class="section-float sf-br" aria-hidden="true">💗</span>

        <div class="page-container">
            <div class="section-header reveal">
                <span class="scrapbook-badge">📸 BAB II · POTRET KENANGAN</span>
                <h2 class="section-title">10 Potongan Momen yang Selalu Kusimpan</h2>
                <p class="section-subtitle">
                    Dari senyum kecil, ekspresi lucu, sampai hari-hari biasa—semuanya punya tempat khusus di sini. 🥺🌸
                </p>
            </div>

            <div class="gallery-grid">
                <figure class="polaroid-card tilt-left reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-4.jpg') }}" alt="Potret kenangan 1"></div>
                    <figcaption class="polaroid-caption">Manisnya selalu bikin lupa waktu ✨</figcaption>
                </figure>

                <figure class="polaroid-card tilt-right reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-5.jpg') }}" alt="Potret kenangan 2"></div>
                    <figcaption class="polaroid-caption">Senyum paling menenangkan 🥺💗</figcaption>
                </figure>

                <figure class="polaroid-card tilt-left-sm reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-6.jpg') }}" alt="Potret kenangan 3"></div>
                    <figcaption class="polaroid-caption">Lucu banget, nggak ada obat 🎀</figcaption>
                </figure>

                <figure class="polaroid-card tilt-right-sm reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-7.jpg') }}" alt="Potret kenangan 4"></div>
                    <figcaption class="polaroid-caption">Hari biasa jadi istimewa 🌸</figcaption>
                </figure>

                <figure class="polaroid-card tilt-left reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-8.jpg') }}" alt="Potret kenangan 5"></div>
                    <figcaption class="polaroid-caption">Versi favorit sepanjang masa 💖</figcaption>
                </figure>

                <figure class="polaroid-card tilt-right reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-9.jpg') }}" alt="Potret kenangan 6"></div>
                    <figcaption class="polaroid-caption">Tatapan yang selalu bikin adem 🌷</figcaption>
                </figure>

                <figure class="polaroid-card tilt-left-sm reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-10.jpg') }}" alt="Potret kenangan 7"></div>
                    <figcaption class="polaroid-caption">Tawa kecil yang paling dirindukan 🧸</figcaption>
                </figure>

                <figure class="polaroid-card tilt-right-sm reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-11.jpg') }}" alt="Potret kenangan 8"></div>
                    <figcaption class="polaroid-caption">Cahaya paling cantik di setiap foto ⭐</figcaption>
                </figure>

                <figure class="polaroid-card tilt-left reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-12.jpg') }}" alt="Potret kenangan 9"></div>
                    <figcaption class="polaroid-caption">Potret sederhana penuh cerita 💌</figcaption>
                </figure>

                <figure class="polaroid-card tilt-right reveal">
                    <span class="washi-tape" aria-hidden="true"></span>
                    <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-13.jpg') }}" alt="Potret kenangan 10"></div>
                    <figcaption class="polaroid-caption">Semoga selalu sebahagia ini 🎂🎀</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 6. TIMELINE PERJALANAN CERITA (6 BAB) --}}
    <section class="story-section timeline-section" id="timelineSection">
        <span class="section-float sf-tl" aria-hidden="true">🌷</span>
        <span class="section-float sf-tr" aria-hidden="true">✨</span>
        <span class="section-float sf-bl" aria-hidden="true">🧸</span>
        <span class="section-float sf-br" aria-hidden="true">💖</span>

        <div class="page-container">
            <div class="section-header reveal">
                <span class="scrapbook-badge">🕰️ BAB III · JEJAK WAKTU</span>
                <h2 class="section-title">Perjalanan Kecil Tentang Kita</h2>
                <p class="section-subtitle">
                    Tidak semua hal indah datang dengan suara keras—sebagian tumbuh pelan, lalu berubah jadi rumah. 🏡💗
                </p>
            </div>

            <div class="timeline">
                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">✨</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 01 · Awal Mula</span>
                        <h3>Pertemuan yang Sederhana</h3>
                        <p>Berawal dari obrolan singkat yang awalnya terasa biasa saja, siapa sangka justru dari situlah semua cerita hangat ini mulai tumbuh perlahan. Dari sekadar menyapa, akhirnya jadi hal yang paling ditunggu setiap hari.</p>
                    </div>
                </article>

                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">💬</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 02 · Mulai Akrab</span>
                        <h3>Obrolan Kecil yang Tidak Pernah Bosan</h3>
                        <p>Entah membicarakan hal penting atau cuma cerita random yang bikin ketawa sendiri, selalu ada rasa nyaman setiap kali bisa bertukar kabar dan mendengarkan suaramu.</p>
                    </div>
                </article>

                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">🌸</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 03 · Tawa &amp; Warna</span>
                        <h3>Senyum yang Mengubah Hari</h3>
                        <p>Ada hari-hari yang terasa capek dan berantakan, tapi anehnya cuma melihat kamu tersenyum atau baca pesan singkat darimu sudah cukup membuat segalanya terasa jauh lebih ringan.</p>
                    </div>
                </article>

                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">🧸</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 04 · Tumbuh Bersama</span>
                        <h3>Belajar Menguatkan Satu Sama Lain</h3>
                        <p>Perjalanan tidak selalu mulus—ada saatnya lelah, bingung, atau diam. Tapi caramu tetap bertahan dengan hati yang lembut selalu jadi hal yang diam-diam paling aku kagumi.</p>
                    </div>
                </article>

                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">💌</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 05 · Bersyukur</span>
                        <h3>Hal-Hal Kecil yang Ingin Selalu Diingat</h3>
                        <p>Semua candaan, perhatian sederhana, foto-foto lucu, sampai doa yang tidak selalu terucap—semuanya ingin kusimpan baik-baik sebagai kenangan paling manis.</p>
                    </div>
                </article>

                <article class="timeline-item reveal">
                    <div class="timeline-dot" aria-hidden="true">🎂</div>
                    <div class="timeline-card">
                        <span class="timeline-step">Bab 06 · 5 Januari 2027</span>
                        <h3>Selamat Datang di Usia 18!</h3>
                        <p>Hari ini halaman baru resmi dibuka. Semoga langkahmu di usia 18 dipenuhi kesempatan baik, orang-orang yang tulus, mimpi yang terwujud, dan senyum yang tidak pernah pudar. 🎀✨</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- 7. SURAT LONGTEXT + 2 POLAROID DI SAMPINGNYA (FOTO 14 & FOTO 15) --}}
    <section class="story-section letter-section" id="letterSection">
        <span class="section-float sf-tl" aria-hidden="true">💌</span>
        <span class="section-float sf-tr" aria-hidden="true">🌹</span>
        <span class="section-float sf-bl" aria-hidden="true">🎀</span>
        <span class="section-float sf-br" aria-hidden="true">💖</span>

        <div class="page-container">
            <div class="letter-layout">

                {{-- Kolom Kiri: Surat Panjang --}}
                <div class="letter-paper reveal">
                    <span class="letter-ribbon" aria-hidden="true">💌</span>
                    <p class="small-title text-center-only">BAB IV · SURAT PANJANG UNTUKMU</p>
                    <h2 class="section-title text-center-only">Untuk Kamu yang Selalu Berarti</h2>

                    <div class="letter-body">
                        <p>Hai, selamat ulang tahun yang ke-18. 🎂💗</p>
                        <p>Rasanya waktu berjalan cepat banget ya. Tanpa terasa kamu sudah sampai
                            di titik ini—di sebuah usia baru yang penuh warna, tantangan baru, dan
                            kesempatan yang jauh lebih luas. Aku harap hari ini kamu benar-benar
                            meluangkan waktu sebentar untuk tersenyum dan bangga sama diri sendiri,
                            karena kamu sudah berhasil melewati begitu banyak hal sejauh ini.
                        </p>
                        <p>
                            Kalau suatu hari kamu merasa langkahmu lagi pelan, pikiranmu lagi ramai,
                            atau dunia rasanya terlalu berat buat dihadapi sendirian, tolong selalu ingat
                            kalau kamu tidak harus selalu terlihat kuat setiap saat. Istirahat sebentar
                            itu boleh, sedih sebentar juga wajar—yang penting jangan pernah berhenti
                            percaya kalau hari-hari baik pasti selalu menunggu di depan.
                        </p>
                        <p>
                            Terima kasih ya, karena sudah hadir dengan segala ketulusanmu. Terima kasih
                            untuk caramu mendengarkan, caramu tertawa, caramu tetap baik meski kadang
                            keadaan tidak selalu ramah, dan caramu membuat hal-hal paling sederhana
                            terasa begitu hangat. Mungkin kamu tidak selalu menyadarinya, tapi kehadiranmu
                            itu benar-benar punya arti besar dan selalu berhasil bikin hari jadi lebih tenang.
                        </p>
                        <p>
                            Di usia 18 ini, aku doakan semoga setiap langkahmu selalu dimudahkan,
                            setiap keputusanmu diarahkan ke jalan yang paling baik, dan setiap lelahmu
                            diganti dengan kebahagiaan yang berlipat ganda. Semoga kamu selalu dikelilingi
                            orang-orang yang sayang dengan tulus, dijauhkan dari hal-hal yang menyakitkan,
                            dan tetap tumbuh menjadi versi terbaik dari dirimu sendiri.
                        </p>
                        <p>
                            Apa pun yang kamu impikan tahun ini—entah itu hal besar yang sudah lama
                            kamu perjuangkan atau harapan kecil yang diam-diam kamu simpan dalam doa—
                            semoga satu per satu menemukan waktunya untuk terwujud. Jangan pernah ragu
                            sama kemampuanmu sendiri, ya. Kamu jauh lebih hebat daripada yang kamu kira. ✨🌸
                        </p>
                        <p class="letter-signature">
                            Dengan penuh rasa sayang dan doa terbaik,<br>
                            <span>Seseorang yang selalu bangga dan mendoakanmu 💖</span>
                        </p>
                    </div>
                </div>

                {{-- Kolom Kanan: 2 Foto Polaroid + Catatan Mini --}}
                <aside class="letter-side reveal">
                    <figure class="side-polaroid sp-tilt-1">
                        <span class="washi-tape" aria-hidden="true"></span>
                        <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-14.jpg') }}" alt="Foto samping surat 1"></div>
                        <figcaption class="polaroid-caption">Jangan lupa bahagia ya 🥺</figcaption>
                    </figure>

                    <div class="sticky-note">
                        <span class="sticky-pin" aria-hidden="true">📌</span>
                        <p class="sticky-title">Pengingat Kecil 🌷</p>
                        <p class="sticky-text">
                            Kalau lagi capek: minum air, tarik napas pelan, istirahat cukup,
                            dan ingat kamu sudah melakukan yang terbaik hari ini. 🤍
                        </p>
                    </div>

                    <figure class="side-polaroid sp-tilt-2">
                        <span class="washi-tape" aria-hidden="true"></span>
                        <div class="polaroid-frame"><img src="{{ asset('assets/images/foto-15.jpg') }}" alt="Foto samping surat 2"></div>
                        <figcaption class="polaroid-caption">Bangga banget sama kamu 🎀✨</figcaption>
                    </figure>
                </aside>

            </div>
        </div>
    </section>

    {{-- 8. HARAPAN DAN DOA (6 KARTU, GRID 3×2) --}}
    <section class="story-section wishes-section" id="wishesSection">
        <span class="section-float sf-tl" aria-hidden="true">🌟</span>
        <span class="section-float sf-tr" aria-hidden="true">🎈</span>
        <span class="section-float sf-bl" aria-hidden="true">🍀</span>
        <span class="section-float sf-br" aria-hidden="true">💖</span>

        <div class="page-container">
            <div class="section-header reveal">
                <span class="scrapbook-badge">🤲 BAB V · HARAPAN &amp; DOA</span>
                <h2 class="section-title">Semoga di Usia 18 Ini Membawa</h2>
                <p class="section-subtitle">
                    Enam doa sederhana yang paling tulus untuk mengiringi setiap langkahmu tahun ini. 🌷✨
                </p>
            </div>

            <div class="wishes-grid">
                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">🕊️</span>
                    <h3>Ketenangan Hati</h3>
                    <p>Semoga hatimu selalu terasa lapang, jauh dari cemas yang berlebihan, dan setiap malammu ditutup dengan istirahat yang benar-benar nyenyak.</p>
                </div>

                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">🌸</span>
                    <h3>Kesehatan &amp; Energi Baik</h3>
                    <p>Semoga tubuhmu selalu sehat, semangatmu terus terjaga, dan kamu selalu punya energi untuk melakukan hal-hal yang kamu cintai.</p>
                </div>

                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">🚀</span>
                    <h3>Langkah &amp; Mimpi Baru</h3>
                    <p>Semoga setiap cita-cita, rencana, dan kerja kerasmu di usia 18 ini dimudahkan jalannya dan berbuah hasil yang membanggakan.</p>
                </div>

                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">🍀</span>
                    <h3>Rezeki &amp; Keberuntungan</h3>
                    <p>Semoga hal-hal baik datang tepat waktu—mulai dari peluang baru, kemudahan urusan, sampai kebetulan manis yang bikin kamu tersenyum.</p>
                </div>

                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">🤍</span>
                    <h3>Orang-Orang yang Tulus</h3>
                    <p>Semoga kamu selalu dikelilingi lingkungan yang hangat, teman yang bisa dipercaya, dan orang-orang yang menghargai ketulusanmu.</p>
                </div>

                <div class="wish-card reveal">
                    <span class="wish-symbol" aria-hidden="true">💖</span>
                    <h3>Kebahagiaan Tanpa Syarat</h3>
                    <p>Semoga alasan untuk tersenyum selalu lebih banyak daripada alasan untuk sedih—karena kamu pantas merasakan bahagia setiap hari.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. PENUTUP (LEBIH PANJANG, HANGAT & MERIAH) --}}
    <footer class="closing-section" id="closingSection">
        <span class="section-float sf-tl" aria-hidden="true">🎈</span>
        <span class="section-float sf-tr" aria-hidden="true">🎉</span>
        <span class="section-float sf-ml" aria-hidden="true">🌸</span>
        <span class="section-float sf-mr" aria-hidden="true">🧸</span>
        <span class="section-float sf-bl" aria-hidden="true">🎀</span>
        <span class="section-float sf-br" aria-hidden="true">💌</span>

        <div class="page-container">
            <div class="closing-card reveal">
                <div class="closing-emojis" aria-hidden="true">🎂 🎀 💖 ✨ 🌸</div>
                <p class="small-title">BAB TERAKHIR · SELAMAT ULANG TAHUN</p>
                <h2 class="closing-title">Terima kasih sudah lahir, tumbuh,<br>dan tetap menjadi dirimu.</h2>
                <p class="closing-text">
                    Mungkin website kecil ini tidak seberapa dibandingkan semua kebaikan
                    dan warna yang sudah kamu bawa ke dunia. Tapi semoga hadiah sederhana
                    ini cukup untuk mengingatkanmu bahwa kamu selalu berharga, selalu disayang,
                    dan selalu didoakan yang terbaik—hari ini, besok, dan di tahun-tahun berikutnya.
                </p>
                <p class="closing-text closing-text-bold">
                    Selamat ulang tahun yang ke-18, 5 Januari 2027. Semoga bab baru ini
                    jadi tahun paling bahagia dalam ceritamu! 🥂💗🎉
                </p>
                <button type="button" class="gift-button" id="replayButton">
                    Baca Cerita dari Awal ↑
                </button>
                <p class="footer-text">Sebuah Cerita Tentang Dirimu · Dibuat dengan Sepenuh Hati · 2027 💌</p>
            </div>
        </div>
    </footer>

</main>

@endsection