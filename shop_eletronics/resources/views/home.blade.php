<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="{{asset('bootstrap/css/bootstrap.min.css')}}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-success" href="/">MyStore</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/products">Sản phẩm</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    
                    <form action="/find" method="GET" class="d-flex align-items-center mb-0">
                        <div class="input-group input-group-sm">
                            <input type="text" name="keyword" class="form-control" placeholder="Tìm kiếm...">
                            <button class="btn btn-success" type="submit">Tìm</button>
                        </div>
                    </form>

                    <div class="d-flex gap-2">
                        <div>
                           @php
                                use App\Models\Cart;
                                $sl = 0;
                                if(session('user_id')){
                                $cart = Cart::query()->where('user_id', session('user_id'))
                                ->with('items')->first();
                                if($cart){
                                    foreach( $cart->items  as $item){
                                        $sl +=$item->quantity;}
                                }
                                }
                            @endphp
                            
                            <a href="/cart">Giỏ hàng{{$sl}}</a>
                        </div>
                        @if(session('user_id'))
                            <a href="/logout" class="btn btn-sm btn-outline-danger">Đăng xuất</a>
                        @else
                            <a href="/login" class="btn btn-sm btn-outline-light">Đăng nhập</a>
                            <a href="/register" class="btn btn-sm btn-success">Đăng ký</a>
                        @endif
                    </div>

                </div>

            </div>
        </div>
    </nav>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
            @foreach ($list_sp as $item)
                @if($item->status !== 'Hidden')
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 position-relative">
                            
                            @if($item->status == 'Outstock')
                                <span class="position-absolute top-0 start-0 m-2 badge bg-warning text-dark">Hết hàng</span>
                            @endif

                            <img src="/images/{{ $item->image_url }}" class="card-img-top product-img">
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-bold text-dark text-truncate" title="{{ $item->product_name }}">
                                    {{ $item->product_name }}
                                </h5>
                                <p class="card-text text-muted small text-truncate-2 mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 40px;">
                                    {{ $item->description }}
                                </p>
                                
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <span class="text-danger fw-bold fs-5">
                                        {{ number_format($item->price, 0, ',', '.') }} đ
                                    </span>
                                    <span class="badge bg-light text-dark border">{{ $item->brand }}</span>
                                </div>
                            </div>

                            <div class="card-footer bg-transparent border-top-0 pb-3">
                                <button class="btn btn-sm fw-semibold" {{ $item->status == 'Outstock' ? 'disabled' : '' }}>
                                    <a href="/cart/add/{{$item->id}}"  class="btn btn-primary">
                                        Thêm giỏ hàng
                                    </a>
                                </button>
                            </div>

                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>