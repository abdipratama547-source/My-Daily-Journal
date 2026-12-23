<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jurnal Kuliner Abdi</title>
    <link rel="icon" href="img/log1.png" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
  </head>
  <body>
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#hero">Jurnal Kuliner Saya</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#hero">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <!-- theme switcher -->
          <div class="d-flex gap-2 ms-lg-3 mb-2 mb-lg-0">
            <button id="btnDark" class="btn btn-dark" type="button" aria-label="Tema gelap">
              <i class="bi bi-moon-stars-fill"></i> Dark
            </button>
            <button id="btnLight" class="btn btn-danger" type="button" aria-label="Tema terang">
              <i class="bi bi-brightness-high"></i> Light
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- hero  -->
    <section id="hero" class="text-center p-5 text-sm-start bg-warning-subtle">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/benerr.jpg" class="img-fluid" width="300" alt="Semangkuk mie ayam" />
          <div>
            <h1 class="fw-bold display-4">Ketika Lidah Menikmati dan Pena Mengabadikan</h1>
            <h4 class="lead display-6">
              Mencatat beberapa makanan favorit yang pernah saya cicipi dari dulu sampai sekarang
            </h4>
            <!-- tanggal dan jam (diisi oleh JavaScript) -->
            <p id="tanggal" class="mb-0"></p>
          </div>
        </div>
      </div>
    </section>

    <!-- article begin  -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal ASC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
 
        ?>
        <!-- col begin -->
<div class="col">
  <div class="card h-100">
    <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
    <div class="card-body">
      <h5 class="card-title"><?= $row['judul']?></h5>
      <p class="card-text">
        <?= $row['isi']?>
      </p>
    </div>
    <div class="card-footer">
      <small class="text-body-secondary"
        ><?= $row['tanggal']?></small
      >
    </div>
  </div>
