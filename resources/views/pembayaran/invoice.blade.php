<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Invoice Pembayaran - Dojo Tunas Muda</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>

<body class="dojo-body">
  <main class="main-content invoice-page">
    
    <div class="invoice-header text-center">
      <img src="image/logo-dojo.png" alt="Logo Dojo" class="logo-img" />
      <h2 class="hero-title mt-4">Selesaikan Pembayaran</h2>
      <p class="hero-description mx-auto">Pendaftaran Anda berhasil dicatat. Silakan lakukan pembayaran untuk mengaktifkan keanggotaan Dojo Anda.</p>
    </div>

    <section class="registration-card invoice-card">
      
      <div class="invoice-details">
        <div class="invoice-row">
          <span class="invoice-label">ID Pendaftaran</span>
          <span class="invoice-value font-bold text-dojo-red">#DOJO-{{ session('id_pendaftaran', '20260514') }}</span>
        </div>
        <div class="invoice-row">
          <span class="invoice-label">Nama Pendaftar</span>
          <span class="invoice-value">{{ session('nama_pendaftar', 'Pendaftar Baru') }}</span>
        </div>
        <div class="invoice-row">
          <span class="invoice-label">Biaya Pendaftaran & Seragam</span>
          <span class="invoice-value">Rp 250.000</span>
        </div>
        <div class="invoice-divider"></div>
        <div class="invoice-row total-row">
          <span class="invoice-label">Total Tagihan</span>
          <span class="invoice-value total-price">Rp 250.000</span>
        </div>
      </div>

      <div class="bank-info-box">
        <p class="bank-title">Transfer ke Rekening Berikut:</p>
        <div class="bank-details">
          <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" alt="BCA" class="bank-logo">
          <div>
            <p class="bank-name">Bank BCA</p>
            <p class="bank-account" id="rek-bca"> 8801554598 </p>
            <p class="bank-owner"> Safira Salsabila </p>
          </div>
          <button type="button" class="btn-copy" onclick="copyRekening()">Salin</button>
        </div>
      </div>

      <form id="invoiceForm" action="{{ url('/proses-pembayaran') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        
        <input type="hidden" name="id_pendaftaran" value="{{ session('id_pendaftaran') }}">

        <div class="upload-container mt-4">
          <label class="input-label">Konfirmasi Pembayaran</label>
          <div onclick="document.getElementById('bukti-upload').click()" class="upload-box">
            <div class="upload-info">
              <div class="upload-icon-circle">
                <svg class="icon-medium text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                </svg>
              </div>
              <div class="upload-text">
                <p class="upload-title">Upload Bukti Transfer</p>
                <p id="file-name-bukti" class="upload-subtitle">Format .JPG atau .PNG</p>
              </div>
            </div>
            <input class="hidden-input" id="bukti-upload" type="file" name="bukti_bayar" accept="image/*" onchange="updateFileNameBukti(this)" required />
          </div>
        </div>

        <div class="submit-area">
          <button class="btn-submit w-full justify-center" type="submit">
            KIRIM BUKTI PEMBAYARAN
          </button>
        </div>
      </form>

      <div class="alert-box mt-6">
        <svg class="icon-medium text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p><strong>Mohon Tunggu:</strong> Setelah mengirim bukti bayar, admin kami akan memverifikasi dan menghubungi Anda melalui WhatsApp dalam 1x24 jam.</p>
      </div>

    </section>

    <div class="text-center mt-8">
      <a href="{{ url('/') }}" class="btn-outline-back">
        Kembali ke Beranda
      </a>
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
    function updateFileNameBukti(input) {
      const fileNameDisplay = document.getElementById('file-name-bukti');
      if (input.files && input.files.length > 0) {
        fileNameDisplay.innerText = "File: " + input.files[0].name;
        fileNameDisplay.style.color = "#910A17";
      }
    }

    function copyRekening() {
      const rek = document.getElementById('rek-bca').innerText.replace(/\s/g, '');
      navigator.clipboard.writeText(rek);
      
      // Menggunakan desain baru juga untuk tombol salin rekening
      showToast("Berhasil!", "Nomor rekening berhasil disalin: " + rek);
    }

    // --- FUNGSI DESAIN NOTIFIKASI ---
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

    // --- LOGIKA PERINGATAN UPLOAD ---
    document.getElementById('invoiceForm').onsubmit = function(e) {
        const fileInput = document.getElementById('bukti-upload');
        
        // Cek apakah file belum diisi (kosong)
        if (fileInput.files.length === 0) {
            e.preventDefault(); // Menahan sistem agar tidak pindah halaman
            
            // MEMANGGIL DESAIN NOTIFIKASI YANG BAGUS
            showToast('Peringatan!', 'Harap unggah gambar bukti transfer Anda terlebih dahulu sebelum menekan tombol kirim.');
        }
    };
  </script>
</body>
</html>