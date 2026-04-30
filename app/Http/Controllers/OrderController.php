<?php
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function create($id)
    {
        $product = Product::findOrFail($id);
        return view('order', compact('product'));
    }

    public function store(Request $request)
    {
        Order::create([
            'nama_pembeli' => $request->nama,
            'jumlah' => $request->jumlah,
            'product_id' => $request->product_id
        ]);

        return redirect('/');
    }
}