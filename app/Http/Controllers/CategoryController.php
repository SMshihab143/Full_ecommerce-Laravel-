<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
//     public function __construct()
// {
//     $this->middleware('admin.auth');
// }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $categories = Category::all();
        return view('admins.category.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admins.category.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $category = new Category;
       $category->id = $request->category;
       $category->name = $request->name;
       $category->description = $request->description;
       if ($request->hasFile('image')) {
            $category->image = $request->file('image')->store('category', 'public');
        }

    //    if($request->hasfile('image'))
    //    {
    //     $file = $request->file('image');
    //     $extension = $file->getClientOriginalExtension();
    //     $filename = time().'.'.$extension;
    //     $file->move('category',$filename);
    //     $category->image = $filename;
    //    }

       $category->save();
       return redirect()->route('categories.index')->with('success', 'Category successfully created.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $category = Category::findOrFail($id);
        return view('admins.category.view', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
             $category = Category::findOrFail($id);
        return view('admins.category.form', compact('category'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    

public function update(Request $request, $id)
{
    
    $category = Category::findOrFail($id);

    
    $category->name = $request->input('name');
    $category->description = $request->input('description');

    if ($request->hasFile('image')) {
        
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }
        $category->image = $request->file('image')->store('category', 'public');
    }

    
    $category->save();

    return redirect()->route('categories.index')->with('success', 'Category successfully updated.');
}


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()->route('categories.index')  ->with('success', 'Category successfully deleted.');
    }

     public function change_status(Category $category)
    {
        if($category->status==1)
        {
            $category->update(['status'=> 0]);
        }
        else{
            $category->update(['status'=> 1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    }
    
    
}
