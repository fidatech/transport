@extends('layouts.base')
@section('body')
<!-- Body: Body -->
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div class="card-header p-0 no-bg bg-transparent align-items-center px-0 d-flex border-bottom flex-wrap">
                    <h3 class="h4 py-3 mb-0">{{ __('pages.routes') }}</h3>
                    @if($routes != null)
                    <div class="d-flex py-2 project-tab flex-wrap w-sm-100 ms-auto">
                        <button type="button" class="btn btn-dark w-sm-100 mb-2 mb-md-0" data-bs-toggle="modal" data-bs-target="#addroute"><i class="icofont-plus-circle me-2 fs-6"></i>{{ __('pages.add_route') }}</button>
                    </div>
                    @endempty
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="row align-items-center">
            <div class="col-lg-12 col-md-12 flex-column">
                <div class="tab-content mt-4 project-board">
                    <div class="tab-pane fade show active" id="All-list">
                        <div class="row g-3 gy-5 py-3 row-deck">

                            @forelse ($routes as $route)
                            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-6 col-sm-6">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between mt-5">
                                            <div class="lesson_name">
                                                <div class="project-block light-info-bg">
                                                    <i class="icofont-airplane-alt"></i>
                                                </div>
                                                <h6 class="mb-0 fw-bold  fs-6  mb-2">{{ $route->route_from }}  <i class="icofont-arrow-right"></i>  {{ $route->route_to }}</h6>
                                            </div>
                                            <div class="btn-group" role="group" aria-label="Basic outlined example">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editroute{{ $route->id }}"><i class="icofont-edit text-success"></i></button>
                                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#deleteroute{{ $route->id }}"><i class="icofont-ui-delete text-danger"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Edit Route-->
                            <div class="modal fade" id="editroute{{ $route->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="editrouteLabel"> {{ __('pages.edit_route') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('routes.update', $route->id) }}" method="post">
                                        @method('PUT')
                                        @csrf
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">{{ __('pages.route_from') }}</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="route_from" value="{{ $route->route_from }}">
                                            </div>
                                            <div class="mb-3">
                                                <label for="exampleFormControlInput77" class="form-label">{{ __('pages.route_to') }}</label>
                                                <input type="text" class="form-control" id="exampleFormControlInput77" name="route_to" value="{{ $route->route_to }}">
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

                            <!-- Modal  Delete Route-->
                            <div class="modal fade" id="deleteroute{{ $route->id }}" tabindex="-1"  aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title  fw-bold" id="deleterouteLabel"> {{ __('pages.delete_route') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body justify-content-center flex-column d-flex">
                                        <i class="icofont-ui-delete text-danger display-2 text-center mt-2"></i>
                                        <p class="mt-4 fs-5 text-center">{{ __('pages.delete_route_confirm') }}</p>
                                    </div>
                                    <form action="{{ route('routes.destroy', $route->id) }}" method="post">
                                        @method('DELETE')
                                        @csrf
                                        <div class="modal-footer d-flex justify-content-between">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                                            <button type="submit" class="btn btn-danger color-fff">{{ __('pages.delete') }}</button>
                                        </div>
                                    </form>
                                </div>
                                </div>
                            </div>

                            @empty
                            <div class="body d-flex py-lg-3 py-md-2">
                                <div class="container-xxl">
                                    <div class="col-12">
                                        <div class="card mb-3">
                                            <div class="card-body text-center p-5">
                                                <img src="{{ asset('assets/images/no-data.svg') }}" class="img-fluid mx-size" alt="No Data">
                                                <div class="mt-4 mb-2">
                                                    <span class="text-muted">{{ __('pages.no_routes') }}</span>
                                                </div>
                                                <button type="button" class="btn btn-primary border lift mt-1" data-bs-toggle="modal" data-bs-target="#addroute"><i class="icofont-plus-circle me-2 fs-6"></i>Add Route</button>
                                                <a href="{{ url('/') }}" class="btn btn-secondary border lift mt-1">{{ __('pages.go_back') }}</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforelse

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Add Route-->
<div class="modal fade" id="addroute" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addroutelLabel">{{ __('pages.add_new_route') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ url('storeRoute') }}" method="post">
                @method('POST')
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="route_from" class="form-label">{{ __('pages.route_from') }}</label>
                        <input type="text" class="form-control" id="route_from" name="route_from" placeholder="{{ __('pages.enter_route_from') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="route_to" class="form-label">{{ __('pages.route_to') }}</label>
                        <input type="text" class="form-control" id="route_to" name="route_to" placeholder="{{ __('pages.enter_route_to') }}" required>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('pages.close') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('pages.create') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>


@endsection

