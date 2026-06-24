<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Daftar Dojo - Mulai Perjalanan Disiplin Anda</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>

<body class="dojo-body">
  <header class="main-header">
    <div class="header-container">
      <div class="logo-area">
        <img src="image/logo-dojo.png" alt="Logo Dojo" class="logo-img" />
      </div>
      <div class="back-area">
        <a href="{{ url('/') }}" class="btn-back">
          <svg class="icon-small" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
          </svg>
          BACK
        </a>
      </div>
    </div>
  </header>
  
  <main class="main-content" style="max-width: 80rem;">
    <section class="hero-section text-center" style="text-align: center;">
      <h2 class="hero-subtitle">SELAMAT DATANG DI DOJO</h2>
      <h1 class="hero-title">
        Mulai Perjalanan<br />
        <span class="text-dojo-red">Disiplin Anda</span>
      </h1>
      <p class="hero-description mx-auto" style="margin-left: auto; margin-right: auto;">
        Bergabunglah dengan komunitas kami untuk membangun kekuatan fisik dan ketenangan mental melalui seni bela diri tradisional.
      </p>
    </section>

    <div class="split-container">
      
      <!-- KOLOM KIRI (SYARAT & KETENTUAN) -->
      <div class="terms-column">
        <h3 class="terms-main-title">Syarat dan Ketentuan Latihan</h3>
        
        <div class="terms-section">
          <h4 class="terms-subtitle">A. Jadwal Latihan Reguler</h4>
          <ul>
            <li><strong>Selasa & Jumat:</strong> 19.00 WIB – selesai</li>
            <li><strong>Minggu:</strong> 08.00 WIB – selesai</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">B. Perizinan dan Cuti Latihan</h4>
          <ul>
            <li>Jika berhalangan hadir latihan, wajib menginformasikan izin melalui grup WhatsApp.</li>
            <li>Peserta yang ingin cuti latihan dalam jangka waktu lama (minimal 1 bulan) wajib mengisi formulir yang disediakan oleh pelatih dan ditandatangani oleh orang tua/wali.</li>
            <li>Ketentuan cuti berkaitan dengan administrasi dan iuran bulanan.</li>
            <li>Peserta yang kembali berlatih setelah masa cuti akan dikenakan biaya pendaftaran kembali sebesar 50% dari biaya pendaftaran yang berlaku.</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">C. Iuran Bulanan</h4>
          <ul>
            <li><strong>Latihan Reguler:</strong> Biaya iuran sebesar Rp100.000 per bulan. Pembayaran dilakukan setiap tanggal 1–10 setiap bulan.</li>
            <li><strong>Kelas Prestasi:</strong> Biaya iuran sebesar Rp100.000 per bulan. Pembayaran dilakukan setiap tanggal 1–7 setiap bulan.</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">D. Ketentuan Kartu Iuran</h4>
          <ul>
            <li>Kartu iuran wajib dibawa atau ditunjukkan setiap melakukan pembayaran, baik secara transfer maupun tunai.</li>
            <li>Kehilangan kartu iuran akan dikenakan denda sebesar Rp10.000.</li>
            <li>Jika kartu iuran sudah penuh/habis, segera informasikan kepada pelatih untuk mendapatkan kartu baru.</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">E. Penerimaan Anggota Baru</h4>
          <ul>
            <li>Usia minimal pendaftaran anggota baru adalah 6 tahun.</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">F. Program Kelas Prestasi</h4>
          <ul>
            <li><strong>Persyaratan:</strong> Diperuntukkan bagi murid yang sudah pernah mengikuti pertandingan atau kejuaraan.</li>
            <li><strong>Jadwal Latihan:</strong> Senin (19.00 – 21.00 WIB) dan Sabtu (15.30 – 17.30 WIB). Latihan dilaksanakan 2 kali dalam seminggu.</li>
          </ul>
        </div>

        <div class="terms-section">
          <h4 class="terms-subtitle">G. Ketentuan Umum</h4>
          <ul>
            <li>Seluruh peserta wajib mematuhi peraturan dan tata tertib yang berlaku selama mengikuti kegiatan latihan.</li>
            <li>Apabila terdapat perubahan jadwal atau ketentuan lainnya, informasi akan disampaikan melalui pelatih atau grup WhatsApp.</li>
          </ul>
        </div>
        
        <!-- KOTAK PERSETUJUAN -->
        <div class="agreement-box">
            <input type="checkbox" id="agree-terms" onchange="toggleForm()">
            <label for="agree-terms" class="agree-label">
                Saya telah membaca, memahami, dan menyetujui seluruh Syarat dan Ketentuan di atas.
            </label>
        </div>
      </div>
      
      <!-- KOLOM KANAN (FORM PENDAFTARAN) -->
      <div class="form-column">
        <!-- class form-locked ditambahkan secara langsung agar langsung redup saat dimuat -->
        <section class="registration-card form-locked" id="regisFormWrapper" style="margin-top: 0;">
          @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <strong>Mohon maaf, ada kesalahan:</strong>
                <ul style="margin-top: 10px; margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
          @endif

          <form action="{{ url('/proses-pendaftaran') }}" class="registration-form" method="POST" enctype="multipart/form-data" id="regisForm" novalidate>
            @csrf
            <div class="form-grid">
              <div class="form-group">
                <label class="input-label" for="full-name">Nama Lengkap</label>
                <!-- DISABLED: Mengunci input secara default -->
                <input class="input-field" id="full-name" name="nama" type="text" required disabled />
              </div>
              
              <div class="form-group">
                <label class="input-label" for="tempat-lahir">Tempat Lahir</label>
                <input class="input-field" id="tempat-lahir" name="tempat_lahir" type="text" required disabled />
              </div>

              <div class="form-group">
                <label class="input-label" for="tanggal-lahir">Tanggal Lahir</label>
                <input class="input-field" id="tanggal-lahir" name="tgl_lahir" type="date" required disabled />
              </div>

              <div class="form-group">
                <label class="input-label" for="age">Usia</label>
                <input class="input-field" id="age" name="usia" type="number" required disabled />
              </div>
              
              <div class="form-group">
                <label class="input-label" for="phone">Nomor Telepon / Whatsapp</label>
                <input class="input-field" id="phone" name="no_hp" type="tel" required disabled />
              </div>
              
              <div class="form-group">
                <label class="input-label" for="reg-date">Tanggal Pendaftaran</label>
                <input type="date" name="tanggal_pendaftaran" class="form-control" value="{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}" readonly>
              </div>

              <div class="form-group" style="grid-column: 1 / -1;">
                <label class="input-label" for="alamat">Alamat Lengkap</label>
                <input class="input-field" id="alamat" name="alamat" type="text" required disabled />
              </div>
            </div>

            <div class="upload-container">
              <div onclick="if(!document.getElementById('akte-upload').disabled) document.getElementById('akte-upload').click()" class="upload-box">
                <div class="upload-info">
                  <div class="upload-icon-circle">
                    <svg class="icon-medium" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                      <path d="M12 14l9-5-9-5-9 5 9 5z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                      <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"></path>
                    </svg>
                  </div>
                  <div class="upload-text">
                    <p class="upload-title">Upload Akte Kelahiran</p>
                    <p id="file-name" class="upload-subtitle">Klik untuk memilih file...</p>
                  </div>
                </div>
                <div class="upload-status-icon">
                  <svg class="icon-medium" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                    <path d="M12 15V9m0 0l-2 2m2-2l2 2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
                  </svg>
                </div>
                <!-- Tombol file dikunci secara default -->
                <input class="hidden-input" id="akte-upload" type="file" name="file_akte" accept="image/*,.pdf" onchange="updateFileName(this)" required disabled />
              </div>
            </div>

            <div class="submit-area">
              <!-- Tombol Submit dikunci secara default -->
              <button class="btn-submit w-full justify-center" type="submit" style="width: 100%; justify-content: center;" disabled>
                SAYA SETUJU & DAFTAR SEKARANG
                <svg class="icon-small" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                </svg>
              </button>
              <p class="form-footer-note text-center" style="text-align: center;">
                * Dengan menekan tombol di atas, Anda menyetujui seluruh Syarat dan Ketentuan Dojo kami.
              </p>
            </div>
          </form>
        </section>
      </div>

    </div>
  </main>

  <div id="customToast" class="toast-container hidden">
      <div class="toast-content">
          <div class="toast-left-border"></div>
          <div class="toast-icon-box">
              <span class="material-symbols-outlined">
                  <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
                      <path d="M11 7h2v2h-2zm0 4h2v6h-2zm1-9C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z"/>
                  </svg>
              </span>
          </div>
          <div class="toast-text">
              <h4 id="toastTitle">Peringatan</h4>
              <p id="toastMessage">Pesan error di sini.</p>
          </div>
          <button type="button" class="toast-close" onclick="closeToast()">
              <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor">
                  <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
              </svg>
          </button>
      </div>
  </div>

  <script>
    // Update nama file saat diupload
    function updateFileName(input) {
      const fileNameDisplay = document.getElementById('file-name');
      if (input.files && input.files.length > 0) {
        fileNameDisplay.innerText = "File terpilih: " + input.files[0].name;
        fileNameDisplay.style.color = "#910A17";
      } else {
        fileNameDisplay.innerText = "Klik untuk memilih file...";
        fileNameDisplay.style.color = "#6b7280";
      }
    }

    // Fungsi Notifikasi
    function showToast(title, message) {
        document.getElementById('toastTitle').innerText = title;
        document.getElementById('toastMessage').innerText = message;
        document.getElementById('customToast').classList.remove('hidden');
        
        setTimeout(() => {
            closeToast();
        }, 5000);
    }

    function closeToast() {
        document.getElementById('customToast').classList.add('hidden');
    }

    // Validasi saat form disubmit
    document.getElementById('regisForm').onsubmit = function(e) {
        const inputs = this.querySelectorAll('input[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                if(input.type !== 'file') {
                   input.style.border = "2px solid #910A17";
                }
            } else {
                if(input.type !== 'file') {
                   input.style.border = "none";
                }
            }
        });

        const fileInput = document.getElementById('akte-upload');
        if(fileInput.files.length === 0){
             isValid = false;
        }

        if (!isValid) {
            e.preventDefault(); 
            showToast('Peringatan!', 'Harap lengkapi semua kolom dan unggah Akte Kelahiran Anda.');
        }
    };

    // FUNGSI UNTUK MENGUNCI FORM SAAT HALAMAN DIBUKA
    document.addEventListener("DOMContentLoaded", function() {
        const formWrapper = document.getElementById("regisFormWrapper");
        // Memastikan form dikunci secara tampilan dan fungsi saat dimuat
        formWrapper.classList.add("form-locked"); 
        const formElements = document.querySelectorAll("#regisForm input, #regisForm button");
        formElements.forEach(el => {
            el.disabled = true;
        });
    });

    // FUNGSI UNTUK MEMBUKA KUNCI SAAT DICENTANG
    function toggleForm() {
        const checkbox = document.getElementById("agree-terms");
        const formWrapper = document.getElementById("regisFormWrapper");
        const formElements = document.querySelectorAll("#regisForm input, #regisForm button");
        
        if (checkbox.checked) {
            // Buka Kunci
            formWrapper.classList.remove("form-locked");
            formElements.forEach(el => {
                el.disabled = false;
            });
            showToast("Terima Kasih!", "Silakan isi formulir pendaftaran Anda.");
        } else {
            // Kunci Kembali
            formWrapper.classList.add("form-locked");
            formElements.forEach(el => {
                el.disabled = true;
            });
        }
    }
  </script>
</body>
</html>