<h1>Lịch sử đơn hàng</h1>

@foreach($orders as $order)

    <hr>
    <h2>Order #{{$order->id}}</h2>

    <p> Tổng: {{$order->total_price}}</p>

    <p> Status: {{$order->status}}</p>

    <table border="3">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Ảnh</th>
                <th>SL</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach( $order->items as $item)
                <tr>
                    <td> {{ $item->product->product_name}}</td>
                    <td>
                        <img src="/images/{{$item->product->image_url}}" width="100">
                    </td>

                    <td>{{$item->quantity}}</td>

                    <td> {{$item->subtotal}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endforeach