<?php
session_start();
require 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bilah Scholars — Platform Belajar & Tryout Interaktif</title>
<meta name="description" content="Hopewell is a transparent, donor-first charity connecting givers directly to verified causes worldwide.">

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Nunito+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Bootstrap -->
<link href="assets/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet" />
<link rel="icon" type="image/x-icon" href="assets/hand-heart.png">

</head>
<body>

<!-- ============================================
     PRELOADER
============================================ -->
<div id="preloader" aria-hidden="true">
  <div class="preload-ring"><i class="bi bi-heart-fill preload-heart"></i></div>
  <div class="preload-text">LOADING HOPE&hellip;</div>
</div>

<!-- ============================================
     NAVBAR
============================================ -->
<nav class="navbar navbar-expand-lg navbar-hw" id="mainNav">
  <div class="container">
    <a class="hw-logo" href="#home">
      <span class="hw-logo-mark"><i class="bi bi-heart-fill"></i></span>
      Bilah<span class="dot">Scholars</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Toggle navigation">
      <i class="bi bi-list fs-2"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav nav-hw mx-auto mt-3 mt-lg-0">
        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#causes">Program Belajar</a></li>
        <li class="nav-item"><a class="nav-link" href="#volunteers">Keunggulan</a></li>
        <li class="nav-item"><a class="nav-link" href="#testimonials">Testimoni</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>

    <?php if (isset($_SESSION['login'])) : ?>

    <?php if ($_SESSION['role'] === 'admin') : ?>
        <a href="admin/index.php" class="btn btn-primary rounded-pill px-4">Dashboard Admin</a>

    <?php else : ?>
        <a href="siswa/index.php" class="btn btn-primary rounded-pill px-4">Mulai Belajar</a>

    <?php endif; ?>
    <?php else : ?>
        <a href="login.php" class="btn btn-outline-primary rounded-pill px-4 me-2">Masuk</a>
        <a href="register.php" class="btn btn-primary rounded-pill px-4">Daftar Siswa</a>
    <?php endif; ?>
    
  </div>
  </div>
</nav>

<!-- ============================================
     HERO
============================================ -->
<header class="hero" id="home">
  <div class="hero-glow"></div>
  <span class="blob blob-1"></span>
  <span class="blob blob-2"></span>
  <span class="blob blob-3"></span>
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <span class="eyebrow"><i class="bi bi-stars"></i> 5.2K+ Siswa Terdaftar</span>
        <h1 class="hero-title mt-4">Raih Skor Terbaikmu Bersama<span class="accent-underline">Bilah Scholars<svg viewBox="0 0 200 14" preserveAspectRatio="none"><path d="M2 10 Q 50 2 100 8 T 198 6" stroke="#F59E0B" stroke-width="5" fill="none" stroke-linecap="round"/></svg></span></h1>
        <p class="hero-lead mt-4">Latihan soal per mata pelajaran, simulasi Tryout dengan timer otomatis, pembahasan lengkap, dan pantau peringkatmu secara real-time.</p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="register.php" class="btn-hw-primary" id="heroDonateBtn">Daftar Sekarang<i class="bi bi-arrow-right"></i></a>
          <a href="#" class="btn-hw-outline" data-bs-toggle="modal" data-bs-target="#storyModal"><i class="bi bi-play-circle"></i>Tonton Video</a>
        </div>
        <div class="d-flex align-items-center gap-3 mt-5">
          <div class="hero-avatars">
            <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?w=100&h=100&fit=crop&auto=format" alt="Donor">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&auto=format" alt="Donor">
            <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&auto=format" alt="Donor">
          </div>
          <div>
            <div class="fw-bold font-display" style="font-size:.9rem;">3,579+ ulasan</div>
            <div class="text-muted" style="font-size:.8rem;">Siswa menyatakan bermanfaat!</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="120">
        <div class="hero-media">
          <div class="hero-media-frame">
          <img src="image/bilah3.jpg" alt="Siswa Bilah Scholars Belajar" class="img-fluid rounded-4"></div>
          <div class="float-card float-card-1">
            <span class="fc-icon"><i class="bi bi-cup-hot-fill"></i></span>
            <div><div class="fc-val">3.726+</div><div class="fc-label">Siswa Sedang Aktif</div></div>
          </div>
        
        </div>
      </div>
    </div>
  </div>
