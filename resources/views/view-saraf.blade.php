@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')


<div class="body d-flex">
    <div class="container-xxl">
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                {{--<button type="button" class="btn btn-outline-success mx-2 pull-right" data-bs-toggle="modal" data-bs-target="#PaymentIn">Payment In</button>--}}
                {{--<button type="button" class="btn btn-outline-danger pull-right" data-bs-toggle="modal" data-bs-target="#PaymentOut">Payment Out</button>--}}
            </div>
        </div>
        <div class="modal fade" id="PaymentIn" tabindex="-1"  aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title  fw-bold" id="createprojectlLabel">Payment In</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('transaction.store') }}" method="post" id="form2">
                        @method('POST')
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">

                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Currency</label>
                                    <select name="currency_id" class="form-control form-select">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Amount</label>
                                    <input type="number" step="any" class="form-control" name="amount">
                                </div>
                            </div>
                            <input type="hidden" value="in" name="type">
                            <input type="hidden" value="{{ $id }}" name="saraf_id">
                            <div class="mb-3">
                                <label for="exampleFormControlInput977" class="form-label">Description</label>
                                <textarea class="form-control" name="description">
                                </textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="PaymentOut" tabindex="-1"  aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title  fw-bold" id="createprojectlLabel">Payment Out</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('transaction.store') }}" method="post" id="form2">
                        @method('POST')
                        @csrf
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date">
                                </div>
                            </div>
                            <div class="row g-3 mb-3">

                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Currency</label>
                                    <select name="currency_id" class="form-control form-select">
                                        @foreach ($currencies as $currency)
                                            <option value="{{ $currency->id }}">{{ $currency->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col">
                                    <label for="datepickerdedone" class="form-label">Amount</label>
                                    <input type="number" step="any" class="form-control" name="amount">
                                </div>
                            </div>
                            <input type="hidden" value="in" name="type">
                            <input type="hidden" value="{{ $id }}" name="saraf_id">
                            <div class="mb-3">
                                <label for="exampleFormControlInput977" class="form-label">Description</label>
                                <textarea class="form-control" name="description">
                                </textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <br>
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-body">
                        <table id="myProjectTable" class="table table-hover align-middle mb-0 expense" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Currency</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>Type</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $item)
                                <tr>
                                    <td>{{ $item->date }}</td>
                                    <td>{{ $item->_currency->name }}</td>
                                    <td>{{ $item->description }}</td>
                                    @if($item->status == 'debit')
                                    <td>{{ number_format($item->debit, 2) }}</td>
                                        @elseif($item->status == 'credit')
                                            <td>{{ number_format($item->credit, 2) }}</td>
                                    @endif
                                    @if($item->status == 'debit')
                                        <td class="text-success">{{ $item->status }}</td>

                                    @elseif($item->status == 'credit')
                                        <td class="text-danger">{{ $item->status }}</td>

                                    @endif
                                    <td>
                                        <div class="btn-group" role="group" aria-label="Basic outlined example">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteItem{{ $item->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                        </div>
                                    </td>
                                </tr>


                                <!-- Delete Expense -->
                                <div class="modal fade" id="deleteItem{{ $item->id }}" tabindex="-1"  aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title  fw-bold" id="deleteItemLabel"> Delete Credit/Debit Permanently?</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body justify-content-center flex-column d-flex">
                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                            <p class="mt-4 fs-5 text-center">You can only delete this Expense Permanently</p>
                                        </div>
                                        <form action="{{ route('transaction.destroy', $item->id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger color-fff">Delete</button>
                                        </div>
                                        </form>
                                    </div>
                                    </div>
                                </div>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div><!-- Row End -->
    </div>
</div>
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">

        <h1 class="text-center">Debits</h1>
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-12">
                @foreach ($currencyTotals as $currencyTotal)
                    <div class="card border-dark mx-2">
                        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        </div>
                        <div class="card-body">
                            <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }} {{ round($currencyTotal->total_debit,2)  }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <h1 class="text-center">Credits</h1>
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-12">
                @foreach ($currencyTotals as $currencyTotal)
                    <div class="card border-dark mx-2">
                        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        </div>
                        <div class="card-body">
                            <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }} {{ round($currencyTotal->total_credit,2)  }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <h1 class="text-center">Balance</h1>
        <div class="row g-3 mb-3 row-deck">
            <div class="col-xl-12">
                @foreach ($currencyTotals as $currencyTotal)
                    <div class="card border-dark mx-2">
                        <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center bg-transparent border-bottom-0">
                        </div>
                        <div class="card-body">
                            @if($currencyTotal->total_debit - $currencyTotal->total_credit > 0)
                                <span class="h3 d-block mb-2 text-success">{{ $currencyTotal->currency_symbol }}
                                    @if ($currencyTotal->currency_name === 'Afghani')
                                        {{ round($currencyTotal->total_debit - $currencyTotal->total_credit,2) }}
                                    @else
                                        {{ round($currencyTotal->total_debit - $currencyTotal->total_credit,2) }}
                                    @endif</span>
                            @elseif($currencyTotal->total_debit - $currencyTotal->total_credit < 0)
                                <span class="h3 d-block mb-2 text-danger">
                                            @if ($currencyTotal->currency_name === 'Afghani')
                                        {{ round($currencyTotal->total_debit - ($currencyTotal->total_credit),2) }}

                                    @else
                                        {{ round($currencyTotal->total_debit - $currencyTotal->total_credit,2) }}
                                    @endif</span></span>
                            @else
                                <span class="h3 d-block mb-2">{{ $currencyTotal->currency_symbol }}  {{ round($currencyTotal->total_debit - $currencyTotal->total_credit,2) }}</span>

                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    $(".formsubmit").submit(function () {
        $("#submit").attr("disabled", true);
        return true;
    });
});

</script>

@endsection
@section('script')
<script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>
<script>
// project data table
$(document).ready(function() {
    $('#myProjectTable')
    .addClass( 'nowrap' )
    .dataTable( {
        responsive: true,
        columnDefs: [
            { targets: [-1, -3], className: 'dt-body-right' }
        ]
    });
    $('.deleterow').on('click',function(){
    var tablename = $(this).closest('table').DataTable();
    tablename
            .row( $(this)
            .parents('tr') )
            .remove()
            .draw();

    } );
});
</script>
@endsection
