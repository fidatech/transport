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
                    <h3 class="h4 mb-0">{{ __('pages.containers_tracking') }}</h3>
                    @if (auth()->user()->role == 'admin')
                    <div class="col-auto d-flex w-sm-100 mt-2 mt-sm-0">
                        <button type="button" class="btn btn-primary border lift mt-1" onclick="createTracking()">
                            <i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_new_tracking') }}</button>
                    </div>
                    @endif
                </div>
            </div>
        </div> <!-- Row end  -->

    </div>
</div>

<script>
    var input = document.getElementById("container_id");
    input.addEventListener("keypress", function(event) {
      if (event.key === "Enter") {
        event.preventDefault();
        window.location.replace("tracking/" + input.value );
      }
    });
</script>

<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row clearfix g-3">
        <div class="col-sm-12">
                <div class="card border-dark mb-3">
                    <div class="card-header pt-3 d-flex  bg-transparent">
                        <h6 class="mb-0 fw-bold">{{ __('pages.containers_tracking') }}</h6>
                    </div>
                    <div class="card-body">
                        <table id="containersTable" class="table table-hover align-middle mb-0" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('pages.container_number') }}</th>
                                    <th>{{ __('pages.date') }}</th>
                                    <th>{{ __('pages.location') }}</th>
                                    <th>{{ __('pages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
        </div>
        </div><!-- Row End -->
    </div>
</div>


<!-- Add Container -->
<div class="modal fade" id="addTracking" tabindex="-1"  aria-hidden="true">
    <div class="modal-dialog modal-dialog-top modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title  fw-bold" id="containerLabel"> {{ __('pages.add_new_tracking') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div id="error-div"></div>
                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <input type="hidden" name="update_id" id="update_id">
                                <label for="container_number" class="form-label"> {{ __('pages.container_number') }} <span class="text-danger">*</span></label>
                                <select name="container_number" id="container_number" class="form-control form-select" required>

                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="deadline-form">
                        <div class="row g-3 mb-3">
                            <div class="col">
                                <label for="ship_line" class="form-label"> {{ __('pages.date') }} <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="date" class="form-control" id="date" aria-describedby="inputGroupPrepend" required name="date">
                                    <div class="invalid-feedback">
                                    {{ __('pages.error') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label"> {{ __('pages.location') }} </label>
                        <textarea name="location" id="location" class="form-control" cols="30" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"> {{ __('pages.close') }} </button>
                    <button type="submit" class="btn btn-primary" id="save-tracking-btn"> {{ __('pages.create') }} </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('assets/bundles/dataTables.bundle.js') }}"></script>

<script type="text/javascript">
    $(function() {
        var table = $('#containersTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('containers-tracking.index') }}",
            columns: [
                { data: 'id', name: 'id' },
                { data: 'container_number', name: 'container_number' },
                { data: 'date', name: 'date' },
                { data: 'location', name: 'location' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });
    });

    function reloadTable() {
        $('#containersTable').DataTable().ajax.reload();
    }

    $("#save-tracking-btn").click(function(event) {
        event.preventDefault();
        if ($("#update_id").val() == null || $("#update_id").val() == "") {
            storeContainer();
        } else {
            updateContainer();
        }
    })


    function createTracking() {
        $("#alert-div").html("");
        $("#error-div").html("");
        $("#update_id").val("");
        $("#addTracking").find('#save-tracking-btn').prop("disabled", false);
        $("#container_number").html("").prop("disabled", false);
        let container_number = "<option value='' selected disabled>{{ __('pages.select_container') }}</option>" +
        "@foreach ($containers as $item)"+
            "<option value='{{ $item->id }}'>{{ $item->container_number }}</option>"+
        "@endforeach";

        $("#container_number").append(container_number).prop("disabled", false);
        $("#date").val("").prop("disabled", false);
        $("#location").val("").prop("disabled", false);

        $("#addTracking").modal('show');
    }

    function storeContainer() {
        $("#save-tracking-btn").prop('disabled', true);
        let data = {
            container_number: $("#container_number").val(),
            date: $("#date").val(),
            location: $("#location").val(),
        };
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{ route('containers-tracking.store') }}',
            type: "POST",
            data: data,
            success: function(response) {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: '{{ __('pages.container_tracking_added') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
                $("#container_number").html("");
                $("#date").val("");
                $("#location").val("");
                reloadTable();
                $("#addTracking").modal('hide');
                $("#save-tracking-btn").prop('disabled', false);
            },
            error: function(response) {
                $("#save-tracking-btn").prop('disabled', false);
                if (typeof response.responseJSON.errors !== 'undefined') {
                    let errors = response.responseJSON.errors;

                    let container_numberValidation = "";
                    if (typeof errors.container_number !== 'undefined') {
                        container_numberValidation = '<li>' + errors.container_number[0] + '</li>';
                    }

                    let dateValidation = "";
                    if (typeof errors.date !== 'undefined') {
                        dateValidation = '<li>' + errors.date[0] + '</li>';
                    }
                    let locationValidation = "";
                    if (typeof errors.location !== 'undefined') {
                        locationValidation = '<li>' + errors.location[0] + '</li>';
                    }

                    let errorHtml = '<div class="alert alert-danger" role="alert">' +
                        '<b>Validation Error!</b>' +
                        '<ul>' + container_numberValidation + dateValidation + locationValidation +  '</ul>' +
                        '</div>';
                    $("#error-div").html(errorHtml);
                }
            }
        });
    }

    function editContainer(id) {
        $.ajax({
            url: "{{ url('edit-tracking') }}" + "/" + id,
            type: "GET",
            success: function(response) {
                let id = response.id;
                let number = response.c_number;
                let container_number = response.container_number;
                let date = response.date;
                let location = response.location;

                $("#addTracking").find('#container_number').html("").prop("disabled", false);
                let container = "<option value='"+container_number+"' selected>" + number + "</option>" +
                "@foreach ($containers as $item)"+
                    "<option value='{{ $item->id }}'>{{ $item->container_number }}</option>"+
                "@endforeach";

                $("#addTracking").find('#container_number').append(container).prop("disabled", false);
                $("#addTracking").find('#containerLabel').html(number);
                $("#addTracking").find('#date').val(date).prop("disabled", false);
                $("#addTracking").find('#location').val(location).prop("disabled", false);
                $("#addTracking").find('#update_id').val(id);
                $("#addTracking").find('#save-tracking-btn').html('Update').prop("disabled", false);

                $("#addTracking").on("shown.bs.modal", function () {}).modal('show');
            },
            error: function(response) {
                console.log(response.responseJSON)
            }
        });
    }

    function updateContainer() {
        $("#save-tracking-btn").prop('disabled', true);
        let data = {
            update_id: $("#update_id").val(),
            container_number: $("#container_number").val(),
            date: $("#date").val(),
            location: $("#location").val(),
        };
        console.log(data);
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: "update-tracking",
            type: "post",
            data: data,
            success: function(response) {
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: '{{ __('pages.container_tracking_updated') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
                $("#container_number").html("");
                $("#date").val("");
                $("#update_id").val("");
                $("#location").val("");
                reloadTable();
                $("#addTracking").modal('hide');
                $("#save-tracking-btn").prop('disabled', false);
            },
            error: function(response) {
                $("#save-tracking-btn").prop('disabled', false);
                if (typeof response.responseJSON.errors !== 'undefined') {
                    let errors = response.responseJSON.errors;

                    let container_numberValidation = "";
                    if (typeof errors.container_number !== 'undefined') {
                        container_numberValidation = '<li>' + errors.container_number[0] + '</li>';
                    }

                    let dateValidation = "";
                    if (typeof errors.date !== 'undefined') {
                        dateValidation = '<li>' + errors.date[0] + '</li>';
                    }
                    let locationValidation = "";
                    if (typeof errors.location !== 'undefined') {
                        locationValidation = '<li>' + errors.location[0] + '</li>';
                    }

                    let errorHtml = '<div class="alert alert-danger" role="alert">' +
                        '<b>Validation Error!</b>' +
                        '<ul>' + container_numberValidation + dateValidation + locationValidation +  '</ul>' +
                        '</div>';
                    $("#error-div").html(errorHtml);
                }
            }
        });
    }

    function deleteContainer(id) {
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: 'delete-tracking/'+ id,
            type: "get",

            success: function(response) {
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: '{{ __('pages.container_tracking_deleted') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
                reloadTable();
            },
            error: function(response) {
                console.log(response.responseJSON)
            }
        });
    }

</script>
@endsection
