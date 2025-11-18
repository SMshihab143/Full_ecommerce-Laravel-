<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;


class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         $brands = Brand::all();
        return view('admins.brand.index',compact('brands'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admins.brand.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $brands = new Brand;
      $brands->id = $request->category;
      $brands->name = $request->name;
      $brands->description = $request->description;

      $brands->save();
       return redirect()->route('barnds.index')->with('success', 'Brand successfully created.');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $brands = Brand::findOrFail($id);
        return view('admins.brand.view', compact('brands'));
    
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $brands = Brand::findOrFail($id);
        return view('admins.brand.form', compact('brands'));
        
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
         
    $brands = Brand::findOrFail($id);

    
    $brands->name = $request->input('name');
    $brands->description = $request->input('description');
     $brands->save();

    return redirect()->route('brands.index')->with('success', 'Brands successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
                $brands = Category::findOrFail($id);

        $brands->delete();

        return redirect()->route('brands.index')  ->with('success', 'Brand successfully deleted.');
    }
     public function change_status(Brand $brand)
    {
        if($brand->status==1)
        {
            $brand->update(['status'=>0]);
        }
        else{
            $brand->update(['status'=>1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    }
}
