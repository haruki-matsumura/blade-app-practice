<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
    $pageTitle = '商品一覧';

$products1 = (object)[
            'name' => 'ノートパソコン',
            'category' => '電子機器' ,
            'price' => '89000',
            'in_stock' => true,
        ];

$products2 =(object)[
            'name' => 'ワイヤレスマウス',
            'category' => '周辺機器' ,
            'price' => '3980',
            'in_stock' => true,
        ];

$products3 =(object)[
            'name' => 'USBハブ',
            'category' => '周辺機器' ,
            'price' => '2480',
            'in_stock' => false,
        ];

        $products = collect([
            $products1,$products2,$products3
        ]);
    
        return view('index', compact('pageTitle','products'),['lastUpdated' => '2026年6月16日 4時36分']);
    }
}