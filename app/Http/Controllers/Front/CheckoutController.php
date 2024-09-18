<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Model\BillingAddress;
use App\Model\Brand;
use App\Model\Cart;
use App\Model\Category;
use App\ShippingCharge;
use App\Model\Order;
use App\Model\OrderDetails;
use App\Model\Product;
use App\Model\ShippingAddress;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use App\Model\Vat;
use App\InvoiceNumber; // Make sure to import the InvoiceNumber model
use Illuminate\Support\Facades\Mail;



class CheckoutController extends Controller
{
//     public function index(Request $request){
//             $data = $request->all();
// //        echo "<pre>";print_r($data);die;
//         $session_id = Session::get('session_id');
//         if (Auth::check()){
//             $user_id = Auth::user()->id;
//             $userInformation = User::findorFail($user_id);
// //            $delivery_charge = $request['delivery_charge'];
//             $delivery_charge = DeliveryCharge::all();;
//             $user_email = Auth::user()->email;
//             $userDetails = User::find($user_id);
//             $userCart = DB::table('carts')->where(['session_id' =>$session_id])->get();
//             $cartItem = Cart::where('session_id',$session_id)->sum('pro_quantity');
//             foreach($userCart as $key=>$product){
//                 $productDetails = Product::where('id',$product->pro_id)->first();
//                 $userCart[$key]->image = $productDetails->product_thumbnail_image;
//             }
//            // return view('wayshop.products.order_review')->with(compact('userDetails','shippingDetails','userCart'));
//             return view('front.checkout')->with(compact('userInformation','userDetails','userCart','delivery_charge','cartItem') );
//         }
//         else{
//             return view('front.checkout');
//         }
//     }

        public function index(Request $request)
        {
            $data = $request->all();
            $session_id = Session::get('session_id');

            if (Auth::check()) {
                $user_id = Auth::user()->id;
                $userInformation = User::findOrFail($user_id);
                $delivery_charge = ShippingCharge::all(); // Fetch all shipping charges
                $user_email = Auth::user()->email;
                $userDetails = User::find($user_id);
                $userCart = DB::table('carts')->where(['session_id' => $session_id])->get();
                $cartItem = Cart::where('session_id', $session_id)->sum('pro_quantity');

                // Attach product images to each cart item
                foreach ($userCart as $key => $product) {
                    $productDetails = Product::where('id', $product->pro_id)->first();
                    $userCart[$key]->image = $productDetails->product_thumbnail_image;
                }

                // Calculate total cart quantity
                $total_quantity = $userCart->sum('pro_quantity');

                // Determine applicable shipping charge
                $shipping_charge = 0;
                foreach ($delivery_charge as $charge) {
                    if ($charge->range === '<=' && $total_quantity <= $charge->delivery_product_quantity) {
                        $shipping_charge = $charge->delivery_product_price;
                        break;
                    } elseif ($charge->range === '=' && $total_quantity == $charge->delivery_product_quantity) {
                        $shipping_charge = $charge->delivery_product_price;
                        break;
                    } elseif ($charge->range === '>=' && $total_quantity >= $charge->delivery_product_quantity) {
                        $shipping_charge = $charge->delivery_product_price;
                        break;
                    }
                }

                // Calculate total amount and grand total
                $total_amount = $userCart->sum(function ($cartItem) {
                    return $cartItem->pro_price * $cartItem->pro_quantity;
                });

                $coupon_amount = Session::get('CouponAmount', 0);
                $grand_total = $total_amount - $coupon_amount + $shipping_charge;

                return view('front.checkout')->with(compact('userInformation', 'userDetails', 'userCart', 'delivery_charge', 'cartItem', 'shipping_charge', 'grand_total'));
            } else {
                return view('front.checkout');
            }
        }


        public function getVatRate(Request $request)
        {
            $country = $request->input('country');

            // Retrieve VAT rate based on the country
            $vat = Vat::where('tax_location', $country)->first();
            
            // Return the VAT percentage as JSON
            if ($vat) {
                return response()->json(['vat_percentage' => $vat->tax_percentage]);
            } else {
                return response()->json(['vat_percentage' => 0]); // Default if not found
            }
        }


