<h2>Edit san pham</h2>
<form action="/edit_submit/{{$lst_edit->id}}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="text" name="name" value="{{$lst_edit->product_name}}"><br>
    <input type="text" name="brand" value="{{$lst_edit->brand}}"><br>
    <input type="text" name="mota" value="{{$lst_edit->description}}"><br>
    <input type="number" name="gia" value="{{$lst_edit->price}}"><br>
    <input type="file" name="image" value="{{$lst_edit->image_url}}"><br>
    <select name="status"><br>
        <option value="Available">Available</option>
        <option value="Outstock">Out Stock</option>
        <option value="Hidden">Hidden</option>
    </select>
    <input type="number" name="cate_id" value="{{$lst_edit->category_id}}"><br>
    <button type="submit">Update</button>
</form>