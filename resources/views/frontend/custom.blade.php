@extends('layouts.frontend')

@section('title', 'Custom Tatami')

@section('content')
    <x-page-hero title="Custom Tatami" :crumbs="['Custom Tatami' => null]" />
{{-- navbar --}}

{{-- content --}}
    <div class="container my-5">
        <div class="row p-0">
            <div class="col-md-8 py-1 px-3 px-md-1 ">
                <img src="@asset('images/site/1-2.jpg')" alt="" class="img-fluid">
            </div>
            <div class="col-md-4 py-1 px-3 px-md-1 d-flex items-center">
                <img src="@asset('images/site/2.jpg')" alt="" class="img-fluid">
            </div>
        </div>
        <div class="row p-0">
            <div class="col-md-4 py-1 px-3 px-md-1 d-flex items-center">
                <img src="@asset('images/site/3-1.jpg')" alt="" class="img-fluid">
            </div>
            <div class="col-md-8 py-1 px-3 px-md-1">
                <img src="@asset('images/site/4-1.jpg')" alt="" class="img-fluid">
            </div>
        </div>
    </div>

    <div class="container mb-3">
        <div class="row text-center color-tatami">
            <h3 class="fw-bold">Custom Tatami</h3>
            <h2 class="fw-bold">Original Japanase Igusa</h2>
            <p class="fs-4 ">Lebar Tatami dengan Pita Maksimal 90 cm dan 95 cm (Khusus Natural Green).
                Lihat simulasi perhitungan harga Tatami scroll ke bawah.</p>
        </div>
    </div>

    <div class="container-fluid bg-white pt-1 pb-5">
        <div class="container color-tatami text-center ">
            <div class="row py-3">
                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-3.jpg')" alt="Natural Green">
                    <h6>Natural Green (Original Color Tatami)</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-1.jpg')" alt="Stripes Blue">
                    <h6>Stripes Blue</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-6.jpg')" alt="Dark Brown">
                    <h6>Dark Brown</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-4.jpg')" alt="Light Brown">
                        <h6>Light Brown</h6>
                    </div>
            </div>
            <div class="row py-3">
                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-7.jpg')" alt="Dark Blue">
                    <h6>Dark Blue</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-5.jpg')" alt="Light Blue">
                    <h6>Light Blue</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-2.jpg')" alt="Natural Soft">
                    <h6>Natural Soft</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Igusa-8.jpg')" alt="Crimson Red">
                    <h6>Crimson Red</h6>
                </div>
            </div>
        </div>
        <div class="container mt-5 text-center color-tatami">
            <h3 class="fw-bold">
                Warna Pita Tatami
            </h3>
            <div class="row py-3">
                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Pita-5.jpg')" alt="Brown Matte">
                    <h6>Brown Matte</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Pita-1.jpg')" alt="Brown Line 10 cm">
                    <h6>Brown Line 10 cm</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Pita-6.jpg')" alt="Brown Motive 7 cm">
                    <h6>Brown Motive 7 cm</h6>
                </div>

                <div class="col-md-3">
                    <img class="img-fluid rounded-4" src="@asset('images/site/Pita-2.jpg')" alt="Green Motive 7 cm">
                    <h6>Green Motive 7 cm</h6>
                </div>
            </div>
            <div class="row py-3">
                <div class="col-md-3">
                <img class="img-fluid rounded-4" src="@asset('images/site/Pita-7.jpg')" alt="Blue Matte">
                <h6>Blue Matte</h6>
                </div>

                <div class="col-md-3">
                <img class="img-fluid rounded-4" src="@asset('images/site/Pita-3.jpg')" alt="Blue Line 10 cm">
                <h6>Blue Line 10 cm</h6>
                </div>

                <div class="col-md-3">
                <img class="img-fluid rounded-4" src="@asset('images/site/Pita-8.jpg')" alt="Green Line 10 cm">
                <h6>Green Line 10 cm</h6>
                </div>

                <div class="col-md-3">
                <img class="img-fluid rounded-4" src="@asset('images/site/Pita-4.jpg')" alt="Blue Motive 7 cm">
                <h6>Blue Motive 7 cm</h6>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col col-md-6">
                    <form action="" id="form">
                        <div class="py-2">
                            <label for="">Panjang</label>
                            <select class=" form-select" aria-label="pilih panjang" id="panjang">
                                <option value="range1">10 cm ~ 100 cm</option>
                                <option value="range2">101 cm ~ 150 cm</option>
                                <option value="range3">151 cm ~ 175 cm</option>
                                <option value="range4">176 cm ~ 200 cm</option>
                            </select>
                        </div>

                        <div class="py-2">
                            <label for="">Tebal</label>
                            <select class=" form-select" aria-label="pilih tebal" id="tebal">
                                <option value="2.5">2.5 cm</option>
                                <option value="3.5">3.5 cm</option>
                                <option value="4.5">4.5 cm</option>
                            </select>
                        </div>

                        <div class="py-2">
                            <label for="">Jumlah</label>
                            <input type="number" class=" form-control" id="jumlah" min="0" step="any" value="0">
                        </div>

                        <div class="pt-5">
                            <label for="">Total Simulasi Harga</label><br>
                            <h5 class="pt-2 fw-bold" id="total">Rp. 0</h5>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- Galeri pemasangan --}}
    <div class="container my-5">
        <div class="row g-3">
            @foreach (['custom-7.jpg', 'custom-2.jpg', 'custom-5.jpg', 'custom-4.jpg'] as $foto)
                <div class="col-12 col-sm-6">
                    <img src="@asset('images/site/' . $foto)" alt="Contoh pemasangan tatami custom" class="img-fluid rounded-3 w-100" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>

    {{-- Hubungi Kami --}}
    <div class="container mb-5 pt-3" id="kontak">
        <div class="row g-4 g-lg-5">
            <div class="col-12 col-md-6">
                <h2 class="h5 fw-bold mb-2">Hubungi Kami</h2>
                <h3 class="display-6 fw-bold mb-3">Konsultasi atau Tanya Lebih Lanjut</h3>
                <p class="small">Central Industrial Park (CIP), Blok Gamma No. 09 (Jl. Raya Lingkar Timur Km. 4), Desa Kemiri, Sidoarjo, Jawa Timur, 61234</p>
                <div class="d-flex gap-3 fs-3 my-3">
                    @foreach (['6282141389687' => '0821-4138-9687', '62817747431' => '0817-747-431'] as $nomor => $label)
                        <a href="https://wa.me/{{ $nomor }}" class="color-tatami" target="_blank" rel="noopener" aria-label="WhatsApp {{ $label }}"><i class="fab fa-whatsapp"></i></a>
                    @endforeach
                </div>
                <p class="small fw-bold mb-0">Email: <a href="mailto:tatamiindonesia@gmail.com" class="color-tatami text-decoration-none">tatamiindonesia@gmail.com</a></p>
            </div>
            <div class="col-12 col-md-6">
                @include('partials.frontend.contact-form')
            </div>
        </div>
    </div>
{{--  --}}




