<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;

class SubCategoryController extends Controller
{
//     public function __construct()
// {
//     $this->middleware('admin.auth');
// }

    public function index()
    {
        $subcategories = SubCategory::with('category')->orderBy('id','desc')->get();
        return view('admins.subcategory.index', compact('subcategories'));
    }

    public function create()
    {
        // Only need categories for the create form
        $categories = Category::all();
        return view('admins.subcategory.form', compact('categories'));
    }

    public function store(Request $request)
    {
       $subcategory = new SubCategory;
       $subcategory->id = $request->subcategory;
       $subcategory->name = $request->name;
       $subcategory->cat_id =$request->cat_id;
       $subcategory->description = $request->description;
    $subcategory->save();
       return redirect()->route('sub-categories.index')->with('success', 'SubCategory successfully created.');
    }

    



    public function show($id)
    {
        
        $subcategory = SubCategory::with('category')->findOrFail($id);
        return view('admins.subcategory.view', compact('subcategory'));
    }

    public function edit($id)
    {
        
        $subcategory = SubCategory::findOrFail($id);
        $categories  = Category::all();
        return view('admins.subcategory.form', compact('categories', 'subcategory'));
    }

   public function update(Request $request, $id)
{
    $subcategory = SubCategory::findOrFail($id);

    $subcategory->name = $request->input('name');
    $subcategory->description = $request->input('description');
    
    
    

    $subcategory->save();

    return redirect()->route('sub-categories.index')
                     ->with('success', 'SubCategory successfully updated.');
}


    public function destroy($id)
    {
        $sub = SubCategory::findOrFail($id);
        $sub->delete();

        return redirect()->route('sub-categories.index')->with('success', 'SubCategory successfully deleted.');
    }

     public function change_status(SubCategory $subcategory)
    {
        if($subcategory->status==1)
        {
            $subcasubcategorytegories->update(['status'=>0]);
        }
        else{
            $subcategory->update(['status'=>1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    }
}
