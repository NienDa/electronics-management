<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function list()
    {
        $cates = Category::all();
        return view('categories', ['lst_cate' => $cates]);
    }
    //add
    public function add()
    {
        return view('cate_add');
    }
    public function add_submit(Request $request)
    {
        $request->validate(
            [
                'name' => 'required',
            ]
        );
        Category::create([
            'category_name' => $request->name
        ]);

        return redirect('categories');
    }
    //edit
    public function edit($id)
    {
        $cate = Category::query()->find($id);
        return view('cate_edit', ['cate' => $cate]);
    }
    public function edit_submit(Request $request, $id)
    {
        $cate = Category::query()->find($id);
        $cate->category_name = $request->name;
        $cate->save();
        return redirect('categories');
    }
    //delete
    public function del($id)
    {
        Category::query()->find($id)->delete();
        return redirect('categories');
    }
    //find by name
    public function find(Request $request){
        $key=$request->keyword;
        $cate=Category::query()->where('category_name','like','%'.$key.'%')->get();
        return view('categories',['lst_cate'=>$cate]);
    } 
}