        public function store(Request $request){

                    $data = $request->all();
                    $user_email = Auth::user()->email;
                    $user = Auth::user(); // Get the authenticated user
        //        echo "<pre>";print_r($data);die;
        
        
                    $billingAddress = new BillingAddress();
        
                    $billingAddress->user_id = Auth::user()->id;
                    $billingAddress->name = $request->billing_name;
                    $billingAddress->email = $request->billing_email;
                    $billingAddress->mobile = $request->billing_mobile;
                    $billingAddress->country = $request->billing_country;
                    $billingAddress->address = $request->billing_address;
                    $billingAddress->city = $request->billing_city;
                    $billingAddress->state = $request->billing_state;
                    $billingAddress->zip = $request->billing_zip;
                    $billingAddress->save();
        
                    $shippingAddress = new ShippingAddress();
                    $shippingAddress->user_id = Auth::user()->id;
                    $shippingAddress->shipping_name = $request->shipping_name;
                    $shippingAddress->shipping_country = $request->shipping_country;
                    $shippingAddress->shipping_mobile = $request->shipping_phone;
                    $shippingAddress->shipping_address = $request->shipping_address;
                    $shippingAddress->shipping_city = $request->shipping_city;
                    $shippingAddress->shipping_state = $request->shipping_state;
                    $shippingAddress->shipping_zip = $request->shipping_zip;
                    $shippingAddress->shipping_notes = $request->shipping_notes;
                    $shippingAddress->save();

                    $user_id = Auth::user()->id;
                    $user_email = Auth::user()->email;
                    $vendor_id  = Brand::where('id',$data['brand_id'])->first();
                    //Get Shipping Details of Users
                    $shippingDetails = ShippingAddress::where(['user_id' => $user_id])->first();
                    if (empty(Session::get('CouponCode'))) {
                        $coupon_code = 'Not Used';
                    } else {
                        $coupon_code = Session::get('CouponCode');
                    }
                    if (empty(Session::get('CouponAmount'))) {
                        $coupon_amount = '0';
                    } else {
                        $coupon_amount = Session::get('CouponAmount');
                    }
        
                    $main_total = $data['grand_total'] - $data['shipping_charge'];

                     // Retrieve VAT rate based on the country
                    $vat = Vat::where('tax_location', $request->billing_country)->first();
                    // Calculate VAT Percentage and Amount
                    $vat_percentage = $vat->tax_percentage; // For example, VAT is 20%
                    $vat_amount = number_format(($main_total * $vat_percentage) / 100, 2, '.', ''); // Format to two decimal places
        
                    // Generate a new invoice ID
                    $invoiceNumberRecord = InvoiceNumber::first();
                    if (!$invoiceNumberRecord) {
                        $invoiceNumberRecord = new InvoiceNumber();
                        $invoiceNumberRecord->last_invoice_number = 1;
                        $invoiceNumberRecord->save();
                        $newInvoiceId = 1;
                    } else {
                        $newInvoiceId = $invoiceNumberRecord->last_invoice_number + 1;
                        $invoiceNumberRecord->last_invoice_number = $newInvoiceId;
                        $invoiceNumberRecord->save();
                    }

                    // echo "<pre>";print_r($data);
                    $order = new Order();
                    $order->order_id = 'O-' . time();
                    $order->user_id = $user_id;
                    $order->brand_id = $data['brand_id'];
                    $order->vendor_id = $vendor_id->user_id;
                    $order->category_id = $data['category_id'];
                    $order->invoice_id = $newInvoiceId; // Use the sequential invoice ID
                    $order->user_email = $user_email;
                    $order->full_name = $shippingDetails->shipping_name;
                    $order->address = $shippingDetails->shipping_address;
                    $order->city = $shippingDetails->shipping_city;
                    $order->state = $shippingDetails->shipping_state;
                    $order->zip = $shippingDetails->shipping_zip;
                    $order->country = $shippingDetails->shipping_country;
                    $order->phone = $shippingDetails->shipping_mobile;
                    $order->notes = $shippingDetails->shipping_notes;
                    $order->coupon_code = $coupon_code;
                    $order->coupon_amount = $coupon_amount;
                    $order->product_price = $data['product_price'];
                    $order->payment_method = 'card';
                    $order->grand_total = $main_total;
                    $order->delivery_charge = $data['shipping_charge'];
                    $order->vat_amount = $vat_amount;
                    $order->vat_percentage = $vat_percentage;
                    $order->order_date = date('d/m/Y');
                    $order->order_month = date('F');
                    $order->order_year = date('Y');
                    if ($request->payment_method != 'card') {
                        $order->status = Order::STATUS_PENDING;
                    }
                $order->Save();
        
                $session_id = Session::get('session_id');
        
                $catProducts = Cart::with('product')->where(['session_id' =>$session_id])->get();
        
                foreach($catProducts as $pro){
                    $cartPro = new OrderDetails();
                    $cartPro->order_id = $order->id;
                    $cartPro->user_id = $user_id;
                    $cartPro->brand_id = $pro->product->brand_id;
                    $cartPro->category_id = $pro->product->category_id;
                    $cartPro->product_id = $pro->pro_id;
                    $cartPro->product_code = $pro->pro_code;
                    $cartPro->product_name = $pro->pro_name;
                    $cartPro->product_color = $pro->pro_colour;
                    $cartPro->product_size = $pro->pro_size;
                    $cartPro->product_price = $pro->pro_price;
                    $cartPro->product_qty = $pro->pro_quantity;
                    $cartPro->save();
                }
                
                $billingAddress = new BillingAddress();
        
                $billingAddress->user_id = Auth::user()->id;
                $billingAddress->order_id = $order->id;
                $billingAddress->name = $request->billing_name;
                $billingAddress->email = $request->billing_email;
                $billingAddress->mobile = $request->billing_mobile;
                $billingAddress->address = $request->billing_address;
                $billingAddress->country = $request->billing_country;
                $billingAddress->city = $request->billing_city;
                $billingAddress->state = $request->billing_state;
                $billingAddress->zip = $request->billing_zip;
                $billingAddress->save();
        
                $shippingAddress = new ShippingAddress();
                $shippingAddress->user_id = Auth::user()->id;
                $shippingAddress->order_id = $order->id;
                $shippingAddress->shipping_name = $request->shipping_name;
                $shippingAddress->shipping_country = $request->shipping_country;
                $shippingAddress->shipping_mobile = $request->shipping_phone;
                $shippingAddress->shipping_address = $request->shipping_address;
                $shippingAddress->shipping_city = $request->shipping_city;
                $shippingAddress->shipping_state = $request->shipping_state;
                $shippingAddress->shipping_zip = $request->shipping_zip;
                $shippingAddress->shipping_notes = $request->shipping_notes;
                $shippingAddress->save();
        
                // Update the users table with billing details if fields are empty
                $user->address = empty($user->address) ? $request->billing_address : $user->address;
                $user->city = empty($user->city) ? $request->billing_city : $user->city;
                $user->state = empty($user->state) ? $request->billing_state : $user->state;
                $user->zip = empty($user->zip) ? $request->billing_zip : $user->zip;
                $user->country = empty($user->country) ? $request->billing_country : $user->country; // Ensure this field exists in your form data
                $user->mobile = empty($user->mobile) ? $request->billing_mobile : $user->mobile;

                // Save the user model
                $user->save();

                // Set your Stripe API key
                Stripe::setApiKey(config('services.stripe.secret'));
                $encryptedOrderId = encrypt($order->id); // Encrypt the order ID

                // Calculate the total amount after applying the coupon
                $totalAmountAfterCoupon = ($data['grand_total'] - $data['shipping_charge'] + $vat_amount);

                // Create a new Stripe Checkout Session
                $session = \Stripe\Checkout\Session::create([
                    'shipping_address_collection' => ['allowed_countries' => ['DE', 'IT', 'FR', 'ES', 'AT']],
                    'shipping_options' => [
                        [
                            'shipping_rate_data' => [
                                'type' => 'fixed_amount',
                                'fixed_amount' => ['amount' => $data['shipping_charge'] * 100, 'currency' => 'eur'],
                                'display_name' => 'Versandkosten', // 'Cost of shipping' in German
                            ],
                        ],
                    ],
                    'line_items' => [
                        [
                            'price_data' => [
                                'currency' => 'eur',
                                'product_data' => ['name' => 'Produktbetrag'], // 'Your Product Amount' in German
                                'unit_amount' => ($data['grand_total'] - $data['shipping_charge']) * 100, // Amount excluding shipping and tax
                            ],
                            'quantity' => 1,
                        ],
                        // Add a separate line item for the VAT amount
                        [
                            'price_data' => [
                                'currency' => 'eur',
                                'product_data' => ['name' => 'MwSt. (Steuer)'], // 'VAT (Tax)' in German
                                'unit_amount' => round($vat_amount * 100), // Round the VAT amount to the nearest cent
                            ],
                            'quantity' => 1,
                        ],
                    ],
                    'locale' => 'de', // Set locale to German
                    'metadata' => [
                        'order_id' => $order->order_id,
                    ],
                    'payment_intent_data' => [
                        'metadata' => [
                            'order_id' => $order->order_id,
                        ]
                    ],
                    'mode' => 'payment',
                    'success_url' => route('success', ['order' => $encryptedOrderId]),
                    'cancel_url' => route('cancel'),
                ]);

                // Redirect the user to the Stripe Checkout page
                return redirect()->away($session->url);
        }

