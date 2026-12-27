<?php

namespace App\Http\Controllers;

use App\Prodi;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Prodi $prodi)
    {
        $this->authorize('manage-prodi', $prodi);
        $dataMhs = User::where('prodi_kode', $prodi->kode)
            ->whereIn('role', ['Mahasiswa', 'Alumni'])
            ->get();
        return view('mahasiswa.index', [
            'mhs' => $dataMhs,
        ]);
    }

    public function tambah(Prodi $prodi)
    {
        $this->authorize('manage-prodi', $prodi);
        return view('mahasiswa.tambah', ['prodi' => $prodi]);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:Mahasiswa,Alumni',
            'prodi_kode' => 'required|string|exists:prodis,kode',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|max:72',
        ]);
        $prodi = Prodi::where('kode', $data['prodi_kode'])->firstOrFail();
        $this->authorize('manage-prodi', $prodi);
        $data['prodi_name'] = $prodi->name;
        $data['password'] = Hash::make($data['password']);

        User::create($data);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->to('data/mahasiswa/' . $prodi->kode);

    }
}
