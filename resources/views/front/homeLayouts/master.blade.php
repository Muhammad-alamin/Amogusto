<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from portotheme.com/html/wolmart/my-account.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 04 Nov 2021 21:51:58 GMT -->
@include('front.homeLayouts._head')

<body class="my-account">
<div class="page-wrapper">

@include('front.homeLayouts._mainNav')

@yield('content')

    @include('front.homeLayouts._footer')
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
    <!--</div>-->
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

@include('front.homeLayouts._jsScript')
{!! Toastr::message() !!}
</body>


<!-- Mirrored from portotheme.com/html/wolmart/my-account.html by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 04 Nov 2021 21:51:59 GMT -->
</html>
