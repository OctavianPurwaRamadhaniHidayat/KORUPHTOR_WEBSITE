<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    // FORM EDIT
public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.crud.edit', compact('produk'));
    }
    

    // UPDATE DATA
public function update(Request $request, $id)
    {
        $request->validate([
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'stok' => 'required|integer',
            'kategori' => 'required',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());

            // Redirect berdasarkan kategori
        if ($produk->kategori === 'makanan') {
            return redirect('/makan_admin')->with('success', 'Produk makanan berhasil diupdate');
        } elseif ($produk->kategori === 'minuman') {
            return redirect('/minum_admin')->with('success', 'Produk minuman berhasil diupdate');
        } else {
            return redirect('/dashboard_admin')->with('success', 'Produk berhasil diupdate');
        }
    }

    // HAPUS DATA
public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }

    //MAKANAN-ADMIN
public function makanan(Request $request)
    {
        $query = Produk::where('kategori', 'makanan');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        $produk = $query->get();

        return view('admin.makan_admin', compact('produk'));
    }


    //MINUMAN-ADMIN
public function minuman(Request $request)
{
    $query = Produk::where('kategori', 'minuman');

    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('nama_produk', 'like', '%' . $request->search . '%')
            ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        });
    }

    $produk = $query->get();

    return view('admin.minum_admin', compact('produk'));
}


    //MAKANAN-USER
public function makanan_user(Request $request)
    {
        $query = Produk::where('kategori', 'makanan');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        $produk = $query->get();

        return view('user.makan_user', compact('produk'));
    }

    //MINUMAN-USER
public function minuman_user(Request $request)
    {
        $query = Produk::where('kategori', 'minuman');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
            });
        }

        $produk = $query->get();

        return view('user.minum_user', compact('produk'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.crud.tambah');//form tambah produk
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)     //untuk simpan produk
{
    $request->validate([
        'nama_produk' => 'required',
        'harga' => 'required|numeric',
        'stok' => 'required|integer',
        'kategori' => 'required',
        'deskripsi' => 'nullable',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->only([
        'nama_produk',
        'harga',
        'stok',
        'kategori',
        'deskripsi'
    ]);

    // UPLOAD GAMBAR
    if ($request->hasFile('gambar')) {
        $file = $request->file('gambar');
        $namaFile = time() . '_' . $file->getClientOriginalName();

        // simpan ke public/asset/img
        $file->move(public_path('asset/img'), $namaFile);

        $data['gambar'] = $namaFile;
    }

    Produk::create($data);

    return redirect('/dashboard_admin')->with('success', 'Produk berhasil ditambahkan');
}


    /**
     * Display the specified resource.
     */
    public function show(Produk $produk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    /**
     * Remove the specified resource from storage.
     */
}
