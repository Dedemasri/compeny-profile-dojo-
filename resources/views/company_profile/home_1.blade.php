<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Dojo Karate - Tempat Suci Kedisiplinan</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="dojo-body">
    @php
        // 1. DATA KELAS UNTUK MODAL
        $kReguler = $kelas->where('nama_kelas', 'Kelas Reguler')->first();
        $kPrestasi = $kelas->where('nama_kelas', 'Kelas Prestasi')->first();
        
        $descReguler = $kReguler ? nl2br(e($kReguler->deskripsi_kelas)) : 'Selasa & Jumat: 19.00 WIB – selesai<br>Minggu: 08.00 WIB – selesai';
        $descPrestasi = $kPrestasi ? nl2br(e($kPrestasi->deskripsi_kelas)) : 'Senin: 19.00 – 21.00 WIB<br>Sabtu: 15.30 – 17.30 WIB<br><br>Latihan dilaksanakan 2 kali dalam seminggu.';

        // 2. CEK STATUS TUNGGAKAN PEMBAYARAN
        $tunggakan = false;
        $idPendaftaran = null;

        if (auth()->check()) {
            // PASTIKAN MENGGANTI 'user_id' DENGAN NAMA KOLOM YANG BENAR DI DATABASE ANDA
            $pendaftaran = \App\Models\Pendaftaran::where('user_id', auth()->user()->id)
                                                  ->orderBy('id_pendaftaran', 'desc')
                                                  ->first();

            if ($pendaftaran) {
                $cekPembayaran = \Illuminate\Support\Facades\DB::table('pembayaran')
                                    ->where('id_pendaftaran', $pendaftaran->id_pendaftaran)
                                    ->first();

                if (!$cekPembayaran) {
                    $tunggakan = true;
                    $idPendaftaran = $pendaftaran->id_pendaftaran;
                    session(['id_pendaftaran' => $idPendaftaran]);
                }
            }
        }
    @endphp

    <div id="data-reguler" class="hidden">{!! $descReguler !!}</div>
    <div id="data-prestasi" class="hidden">{!! $descPrestasi !!}</div>

    <nav class="glass-nav">
        <div class="nav-wrapper">
            <div class="logo-area">
                <img src="image/logo-dojo.png" alt="Logo Dojo" class="logo-img" />
                <div class="logo-text">DOJO KARATE</div>
            </div>
            <div class="nav-links">
                <a href="{{ url('/') }}" class="nav-link active">BERANDA</a>
                
                <div class="nav-dropdown">
                    <button class="nav-link dropdown-toggle" id="companyProfileBtn">
                        COMPANY PROFILE
                        <span class="dropdown-arrow">›</span>
                    </button>
                    <div class="dropdown-menu" id="companyProfileMenu">
                        <a href="#tentang" class="dropdown-item">TENTANG KAMI</a>
                        <a href="#program" class="dropdown-item">PROGRAM</a>
                        <a href="#galeri" class="dropdown-item">GALERI</a>
                    </div>
                </div>
                
                <a href="#pendaftaran" class="nav-link">PENDAFTARAN</a>
            </div>
            <div class="nav-auth">
                @guest
                    <a href="{{ url('/login-anggota') }}" class="btn-cta-nav" style="text-decoration: none; display: inline-block; text-align: center;">
                        Daftar / Login
                    </a>
                @endguest
                @auth
                    <div class="profile-dropdown-container" style="position: relative;">
                        <div class="profile-circle" id="btnProfil" style="cursor: pointer;" title="Klik untuk membuka menu">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        
                        <div id="menuProfilClick" class="hidden" style="position: absolute; top: 120%; right: 0; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 15px; min-width: 180px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); z-index: 1000;">
                            <div style="text-align: center;">
                                <span style="font-weight: 700; color: #111827; display: block;">{{ Auth::user()->name }}</span>
                                <span style="font-size: 0.75rem; color: #6b7280; display: block; margin-top: 2px;">{{ Auth::user()->email }}</span>
                            </div>
                            <hr style="margin: 12px 0; border-top: 1px solid #e5e7eb;">
                            <div style="text-align: center;">
                                <a href="{{ url('/logout-anggota') }}" style="color: #910A17; font-weight: 700; text-decoration: none; font-size: 0.9rem; display: block; padding: 5px 0;">Keluar (Logout)</a>
                            </div>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        <section class="hero-section">
            <div class="hero-grid">
                <div class="hero-content">
                    <div class="section-tag">
                        <div class="tag-line"></div>
                        <span>{{ $profil->hero_subtitle ?? 'Tradisi & Disiplin' }}</span>
                    </div>
                    <h1 class="hero-title">Dojo <br><span class="text-primary">Tunas Muda</span></h1>
                    <p class="hero-desc">{{ $profil->hero_desc ?? 'Membangun karakter tangguh melalui seni bela diri Karate. Kami menggabungkan disiplin tradisional dengan pendekatan modern.' }}</p>
                </div>
                <div class="hero-visual">
                    <div class="visual-bg-accent"></div>
                    <img src="{{ asset('image/logo-dojo.png') }}" class="main-hero-img" alt="Logo Dojo Tunas Muda">
                    <div class="floating-badge">
                        <span class="badge-num">{{ $profil->stat_tahun ?? 25 }}+</span>
                        <span class="badge-txt">Tahun<br>Pengalaman</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-section" id="tentang">
            <div class="about-grid">
                <div class="about-visual">
                    <img src="{{ asset($profil && $profil->about_image ? 'image/' . $profil->about_image : 'image/gelut.jpg') }}" class="about-img">
                    <div class="shield-icon-box">
                        <span class="material-symbols-outlined">shield</span>
                    </div>
                </div>
                <div class="about-content">
                    <h2 class="section-title">Tempa <span class="text-primary">Mental</span>, <br>Bangun <span class="text-primary">Fisik</span></h2>
                    <p>{{ $profil->about_desc ?? 'Sejak didirikan, Dojo Tunas Muda telah menjadi tempat perlindungan bagi mereka yang mencari keunggulan. Kami menanamkan nilai-nilai Bushido.' }}</p>
                    <div class="stats-row">
                        <div class="stat-item"><h3>{{ $profil->stat_murid ?? 500 }}+</h3><p>Murid Aktif</p></div>
                        <div class="stat-item"><h3>{{ $profil->stat_sabuk ?? 12 }}</h3><p>Sabuk Hitam</p></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="program-section" id="program">
            <div class="text-center">
                <span class="tag-centered">Pilihan Pelatihan</span>
                <h2 class="section-title-centered custom-heading">
                    PROGRAM <span class="text-primary">& KELAS</span>
                </h2>
            </div>
            
            <div class="program-grid center-grid">
                <div class="program-card" onclick="bukaModalDinamis('Kelas Reguler', document.getElementById('data-reguler').innerHTML)" style="cursor: pointer;">
                    <img src="{{ asset('image/reguler.jpg') }}" alt="reguler" class="card-img" >
                    <div class="card-overlay"><h3>Kelas Reguler</h3></div>
                </div>
                <div class="program-card" onclick="bukaModalDinamis('Kelas Prestasi', document.getElementById('data-prestasi').innerHTML)" style="cursor: pointer;">
                    <img src="{{ asset('image/prestasi.jpg') }}" alt="prestasi" class="card-img">
                    <div class="card-overlay"><h3>Kelas Prestasi</h3></div>
                </div>
            </div>
        </section>

        <section class="coach-section" id="pelatih">
            <div class="text-center" style="margin-bottom: 40px;">
                <span class="tag-centered">Master & Instruktur</span>
                <h2 class="section-title-centered custom-heading">
                    PELATIH <span class="text-primary">UTAMA KAMI</span>
                </h2>
                <p class="section-desc-centered">Dibimbing langsung oleh para praktisi Karate berpengalaman dan berdedikasi tinggi untuk membentuk karakter emas.</p>
            </div>
            
            <div class="coach-slider-wrapper" style="position: relative; max-width: 1200px; margin: 0 auto; padding: 0 50px;">
                <button class="slider-btn prev-btn" id="slideLeftBtn" style="font-weight: bold; font-size: 28px;">
                    &#10094;
                </button>

                <div class="coach-grid" id="coachGridSlider">
                    @forelse($pelatihs as $p)
                        <div class="coach-card">
                            <div class="coach-img-wrapper">
                                <img src="{{ asset('image/' . $p->foto_pelatih) }}" alt="{{ $p->nama }}" class="coach-img">
                            </div>
                            <div class="coach-info">
                                <h3 class="coach-name">{{ $p->nama }}</h3>
                                <span class="coach-rank">Instruktur Dojo</span>
                                <p class="coach-desc">Bergabung dan mengabdi di Dojo Tunas Muda.</p>
                            </div>
                        </div>
                    @empty
                        <div style="width: 100%; text-align: center; color: #6b7280;">Belum ada data pelatih yang ditambahkan.</div>
                    @endforelse
                </div>

                <button class="slider-btn next-btn" id="slideRightBtn" style="font-weight: bold; font-size: 28px;">
                    &#10095;
                </button>
            </div>
        </section>

        <section class="gallery-section" id="galeri" style="padding-bottom: 80px; text-align: center;">
            <div class="gallery-header" style="justify-content: center; flex-direction: column; gap: 15px; margin-bottom: 50px;">
                <span class="tag-centered" style="margin-left: auto; margin-right: auto;">Momen Berharga</span>
                <h2 class="section-title-centered custom-heading" style="margin-left: auto; margin-right: auto;">
                    Galeri <span class="text-primary">Kegiatan</span>
                </h2>
                <p style="margin-top: 15px; color: #666; max-width: 600px; margin-left: auto; margin-right: auto;">
                    Simak momen perjalanan spiritual dan fisik kami. Klik tombol di bawah untuk melihat seluruh koleksi foto.
                </p>
            </div>
            
            <div class="gallery-grid">
                @forelse($fotos as $f)
                    <div class="gallery-item overflow-hidden rounded-xl shadow-md group">
                        <img src="{{ asset('storage/galeri/'.$f->file_foto) }}" 
                             alt="{{ $f->judul }}" 
                             class="gallery-img w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" />
                        
                        <div class="gallery-overlay absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="text-white font-bold text-lg p-4">{{ $f->judul ?? 'Momen Dojo' }}</span>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: span 4; padding: 40px; color: #666; font-style: italic;">
                        Belum ada foto yang diunggah ke galeri.
                    </div>
                @endforelse
            </div>

            <a class="btn-primary-large" href="{{ url('/galeri') }}" style="text-decoration: none; display: inline-block; margin-top: 50px;">
                Lihat Semua Foto Galeri
            </a>
        </section>
            
        <section id="pendaftaran" class="registration-cta-section" style="background-color: #910A17; padding: 80px 20px; text-align: center; position: relative;">
            <div style="max-width: 800px; margin: 0 auto; position: relative; z-index: 2;">
                <span style="color: #E5E2D9; font-weight: 700; letter-spacing: 2px; font-size: 0.9rem; text-transform: uppercase;">Bergabung Bersama Kami</span>
                <h2 style="font-family: 'Space Grotesk', sans-serif; font-size: 2.8rem; color: white; margin: 15px 0 20px; font-weight: 800;">
                    SIAP MEMULAI PERJALANAN ANDA?
                </h2>
                <p style="color: #FBF9F4; font-size: 1.1rem; margin-bottom: 40px; opacity: 0.9; line-height: 1.6;">
                    Tempa mental dan fisik Anda bersama instruktur profesional Maharta Karate Team. Lengkapi data diri Anda sekarang untuk meresmikan keanggotaan.
                </p>
                
                @auth
                    @if($tunggakan)
                        <a href="javascript:void(0)" onclick="munculkanPeringatanBayar()" style="background-color: white; color: #910A17; text-decoration: none; padding: 18px 40px; font-size: 1.1rem; font-weight: 800; border-radius: 8px; display: inline-block; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                            ISI FORMULIR PENDAFTARAN
                        </a>
                    @else
                        <a href="{{ url('/pendaftaran') }}" style="background-color: white; color: #910A17; text-decoration: none; padding: 18px 40px; font-size: 1.1rem; font-weight: 800; border-radius: 8px; display: inline-block; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                            ISI FORMULIR PENDAFTARAN
                        </a>
                    @endif
                @else
                    <a href="javascript:void(0)" onclick="peringatanLogin()" style="background-color: white; color: #910A17; text-decoration: none; padding: 18px 40px; font-size: 1.1rem; font-weight: 800; border-radius: 8px; display: inline-block; transition: all 0.3s; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
                        ISI FORMULIR PENDAFTARAN
                    </a>
                @endauth
            </div>
            
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.05; background-image: radial-gradient(white 2px, transparent 2px); background-size: 30px 30px; pointer-events: none;"></div>
        </section>
    </main>

    <footer class="bg-stone-900 text-white py-16 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-start gap-12">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('image/logo-dojo.png') }}" alt="Logo Dojo" class="h-8 w-auto brightness-200" />
                    <span class="font-bold text-xl tracking-tight text-white">DOJO KARATE</span>
                </div>
                <p class="text-stone-400 text-sm max-w-xs leading-relaxed">
                    Membangun karakter tangguh melalui seni bela diri Karate. Kami menggabungkan disiplin tradisional dengan pendekatan modern.
                </p>
            </div>

            <div class="flex gap-16 text-sm">
                <div class="flex flex-col gap-4">
                    <span class="font-bold text-primary uppercase tracking-widest text-xs">Navigasi</span>
                    <a href="{{ url('/') }}" class="text-stone-400 hover:text-white transition-colors">Beranda</a>
                    <a href="#galeri" class="text-stone-400 hover:text-white transition-colors">Galeri</a>
                    <a href="#program" class="text-stone-400 hover:text-white transition-colors">Program</a>
                </div>
                <div class="flex flex-col gap-4">
                    <span class="font-bold text-primary uppercase tracking-widest text-xs">Kontak</span>
                    <p class="text-stone-400">info@dojotunasmuda.com</p>
                    <p class="text-stone-400">+62 812 3456 7890</p>
                </div>
            </div>
        </div>
    </footer>

    <div id="modalJadwal" class="modal-overlay hidden">
        <div class="modal-box">
            <button class="modal-close" onclick="tutupModal()">&times;</button>
            <div class="modal-header">
                <span class="material-symbols-outlined" style="font-size: 2rem; color: #910A17;">calendar_month</span>
                <h3 id="modalTitle" class="modal-title">Judul Kelas</h3>
            </div>
            <div id="modalContent" class="modal-content-text" style="font-size: 1.05rem; color: #4b5563; line-height: 1.8;">
                </div>
            <button class="btn-primary-large" style="width: 100%; margin-top: 20px; padding: 10px;" onclick="tutupModal()">Tutup</button>
        </div>
    </div>

    @if($tunggakan)
        <div id="tombolTagihan" class="floating-tagihan hidden" onclick="munculkanPeringatanBayar()">
            <span class="material-symbols-outlined" style="font-size: 20px;">receipt_long</span>
            <span>Tagihan Anda</span>
            <div class="badge-notif">1</div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sliderContainer = document.getElementById('coachGridSlider');
            const btnLeft = document.getElementById('slideLeftBtn');
            const btnRight = document.getElementById('slideRightBtn');
            const scrollAmount = 350; 
            
            if(btnRight && btnLeft && sliderContainer) {
                btnRight.addEventListener('click', () => {
                    sliderContainer.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                });
                btnLeft.addEventListener('click', () => {
                    sliderContainer.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                });
            }

            const navLinks = document.querySelectorAll('.nav-link');
            const sections = document.querySelectorAll('section');

            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    navLinks.forEach(item => item.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            window.addEventListener('scroll', () => {
                let current = '';
                if (window.scrollY < 200) {
                    navLinks.forEach(item => item.classList.remove('active'));
                    document.querySelector('.nav-link[href="#"]').classList.add('active');
                    return;
                }

                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    if (scrollY >= (sectionTop - 150)) {
                        current = section.getAttribute('id');
                    }
                });

                if (current) {
                    navLinks.forEach(link => {
                        link.classList.remove('active');
                        const href = link.getAttribute('href');
                        if (href && href.includes(current)) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        });

        function bukaModalDinamis(title, htmlContent) {
            const modal = document.getElementById('modalJadwal');
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalContent').innerHTML = htmlContent;
            modal.classList.remove('hidden');
        }

        function tutupModal() {
            document.getElementById('modalJadwal').classList.add('hidden');
        }

        window.onclick = function(event) {
            const modal = document.getElementById('modalJadwal');
            if (event.target == modal) {
                tutupModal();
            }
        }
        
        const btnProfil = document.getElementById('btnProfil');
        const menuProfilClick = document.getElementById('menuProfilClick');

        if (btnProfil && menuProfilClick) {
            btnProfil.addEventListener('click', function(e) {
                e.stopPropagation(); 
                menuProfilClick.classList.toggle('hidden');
            });
            window.addEventListener('click', function() {
                if (!menuProfilClick.classList.contains('hidden')) {
                    menuProfilClick.classList.add('hidden');
                }
            });
            menuProfilClick.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        }

        // Handle Company Profile Dropdown
        const companyProfileBtn = document.getElementById('companyProfileBtn');
        const companyProfileMenu = document.getElementById('companyProfileMenu');
        const navDropdown = document.querySelector('.nav-dropdown');

        if (companyProfileBtn) {
            companyProfileBtn.addEventListener('click', function(e) {
                e.preventDefault();
                companyProfileMenu.style.opacity = companyProfileMenu.style.opacity === '0' ? '1' : '0';
                companyProfileMenu.style.visibility = companyProfileMenu.style.visibility === 'hidden' ? 'visible' : 'hidden';
                companyProfileMenu.style.transform = companyProfileMenu.style.transform === 'translateY(-10px)' ? 'translateY(0)' : 'translateY(-10px)';
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (navDropdown && !navDropdown.contains(event.target)) {
                if (companyProfileMenu) {
                    companyProfileMenu.style.opacity = '0';
                    companyProfileMenu.style.visibility = 'hidden';
                    companyProfileMenu.style.transform = 'translateY(-10px)';
                }
            }
        });

        // Close dropdown when clicking menu items
        const dropdownItems = document.querySelectorAll('.dropdown-item');
        dropdownItems.forEach(item => {
            item.addEventListener('click', function() {
                if (companyProfileMenu) {
                    companyProfileMenu.style.opacity = '0';
                    companyProfileMenu.style.visibility = 'hidden';
                    companyProfileMenu.style.transform = 'translateY(-10px)';
                }
            });
        });

        function peringatanLogin() {
            Swal.fire({
                title: 'Akses Dibatasi!',
                text: 'Anda harus login atau mendaftar akun terlebih dahulu untuk mengisi formulir keanggotaan Dojo.',
                icon: 'warning',
                iconColor: '#910A17',
                showCancelButton: true,
                confirmButtonColor: '#910A17',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Pergi ke Login',
                cancelButtonText: 'Batal',
                background: '#FBF9F4'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ url('/login-anggota') }}";
                }
            });
        }
    </script> 

    @if($tunggakan)
        <script>
            function munculkanPeringatanBayar() {
                const tombolTagihan = document.getElementById('tombolTagihan');
                if(tombolTagihan) tombolTagihan.classList.add('hidden');
                
                Swal.fire({
                    title: 'Pembayaran Belum Selesai!',
                    html: 'Sistem mendeteksi Anda belum mengunggah <b>Bukti Pembayaran</b>.<br><br>Silakan selesaikan pembayaran dan unggah struk agar pendaftaran Anda bisa diverifikasi oleh Admin.',
                    icon: 'warning',
                    confirmButtonText: 'Buka Invoice & Upload',
                    confirmButtonColor: '#9B0A1A',
                    allowOutsideClick: false, 
                    allowEscapeKey: false,    
                    showCancelButton: true,
                    cancelButtonText: 'Nanti Saja',
                    cancelButtonColor: '#6c757d'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ url('/invoice') }}"; 
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        if(tombolTagihan) tombolTagihan.classList.remove('hidden');
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', function() {
                munculkanPeringatanBayar();
            });
        </script>
    @endif

</body>
</html>