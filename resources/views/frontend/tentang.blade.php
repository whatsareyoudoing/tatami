@extends('layouts.frontend')

@section('title', 'Tentang Kami')

@section('content')
    <x-page-hero title="Tentang Kami" :crumbs="['Tentang Kami' => null]" />
{{-- navbar --}}

{{-- content --}}
    <div class="container my-5 pt-3">
        <div class="row mx-3 mx-md-0">
            <div class="col-12 col-lg-6">
                <h2 class="fw-bold">
                    Produsen Tatami Igusa Pertama dan Satu-satunya di Indonesia
                </h2>
                <p class="text-justify">
                    TATAMI Indonesia merupakan brand produk utama dari PT Global Dunia Usaha. PT Global Dunia Usaha (GDU) adalah anak perusahaan dari HAGIHARA berkantor pusat di Kurashiki, Osaka – Jepang. (https://e-hagihara.co.jp).
                </p>
                <p class="text-justify">
                    Berdiri pada tahun 2013 – PT GDU hanya ekspor mebel dengan bahan baku utama kayu dan rotan ke Jepang. Dalam perkembangannya PT GDU menjual tatami berbahan dasar igusa untuk pasar Indonesia.
                </p>
                <p class="text-justify">
                    Tahun 2015 sampai 2020 PT GDU mulai menjual mebel-mebel Jepang dengan membuka Toko Offline (TEXENS) di Surabaya dengan misi awal memperkenalkan budaya Jepang.
                </p>
                <p class="text-justify">
                    Bulan Juni 2020, PT GDU membuat brand dengan nama TATAMI Indonesia untuk memperkenalkan tatami ke seluruh Indonesia dengan fokus online baik melalui sosial media maupun marketplace.
                </p>
            </div>
            <div class="col-12 col-lg-6">
                <img src="@asset('images/site/01-Foto-Guri.jpg')" class="img-fluid border rounded-4" alt="...">
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col text-center mt-5 mb-4">
                <h3 class="fw-bolder">Dipercaya Berpengalaman</h3>
            </div>
        </div>
        <div class="row text-center">
            <div class="col-md-4">
                <span class="fw-bold">
                    1.000+
                </span>
                <p>Produk Tatami Indonesia Terjual</p>
            </div>
            <div class="col-md-4">
                <span class="fw-bold">
                    1.000+
                </span>
                <p>Produk Tatami Indonesia Terjual</p>
            </div>
            <div class="col-md-4">
                <span class="fw-bold">
                    1.000+
                </span>
                <p>Produk Tatami Indonesia Terjual</p>
            </div>
        </div>
    </div>

    <div class="container-fluid bg-white">
        <div class="container py-5 px-5">
            <div class="row">
                <h3 class="fw-bolder text-center mb-5 pb-3">
                    Brand yang Menggunakan Tatami Indonesia
                </h3>
            </div>
            @php
                // Logo klien: [file di public/images/site, nama, link]
                $brands = [
                    ['02-Logo-Tarakanita.jpg', 'Tarakanita', 'https://tarakanita.sch.id/page/ppdb'],
                    ['03-Logo-Archid.jpg', 'Archid', 'https://linktr.ee/archid.db'],
                    ['01-Logo-Guri.jpg', 'Guri', 'https://linktr.ee/guriramen.id'],
                    ['04-Logo-Santika.jpg', 'Santika', 'https://www.mysantika.com/indonesia/bandung/hotel-santika-pasir-kaliki'],
                    ['05-Logo-Onsen.jpg', 'Onsen', 'https://theonsenresort.com/'],
                    ['07-Logo-Machiya.jpg', 'Machiya', 'https://linktr.ee/ryokan.bsd'],
                    ['06-Logo-Soo-Maison.jpg', 'Soo Maison', 'https://linktr.ee/soomaison'],
                    ['08-Logo-Kikugawa.jpg', 'Kikugawa', 'https://linktr.ee/kikugawa_jkt'],
                    ['10-Logo-the-Amartya.jpg', 'The Amartya', 'https://theamartya.com/v2/'],
                    ['11-Logo-Malino.jpg', 'Malino', 'https://heylink.me/malinohighlands/'],
                    ['12-Logo-Sushimi.jpg', 'Sushimi', 'https://www.sushimibali.com/'],
                ];
            @endphp
            {{-- Logo bergeser terus; daftar ditulis 2x supaya putarannya menyambung tanpa jeda --}}
            <div class="brand-marquee">
                <div class="brand-track">
                    @foreach ([false, true] as $duplikat)
                        @foreach ($brands as [$file, $nama, $link])
                            <a href="{{ $link }}" target="_blank" rel="noopener" class="brand-item" @if ($duplikat) aria-hidden="true" tabindex="-1" @endif>
                                <img src="@asset('images/site/' . $file)" alt="Logo {{ $nama }}" loading="lazy">
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        </div>
    </div>
{{--  --}}



@endsection
