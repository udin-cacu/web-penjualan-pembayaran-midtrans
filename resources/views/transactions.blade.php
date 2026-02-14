@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h1>Transaksi</h1>
        <div class="row mt-3">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-dark">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction['product']['name'] }}</td>
                                <td>Rp{{ number_format($transaction['product']['price'], 0, ',', '.') }}</td>
                                <td width="90px">
                                    @if ($transaction['status'] == 'pending')
                                    <span class="badge bg-warning text-white d-flex align-items-center justify-content-center p-0"
                                    style="height: 26px; line-height: 1;">
                                    {{ $transaction['status'] }}
                                </span>

                                @elseif ($transaction['status'] == 'success')
                                <span class="badge bg-success text-white d-flex align-items-center justify-content-center p-0"
                                style="height: 26px; line-height: 1;">{{ $transaction['status'] }}</span>
                                @else
                                <span class="badge bg-danger text-white d-flex align-items-center justify-content-center p-0"
                                style="height: 26px; line-height: 1;">{{ $transaction['status'] }}</span>
                                @endif
                            </td>
                            <td>{{ $transaction['created_at'] }}</td>
                            <td>
                                @if ($transaction['status'] == 'pending')
                                <form action="{{ route('checkout-process') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $transaction['id'] }}">
                                    <input type="hidden" name="product_id"
                                    value="{{ $transaction['product']['id'] }}">
                                    <input type="hidden" name="price"
                                    value="{{ $transaction['product']['price'] }}">
                                    <button type="button" class="btn btn-primary btn-sm" id="pay-button">Bayar</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada transaksi</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@section('scripts')
<!-- <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script> -->
<script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

<script type="text/javascript">
  document.getElementById('pay-button').onclick = function(){

        // SnapToken acquired from previous step
    snap.pay('{{ $transaction->snap_token }}', {
          // Optional
      onSuccess: function(result){

        window.location.href = '{{ route('success', $transaction->id) }}';
    },
          // Optional
    onPending: function(result){
            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
    },
          // Optional
    onError: function(result){
            /* You may add your own js here, this is just example */ document.getElementById('result-json').innerHTML += JSON.stringify(result, null, 2);
    }
});
};
</script>

@endsection
