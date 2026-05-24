<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

use function PHPUnit\Framework\isEmpty;

class HomeController extends Controller
{
    public function home()
    {
        $sp = Product::all();
        return view('home', ['list_sp' => $sp]);
    }

    //dele item
    public function del($id)
    {
        CartItem::find($id)?->delete();
        return redirect('/cart');
    }
    //increase
    public function inc($id)
    {
        $item = CartItem::find($id);
        if ($item) {
            $item->quantity++;
            $item->save();
        }
        return redirect('/cart');
    }
    //decrease
    public function dec($id)
    {
        $item = CartItem::find($id);
        if ($item) {
            $item->quantity--;
            if (
                $item->quantity <= 0
            ) {
                $item->delete();
            } else {
                $item->save();
            }
        }
        return redirect('/cart');
    }
    //Carrt
    public function add_cart($id)
    {
        $userid = session('user_id');
        if (!$userid) {
            return redirect('/login');
        }
        //find cart user
        $cart = Cart::query()->where('user_id', $userid)->first();
        //neu chua co
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => $userid,
            ]);
        }
        //timf sp
        $item = CartItem::query()->where('product_id', $id)->where('cart_id', $cart->id)->first();
        //neu da co
        if ($item) {
            $item->quantity++;
            $item->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $id,
                'quantity' => 1,
            ]);
        }
        return redirect('/');
    }
    //cart
    public function cart()
    {
        $userid = session('user_id');
        if (!$userid) {
            return redirect('/login');
        }
        //lấy cart_user
        $cart = Cart::query()->where('user_id', $userid)->first();
        //neeus chuaw co
        if (!$cart) {
            return view('items', []);
        }
        //lay item
        $item = $cart->items()->with('product')->get();
        return view('cart', ['items' => $item]);
    }
    //checkout
    public function checkout()
    {
        $userid = session('user_id');
        $cart = Cart::query()->where('user_id', $userid)->first();

        if (!$cart) return "gio hang trong";

        //lay ds sp trong cart
        $item = $cart->items()->with('product')->get();

        $tong = 0;
        foreach ($item as $i) {
            $tong += $i->product->price * $i->quantity;
        }
        //tao order
        $order = Order::query()->create([
            'user_id' => $userid,
            'total_price' => $tong,
            'status' => 'Pending',
            'order_date' => now()
        ]);
        //tao order_item
        foreach ($item as $i) {
            $subtt = $i->quantity * $i->product->price;
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $i->product_id,
                'quantity' => $i->quantity,
                'subtotal' => $subtt,
            ]);
        }
        CartItem::query()->where('cart_id', $cart->id)->delete();
        return redirect('/');
    }
    //list order
    public function orders()
    {
        $userid =
            session('user_id');
        if (!$userid) {
            return redirect('/login');
        }
        $orders = Order::query()->where('user_id', $userid)->with(
            'items.product'
        )->get();
        return view('orders', ['orders' => $orders]);
    }
}
