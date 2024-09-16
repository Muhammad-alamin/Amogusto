<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Model\Attributes;
use App\Model\Banner;
use App\Model\Brand;
use App\Model\Campaign;
use App\Model\CampaignProduct;
use App\Model\Cart;
use App\Model\Category;
use App\Model\Compare;
use App\Model\GalleryImage;
use App\Model\Order;
use App\Model\Product;
use App\Model\Rating;
use App\Model\Slider;
use App\Model\Subscribe;
use App\Model\VendorContact;
use App\Model\Wishlist;
use App\ParentSubCategory;
use App\ChildSubCategory;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\Console\Input\Input;
use Illuminate\Support\Facades\Cache;
use App\Model\Professionalcategory;



class HomeController extends Controller
{
   public function index(Request $request)
    {
        // Cache for 60 minutes
        $cacheTime = 60;

        // Cache and retrieve data for brands, sliders, and featured products
        $data['brands'] = Cache::remember('brands', $cacheTime, function() {
            return Brand::all();
        });

        $data['sliders'] = Cache::remember('sliders', $cacheTime, function() {
            return Slider::all();
        });

        $data['featured_products'] = Product::with([
            'attributes',
            'carts' => function($query) {
                $query->where('session_id', session()->getId());
            },
            'wishlists' => function($query) {
                if (auth()->check()) {
                    $query->where('user_id', auth()->id());
                }
            },
            'comparisons' => function($query) {
                $query->where('session_id', session()->getId());
            },
            'ratings' => function($query) {
                $query->where('rating_approval', 'Approved');
            }
        ])->where('product_approval', 'Approved')
          ->where('product_status', 'Active')
          ->where('featured_products', 1)
          ->limit(5)
          ->get();


        // Best Selling Products with Caching
        $data['best_selling_products'] = Cache::remember('best_selling_products', $cacheTime, function() {
            return Product::with([
                'attributes',
                'carts' => function($query) {
                    $query->where('session_id', session()->getId());
                },
                'wishlists' => function($query) {
                    if (auth()->check()) {
                        $query->where('user_id', auth()->id());
                    }
                },
                'comparisons' => function($query) {
                    $query->where('session_id', session()->getId());
                },
                'ratings' => function($query) {
                    $query->where('rating_approval', 'Approved');
                }
            ])->where('product_approval', 'Approved')
              ->where('product_status', 'Active')
              ->where('best_selling_products', 1)
              ->limit(5)
              ->get();
        });

        // Popular Products with Caching
        $data['popular_products'] = Cache::remember('popular_products', $cacheTime, function() {
            return Product::with([
                'attributes',
                'carts' => function($query) {
                    $query->where('session_id', session()->getId());
                },
                'wishlists' => function($query) {
                    if (auth()->check()) {
                        $query->where('user_id', auth()->id());
                    }
                },
                'comparisons' => function($query) {
                    $query->where('session_id', session()->getId());
                },
                'ratings' => function($query) {
                    $query->where('rating_approval', 'Approved');
                }
            ])->where('product_approval', 'Approved')
              ->where('product_status', 'Active')
              ->where('popular_products', 1)
              ->limit(5)
              ->get();
        });

        // Cache categories and subcategories
        $data['categories'] = Cache::remember('categories', $cacheTime, function() {
            return Category::limit(11)->get();
        });

        $data['top_categories'] = Cache::remember('top_categories', $cacheTime, function() {
            return Category::limit(6)->get();
        });

        $data['sub_cat'] = Cache::remember('sub_cat', $cacheTime, function() {
            return ParentSubCategory::all();
        });

        $data['child_sub_cat'] = Cache::remember('child_sub_cat', $cacheTime, function() {
            return ChildSubCategory::all();
        });

        $data['marketing_banners'] = Cache::remember('marketing_banners', $cacheTime, function() {
            return Banner::orderBy('id', 'DESC')->limit(3)->get();
        });

        $data['professional_categories'] = Cache::remember('professional_categories', $cacheTime, function() {
            return Professionalcategory::orderBy('id', 'DESC')->limit(5)->get();
        });

        $data['carts'] = Cache::remember('carts', $cacheTime, function() {
            return Cart::all();
        });

        // Load products with pagination
        $products = Cache::remember('products', $cacheTime, function() {
            return Product::where('product_approval', 'Approved')
                ->where('product_status', 'Active')
                ->orderBy('id', 'DESC')
                ->paginate(5);
        });

        // Handling AJAX requests
        if ($request->ajax()) {
            $type = $request->input('type'); // Expecting 'products' or 'popular_products'
            $productsQuery = $type === 'popular_products' ? $data['popular_products'] : $data['featured_products'];

            $loadProducts = view('front.ajax-product', compact('productsQuery'))->render();
            return response()->json([$type => $loadProducts]);
        }

        // Load home categories and their products
        $result['home_categories'] = Cache::remember('home_categories', $cacheTime, function() {
            return Category::where('display_homepage', 1)->limit(3)->get();
        });
        
        $result['home_categories_products'] = [];
        foreach ($result['home_categories'] as $list) {
            $result['home_categories_products'][$list->id] = Cache::remember("home_categories_products_{$list->id}", $cacheTime, function() use ($list) {
                return Product::with([
                    'attributes',
                    'carts' => function($query) {
                        $query->where('session_id', session()->getId());
                    },
                    'wishlists' => function($query) {
                        if (auth()->check()) {
                            $query->where('user_id', auth()->id());
                        }
                    },
                    'comparisons' => function($query) {
                        $query->where('session_id', session()->getId());
                    },
                    'ratings' => function($query) {
                        $query->where('rating_approval', 'Approved');
                    }
                ])
                ->where('product_approval', 'Approved')
                ->where('category_id', $list->id)
                ->where('product_status', 'Active')
                ->orderBy('id', 'ASC')
                ->limit(10)
                ->get();
            });
        }

         $data['child_sub_cat'] = Cache::remember('child_sub_cat', $cacheTime, function() {
            return DB::table('child_sub_categories')->get();
        });

        return view('front.home', $data, $result, compact('products'));
    }

////   public function loadMoreProduct(Request $request){
////       if($request->ajax())
////       {
////             if ($request->id){
////                 $products = Product::where('id','<',$request->id )->where('product_approval','=','Approved')->
////                 where( 'product_status','=','Active')->orderBy('id','DESC')->limit(5)->get();
////             }
////             else{
////
////             }
////             return response()->json($products);
////       }
////       return view('front.home',compact('products'));
//
//   }
    public function updateWishlist(Request $request){
        if ($request->ajax()){
            $data = $request->all();
//            echo "<pre>";print_r($data);die;
          $countWishlist = Wishlist::where(['user_id'=> Auth::user()->id, 'w_product_id' => $data['product_id']])->count();
            if ($countWishlist == 0 ){
                //Add product in Wishlist
                $wishList = new Wishlist();
                $wishList->user_id = Auth::user()->id;
                $wishList->w_product_id = $data['product_id'];
                $wishList->save();
                return response()->json(['status'=>true,'action'=>'add']);
            }
            else{
                //delete product in Wishlist
                $wishList = Wishlist::where(['user_id'=> Auth::user()->id,'w_product_id'=> $data['product_id']])
                    ->delete();
                return response()->json(['status'=>true,'action'=>'remove']);
            }
        }

    }