</header>

<!-- ============================================
     IMPACT STATS
============================================ -->
<section class="section-pad pt-0" id="impact">
  <div class="container">
    <div class="stats-band" data-aos="zoom-in">
      <div class="row g-0">
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num"><span class="counter" data-target="5200">0</span>+</div>
          <div class="stat-label">Siswa Terdaftar</div>
        </div>
        <div class="col-6 col-md-2 stat-item">
          <div class="stat-num"><span class="counter" data-target="250">0</span>+</div>
          <div class="stat-label">Bank Soal & Pembahasan</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num"><span class="counter" data-target="4986">0</span></div>
          <div class="stat-label">Rating Mentor</div>
        </div>
        <div class="col-6 col-md-3 stat-item">
          <div class="stat-num">Rp<span class="counter" data-target="7500000">0</span>+</div>
          <div class="stat-label">Biaya Program Intensif</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     ABOUT
============================================ -->
<section class="section-pad" id="about">
  <div class="container contact-card about-card">
    <div class="row align-items-center g-5">
      <div class="col-lg-6" data-aos="fade-right">
        <div class="about-collage">
          <div class="about-badge">
            <div class="ab-ring"><span>10yrs</span></div>
            <div>
              <div class="fw-bold font-display" style="font-size:.9rem;">Dipercaya Sejak</div>
              <div class="text-muted" style="font-size:.78rem;">2016 &middot; Ribuan Alumni PTN</div>
            </div>
          </div>
          <div class="img-a"><img src="image/about1.jpeg" alt="Volunteers distributing supplies" loading="lazy"></div>
          <div class="img-b"><img src="image/about2.jpeg" alt="Child receiving school supplies" loading="lazy"></div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-left">
        <span class="eyebrow"><i class="bi bi-flag-fill"></i>Tentang Kami</span>
        <h2 class="section-title mt-3 mb-3" style="font-size:clamp(1.7rem,3vw,2.4rem);">Kami percaya hasil maksimal dimulai dari latihan.</h2>
        <p class="section-sub">Bilah Scholars hadir sejak 2016 sebagai bimbingan belajar modern yang memadukan mentor berpengalaman dengan sistem evaluasi digital untuk memantau perkembangan skor siswa secara nyata.</p>
        <ul class="about-list mt-3">
          <li><span class="ic"><i class="bi bi-eye-fill"></i></span><div><strong>Pembahasan Transparan</strong><div class="text-muted small">Hasil latihan dan tryout langsung menampilkan koreksi serta pembahasan lengkap.</div></div></li>
          <li><span class="ic"><i class="bi bi-patch-check-fill"></i></span><div><strong>Bank Soal Terkurasi</strong><div class="text-muted small">Materi latihan dan simulasi ujian disusun pengajar sesuai kisi-kisi terbaru.</div></div></li>
          <li><span class="ic"><i class="bi bi-globe-americas"></i></span><div><strong>Peringkat Real-Time</strong><div class="text-muted small">Pantau posisi skormu di leaderboard dan beri evaluasi langsung untuk mentor.</div></div></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     CAUSES
============================================ -->
<section class="section-pad bg-white" id="causes">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:640px;" data-aos="fade-up">
      <span class="eyebrow"><i class="bi bi-mortarboard-fill"></i>PROGRAM BELAJAR</span>
      <h2 class="section-title mt-3" style="font-size:clamp(1.8rem,3.2vw,2.5rem);">Pilih mode belajarmu hari ini</h2>
      <p class="section-sub mx-auto mt-2">Setiap latihan dan tryout dirancang terstruktur untuk mengasah pemahaman konsep serta kesiapan ujianmu.</p>
    </div>
    <div class="row g-4">

      <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="cause-card">
          <div class="cause-img">
            <img src="image/program1.jpg" loading="lazy">
            <span class="cause-tag">Mode Santai</span>
          </div>
          <div class="cause-body">
            <h5 class="font-display fw-bold">Latihan Soal Mapel</h5>
            <p class="text-muted small mb-0">Belajar santai per mata pelajaran tanpa batas waktu untuk memperkuat pemahaman konsep.</p>
            <div class="cause-progress-track"><div class="cause-progress-fill" data-progress="78"></div></div>
           
