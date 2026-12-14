<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // 1. Tampilkan Halaman Kasir (Menu & Keranjang)
    public function index()
    {
        $menus = Menu::all();
        // Ambil data keranjang dari Session, kalau kosong kasih array kosong
        $cart = session()->get('cart', []); 
        
        // Hitung Total Bayar
        $total_price = 0;
        foreach($cart as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        return view('kasir.dashboard', compact('menus', 'cart', 'total_price'));
    }

    // 2. Tambah Menu ke Keranjang (Session)
    public function addToCart($id)
    {
        $menu = Menu::find($id);
        $cart = session()->get('cart', []);

        // Jika menu sudah ada di keranjang, tambah jumlahnya
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Jika belum ada, masukkan data baru
            $cart[$id] = [
                "name" => $menu->name,
                "quantity" => 1,
                "price" => $menu->price,
                "image" => $menu->image
            ];
        }

        // Simpan kembali ke session
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Menu ditambahkan ke keranjang!');
    }

    // 3. Kurangi Menu dari Keranjang (FUNGSI BARU YANG BENAR)
    public function decreaseCart($id)
    {
        $cart = session()->get('cart');

        if(isset($cart[$id])) {
            // Jika jumlah lebih dari 1, kurangi 1
            if($cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            } else {
                // Jika sisa 1 dan dikurangi, hapus dari keranjang
                unset($cart[$id]);
            }
            
            session()->put('cart', $cart);
        }

        return redirect()->back();
    }

    // 4. Proses Checkout (Simpan ke Database)
    public function store(Request $request)
    {
        $cart = session()->get('cart');
        
        // Cek apakah keranjang kosong
        if(!$cart) {
            return redirect()->back()->with('error', 'Keranjang masih kosong!');
        }

        // Hitung Total Akhir
        $total_price = 0;
        foreach($cart as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }

        // Gunakan Database Transaction biar aman (Kalau gagal, semua batal)
        DB::transaction(function() use ($request, $cart, $total_price) {
            // A. Simpan Data Transaksi (Kepala Struk)
            $transaction = Transaction::create([
                'user_id' => Auth::id(), // Siapa kasirnya
                'customer_name' => $request->customer_name,
                'invoice_code' => 'TRX-' . time(), // Kode unik otomatis
                'total_price' => $total_price,
                'status' => 'paid'
            ]);

            // B. Simpan Detail Pesanan & Kurangi Stok
            foreach($cart as $id => $details) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'menu_id' => $id,
                    'quantity' => $details['quantity'],
                    'unit_price' => $details['price'],
                    'subtotal' => $details['price'] * $details['quantity']
                ]);

                // Kurangi Stok Menu
                $menu = Menu::find($id);
                $menu->decrement('stock', $details['quantity']);
            }
        });

        // Hapus Keranjang (Session) setelah berhasil
        session()->forget('cart');

        return redirect()->route('kasir.index')->with('success', 'Transaksi Berhasil Disimpan!');
    }

    // --- FITUR UNTUK ADMIN ---

    // 5. Riwayat Transaksi (Admin)
    public function history(Request $request)
    {
        // Mulai query dasar
        $query = Transaction::with('user');

        // Cek filter yang dipilih user
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc'); // Tanggal Terlama
                    break;
                case 'price_low':
                    $query->orderBy('total_price', 'asc'); // Harga Termurah
                    break;
                case 'price_high':
                    $query->orderBy('total_price', 'desc'); // Harga Termahal
                    break;
                default:
                    $query->orderBy('created_at', 'desc'); // Default: Terbaru
                    break;
            }
        } else {
            // Jika tidak ada filter, default ke yang terbaru
            $query->orderBy('created_at', 'desc');
        }

        // Ambil datanya
        $transactions = $query->get();
        
        return view('admin.transactions.index', compact('transactions'));
    }

    // 6. Detail Transaksi (Lihat Struk)
    public function show($id)
    {
        $transaction = Transaction::with(['user', 'details.menu'])->findOrFail($id);
        return view('admin.transactions.show', compact('transaction'));
    }

    // 7. Dashboard Admin (Statistik & Filter)
    public function dashboard(Request $request)
    {
        // --- STATISTIK (Tetap Hitung Data Hari Ini) ---
        $pendapatanHariIni = Transaction::whereDate('created_at', date('Y-m-d'))->sum('total_price');
        $transaksiHariIni = Transaction::whereDate('created_at', date('Y-m-d'))->count();
        $totalMenu = Menu::count();
        $totalKategori = \App\Models\Category::count(); 

        // --- QUERY TABEL TRANSAKSI TERAKHIR (Dengan Filter) ---
        $query = Transaction::with('user');

        // Cek filter dari dropdown
        if ($request->has('filter')) {
            switch ($request->filter) {
                case 'oldest':
                    $query->orderBy('created_at', 'asc'); // Terlama
                    break;
                case 'price_low':
                    $query->orderBy('total_price', 'asc'); // Termurah
                    break;
                case 'price_high':
                    $query->orderBy('total_price', 'desc'); // Termahal
                    break;
                default:
                    $query->orderBy('created_at', 'desc'); // Default: Terbaru
                    break;
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Ambil 5 data teratas sesuai filter
        $transaksiTerbaru = $query->take(5)->get();

        return view('admin.dashboard', compact(
            'pendapatanHariIni', 
            'transaksiHariIni', 
            'totalMenu', 
            'totalKategori',
            'transaksiTerbaru'
        ));
    }
}