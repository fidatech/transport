@extends('layouts.base')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/responsive.dataTables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/plugin/datatables/dataTables.bootstrap5.min.css') }}">
@stop
@section('body')
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0">{{ __('pages.agents_list') }}</h3>
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addAgent"><i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_agent') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="body d-flex">
    <div class="container-xxl">
        <div class="row clearfix g-3">
            <div class="col-sm-12">
                    <div class="card border-dark mb-3">
                        <div class="card-body">
                            <table id="myProjectTable" class="table table-hover align-middle mb-0" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>{{ __('pages.agent_name') }}</th>
                                        <th>{{ __('pages.company_title') }}</th>
                                        <th>{{ __('pages.address') }}</th>
                                        <th>{{ __('pages.whatsapp') }}</th>
                                        <th>{{ __('pages.agent_type') }}</th>
                                        <th>{{ __('pages.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agents as $agent)
                                    <tr>
                                        <td class="text-left">
                                            <img class="avatar rounded-circle" src="assets/images/xs/avatar1.svg" alt="">
                                            <a href="{{ url('view-agent', $agent->id) }}" class="fw-bold text-primary">{{ $agent->name }}</a>
                                        </td>
                                        <td>{{ $agent->customer_code ?? '--' }}</td>
                                        <td>
                                        {{ $agent->address }}
                                        </td>
                                        <td>
                                            <i class="icofont-brand-whatsapp fs-6"></i> <a href="tel:{{ $agent->whatsapp }}">{{ $agent->whatsapp }}</a>
                                        </td>
                                        <td><span class="badge bg-primary">{{ $agent->agenttype->agent_type ?? '-' }}</span></td>
                                        <td>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editAgent{{ $agent->id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteAgent{{ $agent->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </td>

                                        <!-- Edit Agent-->
                                        <div class="modal fade" id="editAgent{{ $agent->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" id="editAgentLabel"> {{ __('pages.edit_agent') }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('agents.update', $agent->id) }}" method="post">
                                                        @method('PUT')
                                                        @csrf
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="name" value="{{ $agent->name }}" required>
                                                                        <label>{{ __('pages.agent_name') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="customer_code" value="{{ $agent->customer_code }}" required>
                                                                        <label>{{ __('pages.company_title') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="text" class="form-control" name="address" value="{{ $agent->address }}" required>
                                                                        <label>{{ __('pages.location') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <select name="agent_type" class="form-select" required>
                                                                            <option value="{{ $agent->agent_type }}">{{ $agent->agenttype->agent_type ?? '-' }}</option>
                                                                            @foreach ($agent_types as $type)
                                                                                <option value="{{ $type->id }}">{{ $type->agent_type }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                        <label>{{ __('pages.agent_type') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-12">
                                                                    <div class="form-floating">
                                                                        <input type="number" step="any" class="form-control" name="whatsapp" value="{{ $agent->whatsapp }}" required>
                                                                        <label>{{ __('pages.whatsapp') }}</label>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer d-flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                                                            <button type="submit" class="btn btn-primary">{{ __('pages.update') }}</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Delete Agent -->
                                        <div class="modal fade" id="deleteAgent{{ $agent->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                                <div class="modal-content">
                                                    <form action="{{ route('agents.destroy', $agent->id) }}" method="post">
                                                        @method('DELETE')
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold" id="deleteAgentLabel">{{ __('pages.delete_agent') }}</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body justify-content-center flex-column d-flex">
                                                            <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                                            <p class="mt-4 fs-5 text-center">{{ __('pages.delete_agent_confirm') }}</p>
                                                        </div>
                                                        <div class="modal-footer d-flex justify-content-between">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.cancel') }}</button>
                                                            <button type="submit" class="btn btn-danger color-fff">{{ __('pages.delete') }}</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                            </div>
                                        </div>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </div><!-- Row End -->
    </div>
</div>


<!-- Add Agent -->
<div class="modal fade" id="addAgent" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-l modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="createprojectlLabel"> {{ __('pages.add_agent') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('agents.store') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="name" placeholder="{{ __('pages.agent_name') }}" required>
                                <label >{{ __('pages.agent_name') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="customer_code" placeholder="{{ __('pages.company_title') }}" required>
                                <label>{{ __('pages.company_title') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" class="form-control" name="address" placeholder="{{ __('pages.agent_location') }}" required>
                                <label >{{ __('pages.agent_location') }}</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <select name="agent_type" id="" class="form-select" required>
                                    @foreach ($agent_types as $type)
                                    <option value="{{ $type->id }}">{{ $type->agent_type }}</option>
                                    @endforeach
                                </select>
                                <label >{{ __('pages.agent_position') }}</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-floating">
                                <input type="number" step="any" class="form-control" id="validationCustomUsername" name="whatsapp" aria-describedby="inputGroupPrepend" required placeholder="{{ __('pages.contact_number') }}">
                                <label for="exampleFormControlInput977" class="form-label">{{ __('pages.contact_number') }}</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('pages.create') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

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
