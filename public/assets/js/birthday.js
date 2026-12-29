document.addEventListener('DOMContentLoaded', function () {
    const opening = document.getElementById('opening');
    const storyWrapper = document.getElementById('storyWrapper');
    const openGift = document.getElementById('openGift');
    const startButton = document.getElementById('startButton');
    const replayButton = document.getElementById('replayButton');

    const bgMusic = document.getElementById('bgMusic');
    const musicToggle = document.getElementById('musicToggle');
    const musicLabel = document.getElementById('musicLabel');

    const songPlayBtn = document.getElementById('songPlayBtn');
    const songPlayIcon = document.getElementById('songPlayIcon');
    const songPlayText = document.getElementById('songPlayText');
    const vinylDisc = document.getElementById('vinylDisc');
    const equalizer = document.getElementById('equalizer');

    const countdownTitle = document.getElementById('countdownTitle');
    const countdownSubtitle = document.getElementById('countdownSubtitle');
    const countdownGrid = document.getElementById('countdownGrid');
    const daysEl = document.getElementById('days');
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    // Target ulang tahun: 5 Januari 2027 pukul 00:00 WIB
    const targetDate = new Date('2027-01-05T00:00:00+07:00').getTime();

    let isPlaying = false;

    function updateMusicUI(playing) {
        isPlaying = playing;

        // Sinkron tombol musik mengambang
        if (musicToggle && musicLabel) {
            if (playing) {
                musicToggle.classList.add('is-playing');
                musicLabel.textContent = 'Jeda Musik';
            } else {
                musicToggle.classList.remove('is-playing');
                musicLabel.textContent = 'Putar Musik';
            }
        }

        // Sinkron kartu "Lagu Kita" (piringan hitam + equalizer)
        if (songPlayIcon && songPlayText) {
            if (playing) {
                songPlayIcon.textContent = '❚❚';
                songPlayText.textContent = 'Jeda Lagu';
            } else {
                songPlayIcon.textContent = '▶';
                songPlayText.textContent = 'Putar Lagu';
            }
        }

        if (vinylDisc) {
            vinylDisc.classList.toggle('is-spinning', playing);
        }

        if (equalizer) {
            equalizer.classList.toggle('is-playing', playing);
        }
    }

    function playMusic() {
        if (!bgMusic) return;

        bgMusic.volume = 0.5;
        const playPromise = bgMusic.play();

        if (playPromise !== undefined) {
            playPromise
                .then(function () {
                    updateMusicUI(true);
                })
                .catch(function () {
                    // Aman jika file MP3 belum ditambahkan
                    updateMusicUI(false);
                });
        }
    }

    function toggleMusic() {
        if (!bgMusic) return;

        if (isPlaying) {
            bgMusic.pause();
            updateMusicUI(false);
        } else {
            playMusic();
        }
    }

    function initRevealObserver() {
        const reveals = document.querySelectorAll('.reveal');
        if (!reveals.length) return;

        if (!('IntersectionObserver' in window)) {
            reveals.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        const observer = new IntersectionObserver(
            function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        obs.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.15
            }
        );

        reveals.forEach(function (el) {
            observer.observe(el);
        });
    }

    function updateCountdown() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance <= 0) {
            if (countdownTitle) {
                countdownTitle.textContent = 'Hari Ini Adalah Harimu!';
            }
            if (countdownSubtitle) {
                countdownSubtitle.textContent =
                    'Selamat ulang tahun, 5 Januari 2027. Semoga hari ini penuh senyum dan kebahagiaan.';
            }
            if (countdownGrid) {
                countdownGrid.style.display = 'none';
            }
            return;
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        if (daysEl) daysEl.textContent = String(days).padStart(2, '0');
        if (hoursEl) hoursEl.textContent = String(hours).padStart(2, '0');
        if (minutesEl) minutesEl.textContent = String(minutes).padStart(2, '0');
        if (secondsEl) secondsEl.textContent = String(seconds).padStart(2, '0');
    }

    // 1. Buka tirai merah kiri & kanan saat tombol ditekan
    if (openGift) {
        openGift.addEventListener('click', function () {
            if (storyWrapper) storyWrapper.classList.add('active');
            if (opening) opening.classList.add('is-opening');
            if (musicToggle) musicToggle.classList.remove('d-none');

            playMusic();
            updateCountdown();
            initRevealObserver();

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            // Sembunyikan layer tirai setelah animasi selesai
            setTimeout(function () {
                if (opening) opening.classList.add('is-hidden');
            }, 1300);
        });
    }

    // 2. Kontrol musik (tombol mengambang & kartu "Lagu Kita")
    if (musicToggle) {
        musicToggle.addEventListener('click', toggleMusic);
    }

    if (songPlayBtn) {
        songPlayBtn.addEventListener('click', toggleMusic);
    }

    // 3. Tombol "Mulai Cerita" menuju kartu "Lagu Kita"
    if (startButton) {
        startButton.addEventListener('click', function () {
            const songSection = document.getElementById('songSection');
            if (songSection) {
                songSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // 4. Tombol "Baca dari Awal"
    if (replayButton) {
        replayButton.addEventListener('click', function () {
            const birthdayPage = document.getElementById('birthdayPage');
            if (birthdayPage) {
                birthdayPage.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }

    // Jalankan countdown setiap detik
    updateCountdown();
    setInterval(updateCountdown, 1000);
});