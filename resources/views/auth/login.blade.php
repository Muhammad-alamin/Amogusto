@extends('front.layouts.master')
@section('content')



   <!-- Start of Main -->
    <main class="main login-page">
        <!-- Start of Page Header -->
        <div class="page-header">
            <div class="container">
                <h1 class="page-title mb-0">@lang('public.login')</h1>
            </div>
        </div>
        <!-- End of Page Header -->

        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{ url('/') }}">@lang('public.home')</a></li>
                    <li>@lang('public.login')</li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <div class="page-content">
            <div class="container">
                <div class="login-popup">
                    <div class="tab tab-nav-boxed tab-nav-center tab-nav-underline">
                        <ul class="nav nav-tabs text-uppercase" role="tablist">
                            <li class="nav-item">
                                <a href="#sign-in" class="nav-link active">@lang('public.sign_in')</a>
                            </li>
                        </ul>
                        <form method="POST" action="{{ url('login') }}">
                            @csrf
                            <div class="tab-content">
                                <div class="tab-pane active" id="sign-in">
                                    <div class="form-group">
                                        <label>@lang('public.email_address')</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')"  required required autocomplete="email" autofocus>
                                        @error('email')
                                        <span class="invalid-feedback" role="alert" style="color: red">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-0">
                                        <label>@lang('public.password')</label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" oninvalid="this.setCustomValidity('Bitte füllen Sie dieses Feld aus')"  required required autocomplete="current-password">
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                    <div class="form-checkbox d-flex align-items-center justify-content-between">
                                        <input type="checkbox" class="custom-checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label for="remember">@lang('public.remember_me')</label>
                                        @if (Route::has('password.request'))
                                        <a href="{{ route('password.request') }}">@lang('public.forgot_password')</a>
                                        @endif
                                    </div>
                                    <!--<div class="form-group mb-0">-->
                                    <!--    {!! NoCaptcha::renderJs() !!}-->
                                    <!--    {!! NoCaptcha::display() !!}-->
                                    <!--    @error('g-recaptcha-response')<i class="text-danger" style="color: red">{{ $message }}</i>@enderror-->
                                    <!--</div>-->
                                    <div class="form-note-s2 text-center pt-4">@lang('public.new_on_platform') <a href="{{ route('customer.create') }}">@lang('public.create_account')</a></div>
                                    <br>
                                    <button type="submit" class="btn btn-primary">@lang('public.sign_in')</button>
                                </div>
                            </div>
                        </form>
                        {{-- <input type="hidden" id="hiddenAdminEmail" value="alamin5230@yahoo.com.sg">
                        <input type="hidden" id="hiddenAdminPass" value="12345678">
                        <input type="hidden" id="hiddenSellerEmail" value="rahim@gmail.com">
                        <input type="hidden" id="hiddenSellerPass" value="12345">
                        <input type="hidden" id="hiddenCustomerEmail" value="karim@gmail.com">
                        <input type="hidden" id="hiddenCustomerPass" value="12345">
                        <br>
                        <br>
                        <table class="table table-bordered mb-0 responsive-center">
                            <tbody class="text-center table-responsive">
                                <tr>
                                    <td><p><strong style="color: darkgreen; font-size: 16px">@lang('public.admin_account'):</strong></p></td>
                                    <td><p><button type="button" id="adminCredential" class="btn btn-primary btn-sm btn-ellipse">@lang('public.copy_credential')</button></p></td>
                                </tr>
                                <tr>
                                    <td><p><strong style="color: hotpink; font-size: 16px">@lang('public.seller_account'):</strong></p></td>
                                    <td><p><button type="button" id="sellerCredential" class="btn btn-secondary btn-sm btn-ellipse">@lang('public.copy_credential')</button></p></td>
                                </tr>
                                <tr>
                                    <td><p><strong style="color: darkslateblue; font-size: 16px">@lang('public.customer_account'):</strong></p></td>
                                    <td><p><button type="button" id="customerCredential" class="btn btn-success btn-sm btn-ellipse">@lang('public.copy_credential')</button></p></td>
                                </tr>
                            </tbody>
                        </table> --}}
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- End of Main -->

@endsection