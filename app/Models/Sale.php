<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;


class Sale extends Model
{
    protected $fillable = ['product_name', 'quantity', 'price'];


    protected static function booted()
    {
        // Memicu fungsi saat data baru berhasil disimpan (C - Create)
        static::created(function ($sale) {
            ActivityLog::create([
                'user_name' => Auth::user()->name ?? 'Sistem/Guest',
                'action' => 'TAMBAH DATA',
                'details' => "Menambahkan produk baru: {$sale->product_name} sebanyak {$sale->quantity} pcs dengan harga Rp " . number_format($sale->price, 0, ',', '.'),
            ]);
        });


        // Memicu fungsi saat data diperbarui (U - Update)
        static::updating(function ($sale) {
            // Mengambil data lama sebelum disimpan ke database
            $namaLama = $sale->getOriginal('product_name');
            $qtyLama = $sale->getOriginal('quantity');
            $hargaLama = $sale->getOriginal('price');


            ActivityLog::create([
                'user_name' => Auth::user()->name ?? 'Sistem/Guest',
                'action' => 'UBAH DATA',
                'details' => "Mengubah {$namaLama} (Qty: {$qtyLama}, Harga: Rp " . number_format($hargaLama, 0, ',', '.') . ") menjadi {$sale->product_name} (Qty: {$sale->quantity}, Harga: Rp " . number_format($sale->price, 0, ',', '.') . ").",
            ]);
        });


        // Memicu fungsi saat data berhasil dihapus (DELETE)
        static::deleted(function ($sale) {
            ActivityLog::create([
                'user_name' => Auth::user()->name ?? 'Sistem/Guest',
                'action' => 'HAPUS DATA',
                // Kita catat data terakhir sebelum barang tersebut hilang dari tabel
                'details' => "Menghapus transaksi produk: {$sale->product_name} (Qty: {$sale->quantity}, Harga: Rp " . number_format($sale->price, 0, ',', '.') . ").",
            ]);
        });
    }
}

