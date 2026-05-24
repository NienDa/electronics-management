<html>
    <h2>Theem the loai</h2>
    <form action="/categories/add_cate" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Them ten">
        @error('name')
            <p>{{$message}}</p>
        @enderror
        <button type="submit">ADD</button>
    </form>
</html>