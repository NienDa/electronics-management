<html>
    <h2>Edit</h2>
    <form action="/categories/edit_submit/{{$cate->id}}" method="POST">
        <input type="text" name="name", value="{{$cate->category_name}}">
        <button type="submit">Edit</button>
    </form>
</html>