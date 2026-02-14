<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Products;
use Midtrans\Config;
use Midtrans\CoreApi;

class CheckoutController extends Controller
{


    public function process(Request $request)
    {
        $data = $request->all();

        $transaction = Transaction::create([
            'user_id' => Auth::user()->id,
            'product_id' => $data['product_id'],
            'price' => $data['price'],
            'status' => 'pending',
        ]);

        // Set your Merchant Server Key
        //\Midtrans\Config::$serverKey = config('midtrans.serverKey');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        //\Midtrans\Config::$isProduction = false;
        // Set sanitization on (default)
        //\Midtrans\Config::$isSanitized = true;
        // Set 3DS transaction for credit card to true
        //\Midtrans\Config::$is3ds = true;


        // Set your Merchant Server Key
        \Midtrans\Config::$serverKey = config('midtrans.serverKey');
        // Set to Development/Sandbox Environment (default). Set to true for Production Environment (accept real transaction).
        \Midtrans\Config::$isProduction = config('midtrans.isProduction');
        // Set sanitization on (default)
        \Midtrans\Config::$isSanitized = config('midtrans.isSanitized');
        // Set 3DS transaction for credit card to true
        \Midtrans\Config::$is3ds = config('midtrans.is3ds');

        $params = array(
            'transaction_details' => array(
                'order_id' => rand(),
                'gross_amount' => $data['price'],
            ),

            'customer_details' => array(
                'first_name' => Auth::user()->name,
                'email' => Auth::user()->email,
            ),

            'items' => array(
                array(
                    'id'       => $data['product_id'],
                    'price'    => $data['price'],
                    'name'     => $data['product_name'],
                ),
            ),

            'payment_type' => 'qris',
            'qris' => array(
        'acquirer' => 'ovo' // Menentukan hanya OVO sebagai metode QRIS
    ),

        );

        // dd($params);

        // Generate QRIS dari Midtrans
        //$response = CoreApi::charge($params);

        // Ambil URL QR Code
        // if (isset($response->actions[0]->url)) {
        //     $qrisUrl = $response->actions[0]->url;
        //     echo "<img src='https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=$qrisUrl' />";
        // } else {
        //     echo "Gagal mendapatkan QRIS.";
        // }

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        $transaction->snap_token = $snapToken;
        $transaction->save();

        return redirect()->route('checkout', $transaction->id);
    }

    public function checkout(Transaction $transaction)
    {
        $products = config('products');
        $product = collect($products)->firstWhere('id', $transaction->product_id);

        $product2 = Products::where('id', $transaction->product_id)
        ->first();

        return view('checkout',  compact('transaction', 'product','product2'));
    }

    public function success(Transaction $transaction)
    {
        $transaction->status = 'success';
        $transaction->save();

        return view('success');
    }
}
