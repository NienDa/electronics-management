<h2>Thêm sản phẩm</h2>
<form method="POST" action="/addsp" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" placeholder="Thêm sp"><br>
    @error('name')
        <p>{{$message}}</p>
    @enderror
    <input type="text" name="brand" placeholder="brand"><br>
    @error('brand')
        <p>{{$message}}</p>
    @enderror
    <input type="text" name="description" placeholder="mo ta"><br>
    @error('description')
        <p>{{$message}}</p>
    @enderror
    <input type="number" name="price" placeholder="Gia"><br>
    @error('price')
        <p>{{$message}}</p>
    @enderror
    <input type="file" name="image"><br>
    @error('image')
        <p>{{$message}}</p>
    @enderror
    <select name="status">
        <option value="Available">Available</option>
        <option value="Outstock">Stock out</option>
        <option value="Hidden">Hidden</option>
    </select>
    @error('status')
        <p>{{$message}}</p>
    @enderror
    <input type="number" name="cate_id" placeholder="Category_ID"><br>
    @error('cate_id')
        <p>{{$message}}</p>
    @enderror
    <button type="submit">Gửi</button>
</form>