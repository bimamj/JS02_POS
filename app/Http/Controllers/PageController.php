<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
     public function home()
    {
        return view('home');
    }

    public function foodBeverage()
    {
        $category = "Food & Beverage";
        $products = ["Coffee", "Tea", "Bread", "Milk"];
        return view('products', compact('category', 'products'));
    }

    public function beautyHealth()
    {
        $category = "Beauty & Health";
        $products = ["Shampoo", "Soap", "Face Wash", "Vitamin"];
        return view('products', compact('category', 'products'));
    }

    public function homeCare()
    {
        $category = "Home Care";
        $products = ["Detergent", "Floor Cleaner", "Dish Soap"];
        return view('products', compact('category', 'products'));
    }

    public function babyKid()
    {
        $category = "Baby & Kid";
        $products = ["Baby Powder", "Baby Oil", "Milk Bottle"];
        return view('products', compact('category', 'products'));
    }

    public function user($id, $name)
    {
        return view('user', compact('id', 'name'));
    }

    public function sales()
    {
        return view('sales');
    }
}
