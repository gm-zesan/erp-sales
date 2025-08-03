<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Requests\UpdateSaleRequest;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SaleService;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    protected $saleService;

    public function __construct(SaleService $saleService)
    {
        $this->saleService = $saleService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Sale::with('saleItems', 'customer');

        if ($request->filled('customer_name')) {
            $query->whereHas('customer', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->customer_name . '%');
            });
        }

        // Filter by product name
        if ($request->filled('product_name')) {
            $query->whereHas('saleItems.product', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->product_name . '%');
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('sale_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('sale_date', '<=', $request->date_to);
        }

        $sales = $query->orderBy('sale_date', 'desc')->paginate(10);
        return view('admin.sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::all();
        return view('admin.sales.create', compact('products', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSaleRequest $request)
    {
        $this->saleService->createSale($request->validated());
        return redirect()->route('sales.index')->with('success', 'Sale created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $sale = Sale::with('saleItems')->findOrFail($id);
        $products = Product::all();
        $customers = Customer::all();
        return view('admin.sales.edit', compact('sale', 'products', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSaleRequest $request, $id)
    {
        $sale = Sale::findOrFail($id);
        $this->saleService->updateSale($sale, $request->validated());
        return redirect()->route('sales.index')->with('success', 'Sale updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);
        $this->saleService->deleteSale($sale);
        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully.');
    }


    public function trash(Request $request)
    {
        $deleteSales = Sale::onlyTrashed()->with(['saleItems' => function ($q) {
            $q->withTrashed()->with('product');
        }])->get();

        if ($request->ajax()) {
            return DataTables::of($deleteSales)
                ->addIndexColumn()
                ->addColumn('items_list', function ($sale) {
                    $items = $sale->saleItems->map(function ($item) {
                        return "Product: {$item->product->name} (Qty: {$item->quantity})";
                    })->implode('<br>');
                    return $items;
                })
                ->addColumn('action-btn', function ($row) {
                    return $row->id;
                })
                ->rawColumns(['items_list', 'action-btn'])
                ->make(true);
        }
        return view('admin.sales.trash');
    }

    public function restoreAll()
    {
        Sale::onlyTrashed()->restore();
        return redirect()->route('sales.trash')->with('success', 'All sales restored successfully.');
    }

    public function restore($id)
    {
        $sale = Sale::onlyTrashed()->findOrFail($id);
        $sale->restore();

        return redirect()->route('sales.trash')->with('success', 'Sale restored successfully.');
    }

    public function forceDelete($id)
    {
        DB::transaction(function () use ($id) {
            $sale = Sale::onlyTrashed()->with('saleItems')->findOrFail($id);
            foreach ($sale->saleItems as $item) {
                $item->forceDelete();
            }
            $sale->forceDelete();
        });

        return redirect()->route('sales.trash')->with('success', 'Sale permanently deleted.');
    }


}
