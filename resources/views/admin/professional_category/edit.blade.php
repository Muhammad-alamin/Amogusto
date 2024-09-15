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
                                        <form action="{{route('admin.professional_category.update', $professionalCategory->id)}}" method="post" class="gy-3" enctype="multipart/form-data">
                                            @csrf
                                            <!-- Professional Category Name -->
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="professional_category_name" class="form-label">Professional Category Name</label>
                                                            <input type="text" class="form-control" name="professional_category_name" id="professional_category_name" value="{{ old('professional_category_name', isset($professionalCategory) ? $professionalCategory->professional_category_name : null) }}" placeholder="Enter professional category name">
                                                            @error('professional_category_name')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Professional Category Names in Other Languages -->
                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="professional_category_name_german" class="form-label">Professional Category German Name</label>
                                                            <input type="text" class="form-control" name="professional_category_name_german" id="professional_category_name_german" value="{{ old('professional_category_name_german', isset($professionalCategory) ? $professionalCategory->professional_category_name_german : null) }}" placeholder="Enter professional category German name">
                                                            @error('professional_category_name_german')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="professional_category_name_italian" class="form-label">Professional Category Italian Name</label>
                                                            <input type="text" class="form-control" name="professional_category_name_italian" id="professional_category_name_italian" value="{{ old('professional_category_name_italian', isset($professionalCategory) ? $professionalCategory->professional_category_name_italian : null) }}" placeholder="Enter professional category Italian name">
                                                            @error('professional_category_name_italian')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="professional_category_name_french" class="form-label">Professional Category French Name</label>
                                                            <input type="text" class="form-control" name="professional_category_name_french" id="professional_category_name_french" value="{{ old('professional_category_name_french', isset($professionalCategory) ? $professionalCategory->professional_category_name_french : null) }}" placeholder="Enter professional category French name">
                                                            @error('professional_category_name_french')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row g-3 align-center">
                                                <div class="col-lg-10">
                                                    <div class="form-group">
                                                        <div class="form-control-wrap">
                                                            <label for="professional_category_name_spanish" class="form-label">Professional Category Spanish Name</label>
                                                            <input type="text" class="form-control" name="professional_category_name_spanish" id="professional_category_name_spanish" value="{{ old('professional_category_name_spanish', isset($professionalCategory) ? $professionalCategory->professional_category_name_spanish : null) }}" placeholder="Enter professional category Spanish name">
                                                            @error('professional_category_name_spanish')<i class="text-danger">{{$message}}</i>@enderror
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Category Image Upload -->
                                            <div class="form-group">
                                                <label class="form-label" for="category_image">Category Image Upload</label>
                                                <div class="form-control-wrap">
                                                    <div class="custom-file">
                                                        <input type="file" name="category_image" id="category_image" class="custom-file-input" value="{{ old('category_image', isset($professionalCategory) ? $professionalCategory->category_image : null) }}">
                                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                                        @error('category_image')<i class="text-danger">{{$message}}</i>@enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Display the Existing Image -->
                                            @if (isset($professionalCategory))
                                                <img src="{{asset($professionalCategory->category_image)}}" width="150px;">
                                            @endif

                                            <!-- Submit Button -->
                                            <div class="row g-3">
                                                <div class="col-lg-10">
                                                    <div class="form-group mt-2">
                                                        <button type="submit" class="btn btn-lg btn-primary">Update</button>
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
