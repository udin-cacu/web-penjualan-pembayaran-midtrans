<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DataTables;
use App\Models\Users;
use App\Models\Products;

class TransactionController extends Controller
{
    public function index()
    {

        $transactions = Transaction::where('user_id', Auth::user()->id)->get();

        $transactions->transform(function ($transaction, $key) {
            $transaction->product = Products::where('id', $transaction->product_id)
            ->first();
            /*$transaction->product = collect(config('products'))->firstWhere('id', $transaction->product_id);*/
            return $transaction;
        });

        // dd($transactions);

        // $transactions = Transaction::select('transactions.*','products.name','Products.price')
        // ->join('Products','transactions.product_id','=','Products.id')
        // ->where('user_id', Auth::user()->id)->get();

        return view('transactions', compact('transactions'));
    }

    public function index2()
    {

        $transactions = Transaction::all();
        // dd($transactions);
        
        return view('admin.transaksi.index', compact('transactions'));
    }

    public function data(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $user = Auth::user();

        $array = [];

        $transactions = Transaction::select('transactions.*','users.name as nama')
        ->leftJoin('users','transactions.user_id','=','users.id')
        ->get();


        foreach ($transactions as $trans) {

            /*$products = config('products');
            $product = collect($products)->firstWhere('id', $trans->product_id);*/

            $product = Products::where('id', $trans->product_id)
            ->first();

            $array[] = [
                'id' => $trans->id,
                'nama' => strtoupper($trans->nama),
                'price' => $trans->price,
                'status' => $trans->status,
                'product' => $product->name,
            ];

        }

        return Datatables::of($array)->make(true);

    }
}
