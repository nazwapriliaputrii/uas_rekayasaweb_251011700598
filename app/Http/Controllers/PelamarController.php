<?php

namespace App\Http\Controllers;

use App\Http\Requests\CvRequest;
use App\Models\Pelamar;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PelamarController extends Controller
{
    public function cv()
    {
        return view('pelamar.cv', ['pelamar' => auth()->user()->pelamar]);
    }

    public function simpanCv(CvRequest $request)
    {
        $pelamar = auth()->user()->pelamar;

        if ($pelamar->cv_path) {
            Storage::disk('local')->delete($pelamar->cv_path);
        }

        $path = $request->file('cv')->storeAs('cv', 'cv_'.$pelamar->id.'_'.Str::uuid().'.pdf', 'local');
        $pelamar->update(['cv_path' => $path]);

        return back()->with('success', 'CV berhasil diunggah.');
    }

    public function unduh(Pelamar $pelamar)
    {
        $user = auth()->user();
        abort_unless($user->role === 'admin' || $user->pelamar?->id === $pelamar->id, 403);
        abort_unless($pelamar->cv_path && Storage::disk('local')->exists($pelamar->cv_path), 404);

        return Storage::disk('local')->download($pelamar->cv_path, 'CV_'.$pelamar->user->name.'.pdf');
    }
}