    public function updateComparelist(Request $request){
        if ($request->ajax()){
            $data = $request->all();
            $session_id = Session::get('session_id');
            if (empty($session_id)){
                $session_id = Str::random(40);
                Session::put('session_id',$session_id);
            }
//            echo "<pre>";print_r($data);die;
            $countCompares = DB::table('compares')->where(['product_id'=>$data['product_id'],'session_id'=>$session_id])->count();
            if ($countCompares > 0 ) {
                return redirect()->back()->with('flash_message_error', 'Product already exists in compare list');
            }
            else{
                //Add product in Wishlist
                $compare = new Compare();
                $compare->product_id = $data['product_id'];
                $compare->status = 1;
                $compare->session_id = $session_id;
                $compare->save();
                return response()->json(['status'=>true,'action'=>'add']);
            }

        }


    }

    public function compareList(){
        $session_id = Session::get('session_id');
//        $comparesCount= Compare::where(['session_id' =>$session_id])->count();
//            if ($comparesCount > 4){
//                session()->flash('error', 'You have 4 products input at once');
//            }
            $compares['compares'] = Compare::with('product')->where(['session_id' =>$session_id])
                ->orderBy('id','DESC') ->get();
            return view('front.compare',$compares);

    }

    public function compareProductDelete($id){
        $compareProId = decrypt($id);
        Toastr::success('Artikel erfolgreich gelöscht.', 'Success', ["positionClass" => "toast-top-right"]);
        Compare::where('id',$compareProId)->delete();
        return redirect()->back();
    }

