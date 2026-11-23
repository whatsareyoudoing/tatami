{{-- Form "Hubungi Kami", dipakai di halaman Kontak dan Custom Tatami. Pesan dikirim ke email toko (ContactController). --}}
@include('partials.admin.flash')

<form action="{{ route('contact.send') }}" method="POST" class="contact-form">
    @csrf
    {{-- Anti-bot: manusia tidak melihat field ini, bot biasanya mengisinya --}}
    <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">

    <x-admin.input name="nama" label="Nama" placeholder="Nama" required maxlength="100" />
    <x-admin.input name="email" type="email" label="Email" placeholder="Email" required />
    <x-admin.input name="pesan" type="textarea" label="Pesan" placeholder="Pesan" rows="4" required maxlength="2000" />

    <button type="submit" class="btn btn-tatami w-100 py-2 fw-bold">Kirim</button>
</form>
