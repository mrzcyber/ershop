<?php

namespace App\Http\Controllers\ershop;

use App\Http\Controllers\Controller;
use App\Models\produk as ModelsProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class produk extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function produk(){

        if(request('search')){
            $data = ModelsProduk::where('title','like','%'.request('search').'%')->get();
        }
        else{
            $data = ModelsProduk::get(); 
        }
        return view('product',compact('data'));
    }

    public function index()
    {
        if(request('search')){
        $data = ModelsProduk::where('title','like','%'.request('search').'%')->get();
        }
        else{
         $data = ModelsProduk::get();   
        }
       
        return view('dashboard',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('componen.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'deskripsi'=>'required',
            'price'=>'required',
            'image'=>'required'
        ]);
        
        $path=null;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('images','public');
        }

        $data =[
            'title' => $request->input('title'),
            'description' => $request->input('deskripsi'),
            'price' => $request->input('price'),
            'image' => $path

        ];
    
        ModelsProduk::create($data);
        return redirect()->route('dashboard')->with('produk berhasil di tambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = ModelsProduk::find($id);
        if(!$data){
            return redirect('/dashboard');
        }
        return view('componen.edit',['item'=>$data]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
            'title'=>'required',
            'deskripsi'=>'required',
            'price'=>'required',
        ]);

        $image = ModelsProduk::select('image')->where('id',$id)->first();

        $path = $image->image;
        if($request->hasFile('image')){
            $path = $request->file('image')->store('iamges','public');
            if(Storage::disk('public')->exists($image->image)){
                Storage::disk('public')->delete($image->image);
            }
        }

        $data = [
              'title' => $request->input('title'),
            'description' => $request->input('deskripsi'),
            'price' => $request->input('price'),
            'image' => $path
        ];
        ModelsProduk::where('id',$id)->update($data);
        return redirect()->route('dashboard')->with('produk berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
            $getdata = ModelsProduk::select('image')->where('id',$id)->first();
             if (Storage::disk('public')->exists($getdata->image)) {
                Storage::disk('public')->delete($getdata->image);
                    }
        ModelsProduk::where('id',$id)->delete();
        
             return redirect()->route('dashboard')->with('succes','data berhasil di hapus');
    }
}