<?php if (isset($_SESSION['login']) && $_SESSION['role'] === 'siswa') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='siswa/latihan.php';">Mulai Latihan</button>

<?php elseif (isset($_SESSION['login']) && $_SESSION['role'] === 'admin') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='admin/soal.php';">Kelola Soal Mapel</button>
  
<?php else : ?>
      <button type="button" class="cause-donate" 
              onclick="alert('Silakan masuk sebagai Siswa atau Guru terlebih dahulu untuk mengakses fitur ini!'); window.location.href='login.php';">Mulai Kerjakan</button>
<?php endif; ?>
          
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="cause-card">
          <div class="cause-img">
            <img src="image/program2.jpg" alt="Clean water well campaign" loading="lazy">
            <span class="cause-tag">Mode Ujian</span>
          </div>
          <div class="cause-body">
            <h5 class="font-display fw-bold">Simulasi Tryout (TO)</h5>
            <p class="text-muted small mb-0">Uji kesiapan ujian dengan timer otomatis serta evaluasi jawaban dan pembahasan lengkap.</p>
            <div class="cause-progress-track"><div class="cause-progress-fill" data-progress="55"></div></div>

<?php if (isset($_SESSION['login']) && $_SESSION['role'] === 'siswa') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='siswa/tryout.php';">Mulai Tryout</button>

<?php elseif (isset($_SESSION['login']) && $_SESSION['role'] === 'admin') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='admin/soal.php';">Kelola Soal Tryout</button>

<?php else : ?>
      <button type="button" class="cause-donate" 
              onclick="alert('Silakan masuk sebagai Siswa atau Guru terlebih dahulu untuk mengakses fitur ini!'); window.location.href='login.php';">Mulai Tryout</button>
<?php endif; ?>

          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="cause-card">
          <div class="cause-img">
            <img src="image/program3.jpg" alt="School supplies campaign" loading="lazy">
            <span class="cause-tag">Transparan</span>
          </div>
          <div class="cause-body">
            <h5 class="font-display fw-bold">Leaderboard & Evaluasi Guru</h5>
            <p class="text-muted small mb-0">Pantau peringkat skor tertinggi antar siswa sekaligus berikan masukan untuk kualitas mentor.</p>
            <div class="cause-progress-track"><div class="cause-progress-fill" data-progress="92"></div></div>

<?php if (isset($_SESSION['login']) && $_SESSION['role'] === 'siswa') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='siswa/leaderboard.php';">Lihat Leaderboard</button>
  
<?php elseif (isset($_SESSION['login']) && $_SESSION['role'] === 'admin') : ?>
      <button type="button" class="cause-donate" onclick="window.location.href='admin/rekap_jawaban.php';">Pantau Hasil & Jawaban</button>

<?php else : ?>
      <button type="button" class="cause-donate" 
              onclick="alert('Silakan masuk sebagai Siswa atau Guru terlebih dahulu untuk mengakses fitur ini!'); window.location.href='login.php';">Lihat Leaderboard</button>
  <?php endif; ?>

          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================
     VOLUNTEERS
============================================ -->
<section class="section-pad" id="volunteers">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:640px;" data-aos="fade-up">
      <span class="eyebrow"><i class="bi bi-award-fill"></i> KEUNGGULAN KAMI</span>
      <h2 class="section-title mt-3" style="font-size:clamp(1.8rem,3.2vw,2.5rem);">Belajar terarah dengan sistem yang terukur</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-eye-fill"></i></div>
          <h5 class="font-display fw-bold">Koreksi Otomatis</h5>
          <p class="text-muted mb-0">Hasil pengerjaan langsung dikoreksi sistem lengkap dengan skor dan kunci jawaban.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-patch-check-fill"></i></div>
          <h5 class="font-display fw-bold">Soal Terkurasi Mentor</h5>
          <p class="text-muted mb-0">Setiap butir soal dan pembahasan disusun langsung oleh pengajar berpengalaman.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-shield-lock-fill"></i></div>
          <h5 class="font-display fw-bold">Akun & Data Aman</h5>
          <p class="text-muted mb-0">Sistem otentikasi berlapis menjaga keamanan akun serta riwayat nilai belajarmu.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4" data-aos="fade-up">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-graph-up-arrow"></i></div>
          <h5 class="font-display fw-bold">Leaderboard Real-Time</h5>
          <p class="text-muted mb-0">Pantau peringkat skormu secara langsung dibandingkan siswa aktif lainnya.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="80">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-file-earmark-text-fill"></i></div>
          <h5 class="font-display fw-bold">Simulasi Timer Ujian</h5>
          <p class="text-muted mb-0">Latih manajemen waktu lewat mode tryout dengan hitung mundur otomatis.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="160">
        <div class="why-card">
          <div class="why-ic"><i class="bi bi-headset"></i></div>
          <h5 class="font-display fw-bold">Evaluasi & Feedback</h5>
          <p class="text-muted mb-0">Sampaikan penilaian dan masukan langsung untuk meningkatkan kualitas mentor.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     TESTIMONIALS
