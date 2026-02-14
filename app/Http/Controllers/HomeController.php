<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\Products;
use App\Models\Users;
use App\Models\Transaction;

class HomeController extends Controller
{

    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');
        $user = Auth::user();

        if($user == ""){

            $products = config('products');
            $products2 = Products::all();

            return view('home', compact('products','products2'));
        }else{

            if($user->role_id == 1){

                $pelanggan = Users::where('role_id','!=', 1)->count();

                $produk = Products::count();

                $pending = Transaction::where('status','=','pending')->count();

                $selesai = Transaction::where('status','!=','success')->count();

                return view('/admin/home', compact('pelanggan','produk','pending','selesai'));


            } else {

                $products = config('products');
                $products2 = Products::all();

                return view('home', compact('products','products2'));

            }


        }

    }

    public function show($id)
    {
        $products = config('products');

        $product = collect($products)->firstWhere('id', $id);

        $product2 = Products::where('id', $id)->first();

        return view('product', compact('product','product2'));
    }
}
