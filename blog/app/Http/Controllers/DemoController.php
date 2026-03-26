<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DemoController extends Controller
{
    public function showProducts()
{
    $products = session()->get('products', []);
    return view('showProduct', compact('products'));
}

public function create()
{
    return view('formAdd');
}

public function store(Request $request)
{
    $product = [
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
    ];

    if ($request->hasFile('image')) {
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads'), $imageName);
        $product['image'] = $imageName;
    }

    $products = session()->get('products', []);
    $products[] = $product;
    session()->put('products', $products);

    return redirect()->route('products.showProducts'); // <-- sửa ở đây
}
}
