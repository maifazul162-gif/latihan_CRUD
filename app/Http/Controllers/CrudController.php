<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CrudController extends Controller
{
    public function index()
    {
        // Ambil data dari session (tanpa database)
        $data = session('data', []);

        return view('crud.index', compact('data'));
    }

    public function create()
    {
        return view('crud.create');
    }

    public function store(Request $request)
    {
        $data = session('data', []);

        // Upload foto
        $filename = null;
        if ($request->hasFile('foto')) {
            $filename = time() . '_' . $request->foto->getClientOriginalName();
            $request->foto->move(public_path('uploads'), $filename);
        }

        $newItem = [
            'id' => count($data) + 1,
            'nama' => $request->nama,
            'keahlian' => $request->keahlian,
            'foto' => $filename, // hanya simpan nama file
        ];

        $data[] = $newItem;

        session(['data' => $data]);

        return redirect()->route('crud.index');
    }

    public function edit($id)
    {
        $data = session('data', []);
        $item = collect($data)->firstWhere('id', $id);

        return view('crud.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $data = session('data', []);

        foreach ($data as &$item) {
            if ($item['id'] == $id) {

                // Jika upload foto baru
                if ($request->hasFile('foto')) {
                    $filename = time() . '_' . $request->foto->getClientOriginalName();
                    $request->foto->move(public_path('uploads'), $filename);

                    $item['foto'] = $filename;
                }

                $item['nama'] = $request->nama;
                $item['keahlian'] = $request->keahlian;
            }
        }

        session(['data' => $data]);

        return redirect()->route('crud.index');
    }

    public function delete($id)
    {
        $data = session('data', []);
        $data = array_filter($data, fn($item) => $item['id'] != $id);

        session(['data' => $data]);

        return redirect()->route('crud.index');
    }
}
