<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from portotheme.com/html/wolmart/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 15 Nov 2021 21:51:39 GMT -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">

    <title>Amogusto Ecommerce Marketplace</title>

    <meta name="keywords" content="Amogusto Ecommerce Marketplace" />
    <meta name="description" content="Amogusto Ecommerce Marketplace">
    <meta name="author" content="Amogusto Ecommerce Marketplace">
    <meta name="csrf-token" content="{{csrf_token()}}">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{asset('assets/favicon.png')}}">

    <!-- google analytics -->

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-2MX56WD75M"></script>
        <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-2MX56WD75M');
        </script>

    <!-- WebFont.js -->
    <script>
        WebFontConfig = {
            google: { families: ['Poppins:400,500,600,700'] }
        };
        ( function ( d ) {
            var wf = d.createElement( 'script' ), s = d.scripts[0];
            wf.src = 'assets/js/webfont.js';
            wf.async = true;
            s.parentNode.insertBefore( wf, s );
        } )( document );
    </script>

    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/custom.css')}}">

    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-regular-400.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-solid-900.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/vendor/fontawesome-free/webfonts/fa-brands-400.woff2')}}" as="font" type="font/woff2"
          crossorigin="anonymous">
    <link rel="preload" href="{{asset('front/assets/fonts/wolmart87d5.woff?png09e')}}" as="font" type="font/woff" crossorigin="anonymous">

    <!-- Vendor CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/vendor/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/vendor/animate/animate.min.css')}}">

    <!-- Plugin CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/vendor/magnific-popup/magnific-popup.min.css')}}">
    <link rel="stylesheet" href="{{asset('front/assets/vendor/swiper/swiper-bundle.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/vendor/photoswipe/photoswipe.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/vendor/photoswipe/default-skin/default-skin.min.css')}}">
    <!-- Swiper's CSS -->
    <link rel="stylesheet" href="{{asset('front/assets/vendor/swiper/swiper-bundle.min.css')}}">

    <!-- Default CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/css/style.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/css/TimeCircles.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('front/assets/css/readme.css')}}">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Remember to include jQuery :) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js"></script>

    <!-- jQuery Modal -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
    <script>
        var PRODUCT_IMAGE = "{{asset('images/products/')}}";
        var cartRoute = "{{route('Cart')}}";
        var homeRoute = "{{route('Home')}}";
        var checkoutRoute = "{{route('checkout')}}";
        var public = {
            your_cart_is_empty: "@lang('public.your_cart_is_empty')",
            continue_shopping: "@lang('public.continue_shopping')",
            subtotal: "@lang('public.subtotal')",
            view_cart: "@lang('public.view_cart')",
            checkout: "@lang('public.checkout')"
        };
    </script>
    <script src="{{asset('front/assets/js/custom.js')}}"></script>
</head>

