<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Order;

class StudentDashboardController extends Controller
{
    public function index()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $recentOrders = Order::where('student_id', session('student_id'))
            ->with('orderItems.menuItem')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $activeOrder = Order::where('student_id', session('student_id'))
            ->whereIn('status', ['pending','confirmed','preparing','ready'])
            ->latest()
            ->first();

        $featuredItems = MenuItem::available()->take(6)->get();

        $totalOrders   = Order::where('student_id', session('student_id'))->count();
        $totalSpent    = Order::where('student_id', session('student_id'))
            ->whereNotIn('status', ['cancelled'])->sum('total_amount');
        $cart          = session('cart', []);
        $cartCount     = array_sum(array_column($cart, 'quantity'));

        return view('student.dashboard', compact(
            'recentOrders', 'activeOrder', 'featuredItems',
            'totalOrders', 'totalSpent', 'cartCount'
        ));
    }

    public function menu()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('student.login');
        }

        $menuByCategory = MenuItem::available()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $cart      = session('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('student.menu', compact('menuByCategory', 'cart', 'cartCount'));
    }
}