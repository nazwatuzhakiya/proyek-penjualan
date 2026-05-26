<?php


namespace App\Http\Controllers;


use App\Models\Sale;
use Illuminate\Http\Request;


class SalesController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required',
            'quantity' => 'required|integer',
            'price' => 'required|integer',
        ]);


        Sale::create($request->all());


        //return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan!');
        return redirect()->route('dashboard')->with('success', 'Transaksi berhasil ditambahkan!');
    }


    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);
        $sale->update($request->all());


        return redirect()->back()->with('success', 'Transaksi berhasil diperbarui!');
    }


    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);
        $sale->delete(); // Ini akan memicu event static::deleted di Model


        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }
}

