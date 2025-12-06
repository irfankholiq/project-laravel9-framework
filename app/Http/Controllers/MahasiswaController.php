<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Progdi;
use App\Models\Pribadi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = DB::table('pribadis')
            ->select(
                'pribadis.id as id_pribadi', 
                'pribadis.nama_mahasiswa',
                'mahasiswas.id_pri',
                'mahasiswas.id_pro',
                'mahasiswas.nim',
                'progdis.nm_fakultas',
                'progdis.nm_progdi',
                // PERBAIKAN DISINI: Ganti 'mahasiswas.id_mhs' jadi 'mahasiswas.id'
                // Saya tambahkan 'as id_mhs' supaya view kamu tetap bisa pakai nama 'id_mhs'
                'mahasiswas.id as id_mhs' 
            )
            ->leftJoin('mahasiswas', 'pribadis.id', '=', 'mahasiswas.id_pri')
            ->leftJoin('progdis', 'mahasiswas.id_pro', '=', 'progdis.id')
            ->orderBy('pribadis.id', 'desc')
            ->paginate(5);

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    public function daftar($id_pribadi)
    {
        $pribadi = DB::table('pribadis')
            ->where('id', $id_pribadi)
            ->get();

        $progdi = Progdi::all();

        return view('mahasiswa/daftar', ['pribadi' => $pribadi], ['progdi' => $progdi]);
    }

    public function store(Request $request)
    {
        DB::table('mahasiswas')->insert([
            'nim'    => $request->nim,
            'id_pri' => $request->id_pribadi,
            'id_pro' => $request->id_progdi
        ]);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data Mahasiswa Baru Berhasil disimpan.');
    }

    public function search(Request $request)
    {
        $keyword = $request->search;

        $pribadi = DB::table('pribadis')
            ->leftJoin('mahasiswas', 'pribadis.id', '=', 'mahasiswas.id_pri')
            ->select(
                'pribadis.id as id_pribadi',
                'pribadis.nik',
                'pribadis.tempat_lahir',
                'pribadis.tanggal_lahir',
                'pribadis.nama_mahasiswa',
                'mahasiswas.nim'
            )
            ->where('pribadis.nama_mahasiswa', 'like', "%" . $keyword . "%")
            ->get();

        return view('mahasiswa.search', compact('pribadi'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }
}