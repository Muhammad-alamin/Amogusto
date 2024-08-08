@extends('admin.layouts.master')
@section('content')

    <!-- content @s -->
    <div class="nk-content ">
        <div class="container-fluid">
            <div class="nk-content-inner">
                <div class="nk-content-body">
                    <div class="components-preview wide-md mx-auto">
                        <div class="nk-block nk-block-lg">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-inner">
                                        <form action="{{route('delivery_charge.store')}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Select Division</label>
                                                            <input type="text" class="form-control" name="delivery_location" id="name" value="" placeholder="Enter Delivery Location">
                                                            @error('delivery_location')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="delivery_location_german" class="form-label">Delivery Location (German)</label>
                                                        <input type="text" class="form-control" name="delivery_location_german" id="delivery_location_german" value="{{ old('delivery_location_german') }}" placeholder="Enter Delivery Location (German)">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="delivery_location_italian" class="form-label">Delivery Location (Italian)</label>
                                                        <input type="text" class="form-control" name="delivery_location_italian" id="delivery_location_italian" value="{{ old('delivery_location_italian') }}" placeholder="Enter Delivery Location (Italian)">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="delivery_location_french" class="form-label">Delivery Location (French)</label>
                                                        <input type="text" class="form-control" name="delivery_location_french" id="delivery_location_french" value="{{ old('delivery_location_french') }}" placeholder="Enter Delivery Location (French)">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <label for="delivery_location_spanish" class="form-label">Delivery Location (Spanish)</label>
                                                        <input type="text" class="form-control" name="delivery_location_spanish" id="delivery_location_spanish" value="{{ old('delivery_location_spanish') }}" placeholder="Enter Delivery Location (Spanish)">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="title" class="form-label">Add Amount</label>
                                                            <input type="text" class="form-control" name="delivery_amount" id="name" value="" placeholder="Enter Delivery Amount">
                                                            @error('delivery_amount')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">submit</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div><!-- card -->
                            </div>
                        </div><!-- .nk-block -->
                    </div><!-- .components-preview -->
                </div>
            </div>
        </div>
    </div>
    <!-- content @e -->

@endsection

