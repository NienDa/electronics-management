<html>
    <h2>
        Danh sách thể loại   
    </h2>
    <a  href="/categories/add" >Them the loai</a>
    <a class="nav-link" href="/manage">Quay lai</a>
    <form action="/categories/find" method="GET">
        <input type="text" name="keyword" placeholder="find....">
        <button type="submit">Find</button>
    </form>
    <table border="3" cellpadding=3>
        <thead>
            <th>ID</th>
            <th>Ten the loai</th>
            <th>Actions</th>
        </thead>
        <tbody>
            @foreach ($lst_cate as $item)
             <tr>
                <td>{{$item->id}}</td>
                <td>{{$item->category_name}}</td>
                <td>
                    <a href="/categories/del/{{$item->id}}">Xoa</a>
                    <a href="/categories/edit/{{$item->id}}">Edit</a>
                </td>
            </tr>   
            @endforeach
            
        </tbody>
    </table>
</html>