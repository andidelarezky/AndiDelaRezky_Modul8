<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use Illuminate\Support\Facades\Storage;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        // Validasi file
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        // Simpan file ke storage/public/uploads
        $path = $request->file('file')->store('uploads', 'public');

        // Simpan ke database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id'  => auth()->id(), // hubungkan ke user login
        ]);

        return back()->with('success', 'File berhasil diupload!');
    }

    public function destroy(Upload $upload)
    {
        // Hanya pemilik file atau admin yang boleh menghapus
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        // Hapus file fisik
        Storage::delete('public/' . $upload->filepath);

        // Hapus data database
        $upload->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }
}
