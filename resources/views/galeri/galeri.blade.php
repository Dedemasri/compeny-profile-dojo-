<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeri Foto Lengkap - Dojo Karate</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Space Grotesk', 'sans-serif'],
            headline: ["Space Grotesk"],
            body: ["Manrope"],
          },
          colors: {
            brand: {
              red: '#B10D20',
              lightGray: '#E6E2DB',
            },
            primary: "#970013",
          },
        },
      },
    }
  </script>

  <style>
    body {
      font-family: 'Space Grotesk', sans-serif;
      color: #1a1a1a;
      background-color: #F8F3EC;
    }
    h1, h2, h3 {
      text-transform: uppercase;
      font-weight: 700;
      letter-spacing: -0.02em;
    }
    .glass-nav {
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
    }
  </style>
</head>

<body>

  <nav class="sticky top-0 z-50 bg-[#F8F3EC]/80 border-b border-gray-200 px-6 py-4 flex justify-between items-center glass-nav">
    <div class="flex items-center gap-3">
      <img src="{{ asset('image/logo-dojo.png') }}" alt="Logo Dojo" class="h-10 w-auto object-contain" />
      <div class="flex flex-col">
        <span class="font-bold text-xl tracking-tighter text-primary leading-none">DOJO KARATE</span>
      </div>
    </div>

    <div class="hidden md:flex gap-8 font-bold text-sm tracking-tight">
      <a href="{{ url('/') }}" class="text-stone-600 hover:text-primary transition-colors">BERANDA</a>
      <a href="#" class="text-primary border-b-2 border-primary pb-1">GALERI</a>
    </div>
  </nav>

  <header class="max-w-7xl mx-auto px-6 pt-16 pb-8">
    <nav class="text-xs text-gray-400 mb-4 flex items-center gap-1">
      <a href="{{ url('/') }}" class="hover:underline">Home</a>
      <span>›</span>
      <span class="text-gray-600">Galeri</span>
    </nav>

    <div class="border-l-4 border-primary pl-6">
      <div class="inline-flex items-center gap-2 mb-4">
          <div class="w-12 h-[2px] bg-primary"></div>
          <span class="text-primary font-bold tracking-widest uppercase text-xs">Visualisasi Disiplin</span>
      </div>
      <h1 class="text-4xl md:text-6xl mb-4 text-stone-900 leading-tight">Galeri Foto <br><span class="text-primary">Lengkap</span></h1>
      <p class="text-stone-600 max-w-2xl leading-relaxed text-lg">
        Abadikan setiap momen disiplin, semangat, dan pencapaian di Dojo Karate. 
        Visualisasi perjalanan melalui lensa tradisi.
      </p>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-16">

      @forelse($fotos as $f)
      <article class="flex flex-col gap-6 group">
        <div class="aspect-video w-full overflow-hidden rounded-2xl bg-white shadow-xl shadow-stone-200/50">
          <img src="{{ asset('storage/galeri/'.$f->file_foto) }}"
               alt="{{ $f->judul }}"
               class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
        </div>
        <div>
          <div class="flex items-center gap-3 mb-2">
            <span class="w-10 h-[2px] bg-primary"></span>
            <span class="text-xs font-bold text-primary uppercase tracking-widest">Aktivitas Dojo</span>
          </div>
          <h2 class="text-2xl md:text-3xl text-stone-900">{{ $f->judul ?? 'Momen Latihan' }}</h2>
          
          @if(!empty($f->deskripsi_foto))
              <p class="text-stone-600 mt-3 leading-relaxed">
                  {{ $f->deskripsi_foto }}
              </p>
          @endif
          </div>
      </article>
      @empty
      <div class="col-span-full text-center py-20">
        <p class="text-stone-400 italic">Belum ada foto kegiatan yang diunggah oleh Admin.</p>
      </div>
      @endforelse

    </div>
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
          <a href="#" class="text-stone-400 hover:text-white transition-colors">Galeri</a>
        </div>
        <div class="flex flex-col gap-4">
          <span class="font-bold text-primary uppercase tracking-widest text-xs">Kontak</span>
          <p class="text-stone-400">info@dojotunasmuda.com</p>
          <p class="text-stone-400">+62 812 3456 7890</p>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>