============================================ -->
<section class="section-pad bg-white" id="testimonials">
  <div class="container">
    <div class="testi-section p-4 p-md-5" data-aos="zoom-in">
      <div class="text-center mx-auto mb-5" style="max-width:600px;">
        <span class="eyebrow" style="background:rgba(255,255,255,.15);color:#fff;"><i class="bi bi-chat-quote-fill"></i> TESTIMONI SISWA</span>
        <h2 class="section-title mt-3 text-white" style="font-size:clamp(1.7rem,3vw,2.3rem);">Cerita sukses dari siswa Bilah Scholars</h2>
      </div>
      <div id="testiCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <div class="row g-4 justify-content-center">
              <div class="col-md-6 col-lg-4">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-quote">"tryout yg pake waktu dan pembahasan langsung ituu bikin aku jauh lebih siap pas mau tes utbk"</p>
                  <div class="testi-person">
                    <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?w=100&h=100&fit=crop&auto=format" alt="Rachel Kim">
                    <div><div class="testi-name">Naysilla Putri</div><div class="testi-role">SMAN 7 Cirebon - Institut Pertanian Bogor (FMIPA)</div></div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-quote">"Belajar di Bila Scholars ngebuat aku semakin berkembang, soal soalnya jg ngebuat aku bisa blajar mandiri di rumah ditambah ada penjelasannya juga jadi ga membuat aku kebingungan."</p>
                  <div class="testi-person">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&auto=format" alt="James Okafor">
                    <div><div class="testi-name">Salman</div><div class="testi-role">MAN 2 Cirebon - Institut Teknologi Bandung (FTTM)</div></div>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 d-none d-lg-block">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
                  <p class="testi-quote">"aku awalnya udh pasrah gagal di snbp sama snbt, cuma setelah aku belajar di bila scholars aku tiap hari ngerjain soal sampai aku masuk ke leaderboard"</p>
                  <div class="testi-person">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&auto=format" alt="Sofia Bianchi">
                    <div><div class="testi-name">Anggara</div><div class="testi-role">SMAN 3 Purwakarta - Universitas Airlangga (FK)</div></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <div class="row g-4 justify-content-center">
              <div class="col-md-6 col-lg-5">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-quote">"ga pernah buat aku bosen buat belajar di bila scholars karena soal soalnya menantang hehehehe"</p>
                  <div class="testi-person">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop&auto=format" alt="Tanvi Deshpande">
                    <div><div class="testi-name">Devina</div><div class="testi-role">SMAN 1 Cikarang Selatan - Universitas Brawijaya (FH)</div></div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-lg-5">
                <div class="testi-card">
                  <div class="testi-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
                  <p class="testi-quote">"kejar kejaran top leaderboard sama temen temen di bila scholars tuh SERU BANGETTTT"</p>
                  <div class="testi-person">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?w=100&h=100&fit=crop&auto=format" alt="Elliot Novak">
                    <div><div class="testi-name">Satria Ragil</div><div class="testi-role">SMAN 1 Cikarang Pusat - Universitas Sebelas Maret (FIP)</div></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     CTA BANNER
============================================ -->
<section class="section-pad" id="cta">
  <div class="container">
    <div class="cta-banner" data-aos="zoom-in">
      <i class="bi bi-rocket-takeoff-fill" style="font-size:2.4rem;"></i>
      <h2 class="mt-3">Langkah kecil hari ini, tiket masuk kampus impianmu nanti.</h2>
      <p class="mb-4" style="opacity:.92;">Mulai latihan soal dan simulasi tryout interaktif bersama Bilah Scholars sekarang juga.</p>
      <button class="btn-cta" id="ctaDonateBtn"><i class="bi bi-heart-fill me-2"></i>Daftar Sekarang</button>
    </div>
  </div>
