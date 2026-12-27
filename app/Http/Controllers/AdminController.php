<?php

namespace App\Http\Controllers;

use App\Prodi;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(User $user)
    {
        return view('users.index', [
            'users' => $user->all(),
        ]);
    }

    public function tambahAdmin()
    {
        return view('users.tambah.admin');
    }

    public function tambahLpm()
    {
        new Prodi;
        return view('users.tambah.lpm', [
            'prodi' => Prodi::NotIn(),
        ]);
    }

    public function tambahKaprodi()
    {
        new Prodi;
        return view('users.tambah.kaprodi', [
            'prodi' => Prodi::NotIn(),
        ]);
    }

    public function tambahDosen()
    {
        return view('users.tambah.dosen');
    }

    public function tambahUpps()
    {
        return view('users.tambah.upps');
    }

    public function tambahMhsAlm()
    {
        new Prodi;
        return view('users.tambah.mhsalm', [
            'prodi' => Prodi::NotIn(),
        ]);
    }

    public function store(Request $request)
    {
        $att = $request->validate([
            'name' => 'required|string|max:255',
            'role' => ['required', Rule::in(User::ROLES)],
            'prodi_kode' => 'required|string',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|max:72',
        ]);

        if ($att['prodi_kode'] === '0') {
            $att['prodi_kode'] = '-';
            $att['prodi_name'] = '-';
        } else {
            $request->validate(['prodi_kode' => 'exists:prodis,kode']);
            $att['prodi_name'] = Prodi::where('kode', $att['prodi_kode'])->firstOrFail()->name;
        }

        $att['password'] = Hash::make($att['password']);
        User::create($att);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Ditambahkan</strong>
    </div>');
        return redirect()->route('users');

    }

    public function edit(User $user)
    {
        return view('users.edit', [
            'i' => $user,
        ]);
    }

    public function put(User $user, Request $request)
    {
        $att = $request->validate([
            'name' => 'required|string|max:255',
            'role' => ['required', Rule::in(User::ROLES)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|max:72',
        ]);

        if (!empty($att['password'])) {
            $att['password'] = Hash::make($att['password']);
        } else {
            unset($att['password']);
        }

        $user->update($att);
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dibaharui</strong>
    </div>');
        return redirect()->route('users');
    }

    public function hapus(User $user)
    {
        $user->delete();
        session()->flash('pesan', '<div class="alert alert-info alert-dismissible fade show" role="alert">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <strong>Data Berhasil Dihapus</strong>
    </div>');
        return redirect()->route('users');
    }
}