            public function success(Request $request, $encryptedOrderId){
                $d_id = decrypt($encryptedOrderId);
        
                // Update the order status to "paid" in the database
                $order = Order::find($d_id);
                if ($order) {
                    $order->status = 'Processing';
                    $order->save();
                }
        
                // Retrieve the order details
                $order = Order::with('order_details')->where('id', $d_id)->first();
        
                foreach ($order->order_details as $detail) {
        
                    if (isset($detail->product_size)){
                        DB::table('attributes')->where('product_id',$detail->product_id)
                            ->where('attributes_size',$detail->product_size)
                            ->update(['attributes_stock' => DB::raw('attributes_stock -' . $detail->product_qty)]);
                    }else{
                        DB::table('products')->where('id',$detail->product_id)
                            ->update(['product_quantity' => DB::raw('product_quantity -' . $detail->product_qty)]);
                    }
        
                    
                }
        
                Session::put('order_id',$order->order_id);
                Session::put('order_table_id',$order->id);
                Session::put('status',$order->status);
                Session::put('date',date('d/m/Y'));
                Session::put('grand_total',$order['grand_total']);
                Session::put('delivery_charge',$order['delivery_charge']);
                Session::put('vat_amount',$order['vat_amount']);
                Session::put('payment_method','card');
                Session::forget('session_id');
        
                // Assuming you have the necessary email addresses for the customer and seller
                $customerEmail = User::where('id',$order->user_id)->first();
                $sellerEmail = User::where('id',$order->vendor_id)->first();
        
                // // Sending email to the customer
                // Mail::to($customerEmail)->send(new OrderSuccessNotificationCustomer($order));
        
                // // Sending email to the seller
                // Mail::to($sellerEmail)->send(new OrderSuccessNotificationSeller($order));

                // Send email to Rosenthal@pro-kauf.at with order details
                $rosenthalEmail = 'Rosenthal@pro-kauf.at';
                // $rosenthalEmail = 'alamin.softdevloper@gmail.com';
                $emailData = [
                    'order_id' => $order->order_id,
                    'status' => $order->status
                ];

                Mail::send([], [], function ($message) use ($rosenthalEmail, $emailData) {
                    $message->to($rosenthalEmail)
                        ->subject('New Order Notification: ' . $emailData['order_id'])
                        ->setBody('Order ID: ' . $emailData['order_id'] . "\nOrder Status: " . $emailData['status']);
                });
        
                return view('front.success');
            }
        
            public function cancel(){
                return view('front.cancel');
            }

    public function onlinePayment(){
        $session_id = Session::get('session_id');
        if (Auth::check()){
            $user_id = Auth::user()->id;
            $userInformation = User::findorFail($user_id);
//            $delivery_charge = $request['delivery_charge'];
            $delivery_charge = DeliveryCharge::all();;
            $user_email = Auth::user()->email;
            $userDetails = User::find($user_id);
            $userCart = DB::table('carts')->where(['session_id' =>$session_id])->get();
            $cartItem = Cart::where('session_id',$session_id)->sum('pro_quantity');
            foreach($userCart as $key=>$product){
                $productDetails = Product::where('id',$product->pro_id)->first();
                $userCart[$key]->image = $productDetails->product_thumbnail_image;
            }
            // return view('wayshop.products.order_review')->with(compact('userDetails','shippingDetails','userCart'));
            return view('front.online-payment')->with(compact('userInformation','userDetails','userCart','delivery_charge','cartItem') );
        }
        else{
            return view('front.checkout');
        }
    }

}
