<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $cart      = session('cart', []);
        $cartItems = [];
        $total     = 0;

        foreach ($cart as $id => $item) {
            $menuItem = MenuItem::find($id);
            if ($menuItem) {
                $subtotal    = $menuItem->price * $item['quantity'];
                $cartItems[] = [
                    'id'       => $id,
                    'name'     => $menuItem->name,
                    'price'    => $menuItem->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $subtotal,
                    'is_veg'   => $menuItem->is_veg,
                ];
                $total += $subtotal;
            }
        }

        return view('student.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $request->validate(['item_id' => 'required|exists:menu_items,id']);

        $menuItem = MenuItem::findOrFail($request->item_id);
        if (!$menuItem->is_available) {
            return back()->with('error', 'This item is currently not available.');
        }

        $cart = session('cart', []);
        $id   = $request->item_id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = ['quantity' => 1];
        }

        session(['cart' => $cart]);
        return back()->with('success', $menuItem->name . ' added to cart!');
    }

    public function remove(Request $request)
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $cart = session('cart', []);
        unset($cart[$request->item_id]);
        session(['cart' => $cart]);
        return back()->with('success', 'Item removed from cart.');
    }

    public function update(Request $request)
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $request->validate(['item_id' => 'required', 'quantity' => 'required|integer|min:1|max:10']);

        $cart = session('cart', []);
        if (isset($cart[$request->item_id])) {
            $cart[$request->item_id]['quantity'] = $request->quantity;
        }
        session(['cart' => $cart]);
        return back()->with('success', 'Cart updated.');
    }

    public function clear()
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }
}