@endsection

<!-- Script khusus untuk halaman ini -->
@push('scripts')
<script>
    $(document).ready(function() {
        // 1. Kamus Harga (Format: hargaTatami[kode_panjang][kode_lebar] = harga)
        const hargaTatami = {
            "range1": {
            "2.5": 890000,
            "3.5": 1090000,
            "4.5": 1290000
            },
            "range2": {
            "2.5": 1335000, // Ganti dengan harga asli untuk 101~150cm (Lebar 2.5)
            "3.5": 1635000, // Ganti dengan harga asli untuk 101~150cm (Lebar 3.5)
            "4.5": 1935000  // Ganti dengan harga asli untuk 101~150cm (Lebar 4.5)
            },
            "range3": {
            "2.5": 1557500, // Ganti dengan harga asli untuk 151~175cm
            "3.5": 1907500,
            "4.5": 2257500
            },
            "range4": {
            "2.5": 1780000, // Ganti dengan harga asli untuk 176~200cm
            "3.5": 2180000,
            "4.5": 2580000
            }
        };

        // 2. Fungsi untuk menghitung dan menampilkan hasil
        function kalkulasiHarga() {
            let panjang = $('#panjang').val();
            let tebal = $('#tebal').val();
            let jumlah = parseFloat($('#jumlah').val()) || 0;
            console.log(panjang,tebal,jumlah);

            // Ambil harga dari kamus data di atas
            let hargaSatuan = hargaTatami[panjang][tebal];

            // Cegah angka minus
            if (jumlah < 0) {
            jumlah = 0;
            $('#jumlah').val(0);
            }

            let total = hargaSatuan * jumlah;

            // Tampilkan hasil
            $('#total').text('Rp ' + total.toLocaleString('id-ID'));
            console.log(total)
        }

        // 3. Jalankan fungsi setiap kali dropdown atau input jumlah diubah
        $('#panjang, #tebal, #jumlah').on('input change', kalkulasiHarga);

    });
</script>
@endpush
