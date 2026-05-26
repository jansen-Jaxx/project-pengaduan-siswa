<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Pengaduan::all();

        return view('pengaduan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengaduan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Pengaduan::create([
            'nama' => $request->nama,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status' => 'pending'
        ]);

        return redirect('/siswa')
        ->with('success', 'complaint successfully added!');
    }
    
    public function dashboardSiswa()
    {
        $data = Pengaduan::all();

        return view('siswa.index', compact('data'));
    }
    /**
     * Display the specified resource.
     */
    public function show(Pengaduan $pengaduan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        return view('pengaduan.edit', compact('pengaduan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update($request->all());

        return redirect('/pengaduan')
        ->with('success', 'data successfully changed!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->delete();

        return redirect('/pengaduan')
        ->with('success', 'data successfully deleted!');
    }

    public function login(Request $request)
    {
        if(
            $request->username == 'admin' &&
            $request->password == 'admin123'
        )
        {
            session([
                'role' => 'admin'
            ]);

            return redirect('/pengaduan');
        }

        if(
            $request->username == 'siswa' &&
            $request->password == 'siswa123'
        )
        {
            session([
                'role' => 'siswa'
            ]);

            return redirect('/siswa');
        }

        return back();
    }

}
