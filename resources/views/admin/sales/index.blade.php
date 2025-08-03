@extends('admin.app')
@section('title') Sales @endsection

@push('custom-style')
    <style>
        .filter-form input{
            height: 30px;
            font-size: 12px;
        }
        .filter-form button {
            height: 30px;
            font-size: 12px;
        }
        #sales-table .actions{
            display: flex;
            gap: 5px;
            align-items: center;
            justify-content: center;
        }
        #sales-table a.btn {
            font-size: 12px;
            padding: 5px 20px;
        }
        #sales-table button.btn {
            font-size: 12px;
            padding: 5px 10px;
        }
    </style>
@endpush

@section('content')
<div class="container-fluid my-3">
    <div class="row">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header table-header">
                    <div class="title-with-breadcrumb">
                        <div class="table-title">Sales</div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Sales</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('sales.trash') }}" class="btn-delete">View Trash <i class="ms-1 ri-delete-bin-2-line"></i></a>
                    <a href="{{ route('sales.create') }}" class="add-new">Create Sale <i class="ms-1 ri-add-line"></i></a>
                </div>


                <div class="container my-3">
                    {{-- Filters --}}
                    <form method="GET" action="{{ route('sales.index') }}" class="mb-3 filter-form">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="customer_name" value="{{ request('customer_name') }}" class="form-control" placeholder="Filter by Customer Name">
                            </div>
                            <div class="col-md-3">
                                <input type="text" name="product_name" value="{{ request('product_name') }}" class="form-control" placeholder="Filter by Product Name">
                            </div>
                            <div class="col-md-4 d-flex">
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control me-2" placeholder="From Date">
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control" placeholder="To Date">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <button type="reset" class="btn btn-secondary ms-2" onclick="window.location.href='{{ route('sales.index') }}'">Reset</button>
                            </div>
                        </div>
                    </form>
                </div>



                <div class="card-body" style="overflow-x: auto">
                    <table class="table dataTable w-100" id="sales-table" style="min-width: 800px;">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Sale Date</th>
                                <th>Products</th>
                                <th>Subtotal</th>
                                <th>Discount</th>
                                <th>VAT</th>
                                <th>Total</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($sales as $sale)
                                <tr>
                                    <td>{{ $sale->id }}</td>
                                    <td>{{ $sale->customer ? $sale->customer->name . ' (' . $sale->customer->email . ')' : 'N/A' }}</td>
                                    <td>{{ $sale->sale_date->format('Y-m-d') }}</td>
                                    <td>
                                        @foreach ($sale->saleItems as $item)
                                            {{ $item->product->name }} (Qty: {{ $item->quantity }})<br>
                                        @endforeach
                                    </td>
                                    <td>{{ number_format($sale->subtotal, 2) }}</td>
                                    <td>{{ number_format($sale->discount, 2) }}</td>
                                    <td>{{ number_format($sale->vat, 2) }}</td>
                                    <td>{{ number_format($sale->total, 2) }}</td>
                                    <td>
                                        <div class="actions">

                                            {{-- note modal button --}}
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#noteModal{{ $sale->id }}">Notes</button>


                                            <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                            <form action="{{ route('sales.destroy', $sale->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure to delete this sale?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Note Modal --}}
                                <div class="modal fade" id="noteModal{{ $sale->id }}" tabindex="-1" aria-labelledby="noteModalLabel{{ $sale->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="noteModalLabel{{ $sale->id }}">Notes for Sale #{{ $sale->id }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <form action="{{ route('notes.store') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="noteable_id" value="{{ $sale->id }}">
                                                    <input type="hidden" name="noteable_type" value="App\Models\Sale">
                                                    <div class="mb-2">
                                                        <textarea name="content" class="form-control" rows="2" placeholder="Write a note..."></textarea>
                                                    </div>
                                                    <div class="mb-2 text-end">
                                                        <button type="submit" class="btn btn-primary btn-sm">Add Note</button>
                                                    </div>
                                                </form>

                                                <h6>Previous Notes</h6>
                                                @foreach ($sale->notes as $note)
                                                    <form action="{{ route('notes.update', $note->id) }}" method="POST" class="mb-2">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="input-group">
                                                            <textarea name="content" class="form-control" rows="1">{{ $note->content }}</textarea>
                                                            <button type="submit" class="btn btn-sm btn-success">Update</button>
                                                        </div>
                                                    </form>
                                                    <small class="text-muted">Last updated: {{ $note->updated_at->diffForHumans() }}</small>
                                                @endforeach
                                                
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No sales found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div>
                        {{ $sales->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

