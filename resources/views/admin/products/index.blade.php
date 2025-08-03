@extends('admin.app')
@section('title') Products @endsection

@push('custom-style')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.semanticui.min.css">
@endpush

@section('content')
<div class="container-fluid my-3">
    <div class="row">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header table-header">
                    <div class="title-with-breadcrumb">
                        <div class="table-title">Products</div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Products</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('products.create') }}" class="add-new">Add Product <i class="ms-1 ri-add-line"></i></a>
                </div>
                <div class="card-body" style="overflow-x: auto">
                    <table class="table dataTable w-100" id="product-table" style="min-width: 800px;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Name</th>
                                <th>Sell Price</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@foreach($products as $product)
<!-- Note Modal -->
    <div class="modal fade" id="noteModal{{ $product->id }}" tabindex="-1" aria-labelledby="noteModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('notes.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="noteable_id" value="{{ $product->id }}">
                    <input type="hidden" name="noteable_type" value="App\Models\Product">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="productNoteModalLabel{{ $product->id }}">Notes for {{ $product->name }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <textarea name="content" class="form-control mb-2" rows="2" placeholder="Write a note..."></textarea>
                            <button type="submit" class="btn btn-primary btn-sm">Add Note</button>
                        </div>
                    </div>
                </form>
                <div class="modal-body">
                    <h6>Previous Notes</h6>
                    @foreach ($product->notes as $note)
                        <form action="{{ route('notes.update', $note->id) }}" method="POST" class="mt-2">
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
@endforeach

@endsection

@push('custom-scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script>
        const listUrl = "{{ route('products.index') }}";
        $(document).ready(function () {
            $('#product-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: listUrl,
                columns: [
                    { data: 'id' },
                    { data: 'name', name: 'name', orderable: true },
                    { data: 'sell_price', name: 'sell_price', orderable: false },
                    { data: 'stock', name: 'stock', orderable: true },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btns = '';
                                btns += '<div class="action-btn">';
                                
                                // note modal btn
                                btns += '<button class="btn btn-show" data-bs-toggle="modal" data-bs-target="#noteModal' + data + '"><i class="ri-sticky-note-line"></i></button>';

                                btns += '<a href="' + SITEURL + '/dashboard/products/' + data + '/edit" title="Edit" class="btn btn-edit" style="margin-left:5px"><i class="ri-edit-line"></i></a>';

                                btns += '<form action="' + SITEURL + '/dashboard/products/' + data + '" method="POST" style="display: inline;" onsubmit="return confirm(\'Are you sure to delete this product?\');">' +
                                    '@csrf' +
                                    '@method("DELETE")' +
                                    '<button type="submit" class="btn btn-delete"><i class="ri-delete-bin-2-line"></i></button>' +
                                '</form>';

                            btns += '</div>';
                            return btns;
                        }
                    }
                ]
            });
        });
    </script>
@endpush