</section>

<!-- ============================================
     CONTACT
============================================ -->
<section class="section-pad bg-white" id="contact">
  <div class="container">
    <div class="text-center mx-auto mb-5" style="max-width:640px;" data-aos="fade-up">
      <span class="eyebrow"><i class="bi bi-envelope-fill"></i>HUBUNGI KAMI</span>
      <h2 class="section-title mt-3" style="font-size:clamp(1.8rem,3.2vw,2.5rem);">Punya pertanyaan seputar program belajar?</h2>
    </div>
    <div class="row g-5">
      <div class="col-lg-5 contact-card" data-aos="fade-right">
        <div class="contact-info-item">
          <span class="ic"><i class="bi bi-geo-alt-fill"></i></span>
          <div><strong>Alamat</strong><div class="text-muted small">Jl. Pendidikan No. 45, Purwakarta, Jawa Barat</div></div>
        </div>
        <div class="contact-info-item">
          <span class="ic"><i class="bi bi-envelope-fill"></i></span>
          <div><strong>Email</strong><div class="text-muted small">halo@bilahscholars.id</div></div>
        </div>
        <div class="contact-info-item">
          <span class="ic"><i class="bi bi-telephone-fill"></i></span>
          <div><strong>Telepon</strong><div class="text-muted small">+62 821-2216-3052</div></div>
        </div>
        <div class="map-placeholder"><i class="bi bi-pin-map-fill me-2"></i> Map Bilah Scholars</div>
      </div>
      <div class="col-lg-7" data-aos="fade-left">
        <div class="contact-card">
          <form id="contactForm" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="cf-name">Nama Lengkap</label>
                <input type="text" class="form-control form-control-hw" id="cf-name" placeholder="Masukan Nama Lengkap" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold" for="cf-email">Email Address</label>
                <input type="email" class="form-control form-control-hw" id="cf-email" placeholder="Masukkan email aktif" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold" for="cf-subject">Subject</label>
                <input type="text" class="form-control form-control-hw" id="cf-subject" placeholder="Contoh: Info Paket Intensif / Kendala Akun">
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold" for="cf-message">Pesan</label>
                <textarea class="form-control form-control-hw" id="cf-message" rows="4" placeholder=></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-hw-primary w-100 justify-content-center">Kirim <i class="bi bi-send"></i></button>
              </div>
              <div class="col-12" id="formStatus" role="status" aria-live="polite"></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============================================
     FOOTER
