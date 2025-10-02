<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Cart;
use App\Models\Categorie;
use App\Models\Location;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;

class Appcontroller extends Controller
{
    public function addProducts(Request $request){
        $request->validate([
            'name'=> 'required|max:255',
            'price'=> 'required|max:100',
            'catagorie_name'=> 'required|100'
        ]);

        $catagorie = new Categorie();
        $catagorie = Categorie::firstOrCreate(['name' => $request->catagorie_name]);
        $catagorie->name = $request->catagorie_name;
        $catagorie->save();

        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->categorie_id = $catagorie->id;
        $product->save();

        return response()->json(['success'=>'Add a products and categorie successfully'],201);

    }

    public function addReview(Request $request){
        $request->validate([
            'user_id'=>'required',
            'product_id'=>'required',
            'comment'=> 'required|max:300',
            'rating'=> 'required|min_digits:0|max_digits:5'
        ]);

        $review = new Review();
        $review->user_id = $request->user_id;
        $review->product_id = $request->product_id;
        $review->comment = $request->comment;
        $review->rating = $request->rating;
        $review->save();

        return response()->json(['success'=> 'Add a comment and rating successfully'],201);
    }

    public function addLocation(Request $request){
        $request->validate([
            'user_id'=> 'required',
            'url'=> 'required'
        ]);

        $location = new Location();
        $location->user_id = $request->user_id;
        $location->url = $request->url;
        $location->save();

        return response()->json(['success'=> 'Add a location successfully'],201);
    }

    public function addCartItems(Request $request){
        $request->validate([
            'cart_id'=> 'required',
            'product_id'=> 'required',
            'quntity'=> 'required|max_digits:30|min_digits:1'
        ]);

        $cart_items = new CartItem();
        $cart_items->cart_id = $request->cart_id;
        $cart_items->product_id = $request->product_id;
        $cart_items->quntity = $request->quntity;
        $cart_items->save();

        return response()->json(['success'=> 'Add a items into the cart successfully'],201);
    }

    // calculate The Total Price In A Cart :
    public function calculateTotalPrice($cart_id){
        
        $cart_items = CartItem::where('cart_id', $cart_id)->get();

        $total = 0;

        foreach ($cart_items as $item) {
            $product = Product::find($item->product_id);
            if ($product) {
                $total += $product->price * $item->quntity;
            }
        }

        $cart = Cart::find($cart_id);
        if ($cart) {
            $cart->total_price = $total;
            $cart->save();
        }

        return response()->json([
            'cart_id' => $cart_id,
            'total_price' => $total
        ]);
    }

    public function addPayment(Request $request){
        $request->validate([
            'pay_methode'=> 'required',
            'payment_status'=> 'required',
            'cart_id'=> 'required'
        ]);

        $payment = new Payment();
        $payment->cart_id = $request->cart_id;
        $payment->payment_status = $request->payment_status;
        $payment->pay_methode = $request->pay_methode;
        $payment->save();

        return response()->json(['success'=> 'Payment successfully'],201);
    }

    public function addOrder(Request $request){
        $request->validate([
            'cart_id'=> 'required',
            'user_id'=> 'required',
            'payment_id'=> 'required'
        ]);

        $order = new Order();
        $order->cart_id = $request->cart_id;
        $order->user_id = $request->user_id;
        $order->payment_id = $request->payment_id;
        $order->save();

        return response()->json(['success'=> 'Order add successfully'],201);
    }

    public function showUserOrder($id){
        $user = User::with(['carts', 'orders', 'reviews', 'locations'])->find($id);
        return $user;
    }

    public function showAll(){
        $users = User::all();
        $locations = Location::all();
        $products = Product::all();
        $categories = Categorie::all();
        $cart_items = CartItem::all();
        $carts = Cart::all();
        $orders = Order::all();
        $payments = Payment::all();

        return response()->json([
            'users'=> $users,
            'locations'=> $locations,
            'products'=> $products,
            'categories'=> $categories,
            'carts'=> $carts,
            'cart_items'=> $cart_items,
            'orders'=> $orders,
            'payments'=> $payments,
        ],200);
    }

}
