@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-body">

        <h2 class="mb-4 fw-bold">
            📦 Manajemen Pesanan
        </h2>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($orders->count())

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-success">

                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Pengiriman</th>
                            <th>Produk</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>

                    </thead>

                    <tbody>

                    @foreach($orders as $order)

                        <tr>

                            <td>
                                #{{ $order->id }}
                            </td>

                            <td>
                                {{ $order->user->name ?? '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($order->total_price,0,',','.') }}
                            </td>

                            <td>

                                @if($order->payment_status == 'paid')

                                    <span class="badge bg-success">
                                        Sudah Dibayar
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark">
                                        Pending
                                    </span>

                                @endif

                            </td>

                            <td>

                                @if($order->shipping_status == 'pending')

                                    <span class="badge bg-secondary">
                                        Pending
                                    </span>

                                @elseif($order->shipping_status == 'processing')

                                    <span class="badge bg-info">
                                        Diproses
                                    </span>

                                @elseif($order->shipping_status == 'shipped')

                                    <span class="badge bg-primary">
                                        Dikirim
                                    </span>

                                @elseif($order->shipping_status == 'completed')

                                    <span class="badge bg-success">
                                        Selesai
                                    </span>

                                @endif

                            </td>

                            <td>

                                <ul class="mb-0">

                                    @foreach($order->items as $item)

                                        <li>
                                            {{ $item->product->name ?? '-' }}
                                            ({{ $item->qty }}x)
                                        </li>

                                    @endforeach

                                </ul>

                            </td>

                            <td>
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>

                                @if($order->payment_status == 'paid')

                                    <form action="{{ route('admin.orders.update',$order) }}"
                                          method="POST">

                                        @csrf
                                        @method('PUT')

                                        <select
                                            name="shipping_status"
                                            class="form-select form-select-sm mb-2">

                                            <option value="pending"
                                                {{ $order->shipping_status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="processing"
                                                {{ $order->shipping_status == 'processing' ? 'selected' : '' }}>
                                                Diproses
                                            </option>

                                            <option value="shipped"
                                                {{ $order->shipping_status == 'shipped' ? 'selected' : '' }}>
                                                Dikirim
                                            </option>

                                            <option value="completed"
                                                {{ $order->shipping_status == 'completed' ? 'selected' : '' }}>
                                                Selesai
                                            </option>

                                        </select>

                                        <button class="btn btn-success btn-sm w-100">
                                            Simpan
                                        </button>

                                    </form>

                                @else

                                    <span class="text-danger">
                                        Menunggu Pembayaran
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="alert alert-info">
                Belum ada pesanan masuk.
            </div>

        @endif

    </div>
</div>

@endsection