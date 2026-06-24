<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Pendaftaran Berhasil - Dojo Tunas Muda</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Memanggil file CSS yang sama -->
  <link rel="stylesheet" href="{{ asset('css/pendaftaran.css') }}">
</head>

<body class="dojo-body flex-center-page">
  
  <main class="success-container">
    <div class="success-card">
      
      <!-- Ikon Ceklis Animasi / Sukses -->
      <div class="success-icon-box">
        <svg class="success-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
        </svg>
      </div>

      <!-- Teks Informasi -->
      <h1 class="success-title">Bukti Pembayaran Terkirim!</h1>
      <h2 class="success-subtitle">Mohon Tunggu Admin Menghubungi</h2>
      
      <p class="success-desc">
        Terima kasih, data pendaftaran dan bukti pembayaran Anda telah masuk ke sistem kami. 
        Admin Dojo Tunas Muda sedang melakukan verifikasi dan akan menghubungi Anda melalui <strong>WhatsApp</strong> dalam waktu maksimal <strong>1x24 jam</strong>.
      </p>

      <div class="success-divider"></div>

      <!-- Info Tambahan -->
      <div class="success-info">
    <p>ID Pendaftaran: <strong class="text-dojo-red">#DOJO-{{ session('id_pendaftaran') }}</strong></p>
    <p>Status: <strong style="color: #D97706;">Menunggu Verifikasi</strong></p>
</div>

      <!-- Tombol Kembali -->
      <div class="success-action">
        <a href="{{ url('/') }}" class="btn-submit w-full justify-center" style="text-decoration: none;">
          KEMBALI KE BERANDA
        </a>
      </div>

    </div>
  </main>

</body>
</html>