    //   Category wise product function start
   public function fetch_category_product(Request $request, $id){

//       $category_id = Crypt::decryptString($id);

       $category = Category::where('id',decrypt($id))->first();

           if ($request->get('sort')=='price_asc'){
               $products = Product::where('category_id',$category->id)
                    ->orderBy('product_regular_price','asc')
                   ->where('product_status','=','Active')
                   ->where('product_approval','=','Approved')->paginate(12);

           }
           elseif ($request->get('brandFilter')){
               $checked = $_GET['brandFilter'];

               $products =  Product::whereIn('brand_id',$checked)->where('product_status','=','Active')
                   ->where('product_approval','=','Approved')->paginate(12);

//               //filter with name
//               $singleBrand = Brand::where('brand_name',$checked)->get();
//               $brandId = [];
//
//               foreach ($singleBrand as $eachbrand)
//               {
//                    array_push($brandId,$eachbrand->id );
//               }
//               //End filter with name


           }

           elseif ($request->get('sort')=='price_desc'){
               $products = Product::where('category_id',$category->id)
                   ->orderBy('product_regular_price','desc')
                   ->where('product_status','=','Active')
                   ->where('product_approval','=','Approved')->paginate(12);
           }
           elseif ($request->get('sort')=='latest'){
               $products = Product::where('category_id',$category->id)
                   ->orderBy('created_at','desc')
                   ->where('product_status','=','Active')
                   ->where('product_approval','=','Approved')->paginate(12);
           }
           elseif( $request->min_price && $request->max_price){
                   $min_price = $request->min_price;
                   $max_price = $request->max_price;
                   $products = Product::where('category_id',$category->id)->whereBetween('product_regular_price', [$min_price,$max_price])
                       ->where('product_status','=','Active')
                       ->where('product_approval','=','Approved')
                       ->orderBy('product_regular_price','ASC')->paginate(12);
           }
           else{
               $products = DB::table('products')
                   ->join('categories','products.category_id','categories.id')
                   ->select('categories.*','products.*')
                   ->where('products.category_id',$category->id)->where('product_approval','Approved')->paginate(12);

           }
//           $products = $products->paginate(12);
           $categories = Category::orderBy('id', 'desc')->get();
       $brand =  Brand::orderBy('id', 'desc')->get();
       return view('front.product',compact('products', 'categories','category'))->with('brand',$brand);

    }



