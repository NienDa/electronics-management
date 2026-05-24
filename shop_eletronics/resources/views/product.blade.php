<h1>Danh sách sản phẩm</h1>
<div>
        <a class="nav-link" href="/manage">Quay lai</a>

    <a href="/add">Thêm sản phẩm</a>
    <form action="/find" method="GET">
        <input type="text" name="keyword" placeholder="find...">
        <button type="submit">Submit</button>
    </form>
    <table border="3" cellpadding=3>
        <thead>
            <th>ID</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Mo ta</th>
            <th>Gia</th>
            <th>Image</th>
            <th>Trang thai</th>
            <th>The loai</th>
            <th>Actions</th>
        </thead>
        <tbody>
            @foreach ($list_sp as $item)

            <tr>
                <td>{{$item->id}}</td>
                <td>{{$item->product_name}}</td>
                <td>{{$item->brand}}</td>
                <td>{{$item->description}}</td>
                <td>{{$item->price}}</td>
                <td>
                    <img src="/images/{{$item->image_url}}" alt="image" width="100">
                </td>
                <td>{{$item->status}}</td>
                <td>{{$item->category->category_name}}</td>
                <td>
                    <a href="/del/{{$item->id}}">Xoa</a>
                    <a href="/edit/{{$item->id}}">Sua</a>          
                </td>
            </tr>
        @endforeach    
        </tbody>
    </table>
</div>