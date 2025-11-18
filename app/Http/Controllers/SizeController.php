<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Size;

class SizeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sizes = Size::all();
        return view('admins.size.index',compact('sizes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('admins.size.form');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $sizes = explode(',',$request->size);
         $sizeArray = new Size;
      $sizeArray->size = json_encode($sizes);
      $sizeArray->save();
       return redirect()->route('sizes.index')->with('success', 'sizes successfully created.');
    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // $units = Unit::findOrFail($id);
        // return view('admins.unit.view', compact('units'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
         $sizes = Size::findOrFail($id);
        return view('admins.size.form', compact('sizes'));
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
         $sizes = Size::findOrFail($id);

    
    $sizes->size = $request->input('size');
     $sizes->save();

    return redirect()->route('sizes.index')->with('success', 'sizes successfully updated.');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
         $sizes = Size::findOrFail($id);

        $sizes->delete();

        return redirect()->route('sizes.index')  ->with('success', 'sizes successfully deleted.');
    }
     public function change_status(Size $size)
    {
        if($size->status==1)
        {
            $size->update(['status'=>0]);
        }
        else{
            $size->update(['status'=>1]);
        }
        return redirect()->back()->with('massage','status changed');
               
    
    }
}