    public function fetch_parent_sub_category_product(Request $request, $id){

        //       $category_id = Crypt::decryptString($id);

               $category = ParentSubCategory::where('id',decrypt($id))->first();

                   if ($request->get('sort')=='price_asc'){
                       $products = Product::where('sub_cat_id',$category->id)
                            ->orderBy('product_regular_price','asc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);

                   }
                   elseif ($request->get('brandFilter')){
                       $checked = $_GET['brandFilter'];

                       $products =  Product::whereIn('brand_id',$checked)->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);

        //               //filter with name
        //               $singleBrand = Brand::where('brand_name',$checked)->get();
        //               $brandId = [];
        //
        //               foreach ($singleBrand as $eachbrand)
        //               {
        //                    array_push($brandId,$eachbrand->id );
        //               }
        //               //End filter with name


                   }

                   elseif ($request->get('sort')=='price_desc'){
                       $products = Product::where('category_id',$category->id)
                           ->orderBy('product_regular_price','desc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);
                   }
                   elseif ($request->get('sort')=='latest'){
                       $products = Product::where('category_id',$category->id)
                           ->orderBy('created_at','desc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);
                   }
                   elseif( $request->min_price && $request->max_price){
                           $min_price = $request->min_price;
                           $max_price = $request->max_price;
                           $products = Product::where('category_id',$category->id)->whereBetween('product_regular_price', [$min_price,$max_price])
                               ->where('product_status','=','Active')
                               ->where('product_approval','=','Approved')
                               ->orderBy('product_regular_price','ASC')->paginate(12);
                   }
                   else{
                       $products = DB::table('products')
                           ->join('categories','products.category_id','categories.id')
                           ->join('parent_sub_categories','products.sub_cat_id','parent_sub_categories.id')
                           ->select('categories.*','parent_sub_categories.*','products.*')
                           ->where('products.sub_cat_id',$category->id)->where('product_approval','Approved')->paginate(12);

                   }
        //           $products = $products->paginate(12);
                   $categories = Category::orderBy('id', 'desc')->get();
               $brand =  Brand::orderBy('id', 'desc')->get();
               return view('front.ParentSubCategoryProduct',compact('products', 'categories','category'))->with('brand',$brand);

            }


            public function fetch_child_sub_category_product(Request $request, $id){

                       $category = ChildSubCategory::with('parent_sub_categories')->where('id',decrypt($id))->first();

                           if ($request->get('sort')=='price_asc'){
                               $products = Product::where('child_sub_cat_id',$category->id)
                                    ->orderBy('product_regular_price','asc')
                                   ->where('product_status','=','Active')
                                   ->where('product_approval','=','Approved')->paginate(12);

                           }
                           elseif ($request->get('brandFilter')){
                               $checked = $_GET['brandFilter'];

                               $products =  Product::whereIn('brand_id',$checked)->where('product_status','=','Active')
                                   ->where('product_approval','=','Approved')->paginate(12);


                           }

                           elseif ($request->get('sort')=='price_desc'){
                               $products = Product::where('category_id',$category->id)
                                   ->orderBy('product_regular_price','desc')
                                   ->where('product_status','=','Active')
                                   ->where('product_approval','=','Approved')->paginate(12);
                           }
                           elseif ($request->get('sort')=='latest'){
                               $products = Product::where('category_id',$category->id)
                                   ->orderBy('created_at','desc')
                                   ->where('product_status','=','Active')
                                   ->where('product_approval','=','Approved')->paginate(12);
                           }
                           elseif( $request->min_price && $request->max_price){
                                   $min_price = $request->min_price;
                                   $max_price = $request->max_price;
                                   $products = Product::where('category_id',$category->id)->whereBetween('product_regular_price', [$min_price,$max_price])
                                       ->where('product_status','=','Active')
                                       ->where('product_approval','=','Approved')
                                       ->orderBy('product_regular_price','ASC')->paginate(12);
                           }
                           else{
                               $products = DB::table('products')
                                   ->join('categories','products.category_id','categories.id')
                                   ->join('child_sub_categories','products.child_sub_cat_id','child_sub_categories.id')
                                   ->select('categories.*','child_sub_categories.*','products.*')
                                   ->where('products.child_sub_cat_id',$category->id)->where('product_approval','Approved')->paginate(12);

                           }
                //           $products = $products->paginate(12);
                           $categories = Category::orderBy('id', 'desc')->get();
                       $brand =  Brand::orderBy('id', 'desc')->get();
                       return view('front.ChildSubCategoryProduct',compact('products', 'categories','category'))->with('brand',$brand);

                    }
    //    Category wise product function end

    public function fetch_brand_product(Request $request, $id){

        //       $category_id = Crypt::decryptString($id);

               $eachBrand = Brand::where('id',decrypt($id))->first();

                   if ($request->get('sort')=='price_asc'){
                       $products = Product::where('brand_id',$eachBrand->id)
                            ->orderBy('product_regular_price','asc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);

                   }
                   elseif ($request->get('brandFilter')){
                       $checked = $_GET['brandFilter'];

                       $products =  Product::whereIn('brand_id',$checked)->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);

                   }

                   elseif ($request->get('sort')=='price_desc'){
                       $products = Product::where('brand_id',$eachBrand->id)
                           ->orderBy('product_regular_price','desc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);
                   }
                   elseif ($request->get('sort')=='latest'){
                       $products = Product::where('brand_id',$eachBrand->id)
                           ->orderBy('created_at','desc')
                           ->where('product_status','=','Active')
                           ->where('product_approval','=','Approved')->paginate(12);
                   }
                   elseif( $request->min_price && $request->max_price){
                           $min_price = $request->min_price;
                           $max_price = $request->max_price;
                           $products = Product::where('brand_id',$eachBrand->id)->whereBetween('product_regular_price', [$min_price,$max_price])
                               ->where('product_status','=','Active')
                               ->where('product_approval','=','Approved')
                               ->orderBy('product_regular_price','ASC')->paginate(12);
                   }
                   else{
                       $products = DB::table('products')
                           ->join('categories','products.category_id','categories.id')
                           ->join('child_sub_categories','products.child_sub_cat_id','child_sub_categories.id')
                           ->select('categories.*','child_sub_categories.*','products.*')
                           ->where('products.brand_id',$eachBrand->id)->where('product_approval','Approved')->paginate(12);

                   }
        //           $products = $products->paginate(12);
                   $categories = Category::orderBy('id', 'desc')->get();
               $brand =  Brand::orderBy('id', 'desc')->get();
               return view('front.brandProduct',compact('products', 'categories','eachBrand'))->with('brand',$brand);

            }

    //Shop Page function start
    public function fetch_all_product(Request $request){
//       $category_id = Crypt::decryptString($id);

//        $category = Category::where('id',$id)->first();

        $data['sliders'] = Slider::all();
        if ($request->get('sort')=='price_asc'){
            $products = Product::orderBy('product_regular_price','asc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);

        }
        elseif ($request->get('brandFilter')){
            $checked = $_GET['brandFilter'];

            $products =  Product::whereIn('brand_id',$checked)->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);

//               //filter with name
//               $singleBrand = Brand::where('brand_name',$checked)->get();
//               $brandId = [];
//
//               foreach ($singleBrand as $eachbrand)
//               {
//                    array_push($brandId,$eachbrand->id );
//               }
//               //End filter with name


        }
        elseif ($request->get('sort')=='price_desc'){
            $products = Product::orderBy('product_regular_price','desc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);
        }
        elseif ($request->get('sort')=='latest'){
            $products = Product::orderBy('created_at','desc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);
        }
        elseif( $request->min_price && $request->max_price){
            $min_price = $request->min_price;
            $max_price = $request->max_price;
            $products = Product::whereBetween('product_regular_price', [$min_price,$max_price])
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')
                ->orderBy('product_regular_price','ASC')->paginate(12);
        }
        elseif ($request->get('sort')=='5'){
            $rating = $request->get('sort');
            $products = DB::table('ratings')
            ->join('products','ratings.product_id','products.id')
            ->select('ratings.*','products.*')->where('rating',$rating)->where('rating_approval','Approved')->paginate(12);

        }
        elseif ($request->get('sort')=='4'){
            $rating = $request->get('sort');
            $products = DB::table('ratings')
            ->join('products','ratings.product_id','products.id')
            ->select('ratings.*','products.*')->where('rating',$rating)->where('rating_approval','Approved')->paginate(12);

        }
        elseif ($request->get('sort')=='3'){
            $rating = $request->get('sort');
            $products = DB::table('ratings')
            ->join('products','ratings.product_id','products.id')
            ->select('ratings.*','products.*')->where('rating',$rating)->where('rating_approval','Approved')->paginate(12);

        }
        elseif ($request->get('sort')=='2'){
            $rating = $request->get('sort');
            $products = DB::table('ratings')
            ->join('products','ratings.product_id','products.id')
            ->select('ratings.*','products.*')->where('rating',$rating)->where('rating_approval','Approved')->paginate(12);

        }
        elseif ($request->get('sort')=='1'){
            $rating = $request->get('sort');
            $products = DB::table('ratings')
            ->join('products','ratings.product_id','products.id')
            ->select('ratings.*','products.*')->where('rating',$rating)->where('rating_approval','Approved')->paginate(12);

        }
        else{
            $products = DB::table('products')
                ->join('categories','products.category_id','categories.id')
                ->select('categories.*','products.*')->where('product_approval','Approved')->paginate(12);
        }
//        $products = $products->paginate(12);
        $categories = Category::orderBy('id', 'desc')->get();
        $brand =  Brand::orderBy('id', 'desc')->get();
        return view('front.product',$data,compact('products','categories'))->with('brand',$brand);

    }
    //Shop Page function end

    public function productDetails($id){
       $d_id = decrypt($id);
        //$data['product_attributes']= Attributes::with('product')->where('product_id',$id)->get();
        $data['marketing_banners'] = Banner::orderBy('id','DESC')->limit(1)->get();
        $data['product'] = Product::with('brand','category','ParentSubcategory','childSubcategory','attributes')->findOrFail($d_id);

        $data['brandImage'] = Brand::where('id',$data['product']->brand_id)->first();
        $galleryImage = GalleryImage::where('product_id',$d_id)->get();

        $data['featured_products'] = Product::where('product_approval','=','Approved')->
        where( 'product_status','=','Active')->where('featured_products',1)->get();

        // $data['brand_products'] = Product::where('brand_id','=', $data['product']->brand->id)->where('id', '!=', $data['product']->id)
        //     ->where('product_approval','=','Approved')
        //     ->where( 'product_status','=','Active')->orderBy('id','DESC')->limit(4)->get();

        $data['related_products'] = Product::where('category_id','=', $data['product']->category->id)->where('id', '!=', $data['product']->id)
            ->where('product_approval','=','Approved')
            ->where( 'product_status','=','Active')->orderBy('id','DESC')->limit(4)->get();

        $data['related_productsId'] = Category::where('id',$data['product']->category->id)->first();

        //campaign Products
        $data['campaign_pro'] = CampaignProduct::where('product_id',$id)->first();
        if (isset($data['campaign_pro'])){
            $campaignProducts = Campaign::where('id',$data['campaign_pro']->campaign_id)->first();
        }


        //rating display
        $data['ratings'] = Rating::with('users')->where('rating_approval','=', 'Approved')
            ->where('product_id',$d_id)->orderBy('id','DESC')
            ->limit(6)->get();

        //All-rating display with modal
        $data['AllRatings'] = Rating::with('users')->where('rating_approval','=', 'Approved')
            ->where('product_id',$d_id)->orderBy('id','DESC')
            ->get();

        //get avarage rating of product

        $ratingSum = Rating::where('rating_approval','=', 'Approved')
            ->where('product_id',$d_id)->sum('rating');
        $ratingCount = Rating::where('rating_approval','=', 'Approved')
            ->where('product_id',$d_id)->count();

        if ($ratingCount>0){
            $avarageRating = round($ratingSum/$ratingCount,2);
            $avarageStarRating = round($ratingSum/$ratingCount);
        }else{
            $avarageRating = 0;
            $avarageStarRating = 0;
        }

        $attribute_products = Attributes::where('product_id', $data['product']->id)->get();

        return view('front.productDetails',$data)->with(compact('avarageStarRating','avarageRating','ratingCount', 'attribute_products','galleryImage'));
    }


    public function vendorDetails($id){
        $data['brand'] = Brand::find($id);
        return view('front.vendorDetails',$data);
    }

    public function getprice(Request $request){
           $data = $request->all();
           // echo "<pre>";print_r($data);die;
           $proArr = explode("-",$data['idSize']);
           $proAttr = Attributes::where(['product_id'=>$proArr[0],'attributes_size' =>$proArr[1]])->first();
        echo $proAttr->attributes_price;

    }

    public function getstock(Request $request){
        $data = $request->all();
        // echo "<pre>";print_r($data);die;
        $proArr = explode("-",$data['idSize']);
        $proAttr = Attributes::where(['product_id'=>$proArr[0],'attributes_size' =>$proArr[1]])->first();
        echo $proAttr->attributes_stock;

    }

    public function search(Request $request)
{
    $append = [];
    $searchTerm = trim($request->input('product_search'));

    // Initialize the product query
    $products = Product::orderBy('id', 'desc');

    if (!empty($searchTerm)) {
        // Check if the entire search term matches a brand name first
        $brand = Brand::where('brand_name', 'like', '%' . $searchTerm . '%')->first();

        if ($brand) {
            // If a brand match is found, filter products by this brand
            $products = $products->whereHas('brand', function ($query) use ($brand) {
                $query->where('brand_name', $brand->brand_name);
            });
        } else {
            // If no direct brand match, split the search term into parts
            $searchParts = explode(' ', $searchTerm);

            if (count($searchParts) > 1) {
                // Assume first part is for brand, and the rest for product name
                $brandTerm = $searchParts[0];
                $productTerm = implode(' ', array_slice($searchParts, 1));

                dd($productTerm);
                // Search for products with matching brand and product name
                $products = $products->where(function ($query) use ($brandTerm, $productTerm) {
                    $query->whereHas('brand', function ($subQuery) use ($brandTerm) {
                        $subQuery->where('brand_name', 'like', '%' . $brandTerm . '%');
                    })->where(function ($subQuery) use ($productTerm) {
                        $subQuery->where('product_name', 'like', '%' . $productTerm . '%')
                            ->orWhere('product_name_german', 'like', '%' . $productTerm . '%')
                            ->orWhere('product_name_italian', 'like', '%' . $productTerm . '%')
                            ->orWhere('product_name_french', 'like', '%' . $productTerm . '%')
                            ->orWhere('product_name_spanish', 'like', '%' . $productTerm . '%');
                    });
                });
            } else {
                // Single term - check if it matches either a brand or a product name
                $products = $products->where(function ($query) use ($searchTerm) {
                    $query->where('product_name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('product_name_german', 'like', '%' . $searchTerm . '%')
                        ->orWhere('product_name_italian', 'like', '%' . $searchTerm . '%')
                        ->orWhere('product_name_french', 'like', '%' . $searchTerm . '%')
                        ->orWhere('product_name_spanish', 'like', '%' . $searchTerm . '%')
                        ->orWhereHas('brand', function ($subQuery) use ($searchTerm) {
                            $subQuery->where('brand_name', 'like', '%' . $searchTerm . '%');
                        });
                });
            }
        }

        // Append the search term for maintaining it in pagination links
        $append['product_search'] = $searchTerm;
    }

    // Paginate the results and append the search query to the links
    $products = $products->paginate(12)->appends($append);

    // Load other necessary data
    $categories = Category::orderBy('id', 'desc')->get();
    $brand = Brand::orderBy('id', 'desc')->get();

    // Return the view with the data
    return view('front.product', compact('products', 'categories', 'brand'));
}

    
    public function categories(){
       $data ['categories'] = Category::all();
       return view('front.all-categories',$data);
    }

    public function brands(){
        $data ['brands'] = Brand::all();
        return view('front.all-brand',$data);
    }
    public function singleBrand(Request $request, $id){
       $brand_id = decrypt($id);

        $brand = Brand::where('id',$brand_id)->first();

//        dd($brand);

        if ($request->get('sort')=='price_asc'){
            $products = Product::where('brand_id',$brand->id)
                ->orderBy('product_regular_price','asc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);

        }

        elseif ($request->get('sort')=='price_desc'){
            $products = Product::where('brand_id',$brand->id)
                ->orderBy('product_regular_price','desc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);
        }
        elseif ($request->get('sort')=='latest'){
            $products = Product::where('brand_id',$brand->id)
                ->orderBy('created_at','desc')
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')->paginate(12);
        }
        elseif( $request->min_price && $request->max_price){
            $min_price = $request->min_price;
            $max_price = $request->max_price;
            $products = Product::where('brand_id',$brand->id)->whereBetween('product_discount_price', [$min_price,$max_price])
                ->where('product_status','=','Active')
                ->where('product_approval','=','Approved')
                ->orderBy('product_regular_price','ASC')->paginate(12);
        }
        else{
            $products = Product::with('brand')->where('brand_id',$brand_id)
                ->where('product_approval','Approved')
            ->paginate(12);

        }
        $data = Product::with('brand')->where('brand_id',$brand_id)
            ->where('product_approval','Approved')
            ->orderBy('id','DESC')->limit(4)->get();
        return view('front.single-brand-view',compact('products','brand', 'data'));
    }

    public function contactVendor(Request $request){

       $contactVendor = new VendorContact();
       $contactVendor->customer_name = $request->name;
       $contactVendor->customer_email = $request->email;
       $contactVendor->customer_phone = $request->phone;
       $contactVendor->subject = $request->subject;
       $contactVendor->description = $request->message;
       $contactVendor->save();
        Toastr::success('Message sent successfully', 'Success', ["positionClass" => "toast-top-right"]);
       return redirect()->back();
    }

    public function trackOrderView(){
       return view('front.track-order.search');
    }

    public function trackOrder(Request $request){
        $order_num = Order::where('order_id',$request->order_num)->first();
        if(isset($order_num)){
            return view('front.track-order.details',compact('order_num',$order_num));
        }
        else{
            Toastr::Error('Keine Bestellung gefunden.', 'Error', ["positionClass" => "toast-top-right"]);
            return redirect()->back();
        }
    }

    public function addSubscriber(Request $request){
        if ($request->ajax()){
            $data = $request->all();

            $request->validate([
                'email' => 'required|unique:subscribes',
            ]);

            $subscriber = new Subscribe();
            $subscriber->email = $data['email'];
            $subscriber->date = date('d/m/Y');
            $subscriber->save();

            return response()->json(['success' => 'Data added successfully','status'=>200]);
       }
    }

    public function login(Request $request){
       if ($request->ajax()){
           $email = $request->email;
           $pass  = $request->pass;

           if (auth()->attempt(array('email' => $email, 'password' => $pass)))
           {
               return response()->json([ [1] ]);
           }
           else
           {
               return response()->json([ [3] ]);
           }
       }
    }

    public function register(Request $request){
        if ($request->ajax()){
            $validator = Validator::make($request->all(), [
                'name' => 'required|max:20',
                'email' => 'required|unique:users',
                'mobile' => 'required|unique:users',
                'password' => 'required',
            ]);

            $email = $request->email;
            $pass  = $request->password;
            $name  = $request->name;
            $mobile  = $request->mobile;

            if($validator->fails())
            {
                return response()->json([
                    'status'=>400,
                    'errors'=>$validator->messages()
                ]);
            }
            else
            {
                $user = new User();
                $user->name = $name;
                $user->email = $email;
                $user->mobile = $mobile;
                $user->role_as = 'customer';
                $user->password = Hash::make($pass);
                $user->status = 'Active';
                $user->save();

                if (auth()->attempt(array('email' => $email, 'password' => $pass)))
                {
                    return response()->json([
                        'status'=>200,
                        'message'=>'registration Successfully.'
                    ]);
                }

            }
        }
    }

    public function termsCondition()
    {
        return view('front.help&support.termsCondition');
    }
    public function returns()
    {
        return view('front.help&support.returns');
    }

    public function shipping()
    {
        return view('front.help&support.shipping');
    }

    public function faq()
    {
        return view('front.customerservice.faq');
    }
    public function helpcenter()
    {
        return view('front.customerservice.helpcenter');
    }

    public function aboutus()
    {
        return view('front.corporation.aboutus');
    }
    public function investorrelation()
    {
        return view('front.corporation.investorrelation');
    }

    public function privacypolicy()
    {
        return view('front.corporation.privacypolicy');
    }
    public function shoppingguide()
    {
        return view('front.whychooseus.shoppingguide');
    }

    public function blog()
    {
        return view('front.whychooseus.blog');
    }
    public function contactus(Request $request)
{
    if ($request->isMethod('post')) {
        $request->validate([
            'username' => 'required|string|max:255',
            'email_1' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Save the form data to the database
        \DB::table('contact_us')->insert([
            'customer_name' => $request->input('username'),
            'customer_email' => $request->input('email_1'),
            'description' => $request->input('message'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect back with a success message
        return redirect()->route('contactus')->with('success', 'Ihre Nachricht wurde erfolgreich gesendet.');
    }

    return view('front.whychooseus.contactus');
}


}

