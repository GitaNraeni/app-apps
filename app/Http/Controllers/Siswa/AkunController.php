<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    public function edit()
    {
        return view('siswa.akun', [
            'siswa' => Auth::guard('siswa')->user(),
        ]);
    }

    public function update(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $request->validate([
            'nis'   => 'required|unique:siswas,nis,' . $siswa->id,
            'nama'  => 'required',
            'kelas' => 'required',
        ]);

        $siswa->update([
            'nis'   => $request->nis,
            'nama'  => $request->nama,
            'kelas' => $request->kelas,
        ]);

        return redirect()->route('siswa.akun.edit')->with('success', 'Akun berhasil diperbarui.');
    }
}
