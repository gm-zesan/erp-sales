@extends('admin.app')
@section('title') Sales @endsection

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
                        <div class="table-title">Sales</div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Sales</li>
                            </ol>
                        </nav>
                    </div>
                    <form action="{{ route('sales.restoreAll') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-link add-new px-3 m-0 align-baseline">
                            Restore All <i class="ms-1 ri-restart-line"></i>
                        </button>
                    </form>

                </div>
                <div class="card-body" style="overflow-x: auto">
                    <table class="table dataTable w-100" id="trash-table" style="min-width: 800px;">
                        <thead>
                            <tr>
                                <th>SL</th>
                                <th>Items</th>
                                <th>Subtotal</th>
                                <th>Discount</th>
                                <th>VAT</th>
                                <th>Total</th>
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
@endsection

@push('custom-scripts')
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js" defer></script>
    <script>
        const listUrl = "{{ route('sales.trash') }}";

        $(document).ready(function () {
            $('#trash-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: listUrl,
                columns: [
                    { data: 'id' },
                    { data: 'items_list', orderable: false, searchable: false },
                    { data: 'subtotal' },
                    { data: 'discount' },
                    { data: 'vat' },
                    { data: 'total' },
                    {
                        data: 'action-btn',
                        orderable: false,
                        render: function (data) {
                            var btns = '';
                            btns += '<div class="action-btn">';
                            btns += '<form action="' + SITEURL + '/dashboard/sales/' + data + '/restore" method="POST" style="display: inline; margin-right: 5px;">' +
                                '@csrf' +
                                '<button type="submit" class="btn btn-edit" title="Restore" onclick="return confirm(\'Are you sure to restore this sale?\');">' +
                                '<i class="ri-restart-line"></i>' +
                                '</button>' +
                                '</form>';

                            // Force Delete Button (DELETE form)
                            btns += '<form action="' + SITEURL + '/dashboard/sales/' + data + '/force-delete" method="POST" style="display: inline;" onsubmit="return confirm(\'Are you sure to permanently delete this sale?\');">' +
                                '@csrf' +
                                '@method("DELETE")' +
                                '<button type="submit" class="btn btn-delete" title="Force Delete">' +
                                '<i class="ri-delete-bin-2-line"></i>' +
                                '</button>' +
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
