<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;
use Auth;
use DataTables;
use Validator;

class ProductsController extends Controller
{
    public function index()
    {

        return view('admin.produk.index');
    }

    public function data(Request $request)
    {
        $produk = Products::all();

        return Datatables::of($produk)->make(true);
    }

    public function upload(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $user = Auth::user();

        $validation = Validator::make($request->all(), [
            'file' => 'mimes:doc,docx,xls,xlsx,pdf,jpg,jpeg,png,bmp',
        ]);

        if($validation->passes()) {

            $file = $request->file('file');
            $filename = rand() . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('/assets/gambar');
            $file->move($destinationPath, $filename);

            return response()->json([
                'message' => 'Upload Anda Tersimpan',
                'icon' => 'success',
                'name' => $filename,
                'status' => '1',
            ]);

        } else {

            return response()->json([
                'message' => $validation->errors()->all(),
                'icon' => 'error',
                'status' => '0',
            ]);
        }
    }

    public function store(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $user = Auth::user();

        $simpan = new Products();
        $simpan->name = $request->nama;
        $simpan->price = $request->price;
        $simpan->description = $request->description;
        $simpan->image = $request->image;
        $simpan->save();

        return response()->json($simpan);
    }

    public function delete(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $date = date('Y-m-d');
        $user = Auth::user();

        $hapus = Products::where('id', $request->id)
        ->delete();

        return response()->json($hapus);
    }

    public function edit(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $date = date('Y-m-d');
        $user = Auth::user();

        $edit = Products::where('id', $request->id)
        ->first();

        return response()->json($edit);
    }

    public function upload2(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $user = Auth::user();

        $validation = Validator::make($request->all(), [
            'file' => 'mimes:doc,docx,xls,xlsx,pdf,jpg,jpeg,png,bmp',
        ]);

        if($validation->passes()) {

            $file = $request->file('file');
            $filename = rand() . '.' . $file->getClientOriginalExtension();

            $destinationPath = public_path('/assets/gambar');
            $file->move($destinationPath, $filename);

            return response()->json([
                'message' => 'Upload Anda Tersimpan',
                'icon' => 'success',
                'name' => $filename,
                'status' => '1',
            ]);

        } else {

            return response()->json([
                'message' => $validation->errors()->all(),
                'icon' => 'error',
                'status' => '0',
            ]);
        }
    }

    public function update(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $date = date('Y-m-d');
        $user = Auth::user();

        $ubah = Products::findOrFail($request->id);
        $ubah->name = $request->nama;
        $ubah->price = $request->price;
        $ubah->description = $request->description;
        $ubah->image = $request->image;
        $ubah->save();

        return response()->json($ubah);
    }
    public function view(Request $request)
    {
        $detail = Products::where('id', $request->id)
        ->get();

        return response()->json($detail);
    }
}
