<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Form "Hubungi Kami" (halaman Kontak dan Custom Tatami): pesan dikirim ke email toko.
 */
class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'nama'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'pesan' => ['required', 'string', 'max:2000'],
            // Anti-bot: field tersembunyi yang harus kosong
            'website' => ['prohibited'],
        ], [
            'website.prohibited' => 'Pesan gagal dikirim, silakan coba lagi.',
        ]);

        $back = redirect()->to(url()->previous() . '#kontak');
        $address = config('shop.order_notify_email');

        if (!$address) {
            return $back->withInput()->with('error', 'Pesan belum bisa dikirim. Silakan hubungi kami lewat WhatsApp.');
        }

        try {
            Mail::to($address)->send(new ContactMessageMail($data['nama'], $data['email'], $data['pesan']));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim pesan kontak', ['error' => $e->getMessage()]);

            return $back->withInput()->with('error', 'Pesan gagal dikirim. Silakan coba lagi atau hubungi kami lewat WhatsApp.');
        }

        return $back->with('success', 'Terima kasih, pesan Anda sudah kami terima. Kami akan membalas lewat email.');
    }
}