============================================ -->
<footer class="footer-hw">
  <svg class="footer-wave" viewBox="0 0 1440 70" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <path fill="#0B1220" d="M0,32 C240,70 480,0 720,18 C960,36 1200,70 1440,26 L1440,70 L0,70 Z"></path>
  </svg>
  <span class="footer-glow"></span>
  <span class="footer-glow-2"></span>
  <div class="container footer-top">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <a class="hw-logo text-white" href="#home">
          <span class="hw-logo-mark"><i class="bi bi-heart-fill"></i></span>
          Bilah<span class="dot" style="color:var(--clr-primary);">Scholars</span>
        </a>
        <p class="mt-3">Platform bimbingan belajar modern dengan latihan soal interaktif, simulasi tryout ber-timer, dan pemantauan peringkat real-time.</p>
        <div class="footer-social mt-3">
          <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" aria-label="Twitter / X"><i class="bi bi-twitter-x"></i></a>
          <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
          <a href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
        </div>
        <div class="footer-badges">
          
        </div>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h6>Quick Links</h6>
        <ul>
          <li><a class="footer-link" href="#about"><i class="bi bi-caret-right-fill"></i>Home</a></li>
          <li><a class="footer-link" href="#causes"><i class="bi bi-caret-right-fill"></i>About</a></li>
          <li><a class="footer-link" href="#why"><i class="bi bi-caret-right-fill"></i>Program Belajar</a></li>
          <li><a class="footer-link" href="#volunteers"><i class="bi bi-caret-right-fill"></i>Keunggulan</a></li>
          <li><a class="footer-link" href="#testimonials"><i class="bi bi-caret-right-fill"></i>Testimoni</a></li>
          <li><a class="footer-link" href="#contact"><i class="bi bi-caret-right-fill"></i>Contact</a></li>
        </ul>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <h6>PROGRAM</h6>
        <ul>
          <li><a class="footer-link" href="#causes"><i class="bi bi-caret-right-fill"></i>Latihan Soal Mapel</a></li>
          <li><a class="footer-link" href="#causes"><i class="bi bi-caret-right-fill"></i>Simulasi Tryout (TO)</a></li>
          <li><a class="footer-link" href="#causes"><i class="bi bi-caret-right-fill"></i>Leaderboard Siswa</a></li>
          <li><a class="footer-link" href="#causes"><i class="bi bi-caret-right-fill"></i>Evaluasi & Feedback</a></li>
        </ul>
      </div>

      <div class="col-md-6 col-lg-4">
        <h6>Get In Touch</h6>
        <div class="footer-contact-item">
          <span class="ic"><i class="bi bi-geo-alt-fill"></i></span>
          <span>Jl. Pendidikan No. 45, Purwakarta</span>
        </div>
        <div class="footer-contact-item">
          <span class="ic"><i class="bi bi-envelope-fill"></i></span>
          <span>halo@bilahscholars.id</span>
        </div>
        <div class="footer-contact-item">
          <span class="ic"><i class="bi bi-telephone-fill"></i></span>
          <span>+62 821-2216-3052</span>
        </div>
        <h6 class="mt-4">Newsletter</h6>
        <div class="newsletter-input">
          <input type="email" placeholder="Your email address" aria-label="Email for newsletter">
          <button type="button" aria-label="Subscribe"><i class="bi bi-arrow-right"></i></button>
        </div>
        <div class="newsletter-note"><i class="bi bi-shield-check"></i> No spam. Unsubscribe anytime.</div>
      </div>
    </div>

    <div class="footer-divider"></div>
    <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div>&copy; 2026 Bilah Scholars. All rights reserved.</div>
        <div class="footer-bottom-links mt-2">
          <a href="privacy-policy.html">Privacy Policy</a>
          <a href="terms-of-service.html">Terms of Service</a>
          <a href="faq.html">FAQs</a>
        </div>
      </div>
      <div class="text-md-end">
        <div class="footer-payments justify-content-md-end mb-2">
          <i class="bi bi-credit-card-2-front" title="Cards accepted"></i>
        </div>
        <div>Made with <i class="bi bi-heart-fill text-primary-hw"></i> for a better world &bull; Distributed by <a href="https://www.themewagon.com" target="_blank" rel="noopener noreferrer">ThemeWagon</a></div>
      </div>
    </div>
  </div>
</footer>

<!-- ============================================
     MOBILE STICKY DONATE BAR
============================================ -->
<div class="mobile-donate-bar">
  <a href="#causes" class="btn-hw-primary">Donate Now <i class="bi bi-heart-fill"></i></a>
</div>

<!-- ============================================
     SCROLL TO TOP
============================================ -->
<div id="scrollTop" role="button" aria-label="Scroll to top" tabindex="0">
  <svg viewBox="0 0 52 52"><circle cx="26" cy="26" r="23"></circle><circle class="progress" cx="26" cy="26" r="23"></circle></svg>
  <i class="bi bi-arrow-up"></i>
</div>

<!-- ============================================
     WATCH STORY MODAL
============================================ -->
<div class="modal fade" id="storyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:20px;border:none;">
      <div class="modal-header border-0">
        <h5 class="modal-title font-display fw-bold">Cerita & Fitur Bilah Scholars</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pb-4">
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden bg-dark">
          <video id="storyVideo" class="w-100 h-100" controls preload="metadata">
            <source src="video/Story_Bilah_Scholars.mp4" type="video/mp4">
          </video>
        </div>
        <p class="text-muted mt-3 mb-0">Kenali pengalaman belajar interaktif, simulasi tryout ber-timer, dan leaderboard real-time di Bilah Scholars.</p>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap Bundle -->
<script src="assets/bootstrap.bundle.min.js"></script>
<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="assets/script.js"></script>

</body>
</html>
