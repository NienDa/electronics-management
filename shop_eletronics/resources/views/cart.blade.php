<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <table border="3" cellpadding=3>
        <thead>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Số lượng</th>
            <th>Tổng</th>
            <th>Action</th>
        </thead>
        <tbody>
            @php
                $tong=0;
            @endphp
            @foreach ($items as $i)
                @php
                    $pd_total=$i->product->price*$i->quantity;
                    $tong+=$pd_total;
                @endphp

                <tr>
                    <td>
                        <img src="/images/{{$i->product->image_url}}" width="200">
                    </td>
                    <td>
                        {{$i->product->product_name}}
                    </td>
                    <td>
                        {{$i->product->price}}
                    </td>
                    <td>
                        <a href="/cart/inc/{{$i->id}}">+</a>
                        {{$i->quantity}}
                        <a href="/cart/dec/{{$i->id}}">-</a>
                    </td>
                    <td>{{$pd_total}}</td>
                    <td>
                        <a href="/cart/del/{{$i->id}}">Xoá</a>
                    </td>
                </tr>                
            @endforeach

        </tbody>
    </table> 
   <h2>Tổng là {{$tong}}</h2>
   <div>
    <button type="submit"><a href="/checkout">Thanh toán</a></button>
   </div>
</body>
</html>