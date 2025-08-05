<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // public function __construct()
    // {
    //     return $this->middleware('auth');
    // }
    //
    public function All_cat()
    {
        // Logic to retrieve categories and return a view
        // $categories = DB::table('categories')->latest()->paginate(5);
        // $categories = DB::table('categories')->join('users','categories.user_id','users.id')->select('categories.*','users.name')->latest()->paginate(5);
        $categories = Category::latest()->paginate(5);
        $trashedCategories = Category::onlyTrashed()->latest()->paginate(5);
        return view('admin/categories/categories', compact('trashedCategories', 'categories'));
    }

    public function store(Request $request)
    {
        $validateData = $request->validate(
            [
                'category_name' => 'required|unique:categories|min:2',
            ],
            [
                'category_name.required' => 'Category name is required',
                'category_name.unique' => 'Category name must be unique',
                'category_name.min' => 'Category name must be at least 2 characters',
            ]
        );

        // Category::insert([
        //     'category_name' => $request->category_name,
        //     "user_id" => Auth::user()->id,
        //     'created_at' => now(),
        // ]);

        $data = array();
        $data['category_name'] = $request->category_name;
        $data['user_id'] = Auth::user()->id;
        $data['created_at'] = now();

        DB::table('categories')->insert($data);

        return redirect()->back()->with('message', 'Category added successfully');
    }

    public function edit($id)
    {
        // $category = Category::findOrFail($id);
        $category = DB::table('categories')->where('id', $id)->first();
        return view('admin/categories/edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        // Category::findOrFail($id)->update([
        //     'category_name' => $request->category_name,
        //     'user_id' => Auth::user()->id,
        //     'updated_at' => now(),
        // ]);

        $data = array();
        $data['category_name'] = $request->category_name;
        $data['user_id'] = Auth::user()->id;
        $data['updated_at'] = now();

        DB::table('categories')->where('id', $id)->update($data);
        return redirect()->route('categories')->with('message', 'Category updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $delete = Category::findOrFail($id)->delete();
        return redirect()->route('categories')->with('message', 'Category soft deleted successfully');
    }

    public function pdestroy(Request $request, $id)
    {
        $delete = Category::withTrashed()->find($id)->forceDelete();
        return redirect()->route('categories')->with('message', 'Category soft deleted successfully');
    }

    public function restore(Request $request, $id)
    {
        $delete = Category::onlyTrashed()->find($id)->restore();
        return redirect()->route('categories')->with('restore_message', 'Category restored successfully');
    }
}
