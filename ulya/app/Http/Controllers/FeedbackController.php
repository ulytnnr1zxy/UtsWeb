<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Ganti dengan Model yang sebenarnya
// use App\Models\Feedback;

class FeedbackController extends Controller
{
    /**
     * Menampilkan daftar masukan (READ).
     */
    public function index()
    {
        // Dalam aplikasi nyata:
        // $feedbacks = Feedback::latest()->get();

        // Data Dummy untuk keperluan UTS (simulasi data yang sudah ada)
        $feedbacks = [
            (object)['id' => 1, 'nama' => 'Dinda Kirana', 'email' => 'dinda@example.com', 'masukan' => 'Sinetron malam makin seru, tolong pertahankan!'],
            (object)['id' => 2, 'nama' => 'Budi Santoso', 'email' => 'budi@example.com', 'masukan' => 'Berita Liputan 6 selalu cepat dan akurat.'],
        ];

        // Kirim data ke view
        return view('feedback.index', compact('feedbacks'));
    }

    /**
     * Menyimpan masukan baru ke database (CREATE).
     */
    public function store(Request $request)
    {
        // 1. Validasi Data
        $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email',
            'masukan' => 'required',
        ]);

        // 2. Simpan ke Database (di lingkungan nyata)
        /*
        Feedback::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'masukan' => $request->masukan,
        ]);
        */

        // 3. Redirect dengan pesan sukses
        return redirect()->route('feedback.index')->with('success', 'Terima kasih, masukan Anda berhasil kami terima!');
    }

    /**
     * Menampilkan formulir edit (UPDATE).
     */
    public function edit($id)
    {
        // $feedback = Feedback::findOrFail($id);
        // return view('feedback.edit', compact('feedback'));
        // Karena ini UTS, kita hanya simulasikan
        return redirect()->route('feedback.index')->with('info', 'Simulasi: Redirect ke halaman edit data ID: ' . $id);
    }

    /**
     * Menghapus masukan (DELETE).
     */
    public function destroy($id)
    {
        // $feedback = Feedback::findOrFail($id);
        // $feedback->delete();

        return redirect()->route('feedback.index')->with('error', 'Simulasi: Data masukan ID: ' . $id . ' berhasil dihapus.');
    }

    // Untuk fungsi show() dan update(), Anda dapat menambahkannya sesuai kebutuhan.
}
