{{-- Footer website, dipakai semua halaman frontend lewat layouts/frontend.
     Kontak & media sosial sama dengan footer tatamiindonesia.id --}}
@php
    $footerKategori = \App\Models\Category::oldest('id')->get(['name', 'slug']);
    $whatsapp = ['6282141389687' => '0821-4138-9687', '62817747431' => '0817-747-431', '6281330898390' => '0813-3089-8390'];
@endphp

<footer class="site-footer bg-white border-top pt-5">
  <div class="container">
    {{-- Desktop: kolom profil tetap, kolom lain selebar isinya dengan jarak sama (justify-content-between).
         Tablet: profil satu baris penuh, 4 kolom di bawahnya. HP: kategori & informasi berdua, sisanya penuh. --}}
    <div class="row g-4 pb-4 justify-content-lg-between">
      <div class="col-12 col-lg-3">
        <a href="{{ url('/') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
          <img src="@asset('images/site/cropped-icon-website-1.png')" alt="" width="48" height="47">
          <span class="fw-bold fs-5 color-tatami notranslate">Tatami Indonesia</span>
        </a>
        <p class="text-muted small mb-3">
          <i class="fas fa-map-marker-alt color-tatami me-2"></i>Central Industrial Park (CIP), Blok Gamma No. 09 (Jl. Raya Lingkar Timur Km. 4), Desa Kemiri, Sidoarjo, Jawa Timur, 61234
        </p>
        <div class="d-flex gap-2">
          <a href="https://www.instagram.com/tatamiindonesia/" class="footer-social" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://www.youtube.com/@tatamiindonesia2812" class="footer-social" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
          <a href="https://www.tiktok.com/@tatamiindonesia" class="footer-social" target="_blank" rel="noopener" aria-label="TikTok">
            {{-- Font Awesome 5.13 belum punya ikon TikTok --}}
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
          </a>
        </div>
      </div>

      @if ($footerKategori->isNotEmpty())
        <div class="col-6 col-md-3 col-lg-auto">
          <h6 class="footer-title">Kategori</h6>
          <ul class="list-unstyled footer-links">
            @foreach ($footerKategori as $item)
              <li><a href="{{ route('shop.index', ['kategori' => $item->slug]) }}">{{ $item->name }}</a></li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="col-6 col-md-3 col-lg-auto">
        <h6 class="footer-title">Informasi</h6>
        <ul class="list-unstyled footer-links">
          <li><a href="{{ route('shop.index') }}">Produk</a></li>
          <li><a href="{{ url('/tentang') }}">Tentang Kami</a></li>
          <li><a href="{{ url('/custom-tatami') }}">Custom Tatami</a></li>
          <li><a href="{{ route('blog.index') }}">Artikel</a></li>
          <li><a href="{{ url('/kontak') }}">Kontak</a></li>
        </ul>
      </div>

      <div class="col-12 col-sm-6 col-md-4 col-lg-auto">
        <h6 class="footer-title">Hubungi Kami</h6>
        <ul class="list-unstyled footer-links">
          @foreach ($whatsapp as $nomor => $label)
            <li><a href="https://wa.me/{{ $nomor }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp me-2"></i>{{ $label }}</a></li>
          @endforeach
          <li><a href="mailto:tatamiindonesia@gmail.com"><i class="fas fa-envelope me-2"></i>tatamiindonesia@gmail.com</a></li>
        </ul>
      </div>

      <div class="col-12 col-sm-6 col-md-2 col-lg-auto">
        <h6 class="footer-title">Belanja Juga di</h6>
        <div class="d-flex flex-wrap gap-2">
          <a href="https://www.tokopedia.com/tatamiindonesia" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-2" target="_blank" rel="noopener"><img src="@asset('images/site/tokopedia-ico.png')" alt="" width="20" height="20">Tokopedia</a>
          <a href="https://shopee.co.id/tatamiindonesia" class="btn btn-sm btn-shopee d-inline-flex align-items-center gap-2" target="_blank" rel="noopener"><img src="@asset('images/site/shopee-ico.png')" alt="" width="20" height="20">Shopee</a>
        </div>
      </div>
    </div>

    <div class="border-top py-3 text-center text-muted small">
      &copy; {{ date('Y') }} <span class="notranslate">Tatami Indonesia</span>. Hak cipta dilindungi.
    </div>
  </div>
</footer>