</div> 
<!-- col end --> 
 
 <?php
}
?>
        </div>
      </div>
    </section>

    <!-- gallery -->
    <section id="gallery" class="text-center p-5 bg-warning-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide" data-bs-theme="dark">
          <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="img/slide-mieayam.jpg" class="d-block w-100" alt="Mie Ayam" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Mie Ayam</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-sate.jpg" class="d-block w-100" alt="Sate" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Sate</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-ramen.jpg" class="d-block w-100" alt="Ramen" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Ramen</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-nasgor.jpg" class="d-block w-100" alt="Nasi Goreng" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Nasi Goreng</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-rendang.jpg" class="d-block w-100" alt="Rendang" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Rendang</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-soto.jpg" class="d-block w-100" alt="Soto" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Soto</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-indomie.jpg" class="d-block w-100" alt="Indomie Goreng" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Indomie Goreng</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-ketoprak.jpg" class="d-block w-100" alt="Ketoprak" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Ketoprak</h5>
          </div>
        </div>
        <div class="carousel-item">
          <img src="img/slide-nasikuning.jpg" class="d-block w-100" alt="Nasi Kuning" />
          <div class="carousel-caption d-none d-sm-block">
            <h5 class="fw-bold">Nasi Kuning</h5>
          </div>
        </div>      
        <div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Senin</h5>
                <p class="card-text">Kuliah pagi sampai siang, lalu makan siang mie ayam langganan dekat kampus.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Selasa</h5>
                <p class="card-text">Kuliah dan tugas kelompok. Malamnya enaknya beli nasi goreng di dekat kos.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Rabu</h5>
                <p class="card-text">Praktikum dan ngoding. Kalau lapar tengah malam, indomie goreng jadi andalan anak kos.</p>
              </div>
            </div>
          </div>
          <div class="col col-sm-8">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Kamis-Jumat</h5>
                <p class="card-text">Kuliah, kerjakan tugas, dan istirahat. Kalau sempat, cari makan baru yang kyknya enak, habis itu sleep well.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <h5 class="card-title text-danger">Sabtu-minggu</h5>
                <p class="card-text">Waktunya santai, kulineran bareng teman (kalau ada duit sih), dan mencicipi makanan baru klo lagi ga banyak duit ya makan indomie.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about meeeeeeeeee -->
     <!-- Karena di file zip tugas sebelum nya saya tidak ada foto profile saya sendiri maka di sini saya 
      kasi foto profile di bagian about mie pakai foto banner mie ayam, mungkin nanti saya ganti di next tugas selanjutnya
      mohon maaf dan trimakasih atas pengertiannya gih bu -->
    <section id="about" class="text-center p-5 bg-warning-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">About Me</h1>
        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-center gap-4 gap-sm-5">
          <img src="img/banner.jpg" class="rounded-circle border border-3 border-white shadow flex-shrink-0" width="200" height="200" style="object-fit: cover" alt="Foto profil Abdi Pratama" />
          <div class="text-sm-start">
            <h4 class="fw-bold">Abdi Pratama</h4>
            <p class="text-body-secondary mb-2">A11.2025.16570 - Teknik Informatika, Universitas Dian Nuswantoro</p>
            <p class="mb-0">
              Mahasiswa sekaligus anak kos yang suka berburu makanan enak. Favorit saya mie ayam, ramen, dan nasi goreng
              tengah malam. Website ini saya buat untuk mencatat beberapa makanan yang pernah saya cicipi dari dulu sampai sekarang.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- about me enddddddddd -->

    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/abdi_pratm4?rpxt=MXdpMjMxcngxaW5nMQ=="><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>Abdi Pratama - A11.2025.16570  &copy; 2026</div>
    </footer>

    <!-- tombol scroll to top -->
    <button id="btnTop" class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-4 d-none" style="width: 45px; height: 45px; z-index: 1030" type="button" aria-label="Kembali ke atas">
      <i class="bi bi-arrow-up"></i>
    </button>
  

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      // TANGGAL DAN JAM
      function tampilkanWaktu() {
        const waktu = new Date();

        const tgl = String(waktu.getDate()).padStart(2, "0");
        const bln = String(waktu.getMonth() + 1).padStart(2, "0");
        const thn = waktu.getFullYear();
        const jam = String(waktu.getHours()).padStart(2, "0");
        const menit = String(waktu.getMinutes()).padStart(2, "0");
        const detik = String(waktu.getSeconds()).padStart(2, "0");

        document.getElementById("tanggal").innerHTML = tgl + "/" + bln + "/" + thn + " " + jam + ":" + menit + ":" + detik;
      }
      tampilkanWaktu(); //wktu
      setInterval(tampilkanWaktu, 1000); //update setiap 1000 ms

      //SCROLL TO TOP
      const btnTop = document.getElementById("btnTop");

      // tombol muncul
      window.addEventListener("scroll", function () {
        if (window.scrollY > 200) {
          btnTop.classList.remove("d-none");
        } else {
          btnTop.classList.add("d-none");
        }
      });

      //  tombol kembali
      btnTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      //THEME SWITCHER
      function temaGelap() {
        document.body.classList.add("bg-dark", "text-white");

        //abu-abu gelap
        const sections = document.getElementsByTagName("section");
        for (let i = 0; i < sections.length; i++) {
          if (sections[i].classList.contains("bg-warning-subtle")) {
            sections[i].classList.remove("bg-warning-subtle");
            sections[i].classList.add("bg-secondary");
          }
        }

        //gelap
        const cards = document.getElementsByClassName("card");
        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.add("bg-secondary", "text-white");
        }

        //putih
        const ikon = document.querySelectorAll("footer i");
        for (let i = 0; i < ikon.length; i++) {
          ikon[i].classList.remove("text-dark");
          ikon[i].classList.add("text-white");
        }
      }

      function temaTerang() {
        document.body.classList.remove("bg-dark", "text-white");

        // kembalikan warna section seperti semula
        const sections = document.getElementsByTagName("section");
        for (let i = 0; i < sections.length; i++) {
          if (sections[i].classList.contains("bg-secondary")) {
            sections[i].classList.remove("bg-secondary");
            sections[i].classList.add("bg-warning-subtle");
          }
        }

        const cards = document.getElementsByClassName("card");
        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.remove("bg-secondary", "text-white");
        }

        const ikon = document.querySelectorAll("footer i");
        for (let i = 0; i < ikon.length; i++) {
          ikon[i].classList.remove("text-white");
          ikon[i].classList.add("text-dark");
        }
      }

      document.getElementById("btnDark").addEventListener("click", temaGelap);
      document.getElementById("btnLight").addEventListener("click", temaTerang);
    </script>
  </body>
</html>
