<?php

namespace App\Http\Controllers;

use App\Models\Items;
use Illuminate\Http\Request;

class ItemsController extends Controller
{
    public function addItemView(){
        return view('add-item');
    }

    public function updateItemView(int $id){
        $item = Items::findOrFail($id);
        return view('update-item', compact('item')) ;
    }

    //request adalah sebuah objek (punya properties & method)
    public function addItem(Request $request){
        //dd($request->all())
        Items::create([
            //nama kolom tabel => value dari request
            'name' => $request->name,
            'description' => $request->description,
            'stock' => $request->stock
        ]);

        // return back(); //biar abis jalanin fungsi langsung balik ke lokasi sebelumnya
        return redirect()->route('list.item');
    }

    public function updateItem(Request $request, int $id){
        $item = Items::findOrFail($id);
        $item->update([
            'name' => $request->name,
            'description' => $request->description,
            'stock' => $request->stock
        ]);
        return redirect()->route('list.item');
    }

    public function deleteItem(int $id){
        $item = Items::findOrFail($id);
        $item->delete();

        return back();
    }



    public function getItems(){

        $items = Items::all();

        return view('all-item', compact('items'));

    }
}