<body>
<div class="page-wrapper">
    <h1 class="d-none">Wolmart - Responsive Marketplace HTML Template</h1>
    <!-- Start of Header -->
    <header class="header">
        <div class="header-top">
            <div class="container">
                <div class="header-left">
                    {{-- <p class="welcome-msg">@lang('public.welcome_message')</p> --}}
                </div>
                <div class="header-right">
                    <!-- End of DropDown Menu -->

                    <!-- End of Dropdown Menu -->
                    <span class="divider d-lg-show"></span>
                    @if(auth()->check())
                    @if(Route::has('login'))
                        @if(auth()->user()->role_as == 'admin')
                            <a href="{{route('admin.dashboard')}}"><em class="icon ni ni-signout"></em><span>@lang('public.dashboard')</span></a>
                        @elseif(auth()->user()->role_as == 'vendor')
                            <a href="{{route('vendor.dashboard')}}"><em class="icon ni ni-signout"></em><span>@lang('public.dashboard')</span></a>
                        @endif
                    @endif
                    @endif
                    <div class="dropdown">
                        @if(app()->getLocale() == 'gr')
                            <a href="javascript:void(0)">
                                <img src="{{ asset('front/assets/images/flags/gr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_ger')
                            </a>
                        @elseif (app()->getLocale() == 'fr')
                            <a href="javascript:void(0)">
                                <img src="{{ asset('front/assets/images/flags/fr.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_fr')
                            </a>
                        @elseif (app()->getLocale() == 'sp')
                            <a href="javascript:void(0)">
                                <img src="{{ asset('front/assets/images/flags/sp.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_sp')
                            </a>
                        @elseif (app()->getLocale() == 'it')
                            <a href="javascript:void(0)">
                                <img src="{{ asset('front/assets/images/flags/it.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_it')
                            </a>
                        @else
                            <a href="javascript:void(0)">
                                <img src="{{ asset('front/assets/images/flags/eng.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_eng')
                            </a>
                        @endif
                        <div class="dropdown-box">
                            <a href="{{ route('set.language', ['lang' => 'en']) }}" class="change-language" data-lang="en">
                                <img src="{{ asset('front/assets/images/flags/eng.png') }}" alt="ENG Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_eng')
                            </a>
                            <a href="{{ route('set.language', ['lang' => 'gr']) }}" class="change-language" data-lang="gr">
                                <img src="{{ asset('front/assets/images/flags/gr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_ger')
                            </a>
                            <a href="{{ route('set.language', ['lang' => 'fr']) }}" class="change-language" data-lang="gr">
                                <img src="{{ asset('front/assets/images/flags/fr.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_fr')
                            </a>
                            <a href="{{ route('set.language', ['lang' => 'sp']) }}" class="change-language" data-lang="gr">
                                <img src="{{ asset('front/assets/images/flags/sp.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_sp')
                            </a>
                            <a href="{{ route('set.language', ['lang' => 'it']) }}" class="change-language" data-lang="gr">
                                <img src="{{ asset('front/assets/images/flags/it.png') }}" alt="GER Flag" width="14" height="8" class="dropdown-image"> @lang('public.language_flag_it')
                            </a>
                        </div>
                    </div>
                    <a href="javascript:void(0)" class="d-lg-show">@lang('public.blog')</a>
                    <a href="javascript:void(0)" class="d-lg-show">@lang('public.contact_us')</a>
                    @if (Route::has('login'))
                        @auth()
                            <a href="{{route('customer.dashboard',\Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))}}" class="d-lg-show">@lang('public.my_account')</a>
                            <a href="" class="d-lg-show">{{auth()->user()->name}}</a>
                            <a class="" href="{{ route('logout') }}"
                            onclick="event.preventDefault();
                                                            document.getElementById('logout-form').submit();">
                                <em class="icon ni ni-signout"></em><span>@lang('public.sign_out')</span>
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        @else
                            <a href="{{route('login')}}" class=""><i
                                    class="w-icon-account"></i>@lang('public.sign_in')</a>
                            <span class="delimiter">/</span>
                            <a href="{{route('customer.create')}}" class="ml-0">@lang('public.register')</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
        <!-- End of Header Top -->

        <div class="header-middle">
            <div class="container">
                <div class="header-left mr-md-4">
                    <a href="#" class="mobile-menu-toggle  w-icon-hamburger" aria-label="menu-toggle" style="color: #336699">
                    </a>
                    <a href="{{ route('Home') }}" class="logo ml-lg-0">
                        <img src="{{asset('front/assets/images/logo.webp')}}" alt="logo" width="300" height="45" />
                    </a>
                    <form method="get" action="{{ route('front.product.search') }}" class="header-search hs-expanded hs-round d-none d-md-flex input-wrapper">

                        <input type="text" class="form-control" name="product_search" id="product_search"
                            placeholder="@lang('public.search_placeholder')" value="{{ request('product_search') }}" required />
                        <button class="btn btn-search" name="searchBtn" type="submit"><i class="w-icon-search"></i>
                        </button>
                    </form>
                </div>
                <div class="header-right ml-4">
                    {{-- <div class="header-call d-xs-show d-lg-flex align-items-center">
                        <a href="tel:#" class="w-icon-call" title="Phone"></a>
                        <div class="call-info d-lg-show">
                            <h4 class="chat font-weight-normal font-size-md text-normal ls-normal text-light mb-0">
                                <a href="mailto:#" class="text-capitalize">@lang('public.live_chat')</a> or :</h4>
                            <a href="tel:#" class="phone-number font-weight-bolder ls-50">@lang('public.phone_number')</a>
                        </div>
                    </div> --}}
                    <a class="wishlist label-down link d-xs-show" style="color: black;" href="{{route('wishlist')}}">
                        <i class="w-icon-heart" title="Wishlist"></i>
                        <span class="wishlist-label d-lg-show">@lang('public.wishlist')</span>
                    </a>
                    <a class="compare label-down link d-xs-show" style="color: black;" href="{{route('compares')}}">
                        <i class="w-icon-compare" title="compare"></i>
                        <span class="compare-label d-lg-show">@lang('public.compare')</span>
                    </a>
                    <div class="dropdown cart-dropdown cart-offcanvas mr-0 mr-lg-2">
                        <div class="cart-overlay"></div>
                        <a href="#" class="cart-toggle label-down link">
                            <i class="w-icon-cart">
                                <span class="cart-count">{{$cartItem}}</span>
                            </i>
                            <span class="cart-label">@lang('public.cart')</span>
                        </a>
                        <div class="dropdown-box">
                            <div class="cart-header">
                                <span>@lang('public.cart')</span>
                                <a href="javascript:void(0)" class="btn-close">@lang('public.close')<i class="w-icon-long-arrow-right"></i></a>
                            </div>

                            <div class="products">
                                <?php $total_amount = 0; ?>
                                @foreach($userCart as $eachCartItem)
                                <div class="product product-cart">
                                    <div class="product-detail">
                                        <a href="product-default.html" class="product-name">{{$eachCartItem->pro_name}}</a>
                                        <div class="price-box">
                                            <span class="product-quantity">{{$eachCartItem->pro_quantity}}</span>
                                            <span class="product-price">€ {{$eachCartItem->pro_price}}</span>
                                        </div>
                                    </div>
                                    <figure class="product-media">
                                        <a href="product-default.html">
                                            <img src="{{asset('images/products/'.$eachCartItem->image)}}" alt="product" width="84"
                                                 height="94" />
                                        </a>
                                    </figure>
                                    <button class="btn btn-link btn-close" aria-label="button">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                        <?php $total_amount = $total_amount + ($eachCartItem->pro_quantity * $eachCartItem->pro_price) ?>
                                @endforeach
                            </div>
                            <div class="cart-total">
                                <label>@lang('public.subtotal'):</label>
                                <span class="price">€ {{$total_amount}}</span>
                            </div>

                            <div class="cart-action">
                                <a href="{{ route('Cart') }}" class="btn btn-dark btn-outline btn-rounded">@lang('public.view_cart')</a>
                                <a href="{{route('checkout')}}" class="btn btn-primary  btn-rounded">@lang('public.checkout')</a>
                            </div>
                        </div>
                        <!-- End of Dropdown Box -->
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Header Middle -->

        <div class="sticky-content-wrapper">
            <div class="header-bottom sticky-content fix-top sticky-header"style="background-color: white !important">
                <div class="container-fluid">
                    <div class="inner-wrap">
                        <div class="header-left">
                            <nav class="main-nav ml-0" style="margin-left: 15rem !important">
                                <ul class="menu">
                                    @php
                                        $categories = DB::table('categories')->get();
                                    @endphp
                                    @foreach($categories as $category)
                                        <li class="has-submenu">
                                            @if (app()->getLocale() == 'gr')
                                                <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name_german }}</a>
                                            @else
                                                <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: black;">{{ $category->category_name }}</a>
                                            @endif
                                        @php
                                            $child_sub_cat = DB::table('child_sub_categories')->where('parent_category_id',$category->id)->get();
                                        @endphp
                                        <ul class="submenu">
                                            @foreach ($child_sub_cat as $each_cild_sub)
                                            @if (app()->getLocale() == 'gr')
                                                <li><a href="{{route('childSubCategory.product', encrypt($each_cild_sub->id))}}">{{ $each_cild_sub->child_sub_cat_name_german }}</a></li>
                                            @else
                                            <li><a href="{{route('childSubCategory.product', encrypt($each_cild_sub->id))}}">{{ $each_cild_sub->child_sub_cat_name }}</a></li>
                                            @endif

                                            @endforeach
                                        </ul>
                                    </li>
                                    @endforeach
                                    <li class="has-submenu">
                                        <a href="javascript:void(0)" class="category-link" style="color: black;">Röster</a>
                                        <ul class="submenu">
                                            @php
                                                $brands = DB::table('brands')->get();
                                            @endphp
                                            @foreach ($brands as $brand)
                                                <li><a href="{{route('brand.product', encrypt($brand->id))}}">{{ $brand->brand_name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>

                        <div class="header-right">
                            <a href="{{route('trackOrder')}}" style="color: #336699;" class="d-xl-show"><i class="w-icon-map-marker mr-1"></i>@lang('public.track_order')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            /* Center items in header-left */
            .header-left {
                display: flex;
                justify-content: center;
                align-items: center;
                flex: 1;
            }

            /* Increase text size */
            .header-left .menu > li > a {
                font-size: 18px; /* Adjust this value to make the text larger */
                font-weight: bold;
            }

            .header-left .submenu > li > a {
                font-size: 16px; /* Adjust this value for submenu items */

            }

            .inner-wrap {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            /* Optional: Style for category links */
            .category-link {
                color: black;
            }

            /* Style for submenu */
            .submenu {
                display: none;
                position: absolute;
                background: white;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                z-index: 1000;
            }

            .has-submenu:hover .submenu {
                display: block;
            }

            /* Ensure submenu is displayed properly */
            .submenu li {
                list-style: none;
            }

            .submenu li a {
                display: block;
                padding: 10px 15px;
                color: black;
                text-decoration: none;
            }

            .submenu li a:hover {
                background-color: #f0f0f0;
            }

        </style>

    </header>
    <!-- End of Header -->

    @if(count($userCart) > 0)
    <!-- Start of Main -->
    <main class="main checkout">
        <!-- Start of Breadcrumb -->
        <nav class="breadcrumb-nav">
            <div class="container">
                <ul class="breadcrumb shop-breadcrumb bb-no">
                    <li class="passed"><a href="{{ route('Cart') }}">@lang('public.shopping_cart')</a></li>
                    <li class="active"><a href="{{ route('checkout') }}">@lang('public.checkout')</a></li>
                    <li><a href="javascript:void(0)">@lang('public.order_complete')</a></li>
                </ul>
            </div>
        </nav>
        <!-- End of Breadcrumb -->

        <!-- Start of PageContent -->
        <div class="page-content">
            <div class="container">
                @if(\Illuminate\Support\Facades\Auth::check())
                <form class="form checkout-form" action="{{ route('billingAddress.store') }}" method="post">
                    @csrf
                    <div class="row mb-9">
                        <div class="col-lg-7 pr-lg-4 mb-4">
                            <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                @lang('public.billing_details')
                            </h3>
                            <div class="row gutter-sm">
                                <div class="col-xs-12">
                                    <div class="form-group">
                                        <label>@lang('public.full_name')</label>
                                        <input type="text" class="form-control form-control-md" value="{{ old('name', isset($userInformation) ? $userInformation->name : null) }}" name="billing_name" id="billing_name" required>
                                        @error('billing_name')<i class="text-danger">{{ $message }}</i>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>@lang('public.country_region') *</label>
                                <div class="select-box">
                                    <select name="billing_country" id="billing_country" class="form-control form-control-md" required>
                                        @if($userInformation->country != null)
                                        <option value="{{ $userInformation->country }}">{{ $userInformation->country }}</option>
                                        @else
                                        <option value="" disabled>@lang('public.country')</option>
                                        @if (app()->getLocale() == 'gr')
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Åland-Inseln</option>
                                        <option value="Albania">Albanien</option>
                                        <option value="Algeria">Algerien</option>
                                        <option value="American Samoa">Amerikanisch-Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarktis</option>
                                        <option value="Antigua and Barbuda">Antigua und Barbuda</option>
                                        <option value="Argentina">Argentinien</option>
                                        <option value="Armenia">Armenien</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australien</option>
                                        <option value="Austria">Österreich</option>
                                        <option value="Azerbaijan">Aserbaidschan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesch</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Weißrussland</option>
                                        <option value="Belgium">Belgien</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivien</option>
                                        <option value="Bosnia and Herzegovina">Bosnien und Herzegowina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Bouvetinsel</option>
                                        <option value="Brazil">Brasilien</option>
                                        <option value="British Indian Ocean Territory">Britisches Territorium im Indischen Ozean</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgarien</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Kambodscha</option>
                                        <option value="Cameroon">Kamerun</option>
                                        <option value="Canada">Kanada</option>
                                        <option value="Cape Verde">Kap Verde</option>
                                        <option value="Cayman Islands">Kaimaninseln</option>
                                        <option value="Central African Republic">Zentralafrikanische Republik</option>
                                        <option value="Chad">Tschad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Weihnachtsinsel</option>
                                        <option value="Cocos (Keeling) Islands">Kokosinseln</option>
                                        <option value="Colombia">Kolumbien</option>
                                        <option value="Comoros">Komoren</option>
                                        <option value="Congo">Kongo</option>
                                        <option value="Congo, The Democratic Republic of The">Demokratische Republik Kongo</option>
                                        <option value="Cook Islands">Cookinseln</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Elfenbeinküste</option>
                                        <option value="Croatia">Kroatien</option>
                                        <option value="Cuba">Kuba</option>
                                        <option value="Cyprus">Zypern</option>
                                        <option value="Czech Republic">Tschechische Republik</option>
                                        <option value="Denmark">Dänemark</option>
                                        <option value="Djibouti">Dschibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominikanische Republik</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Ägypten</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Äquatorialguinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estland</option>
                                        <option value="Ethiopia">Äthiopien</option>
                                        <option value="Falkland Islands (Malvinas)">Falklandinseln (Malvinas)</option>
                                        <option value="Faroe Islands">Färöer-Inseln</option>
                                        <option value="Fiji">Fidschi</option>
                                        <option value="Finland">Finnland</option>
                                        <option value="France">Frankreich</option>
                                        <option value="French Guiana">Französisch-Guayana</option>
                                        <option value="French Polynesia">Französisch-Polynesien</option>
                                        <option value="French Southern Territories">Französische Süd- und Antarktisgebiete</option>
                                        <option value="Gabon">Gabun</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgien</option>
                                        <option value="Germany">Deutschland</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Griechenland</option>
                                        <option value="Greenland">Grönland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Heard- und McDonald-Inseln</option>
                                        <option value="Holy See (Vatican City State)">Heiliger Stuhl (Vatikanstadt)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hongkong</option>
                                        <option value="Hungary">Ungarn</option>
                                        <option value="Iceland">Island</option>
                                        <option value="India">Indien</option>
                                        <option value="Indonesia">Indonesien</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Irak</option>
                                        <option value="Ireland">Irland</option>
                                        <option value="Isle of Man">Isle of Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italien</option>
                                        <option value="Jamaica">Jamaika</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordanien</option>
                                        <option value="Kazakhstan">Kasachstan</option>
                                        <option value="Kenya">Kenia</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Nordkorea</option>
                                        <option value="Korea, Republic of">Südkorea</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirgisistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettland</option>
                                        <option value="Lebanon">Libanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Libysch-Arabische Dschamahirija</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Litauen</option>
                                        <option value="Luxembourg">Luxemburg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Nordmazedonien</option>
                                        <option value="Madagascar">Madagaskar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Malediven</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshallinseln</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauretanien</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexiko</option>
                                        <option value="Micronesia, Federated States of">Mikronesien</option>
                                        <option value="Moldova, Republic of">Moldau</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolei</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marokko</option>
                                        <option value="Mozambique">Mosambik</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Niederlande</option>
                                        <option value="Netherlands Antilles">Niederländische Antillen</option>
                                        <option value="New Caledonia">Neukaledonien</option>
                                        <option value="New Zealand">Neuseeland</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Norfolkinsel</option>
                                        <option value="Northern Mariana Islands">Nördliche Marianen</option>
                                        <option value="Norway">Norwegen</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Besetztes Palästinensisches Gebiet</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua-Neuguinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippinen</option>
                                        <option value="Pitcairn">Pitcairninseln</option>
                                        <option value="Poland">Polen</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Katar</option>
                                        <option value="Reunion">Réunion</option>
                                        <option value="Romania">Rumänien</option>
                                        <option value="Russian Federation">Russland</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">St. Helena</option>
                                        <option value="Saint Kitts and Nevis">St. Kitts und Nevis</option>
                                        <option value="Saint Lucia">St. Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre und Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">St. Vincent und die Grenadinen</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">São Tomé und Príncipe</option>
                                        <option value="Saudi Arabia">Saudi-Arabien</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbien</option>
                                        <option value="Seychelles">Seychellen</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapur</option>
                                        <option value="Slovakia">Slowakei</option>
                                        <option value="Slovenia">Slowenien</option>
                                        <option value="Solomon Islands">Salomonen</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Südafrika</option>
                                        <option value="South Georgia and The South Sandwich Islands">Südgeorgien und die Südlichen Sandwichinseln</option>
                                        <option value="Spain">Spanien</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard und Jan Mayen</option>
                                        <option value="Swaziland">Swasiland</option>
                                        <option value="Sweden">Schweden</option>
                                        <option value="Switzerland">Schweiz</option>
                                        <option value="Syrian Arab Republic">Syrien</option>
                                        <option value="Taiwan, Province of China">Taiwan</option>
                                        <option value="Tajikistan">Tadschikistan</option>
                                        <option value="Tanzania, United Republic of">Tansania</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad und Tobago</option>
                                        <option value="Tunisia">Tunesien</option>
                                        <option value="Turkey">Türkei</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Turks- und Caicosinseln</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">Vereinigte Arabische Emirate</option>
                                        <option value="United Kingdom">Vereinigtes Königreich</option>
                                        <option value="United States">Vereinigte Staaten</option>
                                        <option value="United States Minor Outlying Islands">Kleinere Amerikanische Überseeinseln</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Usbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Britische Jungferninseln</option>
                                        <option value="Virgin Islands, U.S.">Amerikanische Jungferninseln</option>
                                        <option value="Wallis and Futuna">Wallis und Futuna</option>
                                        <option value="Western Sahara">Westsahara</option>
                                        <option value="Yemen">Jemen</option>
                                        <option value="Zambia">Sambia</option>
                                        <option value="Zimbabwe">Simbabwe</option>

                                        @elseif (app()->getLocale() == 'it')

                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Isole Åland</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">Samoa Americane</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antartide</option>
                                        <option value="Antigua and Barbuda">Antigua e Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaigian</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrein</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Bielorussia</option>
                                        <option value="Belgium">Belgio</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia ed Erzegovina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Isola Bouvet</option>
                                        <option value="Brazil">Brasile</option>
                                        <option value="British Indian Ocean Territory">Territorio britannico dell'Oceano Indiano</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambogia</option>
                                        <option value="Cameroon">Camerun</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Capo Verde</option>
                                        <option value="Cayman Islands">Isole Cayman</option>
                                        <option value="Central African Republic">Repubblica Centrafricana</option>
                                        <option value="Chad">Ciad</option>
                                        <option value="Chile">Cile</option>
                                        <option value="China">Cina</option>
                                        <option value="Christmas Island">Isola di Natale</option>
                                        <option value="Cocos (Keeling) Islands">Isole Cocos (Keeling)</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comore</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">Repubblica Democratica del Congo</option>
                                        <option value="Cook Islands">Isole Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Costa d'Avorio</option>
                                        <option value="Croatia">Croazia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cipro</option>
                                        <option value="Czech Republic">Repubblica Ceca</option>
                                        <option value="Denmark">Danimarca</option>
                                        <option value="Djibouti">Gibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Repubblica Dominicana</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egitto</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinea Equatoriale</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Etiopia</option>
                                        <option value="Falkland Islands (Malvinas)">Isole Falkland (Malvine)</option>
                                        <option value="Faroe Islands">Isole Faroe</option>
                                        <option value="Fiji">Figi</option>
                                        <option value="Finland">Finlandia</option>
                                        <option value="France">Francia</option>
                                        <option value="French Guiana">Guyana Francese</option>
                                        <option value="French Polynesia">Polinesia Francese</option>
                                        <option value="French Southern Territories">Territori Francesi del Sud</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germania</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibilterra</option>
                                        <option value="Greece">Grecia</option>
                                        <option value="Greenland">Groenlandia</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadalupa</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Isole Heard e McDonald</option>
                                        <option value="Holy See (Vatican City State)">Santa Sede (Città del Vaticano)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Ungheria</option>
                                        <option value="Iceland">Islanda</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Irlanda</option>
                                        <option value="Isle of Man">Isola di Man</option>
                                        <option value="Israel">Israele</option>
                                        <option value="Italy">Italia</option>
                                        <option value="Jamaica">Giamaica</option>
                                        <option value="Japan">Giappone</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Giordania</option>
                                        <option value="Kazakhstan">Kazakistan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corea del Nord</option>
                                        <option value="Korea, Republic of">Corea del Sud</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirghizistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettonia</option>
                                        <option value="Lebanon">Libano</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya Araba Libica</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituania</option>
                                        <option value="Luxembourg">Lussemburgo</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macedonia del Nord</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldive</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Isole Marshall</option>
                                        <option value="Martinique">Martinica</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Messico</option>
                                        <option value="Micronesia, Federated States of">Micronesia</option>
                                        <option value="Moldova, Republic of">Moldavia</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marocco</option>
                                        <option value="Mozambique">Mozambico</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Paesi Bassi</option>
                                        <option value="Netherlands Antilles">Antille Olandesi</option>
                                        <option value="New Caledonia">Nuova Caledonia</option>
                                        <option value="New Zealand">Nuova Zelanda</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Isola Norfolk</option>
                                        <option value="Northern Mariana Islands">Isole Marianne Settentrionali</option>
                                        <option value="Norway">Norvegia</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Territorio Palestinese Occupato</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua Nuova Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Perù</option>
                                        <option value="Philippines">Filippine</option>
                                        <option value="Pitcairn">Isole Pitcairn</option>
                                        <option value="Poland">Polonia</option>
                                        <option value="Portugal">Portogallo</option>
                                        <option value="Puerto Rico">Porto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Riunione</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russian Federation">Federazione Russa</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">Sant'Elena</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts e Nevis</option>
                                        <option value="Saint Lucia">Santa Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre e Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint Vincent e Grenadine</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">São Tomé e Príncipe</option>
                                        <option value="Saudi Arabia">Arabia Saudita</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovacchia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Isole Salomone</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Sudafrica</option>
                                        <option value="South Georgia and The South Sandwich Islands">Georgia del Sud e Isole Sandwich Meridionali</option>
                                        <option value="Spain">Spagna</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard e Jan Mayen</option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Svezia</option>
                                        <option value="Switzerland">Svizzera</option>
                                        <option value="Syrian Arab Republic">Siria</option>
                                        <option value="Taiwan, Province of China">Taiwan</option>
                                        <option value="Tajikistan">Tagikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzania</option>
                                        <option value="Thailand">Thailandia</option>
                                        <option value="Timor-leste">Timor Est</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad e Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turchia</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Isole Turks e Caicos</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ucraina</option>
                                        <option value="United Arab Emirates">Emirati Arabi Uniti</option>
                                        <option value="United Kingdom">Regno Unito</option>
                                        <option value="United States">Stati Uniti</option>
                                        <option value="United States Minor Outlying Islands">Isole minori esterne degli Stati Uniti</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Isole Vergini Britanniche</option>
                                        <option value="Virgin Islands, U.S.">Isole Vergini Americane</option>
                                        <option value="Wallis and Futuna">Wallis e Futuna</option>
                                        <option value="Western Sahara">Sahara Occidentale</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>


                                        @elseif (app()->getLocale() == 'fr')

                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Îles Åland</option>
                                        <option value="Albania">Albanie</option>
                                        <option value="Algeria">Algérie</option>
                                        <option value="American Samoa">Samoa américaines</option>
                                        <option value="Andorra">Andorre</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarctique</option>
                                        <option value="Antigua and Barbuda">Antigua-et-Barbuda</option>
                                        <option value="Argentina">Argentine</option>
                                        <option value="Armenia">Arménie</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australie</option>
                                        <option value="Austria">Autriche</option>
                                        <option value="Azerbaijan">Azerbaïdjan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahreïn</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbade</option>
                                        <option value="Belarus">Biélorussie</option>
                                        <option value="Belgium">Belgique</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Bénin</option>
                                        <option value="Bermuda">Bermudes</option>
                                        <option value="Bhutan">Bhoutan</option>
                                        <option value="Bolivia">Bolivie</option>
                                        <option value="Bosnia and Herzegovina">Bosnie-Herzégovine</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Île Bouvet</option>
                                        <option value="Brazil">Brésil</option>
                                        <option value="British Indian Ocean Territory">Territoire britannique de l'océan Indien</option>
                                        <option value="Brunei Darussalam">Brunéi Darussalam</option>
                                        <option value="Bulgaria">Bulgarie</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodge</option>
                                        <option value="Cameroon">Cameroun</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cap-Vert</option>
                                        <option value="Cayman Islands">Îles Caïmans</option>
                                        <option value="Central African Republic">République centrafricaine</option>
                                        <option value="Chad">Tchad</option>
                                        <option value="Chile">Chili</option>
                                        <option value="China">Chine</option>
                                        <option value="Christmas Island">Île Christmas</option>
                                        <option value="Cocos (Keeling) Islands">Îles Cocos (Keeling)</option>
                                        <option value="Colombia">Colombie</option>
                                        <option value="Comoros">Comores</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">République démocratique du Congo</option>
                                        <option value="Cook Islands">Îles Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Côte d'Ivoire</option>
                                        <option value="Croatia">Croatie</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Chypre</option>
                                        <option value="Czech Republic">République tchèque</option>
                                        <option value="Denmark">Danemark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominique</option>
                                        <option value="Dominican Republic">République dominicaine</option>
                                        <option value="Ecuador">Équateur</option>
                                        <option value="Egypt">Égypte</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinée équatoriale</option>
                                        <option value="Eritrea">Érythrée</option>
                                        <option value="Estonia">Estonie</option>
                                        <option value="Ethiopia">Éthiopie</option>
                                        <option value="Falkland Islands (Malvinas)">Îles Falkland (Malvinas)</option>
                                        <option value="Faroe Islands">Îles Féroé</option>
                                        <option value="Fiji">Fidji</option>
                                        <option value="Finland">Finlande</option>
                                        <option value="France">France</option>
                                        <option value="French Guiana">Guyane française</option>
                                        <option value="French Polynesia">Polynésie française</option>
                                        <option value="French Southern Territories">Terres australes françaises</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambie</option>
                                        <option value="Georgia">Géorgie</option>
                                        <option value="Germany">Allemagne</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Grèce</option>
                                        <option value="Greenland">Groenland</option>
                                        <option value="Grenada">Grenade</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernesey</option>
                                        <option value="Guinea">Guinée</option>
                                        <option value="Guinea-bissau">Guinée-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haïti</option>
                                        <option value="Heard Island and Mcdonald Islands">Îles Heard-et-MacDonald</option>
                                        <option value="Holy See (Vatican City State)">Saint-Siège (État de la Cité du Vatican)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hongrie</option>
                                        <option value="Iceland">Islande</option>
                                        <option value="India">Inde</option>
                                        <option value="Indonesia">Indonésie</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Irak</option>
                                        <option value="Ireland">Irlande</option>
                                        <option value="Isle of Man">Île de Man</option>
                                        <option value="Israel">Israël</option>
                                        <option value="Italy">Italie</option>
                                        <option value="Jamaica">Jamaïque</option>
                                        <option value="Japan">Japon</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordanie</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corée du Nord</option>
                                        <option value="Korea, Republic of">Corée du Sud</option>
                                        <option value="Kuwait">Koweït</option>
                                        <option value="Kyrgyzstan">Kirghizistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettonie</option>
                                        <option value="Lebanon">Liban</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya arabe libyenne</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituanie</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macédoine du Nord</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaisie</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malte</option>
                                        <option value="Marshall Islands">Îles Marshall</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauritanie</option>
                                        <option value="Mauritius">Maurice</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexique</option>
                                        <option value="Micronesia, Federated States of">Micronésie</option>
                                        <option value="Moldova, Republic of">Moldavie</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolie</option>
                                        <option value="Montenegro">Monténégro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Maroc</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibie</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Népal</option>
                                        <option value="Netherlands">Pays-Bas</option>
                                        <option value="Netherlands Antilles">Antilles néerlandaises</option>
                                        <option value="New Caledonia">Nouvelle-Calédonie</option>
                                        <option value="New Zealand">Nouvelle-Zélande</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigéria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Île Norfolk</option>
                                        <option value="Northern Mariana Islands">Îles Mariannes du Nord</option>
                                        <option value="Norway">Norvège</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palaos</option>
                                        <option value="Palestinian Territory, Occupied">Territoire palestinien occupé</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papouasie-Nouvelle-Guinée</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Pérou</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pitcairn">Îles Pitcairn</option>
                                        <option value="Poland">Pologne</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Porto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">La Réunion</option>
                                        <option value="Romania">Roumanie</option>
                                        <option value="Russian Federation">Fédération de Russie</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Helena">Sainte-Hélène</option>
                                        <option value="Saint Kitts and Nevis">Saint-Christophe-et-Niévès</option>
                                        <option value="Saint Lucia">Sainte-Lucie</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre-et-Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint-Vincent-et-les-Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">Saint-Marin</option>
                                        <option value="Sao Tome and Principe">Sao Tomé-et-Principe</option>
                                        <option value="Saudi Arabia">Arabie Saoudite</option>
                                        <option value="Senegal">Sénégal</option>
                                        <option value="Serbia">Serbie</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapour</option>
                                        <option value="Slovakia">Slovaquie</option>
                                        <option value="Slovenia">Slovénie</option>
                                        <option value="Solomon Islands">Îles Salomon</option>
                                        <option value="Somalia">Somalie</option>
                                        <option value="South Africa">Afrique du Sud</option>
                                        <option value="South Georgia and The South Sandwich Islands">Géorgie du Sud et îles Sandwich du Sud</option>
                                        <option value="Spain">Espagne</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Soudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard et Jan Mayen</option>
                                        <option value="Swaziland">Eswatini</option>
                                        <option value="Sweden">Suède</option>
                                        <option value="Switzerland">Suisse</option>
                                        <option value="Syrian Arab Republic">Syrie</option>
                                        <option value="Taiwan, Province of China">Taïwan</option>
                                        <option value="Tajikistan">Tadjikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzanie</option>
                                        <option value="Thailand">Thaïlande</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinité-et-Tobago</option>
                                        <option value="Tunisia">Tunisie</option>
                                        <option value="Turkey">Turquie</option>
                                        <option value="Turkmenistan">Turkménistan</option>
                                        <option value="Turks and Caicos Islands">Îles Turques-et-Caïques</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Ouganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">Émirats arabes unis</option>
                                        <option value="United Kingdom">Royaume-Uni</option>
                                        <option value="United States">États-Unis</option>
                                        <option value="United States Minor Outlying Islands">Îles mineures éloignées des États-Unis</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Ouzbékistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Viêt Nam</option>
                                        <option value="Virgin Islands, British">Îles Vierges britanniques</option>
                                        <option value="Virgin Islands, U.S.">Îles Vierges des États-Unis</option>
                                        <option value="Wallis and Futuna">Wallis-et-Futuna</option>
                                        <option value="Western Sahara">Sahara occidental</option>
                                        <option value="Yemen">Yémen</option>
                                        <option value="Zambia">Zambie</option>
                                        <option value="Zimbabwe">Zimbabwe</option>

                                        @elseif (app()->getLocale() == 'sp')

                                        <option value="Afghanistan">Afganistán</option>
                                        <option value="Åland Islands">Islas Åland</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Argelia</option>
                                        <option value="American Samoa">Samoa Americana</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguila</option>
                                        <option value="Antarctica">Antártida</option>
                                        <option value="Antigua and Barbuda">Antigua y Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaiyán</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Baréin</option>
                                        <option value="Bangladesh">Bangladés</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Bielorrusia</option>
                                        <option value="Belgium">Bélgica</option>
                                        <option value="Belize">Belice</option>
                                        <option value="Benin">Benín</option>
                                        <option value="Bermuda">Bermudas</option>
                                        <option value="Bhutan">Bután</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia y Herzegovina</option>
                                        <option value="Botswana">Botsuana</option>
                                        <option value="Bouvet Island">Isla Bouvet</option>
                                        <option value="Brazil">Brasil</option>
                                        <option value="British Indian Ocean Territory">Territorio Británico del Océano Índico</option>
                                        <option value="Brunei Darussalam">Brunéi Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Camboya</option>
                                        <option value="Cameroon">Camerún</option>
                                        <option value="Canada">Canadá</option>
                                        <option value="Cape Verde">Cabo Verde</option>
                                        <option value="Cayman Islands">Islas Caimán</option>
                                        <option value="Central African Republic">República Centroafricana</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Isla de Navidad</option>
                                        <option value="Cocos (Keeling) Islands">Islas Cocos (Keeling)</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoras</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">República Democrática del Congo</option>
                                        <option value="Cook Islands">Islas Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Costa de Marfil</option>
                                        <option value="Croatia">Croacia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Chipre</option>
                                        <option value="Czech Republic">República Checa</option>
                                        <option value="Denmark">Dinamarca</option>
                                        <option value="Djibouti">Yibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">República Dominicana</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egipto</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinea Ecuatorial</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Etiopía</option>
                                        <option value="Falkland Islands (Malvinas)">Islas Malvinas</option>
                                        <option value="Faroe Islands">Islas Feroe</option>
                                        <option value="Fiji">Fiyi</option>
                                        <option value="Finland">Finlandia</option>
                                        <option value="France">Francia</option>
                                        <option value="French Guiana">Guayana Francesa</option>
                                        <option value="French Polynesia">Polinesia Francesa</option>
                                        <option value="French Southern Territories">Territorios Australes Franceses</option>
                                        <option value="Gabon">Gabón</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Alemania</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Grecia</option>
                                        <option value="Greenland">Groenlandia</option>
                                        <option value="Grenada">Granada</option>
                                        <option value="Guadeloupe">Guadalupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernesey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bisáu</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haití</option>
                                        <option value="Heard Island and Mcdonald Islands">Islas Heard y McDonald</option>
                                        <option value="Holy See (Vatican City State)">Santa Sede (Estado de la Ciudad del Vaticano)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungría</option>
                                        <option value="Iceland">Islandia</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Irán</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Irlanda</option>
                                        <option value="Isle of Man">Isla de Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italia</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japón</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordania</option>
                                        <option value="Kazakhstan">Kazajistán</option>
                                        <option value="Kenya">Kenia</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corea del Norte</option>
                                        <option value="Korea, Republic of">Corea del Sur</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirguistán</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Letonia</option>
                                        <option value="Lebanon">Líbano</option>
                                        <option value="Lesotho">Lesoto</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya Árabe Libia</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituania</option>
                                        <option value="Luxembourg">Luxemburgo</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macedonia del Norte</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malaui</option>
                                        <option value="Malaysia">Malasia</option>
                                        <option value="Maldives">Maldivas</option>
                                        <option value="Mali">Malí</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Islas Marshall</option>
                                        <option value="Martinique">Martinica</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauricio</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">México</option>
                                        <option value="Micronesia, Federated States of">Micronesia</option>
                                        <option value="Moldova, Republic of">Moldavia</option>
                                        <option value="Monaco">Mónaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marruecos</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Países Bajos</option>
                                        <option value="Netherlands Antilles">Antillas Neerlandesas</option>
                                        <option value="New Caledonia">Nueva Caledonia</option>
                                        <option value="New Zealand">Nueva Zelanda</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Níger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Isla Norfolk</option>
                                        <option value="Northern Mariana Islands">Islas Marianas del Norte</option>
                                        <option value="Norway">Noruega</option>
                                        <option value="Oman">Omán</option>
                                        <option value="Pakistan">Pakistán</option>
                                        <option value="Palau">Palaos</option>
                                        <option value="Palestinian Territory, Occupied">Territorio Palestino Ocupado</option>
                                        <option value="Panama">Panamá</option>
                                        <option value="Papua New Guinea">Papúa Nueva Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Perú</option>
                                        <option value="Philippines">Filipinas</option>
                                        <option value="Pitcairn">Islas Pitcairn</option>
                                        <option value="Poland">Polonia</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Reunión</option>
                                        <option value="Romania">Rumanía</option>
                                        <option value="Russian Federation">Federación de Rusia</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">Santa Elena</option>
                                        <option value="Saint Kitts and Nevis">San Cristóbal y Nieves</option>
                                        <option value="Saint Lucia">Santa Lucía</option>
                                        <option value="Saint Pierre and Miquelon">San Pedro y Miquelón</option>
                                        <option value="Saint Vincent and The Grenadines">San Vicente y las Granadinas</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Santo Tomé y Príncipe</option>
                                        <option value="Saudi Arabia">Arabia Saudita</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leona</option>
                                        <option value="Singapore">Singapur</option>
                                        <option value="Slovakia">Eslovaquia</option>
                                        <option value="Slovenia">Eslovenia</option>
                                        <option value="Solomon Islands">Islas Salomón</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Sudáfrica</option>
                                        <option value="South Georgia and The South Sandwich Islands">Georgia del Sur y las Islas Sandwich del Sur</option>
                                        <option value="Spain">España</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudán</option>
                                        <option value="Suriname">Surinam</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard y Jan Mayen</option>
                                        <option value="Swaziland">Esuatini</option>
                                        <option value="Sweden">Suecia</option>
                                        <option value="Switzerland">Suiza</option>
                                        <option value="Syrian Arab Republic">Siria</option>
                                        <option value="Taiwan, Province of China">Taiwán</option>
                                        <option value="Tajikistan">Tayikistán</option>
                                        <option value="Tanzania, United Republic of">Tanzania</option>
                                        <option value="Thailand">Tailandia</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad y Tobago</option>
                                        <option value="Tunisia">Túnez</option>
                                        <option value="Turkey">Turquía</option>
                                        <option value="Turkmenistan">Turkmenistán</option>
                                        <option value="Turks and Caicos Islands">Islas Turcas y Caicos</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ucrania</option>
                                        <option value="United Arab Emirates">Emiratos Árabes Unidos</option>
                                        <option value="United Kingdom">Reino Unido</option>
                                        <option value="United States">Estados Unidos</option>
                                        <option value="United States Minor Outlying Islands">Islas Ultramarinas Menores de Estados Unidos</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistán</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Islas Vírgenes Británicas</option>
                                        <option value="Virgin Islands, U.S.">Islas Vírgenes de los Estados Unidos</option>
                                        <option value="Wallis and Futuna">Wallis y Futuna</option>
                                        <option value="Western Sahara">Sahara Occidental</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabue</option>


                                        @else
                                        <option value="Afghanistan">Afghanistan</option>
                                                            <option value="Åland Islands">Åland Islands</option>
                                                            <option value="Albania">Albania</option>
                                                            <option value="Algeria">Algeria</option>
                                                            <option value="American Samoa">American Samoa</option>
                                                            <option value="Andorra">Andorra</option>
                                                            <option value="Angola">Angola</option>
                                                            <option value="Anguilla">Anguilla</option>
                                                            <option value="Antarctica">Antarctica</option>
                                                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                                            <option value="Argentina">Argentina</option>
                                                            <option value="Armenia">Armenia</option>
                                                            <option value="Aruba">Aruba</option>
                                                            <option value="Australia">Australia</option>
                                                            <option value="Austria">Austria</option>
                                                            <option value="Azerbaijan">Azerbaijan</option>
                                                            <option value="Bahamas">Bahamas</option>
                                                            <option value="Bahrain">Bahrain</option>
                                                            <option value="Bangladesh">Bangladesh</option>
                                                            <option value="Barbados">Barbados</option>
                                                            <option value="Belarus">Belarus</option>
                                                            <option value="Belgium">Belgium</option>
                                                            <option value="Belize">Belize</option>
                                                            <option value="Benin">Benin</option>
                                                            <option value="Bermuda">Bermuda</option>
                                                            <option value="Bhutan">Bhutan</option>
                                                            <option value="Bolivia">Bolivia</option>
                                                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                                            <option value="Botswana">Botswana</option>
                                                            <option value="Bouvet Island">Bouvet Island</option>
                                                            <option value="Brazil">Brazil</option>
                                                            <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                            <option value="Bulgaria">Bulgaria</option>
                                                            <option value="Burkina Faso">Burkina Faso</option>
                                                            <option value="Burundi">Burundi</option>
                                                            <option value="Cambodia">Cambodia</option>
                                                            <option value="Cameroon">Cameroon</option>
                                                            <option value="Canada">Canada</option>
                                                            <option value="Cape Verde">Cape Verde</option>
                                                            <option value="Cayman Islands">Cayman Islands</option>
                                                            <option value="Central African Republic">Central African Republic</option>
                                                            <option value="Chad">Chad</option>
                                                            <option value="Chile">Chile</option>
                                                            <option value="China">China</option>
                                                            <option value="Christmas Island">Christmas Island</option>
                                                            <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                                            <option value="Colombia">Colombia</option>
                                                            <option value="Comoros">Comoros</option>
                                                            <option value="Congo">Congo</option>
                                                            <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                                                            <option value="Cook Islands">Cook Islands</option>
                                                            <option value="Costa Rica">Costa Rica</option>
                                                            <option value="Cote D'ivoire">Cote D'ivoire</option>
                                                            <option value="Croatia">Croatia</option>
                                                            <option value="Cuba">Cuba</option>
                                                            <option value="Cyprus">Cyprus</option>
                                                            <option value="Czech Republic">Czech Republic</option>
                                                            <option value="Denmark">Denmark</option>
                                                            <option value="Djibouti">Djibouti</option>
                                                            <option value="Dominica">Dominica</option>
                                                            <option value="Dominican Republic">Dominican Republic</option>
                                                            <option value="Ecuador">Ecuador</option>
                                                            <option value="Egypt">Egypt</option>
                                                            <option value="El Salvador">El Salvador</option>
                                                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                            <option value="Eritrea">Eritrea</option>
                                                            <option value="Estonia">Estonia</option>
                                                            <option value="Ethiopia">Ethiopia</option>
                                                            <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                                            <option value="Faroe Islands">Faroe Islands</option>
                                                            <option value="Fiji">Fiji</option>
                                                            <option value="Finland">Finland</option>
                                                            <option value="France">France</option>
                                                            <option value="French Guiana">French Guiana</option>
                                                            <option value="French Polynesia">French Polynesia</option>
                                                            <option value="French Southern Territories">French Southern Territories</option>
                                                            <option value="Gabon">Gabon</option>
                                                            <option value="Gambia">Gambia</option>
                                                            <option value="Georgia">Georgia</option>
                                                            <option value="Germany">Germany</option>
                                                            <option value="Ghana">Ghana</option>
                                                            <option value="Gibraltar">Gibraltar</option>
                                                            <option value="Greece">Greece</option>
                                                            <option value="Greenland">Greenland</option>
                                                            <option value="Grenada">Grenada</option>
                                                            <option value="Guadeloupe">Guadeloupe</option>
                                                            <option value="Guam">Guam</option>
                                                            <option value="Guatemala">Guatemala</option>
                                                            <option value="Guernsey">Guernsey</option>
                                                            <option value="Guinea">Guinea</option>
                                                            <option value="Guinea-bissau">Guinea-bissau</option>
                                                            <option value="Guyana">Guyana</option>
                                                            <option value="Haiti">Haiti</option>
                                                            <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                                                            <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                                            <option value="Honduras">Honduras</option>
                                                            <option value="Hong Kong">Hong Kong</option>
                                                            <option value="Hungary">Hungary</option>
                                                            <option value="Iceland">Iceland</option>
                                                            <option value="India">India</option>
                                                            <option value="Indonesia">Indonesia</option>
                                                            <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                                                            <option value="Iraq">Iraq</option>
                                                            <option value="Ireland">Ireland</option>
                                                            <option value="Isle of Man">Isle of Man</option>
                                                            <option value="Israel">Israel</option>
                                                            <option value="Italy">Italy</option>
                                                            <option value="Jamaica">Jamaica</option>
                                                            <option value="Japan">Japan</option>
                                                            <option value="Jersey">Jersey</option>
                                                            <option value="Jordan">Jordan</option>
                                                            <option value="Kazakhstan">Kazakhstan</option>
                                                            <option value="Kenya">Kenya</option>
                                                            <option value="Kiribati">Kiribati</option>
                                                            <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                                                            <option value="Korea, Republic of">Korea, Republic of</option>
                                                            <option value="Kuwait">Kuwait</option>
                                                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                            <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                                            <option value="Latvia">Latvia</option>
                                                            <option value="Lebanon">Lebanon</option>
                                                            <option value="Lesotho">Lesotho</option>
                                                            <option value="Liberia">Liberia</option>
                                                            <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                                                            <option value="Liechtenstein">Liechtenstein</option>
                                                            <option value="Lithuania">Lithuania</option>
                                                            <option value="Luxembourg">Luxembourg</option>
                                                            <option value="Macao">Macao</option>
                                                            <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                                                            <option value="Madagascar">Madagascar</option>
                                                            <option value="Malawi">Malawi</option>
                                                            <option value="Malaysia">Malaysia</option>
                                                            <option value="Maldives">Maldives</option>
                                                            <option value="Mali">Mali</option>
                                                            <option value="Malta">Malta</option>
                                                            <option value="Marshall Islands">Marshall Islands</option>
                                                            <option value="Martinique">Martinique</option>
                                                            <option value="Mauritania">Mauritania</option>
                                                            <option value="Mauritius">Mauritius</option>
                                                            <option value="Mayotte">Mayotte</option>
                                                            <option value="Mexico">Mexico</option>
                                                            <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                                                            <option value="Moldova, Republic of">Moldova, Republic of</option>
                                                            <option value="Monaco">Monaco</option>
                                                            <option value="Mongolia">Mongolia</option>
                                                            <option value="Montenegro">Montenegro</option>
                                                            <option value="Montserrat">Montserrat</option>
                                                            <option value="Morocco">Morocco</option>
                                                            <option value="Mozambique">Mozambique</option>
                                                            <option value="Myanmar">Myanmar</option>
                                                            <option value="Namibia">Namibia</option>
                                                            <option value="Nauru">Nauru</option>
                                                            <option value="Nepal">Nepal</option>
                                                            <option value="Netherlands">Netherlands</option>
                                                            <option value="Netherlands Antilles">Netherlands Antilles</option>
                                                            <option value="New Caledonia">New Caledonia</option>
                                                            <option value="New Zealand">New Zealand</option>
                                                            <option value="Nicaragua">Nicaragua</option>
                                                            <option value="Niger">Niger</option>
                                                            <option value="Nigeria">Nigeria</option>
                                                            <option value="Niue">Niue</option>
                                                            <option value="Norfolk Island">Norfolk Island</option>
                                                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                                            <option value="Norway">Norway</option>
                                                            <option value="Oman">Oman</option>
                                                            <option value="Pakistan">Pakistan</option>
                                                            <option value="Palau">Palau</option>
                                                            <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                                                            <option value="Panama">Panama</option>
                                                            <option value="Papua New Guinea">Papua New Guinea</option>
                                                            <option value="Paraguay">Paraguay</option>
                                                            <option value="Peru">Peru</option>
                                                            <option value="Philippines">Philippines</option>
                                                            <option value="Pitcairn">Pitcairn</option>
                                                            <option value="Poland">Poland</option>
                                                            <option value="Portugal">Portugal</option>
                                                            <option value="Puerto Rico">Puerto Rico</option>
                                                            <option value="Qatar">Qatar</option>
                                                            <option value="Reunion">Reunion</option>
                                                            <option value="Romania">Romania</option>
                                                            <option value="Russian Federation">Russian Federation</option>
                                                            <option value="Rwanda">Rwanda</option>
                                                            <option value="Saint Helena">Saint Helena</option>
                                                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                                            <option value="Saint Lucia">Saint Lucia</option>
                                                            <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                                            <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                                                            <option value="Samoa">Samoa</option>
                                                            <option value="San Marino">San Marino</option>
                                                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                                            <option value="Saudi Arabia">Saudi Arabia</option>
                                                            <option value="Senegal">Senegal</option>
                                                            <option value="Serbia">Serbia</option>
                                                            <option value="Seychelles">Seychelles</option>
                                                            <option value="Sierra Leone">Sierra Leone</option>
                                                            <option value="Singapore">Singapore</option>
                                                            <option value="Slovakia">Slovakia</option>
                                                            <option value="Slovenia">Slovenia</option>
                                                            <option value="Solomon Islands">Solomon Islands</option>
                                                            <option value="Somalia">Somalia</option>
                                                            <option value="South Africa">South Africa</option>
                                                            <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                                                            <option value="Spain">Spain</option>
                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                            <option value="Sudan">Sudan</option>
                                                            <option value="Suriname">Suriname</option>
                                                            <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                                            <option value="Swaziland">Swaziland</option>
                                                            <option value="Sweden">Sweden</option>
                                                            <option value="Switzerland">Switzerland</option>
                                                            <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                                                            <option value="Taiwan">Taiwan</option>
                                                            <option value="Tajikistan">Tajikistan</option>
                                                            <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                                                            <option value="Thailand">Thailand</option>
                                                            <option value="Timor-leste">Timor-leste</option>
                                                            <option value="Togo">Togo</option>
                                                            <option value="Tokelau">Tokelau</option>
                                                            <option value="Tonga">Tonga</option>
                                                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                                            <option value="Tunisia">Tunisia</option>
                                                            <option value="Turkey">Turkey</option>
                                                            <option value="Turkmenistan">Turkmenistan</option>
                                                            <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                                            <option value="Tuvalu">Tuvalu</option>
                                                            <option value="Uganda">Uganda</option>
                                                            <option value="Ukraine">Ukraine</option>
                                                            <option value="United Arab Emirates">United Arab Emirates</option>
                                                            <option value="United Kingdom">United Kingdom</option>
                                                            <option value="United States">United States</option>
                                                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                                            <option value="Uruguay">Uruguay</option>
                                                            <option value="Uzbekistan">Uzbekistan</option>
                                                            <option value="Vanuatu">Vanuatu</option>
                                                            <option value="Venezuela">Venezuela</option>
                                                            <option value="Viet Nam">Viet Nam</option>
                                                            <option value="Virgin Islands, British">Virgin Islands, British</option>
                                                            <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                                            <option value="Wallis and Futuna">Wallis and Futuna</option>
                                                            <option value="Western Sahara">Western Sahara</option>
                                                            <option value="Yemen">Yemen</option>
                                                            <option value="Zambia">Zambia</option>
                                                            <option value="Zimbabwe">Zimbabwe</option>
                                        @endif
                                        @endif
                                    </select>
                                    @error('billing_country')<i class="text-danger">{{ $message }}</i>@enderror
                                </div>
                            </div>
                            <div class="form-group">
                                <label>@lang('public.street_address')</label>
                                <input type="text" placeholder="@lang('public.house_number_street_name')" class="form-control form-control-md mb-2" value="{{ old('address', isset($userInformation) ? $userInformation->address : null) }}" name="billing_address" id="billing_address" required>
                                @error('billing_address')<i class="text-danger">{{ $message }}</i>@enderror
                            </div>
                            <div class="row gutter-sm">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>@lang('public.town_city')</label>
                                        <input type="text" class="form-control form-control-md" value="{{ old('city', isset($userInformation) ? $userInformation->city : null) }}" name="billing_city" id="billing_city" required>
                                        @error('billing_city')<i class="text-danger">{{ $message }}</i>@enderror
                                    </div>
                                    <div class="form-group">
                                        <label>@lang('public.zip')</label>
                                        <input type="text" class="form-control form-control-md" value="{{ old('zip', isset($userInformation) ? $userInformation->zip : null) }}" name="billing_zip" id="billing_zip" required>
                                        @error('billing_zip')<i class="text-danger">{{ $message }}</i>@enderror
                                    </div>
                                </div>
                                {{-- <div class="col-md-6">
                                    <div class="form-group">
                                        <label>@lang('public.division')</label>
                                        <div class="select-box">
                                            <select name="billing_state" id="billing_state" class="form-control form-control-md" required>
                                                @if($userInformation->state != null)
                                                <option value="{{ $userInformation->state }}">{{ $userInformation->state }}</option>
                                                @else
                                                <option value="bangladesh">@lang('public.dhaka')</option>
                                                <option value="nepal">@lang('public.chittagong')</option>
                                                <option value="india">@lang('public.barisal')</option>
                                                <option value="bangladesh">@lang('public.khulna')</option>
                                                <option value="nepal">@lang('public.rajshahi')</option>
                                                <option value="india">@lang('public.rangpur')</option>
                                                <option value="india">@lang('public.sylhet')</option>
                                                <option value="india">@lang('public.mymensingh')</option>
                                                @endif
                                            </select>
                                            @error('billing_state')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>@lang('public.phone')</label>
                                        <input type="text" class="form-control form-control-md" value="{{ old('mobile', isset($userInformation) ? $userInformation->mobile : null) }}" name="billing_mobile" id="billing_mobile" required>
                                        @error('billing_mobile')<i class="text-danger">{{ $message }}</i>@enderror
                                    </div>
                                </div> --}}
                            </div>
                            <div class="form-group mb-7">
                                <label>@lang('public.email_address') *</label>
                                <input type="email" value="{{ old('email', isset($userInformation) ? $userInformation->email : null) }}" class="form-control form-control-md" name="billing_email" id="billing_email" required>
                                @error('billing_email')<i class="text-danger">{{ $message }}</i>@enderror
                            </div>
                            <div class="form-group checkbox pb-2">
                                <input type="checkbox" class="custom-checkbox" id="billtoship">
                                <label for="shipping-toggle">@lang('public.shipping_address_same')</label>
                            </div>

                            <div class="">
                                <br>
                                <h3 class="title billing-title text-uppercase ls-10 pt-1 pb-3 mb-0">
                                    @lang('public.shipping_details')
                                </h3>
                                <div class="row gutter-sm">
                                    <div class="col-xs-12">
                                        <div class="form-group">
                                            <label>@lang('public.full_name') *</label>
                                            <input type="text" class="form-control form-control-md" name="shipping_name" id="shipping_name" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>@lang('public.country_region') *</label>
                                    <div class="select-box">
                                        <select name="shipping_country" id="shipping_country" class="form-control form-control-md">
                                        @if($userInformation->country != null)
                                        <option value="{{ $userInformation->country }}">{{ $userInformation->country }}</option>
                                        @else
                                        <option value="" disabled>@lang('public.country')</option>
                                        @if (app()->getLocale() == 'gr')
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Åland-Inseln</option>
                                        <option value="Albania">Albanien</option>
                                        <option value="Algeria">Algerien</option>
                                        <option value="American Samoa">Amerikanisch-Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarktis</option>
                                        <option value="Antigua and Barbuda">Antigua und Barbuda</option>
                                        <option value="Argentina">Argentinien</option>
                                        <option value="Armenia">Armenien</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australien</option>
                                        <option value="Austria">Österreich</option>
                                        <option value="Azerbaijan">Aserbaidschan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesch</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Weißrussland</option>
                                        <option value="Belgium">Belgien</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivien</option>
                                        <option value="Bosnia and Herzegovina">Bosnien und Herzegowina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Bouvetinsel</option>
                                        <option value="Brazil">Brasilien</option>
                                        <option value="British Indian Ocean Territory">Britisches Territorium im Indischen Ozean</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgarien</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Kambodscha</option>
                                        <option value="Cameroon">Kamerun</option>
                                        <option value="Canada">Kanada</option>
                                        <option value="Cape Verde">Kap Verde</option>
                                        <option value="Cayman Islands">Kaimaninseln</option>
                                        <option value="Central African Republic">Zentralafrikanische Republik</option>
                                        <option value="Chad">Tschad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Weihnachtsinsel</option>
                                        <option value="Cocos (Keeling) Islands">Kokosinseln</option>
                                        <option value="Colombia">Kolumbien</option>
                                        <option value="Comoros">Komoren</option>
                                        <option value="Congo">Kongo</option>
                                        <option value="Congo, The Democratic Republic of The">Demokratische Republik Kongo</option>
                                        <option value="Cook Islands">Cookinseln</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Elfenbeinküste</option>
                                        <option value="Croatia">Kroatien</option>
                                        <option value="Cuba">Kuba</option>
                                        <option value="Cyprus">Zypern</option>
                                        <option value="Czech Republic">Tschechische Republik</option>
                                        <option value="Denmark">Dänemark</option>
                                        <option value="Djibouti">Dschibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominikanische Republik</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Ägypten</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Äquatorialguinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estland</option>
                                        <option value="Ethiopia">Äthiopien</option>
                                        <option value="Falkland Islands (Malvinas)">Falklandinseln (Malvinas)</option>
                                        <option value="Faroe Islands">Färöer-Inseln</option>
                                        <option value="Fiji">Fidschi</option>
                                        <option value="Finland">Finnland</option>
                                        <option value="France">Frankreich</option>
                                        <option value="French Guiana">Französisch-Guayana</option>
                                        <option value="French Polynesia">Französisch-Polynesien</option>
                                        <option value="French Southern Territories">Französische Süd- und Antarktisgebiete</option>
                                        <option value="Gabon">Gabun</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgien</option>
                                        <option value="Germany">Deutschland</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Griechenland</option>
                                        <option value="Greenland">Grönland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Heard- und McDonald-Inseln</option>
                                        <option value="Holy See (Vatican City State)">Heiliger Stuhl (Vatikanstadt)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hongkong</option>
                                        <option value="Hungary">Ungarn</option>
                                        <option value="Iceland">Island</option>
                                        <option value="India">Indien</option>
                                        <option value="Indonesia">Indonesien</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Irak</option>
                                        <option value="Ireland">Irland</option>
                                        <option value="Isle of Man">Isle of Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italien</option>
                                        <option value="Jamaica">Jamaika</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordanien</option>
                                        <option value="Kazakhstan">Kasachstan</option>
                                        <option value="Kenya">Kenia</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Nordkorea</option>
                                        <option value="Korea, Republic of">Südkorea</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirgisistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettland</option>
                                        <option value="Lebanon">Libanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Libysch-Arabische Dschamahirija</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Litauen</option>
                                        <option value="Luxembourg">Luxemburg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Nordmazedonien</option>
                                        <option value="Madagascar">Madagaskar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Malediven</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshallinseln</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauretanien</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexiko</option>
                                        <option value="Micronesia, Federated States of">Mikronesien</option>
                                        <option value="Moldova, Republic of">Moldau</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolei</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marokko</option>
                                        <option value="Mozambique">Mosambik</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Niederlande</option>
                                        <option value="Netherlands Antilles">Niederländische Antillen</option>
                                        <option value="New Caledonia">Neukaledonien</option>
                                        <option value="New Zealand">Neuseeland</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Norfolkinsel</option>
                                        <option value="Northern Mariana Islands">Nördliche Marianen</option>
                                        <option value="Norway">Norwegen</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Besetztes Palästinensisches Gebiet</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua-Neuguinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippinen</option>
                                        <option value="Pitcairn">Pitcairninseln</option>
                                        <option value="Poland">Polen</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Katar</option>
                                        <option value="Reunion">Réunion</option>
                                        <option value="Romania">Rumänien</option>
                                        <option value="Russian Federation">Russland</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">St. Helena</option>
                                        <option value="Saint Kitts and Nevis">St. Kitts und Nevis</option>
                                        <option value="Saint Lucia">St. Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre und Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">St. Vincent und die Grenadinen</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">São Tomé und Príncipe</option>
                                        <option value="Saudi Arabia">Saudi-Arabien</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbien</option>
                                        <option value="Seychelles">Seychellen</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapur</option>
                                        <option value="Slovakia">Slowakei</option>
                                        <option value="Slovenia">Slowenien</option>
                                        <option value="Solomon Islands">Salomonen</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Südafrika</option>
                                        <option value="South Georgia and The South Sandwich Islands">Südgeorgien und die Südlichen Sandwichinseln</option>
                                        <option value="Spain">Spanien</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard und Jan Mayen</option>
                                        <option value="Swaziland">Swasiland</option>
                                        <option value="Sweden">Schweden</option>
                                        <option value="Switzerland">Schweiz</option>
                                        <option value="Syrian Arab Republic">Syrien</option>
                                        <option value="Taiwan, Province of China">Taiwan</option>
                                        <option value="Tajikistan">Tadschikistan</option>
                                        <option value="Tanzania, United Republic of">Tansania</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad und Tobago</option>
                                        <option value="Tunisia">Tunesien</option>
                                        <option value="Turkey">Türkei</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Turks- und Caicosinseln</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">Vereinigte Arabische Emirate</option>
                                        <option value="United Kingdom">Vereinigtes Königreich</option>
                                        <option value="United States">Vereinigte Staaten</option>
                                        <option value="United States Minor Outlying Islands">Kleinere Amerikanische Überseeinseln</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Usbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Britische Jungferninseln</option>
                                        <option value="Virgin Islands, U.S.">Amerikanische Jungferninseln</option>
                                        <option value="Wallis and Futuna">Wallis und Futuna</option>
                                        <option value="Western Sahara">Westsahara</option>
                                        <option value="Yemen">Jemen</option>
                                        <option value="Zambia">Sambia</option>
                                        <option value="Zimbabwe">Simbabwe</option>

                                        @elseif (app()->getLocale() == 'it')

                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Isole Åland</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">Samoa Americane</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antartide</option>
                                        <option value="Antigua and Barbuda">Antigua e Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaigian</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrein</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Bielorussia</option>
                                        <option value="Belgium">Belgio</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia ed Erzegovina</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Isola Bouvet</option>
                                        <option value="Brazil">Brasile</option>
                                        <option value="British Indian Ocean Territory">Territorio britannico dell'Oceano Indiano</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambogia</option>
                                        <option value="Cameroon">Camerun</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Capo Verde</option>
                                        <option value="Cayman Islands">Isole Cayman</option>
                                        <option value="Central African Republic">Repubblica Centrafricana</option>
                                        <option value="Chad">Ciad</option>
                                        <option value="Chile">Cile</option>
                                        <option value="China">Cina</option>
                                        <option value="Christmas Island">Isola di Natale</option>
                                        <option value="Cocos (Keeling) Islands">Isole Cocos (Keeling)</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comore</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">Repubblica Democratica del Congo</option>
                                        <option value="Cook Islands">Isole Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Costa d'Avorio</option>
                                        <option value="Croatia">Croazia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cipro</option>
                                        <option value="Czech Republic">Repubblica Ceca</option>
                                        <option value="Denmark">Danimarca</option>
                                        <option value="Djibouti">Gibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Repubblica Dominicana</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egitto</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinea Equatoriale</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Etiopia</option>
                                        <option value="Falkland Islands (Malvinas)">Isole Falkland (Malvine)</option>
                                        <option value="Faroe Islands">Isole Faroe</option>
                                        <option value="Fiji">Figi</option>
                                        <option value="Finland">Finlandia</option>
                                        <option value="France">Francia</option>
                                        <option value="French Guiana">Guyana Francese</option>
                                        <option value="French Polynesia">Polinesia Francese</option>
                                        <option value="French Southern Territories">Territori Francesi del Sud</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germania</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibilterra</option>
                                        <option value="Greece">Grecia</option>
                                        <option value="Greenland">Groenlandia</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadalupa</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Isole Heard e McDonald</option>
                                        <option value="Holy See (Vatican City State)">Santa Sede (Città del Vaticano)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Ungheria</option>
                                        <option value="Iceland">Islanda</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Irlanda</option>
                                        <option value="Isle of Man">Isola di Man</option>
                                        <option value="Israel">Israele</option>
                                        <option value="Italy">Italia</option>
                                        <option value="Jamaica">Giamaica</option>
                                        <option value="Japan">Giappone</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Giordania</option>
                                        <option value="Kazakhstan">Kazakistan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corea del Nord</option>
                                        <option value="Korea, Republic of">Corea del Sud</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirghizistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettonia</option>
                                        <option value="Lebanon">Libano</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya Araba Libica</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituania</option>
                                        <option value="Luxembourg">Lussemburgo</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macedonia del Nord</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldive</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Isole Marshall</option>
                                        <option value="Martinique">Martinica</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Messico</option>
                                        <option value="Micronesia, Federated States of">Micronesia</option>
                                        <option value="Moldova, Republic of">Moldavia</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marocco</option>
                                        <option value="Mozambique">Mozambico</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Paesi Bassi</option>
                                        <option value="Netherlands Antilles">Antille Olandesi</option>
                                        <option value="New Caledonia">Nuova Caledonia</option>
                                        <option value="New Zealand">Nuova Zelanda</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Isola Norfolk</option>
                                        <option value="Northern Mariana Islands">Isole Marianne Settentrionali</option>
                                        <option value="Norway">Norvegia</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Territorio Palestinese Occupato</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua Nuova Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Perù</option>
                                        <option value="Philippines">Filippine</option>
                                        <option value="Pitcairn">Isole Pitcairn</option>
                                        <option value="Poland">Polonia</option>
                                        <option value="Portugal">Portogallo</option>
                                        <option value="Puerto Rico">Porto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Riunione</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russian Federation">Federazione Russa</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">Sant'Elena</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts e Nevis</option>
                                        <option value="Saint Lucia">Santa Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre e Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint Vincent e Grenadine</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">São Tomé e Príncipe</option>
                                        <option value="Saudi Arabia">Arabia Saudita</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovacchia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Isole Salomone</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Sudafrica</option>
                                        <option value="South Georgia and The South Sandwich Islands">Georgia del Sud e Isole Sandwich Meridionali</option>
                                        <option value="Spain">Spagna</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard e Jan Mayen</option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Svezia</option>
                                        <option value="Switzerland">Svizzera</option>
                                        <option value="Syrian Arab Republic">Siria</option>
                                        <option value="Taiwan, Province of China">Taiwan</option>
                                        <option value="Tajikistan">Tagikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzania</option>
                                        <option value="Thailand">Thailandia</option>
                                        <option value="Timor-leste">Timor Est</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad e Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turchia</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Isole Turks e Caicos</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ucraina</option>
                                        <option value="United Arab Emirates">Emirati Arabi Uniti</option>
                                        <option value="United Kingdom">Regno Unito</option>
                                        <option value="United States">Stati Uniti</option>
                                        <option value="United States Minor Outlying Islands">Isole minori esterne degli Stati Uniti</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Isole Vergini Britanniche</option>
                                        <option value="Virgin Islands, U.S.">Isole Vergini Americane</option>
                                        <option value="Wallis and Futuna">Wallis e Futuna</option>
                                        <option value="Western Sahara">Sahara Occidentale</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>


                                        @elseif (app()->getLocale() == 'fr')

                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Îles Åland</option>
                                        <option value="Albania">Albanie</option>
                                        <option value="Algeria">Algérie</option>
                                        <option value="American Samoa">Samoa américaines</option>
                                        <option value="Andorra">Andorre</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarctique</option>
                                        <option value="Antigua and Barbuda">Antigua-et-Barbuda</option>
                                        <option value="Argentina">Argentine</option>
                                        <option value="Armenia">Arménie</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australie</option>
                                        <option value="Austria">Autriche</option>
                                        <option value="Azerbaijan">Azerbaïdjan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahreïn</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbade</option>
                                        <option value="Belarus">Biélorussie</option>
                                        <option value="Belgium">Belgique</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Bénin</option>
                                        <option value="Bermuda">Bermudes</option>
                                        <option value="Bhutan">Bhoutan</option>
                                        <option value="Bolivia">Bolivie</option>
                                        <option value="Bosnia and Herzegovina">Bosnie-Herzégovine</option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Île Bouvet</option>
                                        <option value="Brazil">Brésil</option>
                                        <option value="British Indian Ocean Territory">Territoire britannique de l'océan Indien</option>
                                        <option value="Brunei Darussalam">Brunéi Darussalam</option>
                                        <option value="Bulgaria">Bulgarie</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodge</option>
                                        <option value="Cameroon">Cameroun</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cap-Vert</option>
                                        <option value="Cayman Islands">Îles Caïmans</option>
                                        <option value="Central African Republic">République centrafricaine</option>
                                        <option value="Chad">Tchad</option>
                                        <option value="Chile">Chili</option>
                                        <option value="China">Chine</option>
                                        <option value="Christmas Island">Île Christmas</option>
                                        <option value="Cocos (Keeling) Islands">Îles Cocos (Keeling)</option>
                                        <option value="Colombia">Colombie</option>
                                        <option value="Comoros">Comores</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">République démocratique du Congo</option>
                                        <option value="Cook Islands">Îles Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Côte d'Ivoire</option>
                                        <option value="Croatia">Croatie</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Chypre</option>
                                        <option value="Czech Republic">République tchèque</option>
                                        <option value="Denmark">Danemark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominique</option>
                                        <option value="Dominican Republic">République dominicaine</option>
                                        <option value="Ecuador">Équateur</option>
                                        <option value="Egypt">Égypte</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinée équatoriale</option>
                                        <option value="Eritrea">Érythrée</option>
                                        <option value="Estonia">Estonie</option>
                                        <option value="Ethiopia">Éthiopie</option>
                                        <option value="Falkland Islands (Malvinas)">Îles Falkland (Malvinas)</option>
                                        <option value="Faroe Islands">Îles Féroé</option>
                                        <option value="Fiji">Fidji</option>
                                        <option value="Finland">Finlande</option>
                                        <option value="France">France</option>
                                        <option value="French Guiana">Guyane française</option>
                                        <option value="French Polynesia">Polynésie française</option>
                                        <option value="French Southern Territories">Terres australes françaises</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambie</option>
                                        <option value="Georgia">Géorgie</option>
                                        <option value="Germany">Allemagne</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Grèce</option>
                                        <option value="Greenland">Groenland</option>
                                        <option value="Grenada">Grenade</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernesey</option>
                                        <option value="Guinea">Guinée</option>
                                        <option value="Guinea-bissau">Guinée-Bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haïti</option>
                                        <option value="Heard Island and Mcdonald Islands">Îles Heard-et-MacDonald</option>
                                        <option value="Holy See (Vatican City State)">Saint-Siège (État de la Cité du Vatican)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hongrie</option>
                                        <option value="Iceland">Islande</option>
                                        <option value="India">Inde</option>
                                        <option value="Indonesia">Indonésie</option>
                                        <option value="Iran, Islamic Republic of">Iran</option>
                                        <option value="Iraq">Irak</option>
                                        <option value="Ireland">Irlande</option>
                                        <option value="Isle of Man">Île de Man</option>
                                        <option value="Israel">Israël</option>
                                        <option value="Italy">Italie</option>
                                        <option value="Jamaica">Jamaïque</option>
                                        <option value="Japan">Japon</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordanie</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corée du Nord</option>
                                        <option value="Korea, Republic of">Corée du Sud</option>
                                        <option value="Kuwait">Koweït</option>
                                        <option value="Kyrgyzstan">Kirghizistan</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Lettonie</option>
                                        <option value="Lebanon">Liban</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya arabe libyenne</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituanie</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macédoine du Nord</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaisie</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malte</option>
                                        <option value="Marshall Islands">Îles Marshall</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauritanie</option>
                                        <option value="Mauritius">Maurice</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexique</option>
                                        <option value="Micronesia, Federated States of">Micronésie</option>
                                        <option value="Moldova, Republic of">Moldavie</option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolie</option>
                                        <option value="Montenegro">Monténégro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Maroc</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibie</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Népal</option>
                                        <option value="Netherlands">Pays-Bas</option>
                                        <option value="Netherlands Antilles">Antilles néerlandaises</option>
                                        <option value="New Caledonia">Nouvelle-Calédonie</option>
                                        <option value="New Zealand">Nouvelle-Zélande</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigéria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Île Norfolk</option>
                                        <option value="Northern Mariana Islands">Îles Mariannes du Nord</option>
                                        <option value="Norway">Norvège</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palaos</option>
                                        <option value="Palestinian Territory, Occupied">Territoire palestinien occupé</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papouasie-Nouvelle-Guinée</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Pérou</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pitcairn">Îles Pitcairn</option>
                                        <option value="Poland">Pologne</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Porto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">La Réunion</option>
                                        <option value="Romania">Roumanie</option>
                                        <option value="Russian Federation">Fédération de Russie</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Helena">Sainte-Hélène</option>
                                        <option value="Saint Kitts and Nevis">Saint-Christophe-et-Niévès</option>
                                        <option value="Saint Lucia">Sainte-Lucie</option>
                                        <option value="Saint Pierre and Miquelon">Saint-Pierre-et-Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint-Vincent-et-les-Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">Saint-Marin</option>
                                        <option value="Sao Tome and Principe">Sao Tomé-et-Principe</option>
                                        <option value="Saudi Arabia">Arabie Saoudite</option>
                                        <option value="Senegal">Sénégal</option>
                                        <option value="Serbia">Serbie</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapour</option>
                                        <option value="Slovakia">Slovaquie</option>
                                        <option value="Slovenia">Slovénie</option>
                                        <option value="Solomon Islands">Îles Salomon</option>
                                        <option value="Somalia">Somalie</option>
                                        <option value="South Africa">Afrique du Sud</option>
                                        <option value="South Georgia and The South Sandwich Islands">Géorgie du Sud et îles Sandwich du Sud</option>
                                        <option value="Spain">Espagne</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Soudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard et Jan Mayen</option>
                                        <option value="Swaziland">Eswatini</option>
                                        <option value="Sweden">Suède</option>
                                        <option value="Switzerland">Suisse</option>
                                        <option value="Syrian Arab Republic">Syrie</option>
                                        <option value="Taiwan, Province of China">Taïwan</option>
                                        <option value="Tajikistan">Tadjikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzanie</option>
                                        <option value="Thailand">Thaïlande</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinité-et-Tobago</option>
                                        <option value="Tunisia">Tunisie</option>
                                        <option value="Turkey">Turquie</option>
                                        <option value="Turkmenistan">Turkménistan</option>
                                        <option value="Turks and Caicos Islands">Îles Turques-et-Caïques</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Ouganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">Émirats arabes unis</option>
                                        <option value="United Kingdom">Royaume-Uni</option>
                                        <option value="United States">États-Unis</option>
                                        <option value="United States Minor Outlying Islands">Îles mineures éloignées des États-Unis</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Ouzbékistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Viêt Nam</option>
                                        <option value="Virgin Islands, British">Îles Vierges britanniques</option>
                                        <option value="Virgin Islands, U.S.">Îles Vierges des États-Unis</option>
                                        <option value="Wallis and Futuna">Wallis-et-Futuna</option>
                                        <option value="Western Sahara">Sahara occidental</option>
                                        <option value="Yemen">Yémen</option>
                                        <option value="Zambia">Zambie</option>
                                        <option value="Zimbabwe">Zimbabwe</option>

                                        @elseif (app()->getLocale() == 'sp')

                                        <option value="Afghanistan">Afganistán</option>
                                        <option value="Åland Islands">Islas Åland</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Argelia</option>
                                        <option value="American Samoa">Samoa Americana</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguila</option>
                                        <option value="Antarctica">Antártida</option>
                                        <option value="Antigua and Barbuda">Antigua y Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaiyán</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Baréin</option>
                                        <option value="Bangladesh">Bangladés</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Bielorrusia</option>
                                        <option value="Belgium">Bélgica</option>
                                        <option value="Belize">Belice</option>
                                        <option value="Benin">Benín</option>
                                        <option value="Bermuda">Bermudas</option>
                                        <option value="Bhutan">Bután</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia y Herzegovina</option>
                                        <option value="Botswana">Botsuana</option>
                                        <option value="Bouvet Island">Isla Bouvet</option>
                                        <option value="Brazil">Brasil</option>
                                        <option value="British Indian Ocean Territory">Territorio Británico del Océano Índico</option>
                                        <option value="Brunei Darussalam">Brunéi Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Camboya</option>
                                        <option value="Cameroon">Camerún</option>
                                        <option value="Canada">Canadá</option>
                                        <option value="Cape Verde">Cabo Verde</option>
                                        <option value="Cayman Islands">Islas Caimán</option>
                                        <option value="Central African Republic">República Centroafricana</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Isla de Navidad</option>
                                        <option value="Cocos (Keeling) Islands">Islas Cocos (Keeling)</option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoras</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">República Democrática del Congo</option>
                                        <option value="Cook Islands">Islas Cook</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Costa de Marfil</option>
                                        <option value="Croatia">Croacia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Chipre</option>
                                        <option value="Czech Republic">República Checa</option>
                                        <option value="Denmark">Dinamarca</option>
                                        <option value="Djibouti">Yibuti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">República Dominicana</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egipto</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Guinea Ecuatorial</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Etiopía</option>
                                        <option value="Falkland Islands (Malvinas)">Islas Malvinas</option>
                                        <option value="Faroe Islands">Islas Feroe</option>
                                        <option value="Fiji">Fiyi</option>
                                        <option value="Finland">Finlandia</option>
                                        <option value="France">Francia</option>
                                        <option value="French Guiana">Guayana Francesa</option>
                                        <option value="French Polynesia">Polinesia Francesa</option>
                                        <option value="French Southern Territories">Territorios Australes Franceses</option>
                                        <option value="Gabon">Gabón</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Alemania</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Grecia</option>
                                        <option value="Greenland">Groenlandia</option>
                                        <option value="Grenada">Granada</option>
                                        <option value="Guadeloupe">Guadalupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernesey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-Bisáu</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haití</option>
                                        <option value="Heard Island and Mcdonald Islands">Islas Heard y McDonald</option>
                                        <option value="Holy See (Vatican City State)">Santa Sede (Estado de la Ciudad del Vaticano)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungría</option>
                                        <option value="Iceland">Islandia</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Irán</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Irlanda</option>
                                        <option value="Isle of Man">Isla de Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italia</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japón</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordania</option>
                                        <option value="Kazakhstan">Kazajistán</option>
                                        <option value="Kenya">Kenia</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Corea del Norte</option>
                                        <option value="Korea, Republic of">Corea del Sur</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kirguistán</option>
                                        <option value="Lao People's Democratic Republic">Laos</option>
                                        <option value="Latvia">Letonia</option>
                                        <option value="Lebanon">Líbano</option>
                                        <option value="Lesotho">Lesoto</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Jamahiriya Árabe Libia</option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lituania</option>
                                        <option value="Luxembourg">Luxemburgo</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">Macedonia del Norte</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malaui</option>
                                        <option value="Malaysia">Malasia</option>
                                        <option value="Maldives">Maldivas</option>
                                        <option value="Mali">Malí</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Islas Marshall</option>
                                        <option value="Martinique">Martinica</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauricio</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">México</option>
                                        <option value="Micronesia, Federated States of">Micronesia</option>
                                        <option value="Moldova, Republic of">Moldavia</option>
                                        <option value="Monaco">Mónaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Marruecos</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Países Bajos</option>
                                        <option value="Netherlands Antilles">Antillas Neerlandesas</option>
                                        <option value="New Caledonia">Nueva Caledonia</option>
                                        <option value="New Zealand">Nueva Zelanda</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Níger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Isla Norfolk</option>
                                        <option value="Northern Mariana Islands">Islas Marianas del Norte</option>
                                        <option value="Norway">Noruega</option>
                                        <option value="Oman">Omán</option>
                                        <option value="Pakistan">Pakistán</option>
                                        <option value="Palau">Palaos</option>
                                        <option value="Palestinian Territory, Occupied">Territorio Palestino Ocupado</option>
                                        <option value="Panama">Panamá</option>
                                        <option value="Papua New Guinea">Papúa Nueva Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Perú</option>
                                        <option value="Philippines">Filipinas</option>
                                        <option value="Pitcairn">Islas Pitcairn</option>
                                        <option value="Poland">Polonia</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Reunión</option>
                                        <option value="Romania">Rumanía</option>
                                        <option value="Russian Federation">Federación de Rusia</option>
                                        <option value="Rwanda">Ruanda</option>
                                        <option value="Saint Helena">Santa Elena</option>
                                        <option value="Saint Kitts and Nevis">San Cristóbal y Nieves</option>
                                        <option value="Saint Lucia">Santa Lucía</option>
                                        <option value="Saint Pierre and Miquelon">San Pedro y Miquelón</option>
                                        <option value="Saint Vincent and The Grenadines">San Vicente y las Granadinas</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Santo Tomé y Príncipe</option>
                                        <option value="Saudi Arabia">Arabia Saudita</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leona</option>
                                        <option value="Singapore">Singapur</option>
                                        <option value="Slovakia">Eslovaquia</option>
                                        <option value="Slovenia">Eslovenia</option>
                                        <option value="Solomon Islands">Islas Salomón</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">Sudáfrica</option>
                                        <option value="South Georgia and The South Sandwich Islands">Georgia del Sur y las Islas Sandwich del Sur</option>
                                        <option value="Spain">España</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudán</option>
                                        <option value="Suriname">Surinam</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard y Jan Mayen</option>
                                        <option value="Swaziland">Esuatini</option>
                                        <option value="Sweden">Suecia</option>
                                        <option value="Switzerland">Suiza</option>
                                        <option value="Syrian Arab Republic">Siria</option>
                                        <option value="Taiwan, Province of China">Taiwán</option>
                                        <option value="Tajikistan">Tayikistán</option>
                                        <option value="Tanzania, United Republic of">Tanzania</option>
                                        <option value="Thailand">Tailandia</option>
                                        <option value="Timor-leste">Timor-Leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad y Tobago</option>
                                        <option value="Tunisia">Túnez</option>
                                        <option value="Turkey">Turquía</option>
                                        <option value="Turkmenistan">Turkmenistán</option>
                                        <option value="Turks and Caicos Islands">Islas Turcas y Caicos</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ucrania</option>
                                        <option value="United Arab Emirates">Emiratos Árabes Unidos</option>
                                        <option value="United Kingdom">Reino Unido</option>
                                        <option value="United States">Estados Unidos</option>
                                        <option value="United States Minor Outlying Islands">Islas Ultramarinas Menores de Estados Unidos</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistán</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Vietnam</option>
                                        <option value="Virgin Islands, British">Islas Vírgenes Británicas</option>
                                        <option value="Virgin Islands, U.S.">Islas Vírgenes de los Estados Unidos</option>
                                        <option value="Wallis and Futuna">Wallis y Futuna</option>
                                        <option value="Western Sahara">Sahara Occidental</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabue</option>


                                        @else
                                        <option value="Afghanistan">Afghanistan</option>
                                                            <option value="Åland Islands">Åland Islands</option>
                                                            <option value="Albania">Albania</option>
                                                            <option value="Algeria">Algeria</option>
                                                            <option value="American Samoa">American Samoa</option>
                                                            <option value="Andorra">Andorra</option>
                                                            <option value="Angola">Angola</option>
                                                            <option value="Anguilla">Anguilla</option>
                                                            <option value="Antarctica">Antarctica</option>
                                                            <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                                            <option value="Argentina">Argentina</option>
                                                            <option value="Armenia">Armenia</option>
                                                            <option value="Aruba">Aruba</option>
                                                            <option value="Australia">Australia</option>
                                                            <option value="Austria">Austria</option>
                                                            <option value="Azerbaijan">Azerbaijan</option>
                                                            <option value="Bahamas">Bahamas</option>
                                                            <option value="Bahrain">Bahrain</option>
                                                            <option value="Bangladesh">Bangladesh</option>
                                                            <option value="Barbados">Barbados</option>
                                                            <option value="Belarus">Belarus</option>
                                                            <option value="Belgium">Belgium</option>
                                                            <option value="Belize">Belize</option>
                                                            <option value="Benin">Benin</option>
                                                            <option value="Bermuda">Bermuda</option>
                                                            <option value="Bhutan">Bhutan</option>
                                                            <option value="Bolivia">Bolivia</option>
                                                            <option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
                                                            <option value="Botswana">Botswana</option>
                                                            <option value="Bouvet Island">Bouvet Island</option>
                                                            <option value="Brazil">Brazil</option>
                                                            <option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
                                                            <option value="Brunei Darussalam">Brunei Darussalam</option>
                                                            <option value="Bulgaria">Bulgaria</option>
                                                            <option value="Burkina Faso">Burkina Faso</option>
                                                            <option value="Burundi">Burundi</option>
                                                            <option value="Cambodia">Cambodia</option>
                                                            <option value="Cameroon">Cameroon</option>
                                                            <option value="Canada">Canada</option>
                                                            <option value="Cape Verde">Cape Verde</option>
                                                            <option value="Cayman Islands">Cayman Islands</option>
                                                            <option value="Central African Republic">Central African Republic</option>
                                                            <option value="Chad">Chad</option>
                                                            <option value="Chile">Chile</option>
                                                            <option value="China">China</option>
                                                            <option value="Christmas Island">Christmas Island</option>
                                                            <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
                                                            <option value="Colombia">Colombia</option>
                                                            <option value="Comoros">Comoros</option>
                                                            <option value="Congo">Congo</option>
                                                            <option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
                                                            <option value="Cook Islands">Cook Islands</option>
                                                            <option value="Costa Rica">Costa Rica</option>
                                                            <option value="Cote D'ivoire">Cote D'ivoire</option>
                                                            <option value="Croatia">Croatia</option>
                                                            <option value="Cuba">Cuba</option>
                                                            <option value="Cyprus">Cyprus</option>
                                                            <option value="Czech Republic">Czech Republic</option>
                                                            <option value="Denmark">Denmark</option>
                                                            <option value="Djibouti">Djibouti</option>
                                                            <option value="Dominica">Dominica</option>
                                                            <option value="Dominican Republic">Dominican Republic</option>
                                                            <option value="Ecuador">Ecuador</option>
                                                            <option value="Egypt">Egypt</option>
                                                            <option value="El Salvador">El Salvador</option>
                                                            <option value="Equatorial Guinea">Equatorial Guinea</option>
                                                            <option value="Eritrea">Eritrea</option>
                                                            <option value="Estonia">Estonia</option>
                                                            <option value="Ethiopia">Ethiopia</option>
                                                            <option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
                                                            <option value="Faroe Islands">Faroe Islands</option>
                                                            <option value="Fiji">Fiji</option>
                                                            <option value="Finland">Finland</option>
                                                            <option value="France">France</option>
                                                            <option value="French Guiana">French Guiana</option>
                                                            <option value="French Polynesia">French Polynesia</option>
                                                            <option value="French Southern Territories">French Southern Territories</option>
                                                            <option value="Gabon">Gabon</option>
                                                            <option value="Gambia">Gambia</option>
                                                            <option value="Georgia">Georgia</option>
                                                            <option value="Germany">Germany</option>
                                                            <option value="Ghana">Ghana</option>
                                                            <option value="Gibraltar">Gibraltar</option>
                                                            <option value="Greece">Greece</option>
                                                            <option value="Greenland">Greenland</option>
                                                            <option value="Grenada">Grenada</option>
                                                            <option value="Guadeloupe">Guadeloupe</option>
                                                            <option value="Guam">Guam</option>
                                                            <option value="Guatemala">Guatemala</option>
                                                            <option value="Guernsey">Guernsey</option>
                                                            <option value="Guinea">Guinea</option>
                                                            <option value="Guinea-bissau">Guinea-bissau</option>
                                                            <option value="Guyana">Guyana</option>
                                                            <option value="Haiti">Haiti</option>
                                                            <option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
                                                            <option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
                                                            <option value="Honduras">Honduras</option>
                                                            <option value="Hong Kong">Hong Kong</option>
                                                            <option value="Hungary">Hungary</option>
                                                            <option value="Iceland">Iceland</option>
                                                            <option value="India">India</option>
                                                            <option value="Indonesia">Indonesia</option>
                                                            <option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
                                                            <option value="Iraq">Iraq</option>
                                                            <option value="Ireland">Ireland</option>
                                                            <option value="Isle of Man">Isle of Man</option>
                                                            <option value="Israel">Israel</option>
                                                            <option value="Italy">Italy</option>
                                                            <option value="Jamaica">Jamaica</option>
                                                            <option value="Japan">Japan</option>
                                                            <option value="Jersey">Jersey</option>
                                                            <option value="Jordan">Jordan</option>
                                                            <option value="Kazakhstan">Kazakhstan</option>
                                                            <option value="Kenya">Kenya</option>
                                                            <option value="Kiribati">Kiribati</option>
                                                            <option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
                                                            <option value="Korea, Republic of">Korea, Republic of</option>
                                                            <option value="Kuwait">Kuwait</option>
                                                            <option value="Kyrgyzstan">Kyrgyzstan</option>
                                                            <option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
                                                            <option value="Latvia">Latvia</option>
                                                            <option value="Lebanon">Lebanon</option>
                                                            <option value="Lesotho">Lesotho</option>
                                                            <option value="Liberia">Liberia</option>
                                                            <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
                                                            <option value="Liechtenstein">Liechtenstein</option>
                                                            <option value="Lithuania">Lithuania</option>
                                                            <option value="Luxembourg">Luxembourg</option>
                                                            <option value="Macao">Macao</option>
                                                            <option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
                                                            <option value="Madagascar">Madagascar</option>
                                                            <option value="Malawi">Malawi</option>
                                                            <option value="Malaysia">Malaysia</option>
                                                            <option value="Maldives">Maldives</option>
                                                            <option value="Mali">Mali</option>
                                                            <option value="Malta">Malta</option>
                                                            <option value="Marshall Islands">Marshall Islands</option>
                                                            <option value="Martinique">Martinique</option>
                                                            <option value="Mauritania">Mauritania</option>
                                                            <option value="Mauritius">Mauritius</option>
                                                            <option value="Mayotte">Mayotte</option>
                                                            <option value="Mexico">Mexico</option>
                                                            <option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
                                                            <option value="Moldova, Republic of">Moldova, Republic of</option>
                                                            <option value="Monaco">Monaco</option>
                                                            <option value="Mongolia">Mongolia</option>
                                                            <option value="Montenegro">Montenegro</option>
                                                            <option value="Montserrat">Montserrat</option>
                                                            <option value="Morocco">Morocco</option>
                                                            <option value="Mozambique">Mozambique</option>
                                                            <option value="Myanmar">Myanmar</option>
                                                            <option value="Namibia">Namibia</option>
                                                            <option value="Nauru">Nauru</option>
                                                            <option value="Nepal">Nepal</option>
                                                            <option value="Netherlands">Netherlands</option>
                                                            <option value="Netherlands Antilles">Netherlands Antilles</option>
                                                            <option value="New Caledonia">New Caledonia</option>
                                                            <option value="New Zealand">New Zealand</option>
                                                            <option value="Nicaragua">Nicaragua</option>
                                                            <option value="Niger">Niger</option>
                                                            <option value="Nigeria">Nigeria</option>
                                                            <option value="Niue">Niue</option>
                                                            <option value="Norfolk Island">Norfolk Island</option>
                                                            <option value="Northern Mariana Islands">Northern Mariana Islands</option>
                                                            <option value="Norway">Norway</option>
                                                            <option value="Oman">Oman</option>
                                                            <option value="Pakistan">Pakistan</option>
                                                            <option value="Palau">Palau</option>
                                                            <option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
                                                            <option value="Panama">Panama</option>
                                                            <option value="Papua New Guinea">Papua New Guinea</option>
                                                            <option value="Paraguay">Paraguay</option>
                                                            <option value="Peru">Peru</option>
                                                            <option value="Philippines">Philippines</option>
                                                            <option value="Pitcairn">Pitcairn</option>
                                                            <option value="Poland">Poland</option>
                                                            <option value="Portugal">Portugal</option>
                                                            <option value="Puerto Rico">Puerto Rico</option>
                                                            <option value="Qatar">Qatar</option>
                                                            <option value="Reunion">Reunion</option>
                                                            <option value="Romania">Romania</option>
                                                            <option value="Russian Federation">Russian Federation</option>
                                                            <option value="Rwanda">Rwanda</option>
                                                            <option value="Saint Helena">Saint Helena</option>
                                                            <option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
                                                            <option value="Saint Lucia">Saint Lucia</option>
                                                            <option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
                                                            <option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
                                                            <option value="Samoa">Samoa</option>
                                                            <option value="San Marino">San Marino</option>
                                                            <option value="Sao Tome and Principe">Sao Tome and Principe</option>
                                                            <option value="Saudi Arabia">Saudi Arabia</option>
                                                            <option value="Senegal">Senegal</option>
                                                            <option value="Serbia">Serbia</option>
                                                            <option value="Seychelles">Seychelles</option>
                                                            <option value="Sierra Leone">Sierra Leone</option>
                                                            <option value="Singapore">Singapore</option>
                                                            <option value="Slovakia">Slovakia</option>
                                                            <option value="Slovenia">Slovenia</option>
                                                            <option value="Solomon Islands">Solomon Islands</option>
                                                            <option value="Somalia">Somalia</option>
                                                            <option value="South Africa">South Africa</option>
                                                            <option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
                                                            <option value="Spain">Spain</option>
                                                            <option value="Sri Lanka">Sri Lanka</option>
                                                            <option value="Sudan">Sudan</option>
                                                            <option value="Suriname">Suriname</option>
                                                            <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
                                                            <option value="Swaziland">Swaziland</option>
                                                            <option value="Sweden">Sweden</option>
                                                            <option value="Switzerland">Switzerland</option>
                                                            <option value="Syrian Arab Republic">Syrian Arab Republic</option>
                                                            <option value="Taiwan">Taiwan</option>
                                                            <option value="Tajikistan">Tajikistan</option>
                                                            <option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
                                                            <option value="Thailand">Thailand</option>
                                                            <option value="Timor-leste">Timor-leste</option>
                                                            <option value="Togo">Togo</option>
                                                            <option value="Tokelau">Tokelau</option>
                                                            <option value="Tonga">Tonga</option>
                                                            <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                                            <option value="Tunisia">Tunisia</option>
                                                            <option value="Turkey">Turkey</option>
                                                            <option value="Turkmenistan">Turkmenistan</option>
                                                            <option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
                                                            <option value="Tuvalu">Tuvalu</option>
                                                            <option value="Uganda">Uganda</option>
                                                            <option value="Ukraine">Ukraine</option>
                                                            <option value="United Arab Emirates">United Arab Emirates</option>
                                                            <option value="United Kingdom">United Kingdom</option>
                                                            <option value="United States">United States</option>
                                                            <option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
                                                            <option value="Uruguay">Uruguay</option>
                                                            <option value="Uzbekistan">Uzbekistan</option>
                                                            <option value="Vanuatu">Vanuatu</option>
                                                            <option value="Venezuela">Venezuela</option>
                                                            <option value="Viet Nam">Viet Nam</option>
                                                            <option value="Virgin Islands, British">Virgin Islands, British</option>
                                                            <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
                                                            <option value="Wallis and Futuna">Wallis and Futuna</option>
                                                            <option value="Western Sahara">Western Sahara</option>
                                                            <option value="Yemen">Yemen</option>
                                                            <option value="Zambia">Zambia</option>
                                                            <option value="Zimbabwe">Zimbabwe</option>
                                        @endif

                                        @endif
                                        </select>
                                        @error('shipping_country')<i class="text-danger">{{ $message }}</i>@enderror
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>@lang('public.street_address') *</label>
                                    <input type="text" placeholder="@lang('public.house_number_street_name')" class="form-control form-control-md mb-2" name="shipping_address" id="shipping_address" required>
                                </div>
                                <div class="row gutter-sm">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>@lang('public.town_city') *</label>
                                            <input type="text" class="form-control form-control-md" name="shipping_city" id="shipping_city" required>
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('public.zip') *</label>
                                            <input type="text" class="form-control form-control-md" name="shipping_zip" id="shipping_zip" required>
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label>@lang('public.division')</label>
                                            <div class="select-box">
                                                <select name="shipping_state" id="shipping_state" class="form-control form-control-md" required>
                                                    @if($userInformation->state != null)
                                                    <option value="{{ $userInformation->state }}">{{ $userInformation->state }}</option>
                                                    @else
                                                    <option value="bangladesh">@lang('public.dhaka')</option>
                                                    <option value="nepal">@lang('public.chittagong')</option>
                                                    <option value="india">@lang('public.barisal')</option>
                                                    <option value="bangladesh">@lang('public.khulna')</option>
                                                    <option value="nepal">@lang('public.rajshahi')</option>
                                                    <option value="india">@lang('public.rangpur')</option>
                                                    <option value="india">@lang('public.sylhet')</option>
                                                    <option value="india">@lang('public.mymensingh')</option>
                                                    @endif
                                                </select>
                                                @error('shipping_state')<i class="text-danger">{{ $message }}</i>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>@lang('public.phone')</label>
                                            <input type="text" class="form-control form-control-md" name="shipping_phone" id="shipping_phone" required>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <label for="order-notes">@lang('public.order_notes')</label>
                                <textarea class="form-control mb-0" id="shipping_notes" name="shipping_notes" cols="30" rows="4" placeholder="@lang('public.notes_about_order')"></textarea>
                            </div>

                        </div>
                        <div class="col-lg-5 mb-4 sticky-sidebar-wrapper">
                            <div class="order-summary-wrapper sticky-sidebar">
                                <h3 class="title text-uppercase ls-10">@lang('public.your_order')</h3>
                                <div class="order-summary">
                                    <table class="order-table">
                                        <thead>
                                            <tr>
                                                <th colspan="2">
                                                    <b>@lang('public.product')</b>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $total_amount = 0; ?>
                                            @foreach($userCart as $cartItem)
                                            <tr class="bb-no">
                                                <td class="product-name">{{ $cartItem->pro_name }}<i class="fas fa-times"></i><span class="product-quantity">{{ $cartItem->pro_quantity }}</span></td>
                                                <td class="product-total">€ {{ $cartItem->pro_price * $cartItem->pro_quantity }}</td>
                                            </tr>
                                            <?php $product_amount = $cartItem->pro_price * $cartItem->pro_quantity ?>
                                            <?php $total_amount = $total_amount + ($cartItem->pro_price * $cartItem->pro_quantity); ?>
                                            <?php $category_id = $cartItem->category_id ?>
                                            <?php $brand_id = $cartItem->brand_id ?>
                                            @endforeach
                                            @if(!empty(Session::get('CouponAmount')))
                                            <tr class="bb-no">
                                                <td class="product-name">@lang('public.coupon_discount')<i class="fas fa-minus"></i></td>
                                                <td class="product-total">€ {{ Session::get('CouponAmount') }}</td>
                                            </tr>
                                            @else
                                            <tr class="bb-no">
                                                <td class="product-name">@lang('public.coupon_discount')<i class="fas fa-minus"></i></td>
                                                <td class="product-total">€ 0</td>
                                            </tr>
                                            @endif
                                            <tr class="cart-subtotal bb-no">
                                                <td>
                                                    <b>@lang('public.subtotal')</b>
                                                </td>
                                                <td>
                                                    <b>€ {{ $total = $total_amount - Session::get('CouponAmount') }}</b>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            @if(!empty($delivery_charge))
                                            <tr class="shipping-methods">
                                                <td colspan="2" class="text-left">
                                                    <br>
                                                    <ul class="shipping-methods mb-2">
                                                        <li>
                                                            <label class="shipping-title text-dark font-weight-bold">@lang('public.shipping_charge')</label>
                                                        </li>
                                                        <li>
                                                            @foreach($delivery_charge as $eachDeliveryCharge)
                                                            @if (app()->getLocale() == 'gr')
                                                            <div class="form-check">
                                                                <br>
                                                                <input class="form-check-input delivery_charge_ajax" type="radio" name="ajax_delivery_charge" data-value="{{ $eachDeliveryCharge->delivery_amount }}" total_amount="{{ $total }}" value="{{ $eachDeliveryCharge->delivery_amount }}" required>
                                                                <label for="" class="form-check-label">{{ $eachDeliveryCharge->delivery_location_german }} {{ $eachDeliveryCharge->delivery_amount }} euro</label>
                                                            </div>
                                                            @elseif (app()->getLocale() == 'it')
                                                            <div class="form-check">
                                                                <br>
                                                                <input class="form-check-input delivery_charge_ajax" type="radio" name="ajax_delivery_charge" data-value="{{ $eachDeliveryCharge->delivery_amount }}" total_amount="{{ $total }}" value="{{ $eachDeliveryCharge->delivery_amount }}" required>
                                                                <label for="" class="form-check-label">{{ $eachDeliveryCharge->delivery_location_italian }} {{ $eachDeliveryCharge->delivery_amount }} euro</label>
                                                            </div>
                                                            @elseif (app()->getLocale() == 'fr')
                                                            <div class="form-check">
                                                                <br>
                                                                <input class="form-check-input delivery_charge_ajax" type="radio" name="ajax_delivery_charge" data-value="{{ $eachDeliveryCharge->delivery_amount }}" total_amount="{{ $total }}" value="{{ $eachDeliveryCharge->delivery_amount }}" required>
                                                                <label for="" class="form-check-label">{{ $eachDeliveryCharge->delivery_location_french }} {{ $eachDeliveryCharge->delivery_amount }} euro</label>
                                                            </div>
                                                            @elseif (app()->getLocale() == 'sp')
                                                            <div class="form-check">
                                                                <br>
                                                                <input class="form-check-input delivery_charge_ajax" type="radio" name="ajax_delivery_charge" data-value="{{ $eachDeliveryCharge->delivery_amount }}" total_amount="{{ $total }}" value="{{ $eachDeliveryCharge->delivery_amount }}" required>
                                                                <label for="" class="form-check-label">{{ $eachDeliveryCharge->delivery_location_spanish }} {{ $eachDeliveryCharge->delivery_amount }} euro</label>
                                                            </div>
                                                            @else
                                                            <div class="form-check">
                                                                <br>
                                                                <input class="form-check-input delivery_charge_ajax" type="radio" name="ajax_delivery_charge" data-value="{{ $eachDeliveryCharge->delivery_amount }}" total_amount="{{ $total }}" value="{{ $eachDeliveryCharge->delivery_amount }}" required>
                                                                <label for="" class="form-check-label">{{ $eachDeliveryCharge->delivery_location }} {{ $eachDeliveryCharge->delivery_amount }} euro</label>
                                                            </div>
                                                            @endif

                                                            @endforeach
                                                        </li>
                                                        <br>
                                                    </ul>
                                                </td>
                                            </tr>
                                            @endif
                                            <tr class="order-total">
                                                <th>
                                                    <b>@lang('public.total')</b>
                                                </th>
                                                <td>
                                                    <b class="grand_total">€ {{ $grand_total = $total_amount - Session::get('CouponAmount') }}</b>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                    {{-- <div class="payment-methods" id="payment_method">
                                        <h4 class="title font-weight-bold ls-25 pb-0 mb-1">@lang('public.payment_methods')</h4>
                                        <div class="accordion payment-accordion">
                                            <div class="card">
                                                <div class="radio">
                                                    <label><input type="radio" value="cod" name="payment_method" class="mr-2" @if (old('payment_method') == 'cod') checked @endif> @lang('public.cash_on_delivery')</label>
                                                </div>
                                            </div>
                                            <div class="card p-relative">
                                                <div class="">
                                                    <div class="radio">
                                                        <label><input type="radio" value="card" name="payment_method" class="mr-2" @if (old('payment_method') == 'card') checked @endif> @lang('public.online_payment')</label>
                                                    </div>
                                                </div>
                                            </div>
                                            @error('payment_method')<i class="text-danger">{{ $message }}</i>@enderror
                                        </div>
                                    </div> --}}

                                    <div class="form-group place-order pt-6">
                                        <button type="submit" class="btn btn-dark btn-block btn-rounded">@lang('public.place_order')</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" value="{{ $brand_id }}" name="brand_id">
                    <input type="hidden" value="{{ $category_id }}" name="category_id">
                    <input type="hidden" value="{{ $grand_total }}" name="grand_total">
                    <input type="hidden" value="{{ $product_amount }}" name="product_price">
                    <input type="hidden" value="{{ $delivery_charge }}" name="delivery_charge">
                </form>
                @endif
            </div>
        </div>
        <!-- End of PageContent -->
    </main>
    <!-- End of Main -->
    @else
        <div class="text-center" style="text-align: center; justify-items: center">
            <h4 class="text-danger text-center font-size-lg"><i class="w-icon-cart font-weight-bold"></i> @lang('public.your_cart_empty')</h4>
            <br>
            <a class="button text-center btn btn-rounded btn-dark" href="{{ route('front.shop') }}">@lang('public.continue_shopping')</a>
        </div>
    @endif
    <br>
<!-- Start of Footer -->
<footer class="footer">
    <div class="footer-newsletter pt-6 pb-6" style="background-color: darkgrey">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-5 col-lg-6">
                    <div class="icon-box icon-box-side text-white">
                        <div class="icon-box-icon d-inline-flex">
                            <i class="w-icon-envelop3"></i>
                        </div>
                        <div class="icon-box-content">
                            <h4 class="icon-box-title text-white text-uppercase mb-0">@lang('public.subscribe_newsletter')</h4>
                            <p class="text-white">@lang('public.latest_info')</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6 col-md-9 mt-4 mt-lg-0 ">
                    <form action="#" method="get" class="input-wrapper input-wrapper-inline input-wrapper-rounded">
                        <input type="email" class="form-control mr-2 bg-white" name="email" id="email"
                               placeholder="@lang('public.email_placeholder')" />
                        <button class="btn btn-dark btn-rounded" type="submit">@lang('public.subscribe_button')<i
                                class="w-icon-long-arrow-right"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-lg-4 col-sm-6">
                    <div class="widget widget-about">
                        <a href="{{ route('Home') }}" class="logo-footer">
                            {{-- <img src="{{asset('front/assets/images/logo.webp')}}" alt="logo" width="300" height="45" /> --}}
                        </a>
                        <div class="widget-body">
                            <p class="widget-about-title">@lang('public.got_question')</p>
                            <a href="tel:18005707777" class="widget-about-call">1-800-570-7777</a>
                            <p class="widget-about-desc">@lang('public.register_now')</p>

                            <div class="social-icons social-icons-colored">
                                <a href="javascript:void(0)" class="social-icon social-facebook w-icon-facebook"></a>
                                <a href="javascript:void(0)" class="social-icon social-twitter w-icon-twitter"></a>
                                <a href="javascript:void(0)" class="social-icon social-instagram w-icon-instagram"></a>
                                <a href="javascript:void(0)" class="social-icon social-youtube w-icon-youtube"></a>
                                <a href="javascript:void(0)" class="social-icon social-pinterest w-icon-pinterest"></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h3 class="widget-title">@lang('public.help_support')</h3>
                        <ul class="widget-body">
                            <li><a href="{{ route('termsCondition') }}">@lang('public.terms_conditions')</a></li>
                            <li><a href="{{ route('returns') }}">@lang('public.product_returns')</a></li>
                            <li><a href="{{ route('customer.orders') }}">@lang('public.order_history')</a></li>
                            <li><a href="{{ route('shipping') }}">@lang('public.shipping')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h3 class="widget-title">@lang('public.customer_service')</h3>
                        <ul class="widget-body">
                            <li><a href="{{ route('customer.orders') }}">@lang('public.my_account')</a></li>
                            <li><a href="{{ route('faq') }}">@lang('public.faq')</a></li>
                            <li><a href="{{ route('helpcenter') }}">@lang('public.help_center')</a></li>
                            <li><a href="{{ route('trackOrder') }}">@lang('public.track_order')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h4 class="widget-title">@lang('public.corporation')</h4>
                        <ul class="widget-body">
                            <li><a href="{{ route('aboutus') }}">@lang('public.about_us')</a></li>
                            <li><a href="{{ route('investorrelation') }}">@lang('public.investor_relations')</a></li>
                            <li><a href="{{ route('privacypolicy') }}">@lang('public.privacy_policy')</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="widget">
                        <h4 class="widget-title">@lang('public.why_choose_us')</h4>
                        <ul class="widget-body">
                            <li><a href="{{ route('shoppingguide') }}">@lang('public.shopping_guide')</a></li>
                            <li><a href="{{ route('blog') }}">@lang('public.blog')</a></li>
                            <li><a href="{{ route('contactus') }}">@lang('public.contact_us')</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-left">
                <p class="copyright">Copyright © <script>document.write(new Date().getFullYear());</script>
                    @lang('public.company_name'). @lang('public.all_rights_reserved').</p>
            </div>
            <div class="footer-right">
                <span class="payment-label mr-lg-8">@lang('public.safe_payment')</span>
                <figure class="payment">
                    <img src="{{asset('front/assets/images/ssl-mobile.png')}}" alt="payment" width="350" height="25" />
                </figure>
            </div>
        </div>
    </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Page Wrapper -->

<!-- Start of Sticky Footer -->
<div class="sticky-footer sticky-content fix-bottom">
    <a href="{{route('Home')}}" class="sticky-link active">
        <i class="w-icon-home"></i>
        <p>Home</p>
    </a>
    <a href="{{route('front.shop')}}" class="sticky-link">
        <i class="w-icon-category"></i>
        <p>Shop</p>
    </a>
    @if(auth()->check())
        <a href="{{route('customer.dashboard',\Illuminate\Support\Facades\Crypt::encryptString(\Illuminate\Support\Facades\Auth::user()->id))}}" class="sticky-link">
            <i class="w-icon-account"></i>
            <p>Account</p>
        </a>
    @else
        <a href="{{route('login')}}" class="sticky-link">
            <i class="w-icon-account"></i>
            <p>Account</p>
        </a>
    @endif
    <div class="cart-dropdown dir-up">
        <a href="{{route('Cart')}}" class="sticky-link">
            <i class="w-icon-cart"></i>
            <p>Cart</p>
        </a>

    </div>

    <!--<div class="header-search hs-toggle dir-up">-->
    <!--    <a href="#" class="search-toggle sticky-link">-->
    <!--        <i class="w-icon-search"></i>-->
    <!--        <p>Search</p>-->
    <!--    </a>-->
    <!--    <form action="#" class="input-wrapper">-->
    <!--        <input type="text" class="form-control" name="search" autocomplete="off"-->
    <!--               placeholder="Search" required />-->
    <!--        <button class="btn btn-search" type="submit">-->
    <!--            <i class="w-icon-search"></i>-->
    <!--        </button>-->
    <!--    </form>-->
    <!--</div> -->
</div>
<!-- End of Sticky Footer -->

<!-- Start of Scroll Top -->
<a id="scroll-top" class="scroll-top" href="#top" title="Top" role="button"> <i class="w-icon-angle-up"></i> <svg version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 70 70"> <circle id="progress-indicator" fill="transparent" stroke="#000000" stroke-miterlimit="10" cx="35" cy="35" r="34" style="stroke-dasharray: 16.4198, 400;"></circle> </svg> </a>
<!-- End of Scroll Top -->

<!-- Start of Mobile Menu -->
<div class="mobile-menu-wrapper">
    <div class="mobile-menu-overlay"></div>
    <!-- End of .mobile-menu-overlay -->

    <a href="#" class="mobile-menu-close"><i class="close-icon"></i></a>
    <!-- End of .mobile-menu-close -->

    <div class="mobile-menu-container scrollable">
        <form action="{{ route('front.product.search') }}" method="get" class="input-wrapper">
            <input type="text" class="form-control" name="product_search" id="product_search" value="{{ request('product_search') }}"  autocomplete="off"
                   placeholder="Search" required />
            <button class="btn btn-search" name="searchBtn" type="submit">
                <i class="w-icon-search"></i>
            </button>
        </form>
        <!-- End of Search Form -->
        <div class="tab">
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item">
                    <a href="#main-menu" class="nav-link active">Main Menu</a>
                </li>
                <li class="nav-item">
                    <a href="#categories" class="nav-link">Categories</a>
                </li>
            </ul>
        </div>
        <div class="tab-content">
            <div class="tab-pane active" id="main-menu">
                <ul class="mobile-menu">
                    <li class="active">
                        <a href="{{ route('Home') }}">Home</a>
                    </li>
                </ul>
            </div>
            <div class="tab-pane" id="categories">
                <ul class="mobile-menu">
                    @php
                        $categories = DB::table('categories')->get();
                    @endphp
                    @foreach($categories as $category)
                    <li class="has-submenu">
                        @if (app()->getLocale() == 'gr')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_german }}</a>
                        @elseif (app()->getLocale() == 'it')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_italian }}</a>
                        @elseif (app()->getLocale() == 'fr')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_french }}</a>
                        @elseif (app()->getLocale() == 'sp')
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name_spanish }}</a>
                        @else
                            <a href="{{ route('category.product', encrypt($category->id)) }}" class="category-link" style="color: white;">{{ $category->category_name }}</a>
                        @endif
                        @php
                            $child_sub_cat = DB::table('child_sub_categories')->where('parent_category_id',$category->id)->get();
                        @endphp
                        <ul class="submenu">
                            @foreach ($child_sub_cat as $each_cild_sub)
                            @if (app()->getLocale() == 'gr')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_german }}</a></li>
                            @elseif (app()->getLocale() == 'it')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_italian }}</a></li>
                            @elseif (app()->getLocale() == 'fr')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_french }}</a></li>
                            @elseif (app()->getLocale() == 'sp')
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name_spanish }}</a></li>
                            @else
                                <li><a href="{{ route('childSubCategory.product', encrypt($each_cild_sub->id)) }}">{{ $each_cild_sub->child_sub_cat_name }}</a></li>
                            @endif

                            @endforeach
                        </ul>
                    </li>
                    @endforeach
                    <li class="has-submenu">
                        <a href="javascript:void(0)" class="category-link" style="color: white;">Röster</a>
                        <ul class="submenu">
                            @php
                                $brands = DB::table('brands')->get();
                            @endphp
                            @foreach ($brands as $brand)
                                <li><a href="{{route('brand.product', encrypt($brand->id))}}">{{ $brand->brand_name }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End of Mobile Menu -->


<!-- Plugin JS File -->
<script src="{{asset('front/assets/vendor/jquery/jquery.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/sticky/sticky.js')}}"></script>
<script src="{{asset('front/assets/vendor/jquery.plugin/jquery.plugin.min.js')}}"></script>
<script src="{{asset('front/assets/js/jquery.countdown.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/magnific-popup/jquery.magnific-popup.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/zoom/jquery.zoom.js')}}"></script>
<script src="{{asset('front/assets/vendor/photoswipe/photoswipe.min.js')}}"></script>
<script src="{{asset('front/assets/vendor/photoswipe/photoswipe-ui-default.min.js')}}"></script>

<!-- Swiper JS -->
<script src="{{asset('front/assets/vendor/swiper/swiper-bundle.min.js')}}"></script>


<!-- Main JS File -->
<script src="{{asset('front/assets/js/main.min.js')}}"></script>
<script src="{{asset('front/assets/js/TimeCircles.js')}}"></script>

<script>

    $(".userLogin").click(function () {
        alert("Login to add products in your Wishlist");
    });
    $(".updateWishlist").click(function () {
        var product_id = $(this).data('productid');
        $.ajax({
            type: 'post',
            url:'/update-wish-list',
            data:{
                "_token": "{{ csrf_token() }}",
                'product_id':product_id
            },
            success:function (resp) {
                if(resp.action== 'add'){
                    $('button[data-productid='+product_id+']').html('<i class="w-icon-heart-full"></i>');
                }else if (resp.action== 'remove'){
                    $('button[data-productid='+product_id+']').html('<i class="w-icon-heart"></i>');
                }
            },error:function () {
                alert('error');
            }
        })
    });

    $(".updateCompare").click(function () {
        var product_id = $(this).data('productid');
        $.ajax({
            type: 'post',
            url:'/update-compare-list',
            data:{
                "_token": "{{ csrf_token() }}",
                'product_id':product_id
            },
            success:function (resp) {
                if(resp.action== 'add') {
                    $('button[data-productid=' + product_id + ']').append('<i class="w-icon-check-solid"></i>');
                }
                // else if (resp.action== 'remove'){
                //     $('a[data-productid='+product_id+']').html('');
                // }
            },error:function () {
                alert('error');
            }
        })
    });

    $(".updateCart").click(function () {
        var product_id = $(this).data('productid');
        var product_price = $(this).data('productprice');
        var category_id = $(this).data('category_id');
        var brand_id = $(this).data('brand_id');
        var product_name = $(this).data('product_name');
        var product_code = $(this).data('product_code');
        $.ajax({
            type: 'post',
            url:'/add-cart-item',
            data:{
                "_token": "{{ csrf_token() }}",
                'product_id':product_id,
                'product_price':product_price,
                'category_id':category_id,
                'brand_id':brand_id,
                'product_name':product_name,
                'product_code':product_code,
                'product_qty':1,
            },
            success:function (resp) {
                if(resp.action== 'add') {
                    $('button[data-productid=' + product_id + ']').html('<i class="w-icon-cart"></i>');

                }
                loadCart();
                navCart()
                // else if (resp.action== 'remove'){
                //     $('a[data-productid='+product_id+']').html('');
                // }
            },error:function () {
                alert('error');
            }
        })
    });

    $("#cart").click(function(){
        alert(cart());
    });

    $("#billtoship").click(function(){
        if(this.checked){
            $("#shipping_name").val($("#billing_name").val());
            $("#shipping_country").val($("#billing_country").val());
            $("#shipping_address").val($("#billing_address").val());
            $("#shipping_city").val($("#billing_city").val());
            $("#shipping_zip").val($("#billing_zip").val());
            $("#shipping_state").val($("#billing_state").val());
            $("#shipping_phone").val($("#billing_mobile").val());
            $("#shipping_email").val($("#billing_email").val());
        }else{
            $("#shipping_name").val('');
            $("#shipping_country").val('');
            $("#shipping_address").val('');
            $("#shipping_city").val('');
            $("#shipping_zip").val('');
            $("#shipping_state").val('');
            $("#shipping_phone").val('');
        }

    });

    //calculate shipping charges and update grand total without ajax
    // $("input[name=delivery_charge]").bind('change',function () {
    //     var shipping_charge = $(this).data("shipping_charge");
    //     var total_price = $(this).attr("total_amount");
    //     var grand_total = parseInt(total_price) + parseInt(shipping_charge);
    //     $(".grand_total").html("$" +grand_total);
    // });

    //calculate shipping charges and update grand total with ajax
    $(document).ready(function () {

        $("body").on("click",".delivery_charge_ajax",function(){

            // if(!confirm("Do you really want to do this?")) {
            //     return false;
            // }

            var delicharge = $(this).data("value");
            // var id = $(this).attr('data-id');
            var token = $("meta[name='csrf-token']").attr("content");

            $.ajax(
                {
                    method: 'POST',
                    url:'/del-charge-ajax',
                    data: {
                        _token: token,
                        delivery_Charge: delicharge,
                    },
                    success: function (data){
                        // console.log(data);

                    }
                });

            var shipping_charge = $(this).data("value");
            var total_price = $(this).attr("total_amount");
            var grand_total = parseInt(total_price) + parseInt(shipping_charge);
            $(".grand_total").html("€" +grand_total);

        });


    });

    function loadMoreProduct(page) {
        $.ajax({
            type: "get",
            url: "?page=" + page,
            beforeSend: function (response) {
                $('#ajax-load-more-product').show();
                // $('#ajax-load-more-product').hide();

            }
        })

            .done(function (data) {
                if (data.products == " "){
                    $('#ajax-load-more-product').html('No More Product Found');
                    return;
                }

                $('#ajax-load-more-product').hide();

                $('#load-products').append(data.products);
            })

            .fail(function () {
                alert('Something Went Wrong')
            })

    }
    var page = 1;
    $(window).scroll(function () {
        if($(window).scrollTop() + 100 + $(window).height() >= $(document).height()){
            page ++ ;
            loadMoreProduct(page);
        }
    });

    $(document).ready(function () {

        // var endTime = $('[data-countdown]').data("countdown");
        // // console.log(endTime);
        // $('#getting-started').countdown('12/10/2022', function(event) {
        //     $(this).html(event.strftime('%w weeks %d days %H:%M:%S'));
        // });
        $(".example").TimeCircles({ time: {
                Days: { color: "#C0C8CF" },
                Hours: { color: "#C0C8CF" },
                Minutes: { color: "#C0C8CF" },
                Seconds: { color: "#C0C8CF" }
            }});
    });

    $('#subscriber').on('submit',function (e) {
        e.preventDefault();
        var data = $('#subscribe_email').val();

        var token = $("meta[name='csrf-token']").attr("content");

        $.ajax(
            {
                method: 'POST',
                url:'/subscribe-newsletter',
                data: {
                    _token: token,
                    email: data,
                },
                success: function (data){
                    // console.log(data);

                }
            });
    });

</script>
</body>


<!-- Mirrored from portotheme.com/html/wolmart/checkout.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 15 Nov 2021 21:51:40 GMT -->
</html>
