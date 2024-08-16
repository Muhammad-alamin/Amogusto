<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Model\Wishlist;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            $wishlistItems = Wishlist::with('product')
                ->where('user_id', Auth::user()->id)
                ->orderBy('id', 'DESC')
                ->get();

            // Filter out any wishlist items where the associated product is null
            $wishlistItems = $wishlistItems->filter(function($wishlist) {
                return !is_null($wishlist->product);
            });

            // Check if the wishlist is empty after filtering
            if ($wishlistItems->isEmpty()) {
                session()->flash('success', __('public.wishlist_empty'));
                return view('front.emptyWishlist');
            }

            return view('front.wishlist', ['wishlist' => $wishlistItems]);
        } else {
            session()->flash('success', __('public.wishlist_empty'));
            return view('front.emptyWishlist');
        }
    }
    public function delete($id){
        Toastr::success('Artikel erfolgreich gelöscht.', 'Success', ["positionClass" => "toast-top-right"]);
        Wishlist::where('id',$id)->delete();
        return redirect()->back();
    }
}
