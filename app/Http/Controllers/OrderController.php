<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Gudang;
use App\Models\Tinta;
use App\Models\TintaUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\OrdersImport;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'tintaUsages.tinta']);

        if ($request->has('customer_id') && $request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('order_date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('order_date', '<=', $request->end_date);
        }

        $orders = $query->latest('order_date')->paginate(10);
        $customers = Customer::all();

        return view('orders.index', compact('orders', 'customers'));
    }

    public function create()
    {
        $customers = Customer::all();
        $gudangs = Gudang::where('qty', '>', 0)->get();
        $tintas = Tinta::where('stok_ml', '>', 0)->get();
        return view('orders.create', compact('customers', 'gudangs', 'tintas'));
    }

    public function store(Request $request)
    {
        $validated = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'gudang_id' => 'required|exists:gudangs,id',
            'order_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
            'tintas' => 'nullable|array',
            'tintas.*.tinta_id' => 'required|exists:tintas,id',
            'tintas.*.ml_used' => 'required|integer|min:1',
        ])->validate();

        DB::beginTransaction();
        try {
            // Get gudang item
            $gudang = Gudang::findOrFail($validated['gudang_id']);

            // Check stock availability
            if ($gudang->qty < $validated['quantity']) {
                return redirect()->back()->withInput()->with('error', 'Stok tidak cukup di gudang. Tersedia: ' . $gudang->qty);
            }

            // Set product details from gudang
            $validated['product_type'] = $gudang->product_type;
            $validated['bahan'] = $gudang->bahan;
            $validated['color'] = $gudang->color;
            $validated['size'] = $gudang->size;
            $validated['category'] = $gudang->category;

            // Create order
            $order = Order::create($validated);

            // Decrease gudang stock
            $gudang->decreaseQty((int) $validated['quantity']);

            // Handle multiple tinta usage if provided
            if (!empty($validated['tintas']) && is_array($validated['tintas'])) {
                foreach ($validated['tintas'] as $tintaData) {
                    if (empty($tintaData['tinta_id']) || empty($tintaData['ml_used'])) {
                        continue;
                    }

                    $tinta = Tinta::findOrFail($tintaData['tinta_id']);

                    // Check tinta stock
                    if ($tinta->stok_ml < $tintaData['ml_used']) {
                        DB::rollBack();
                        return redirect()->back()->withInput()->with('error', 'Stok tinta ' . $tinta->nama_tinta . ' tidak cukup. Tersedia: ' . $tinta->stok_ml . ' ml');
                    }

                    // Create tinta usage record
                    TintaUsage::create([
                        'tinta_id' => $tinta->id,
                        'order_id' => $order->id,
                        'ml_used' => $tintaData['ml_used'],
                        'harga_per_ml' => $tinta->harga_per_ml,
                        'total_harga' => $tintaData['ml_used'] * $tinta->harga_per_ml,
                    ]);

                    // Decrease tinta stock
                    $tinta->stok_ml -= $tintaData['ml_used'];
                    $tinta->save();
                }
            }

            DB::commit();
            return redirect()->route('orders.index')->with('success', 'Pesanan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $customers = Customer::all();
        
        return view('orders.edit', [
            'order' => $order,
            'customers' => $customers
        ]);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'customer_id' => 'required|exists:customers,id',
            'order_date' => 'required|date',
            'product_type' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0',
        ])->validate();

        $order->update($validated);

        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil diubah!');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Pesanan berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv'
        ])->validate();
        $file = $request->file('file');
        try {
            Excel::import(new OrdersImport(), $file);
        } catch (\Exception $e) {
            throw $e;
            // return redirect()->route('orders.index')->with('error', 'Import gagal: ' . $e->getMessage());
        }

        return redirect()->route('orders.index')->with('success', 'Data berhasil diimport!');
    }
}
