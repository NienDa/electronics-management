<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function list()
    {
        $list = Product::all();
        return view('product', ['list_sp' => $list]);
    }
    //add
    public function add()
    {
        return view('pd_add');
    }
    //add-post
    public function add_sp(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:30',
            'brand' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:png,jpg|max:5000',
            'description' => 'required|min:3',
            'status' => 'required|in:Available,Outstock,Hidden',
            'cate_id' => 'required|exists:categories,id'
        ]);
        //thêm ảnh
        $image = $request->file('image');
        $originalName = pathinfo(
            $image->getClientOriginalName(),
            PATHINFO_FILENAME
        );
        $extension = $image->getClientOriginalExtension();
        $imageName = $originalName . '.' . $extension;
        $path = public_path('images/' . $imageName);
        $count = 1;
        while (file_exists($path)) {
            $imageName =
                $originalName .
                '(' . $count . ').' .
                $extension;
            $path =
                public_path('images/' . $imageName);
            $count++;
        }
        $image->move(
            public_path('images'),
            $imageName
        );

        Product::create([
            'product_name' => $request->name,
            'brand' => $request->brand,
            'description' => $request->description,
            'price' => $request->price,
            'image_url' => $imageName,
            'status' => $request->status,
            'category_id' => $request->cate_id
        ]);
        return redirect('products');
    }
    //delete sp
    public function del($id)
    {
        Product::find($id)->delete();
        return redirect('products');
    }
    //edit
    public function edit($id)
    {
        $product_edit = Product::find($id);
        return view('pd_edit', ['lst_edit' => $product_edit]);
    }
    public function edit_submit(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3',
            'brand' => 'required',
            'mota' => 'required',
            'gia' => 'required|numeric',
            'image' => 'nullable|image|mimes:png,jpg|max:5000',
            'cate_id' => 'required|exists:categories,id'
        ]);
        $product = Product::find($id);
        $imageName = $product->image_url;
        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $count = 1;

            $ima = pathinfo(($image->getClientOriginalName()), PATHINFO_FILENAME);
            $ge = $image->extension();
            $imageName = $ima . '.' . $ge;

            $path = public_path('images/' . $imageName);

            while (file_exists($path)) {
                $imageName = $ima . '(' . $count . ').' . $ge;
                $path = public_path('images/' . $imageName);
                $count++;
            }
            $image->move(public_path('images/'), $imageName);
        }
        $product = Product::find($id);
        $product->product_name = $request->name;
        $product->brand = $request->brand;
        $product->description = $request->mota;
        $product->price = $request->gia;
        $product->image_url = $imageName;
        $product->status = $request->status;
        $product->category_id = $request->cate_id;
        $product->save();
        return redirect('products');
    }
    public function findName(Request $request)
    {
        $key = $request->keyword;
        $product = Product::query()->where(
            'product_name',
            'like',
            '%' . $key . '%'
        )->get();
        return View('product', ['list_sp' => $product]);
    }
}
