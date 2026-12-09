<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\SubSubCategory;
use App\Category;
use Session;
use App\Color;
use Cookie;

class CartController extends Controller
{
    public function index(Request $request)
    {
        //dd($cart->all());
        $categories = Category::all();
        return view('frontend.view_cart', compact('categories'));
    }

    public function showCartModal(Request $request)
    {
        $product = Product::find($request->id);
        return view('frontend.partials.addToCart', compact('product'));
    }

    public function updateNavCart(Request $request)
    {
        return view('frontend.partials.cart');
    }

    public function addToCart(Request $request)
    {
        $product = Product::find($request->id);

        $data = array();
        $data['id'] = $product->id;
        $data['owner_id'] = $product->user_id;
        $str = '';
        $tax = 0;

        if($product->digital != 1 && $request->quantity < $product->min_qty) {
            return array('status' => 0, 'view' => view('frontend.partials.minQtyNotSatisfied', [
                'min_qty' => $product->min_qty
            ])->render());
        }


        //check the color enabled or disabled for the product
        $colorName = null;
        if($request->has('color')){
            $data['color'] = $request['color'];
            $colorName = optional(Color::where('code', $request['color'])->first())->name;
            $str = $colorName;
        }

        $selectedSize = null;
        if ($product->digital != 1) {
            if ($request->filled('selected_size')) {
                $selectedSize = trim((string) $request->selected_size);
                $sizeVal = str_replace(' ', '', $selectedSize);
                $str = $str != null ? $str.'-'.$sizeVal : $sizeVal;
            } else {
                //Gets all the choice values of customer choice option and generate a string like Black-S-Cotton
                foreach (json_decode(Product::find($request->id)->choice_options) as $key => $choice) {
                    $attrVal = trim((string) $request['attribute_id_'.$choice->attribute_id]);
                    if ($selectedSize === null && $attrVal !== '') {
                        if ($product->getMeasurementForSize($attrVal) !== null || $key === 0) {
                            $selectedSize = $attrVal;
                        }
                    } elseif ($attrVal !== '' && $product->getMeasurementForSize($attrVal) !== null) {
                        $selectedSize = $attrVal;
                    }
                    if($str != null){
                        $str .= '-'.str_replace(' ', '', $attrVal);
                    }
                    else{
                        $str .= str_replace(' ', '', $attrVal);
                    }
                }
            }
        }

        $data['variant'] = $str;
        $data['size_label'] = $selectedSize;
        $data['size_measurements'] = $selectedSize ? $product->getMeasurementForSize($selectedSize) : null;

        if($str != null && $product->variant_product){
            $product_stock = $product->stocks->where('variant', $str)->first();
            if (!$product_stock && $request->filled('selected_size')) {
                $product_stock = $colorName
                    ? $product->stocks->first(fn ($s) => str_starts_with((string) $s->variant, $colorName.'-') || $s->variant === $colorName)
                    : $product->stocks->first();
            }
            $price = $product_stock ? $product_stock->price : $product->unit_price;
            $quantity = $product_stock ? $product_stock->qty : $product->current_stock;

            if($quantity < $request['quantity']){
                return array('status' => 0, 'view' => view('frontend.partials.outOfStockCart')->render());
            }
        }
        else{
            $price = $product->unit_price;
            if($product->digital != 1 && $product->current_stock < $request['quantity']){
                return array('status' => 0, 'view' => view('frontend.partials.outOfStockCart')->render());
            }
        }

        //discount calculation based on flash deal and regular discount
        //calculation of taxes
        $flash_deals = \App\FlashDeal::where('status', 1)->get();
        $inFlashDeal = false;
        foreach ($flash_deals as $flash_deal) {
            if ($flash_deal != null && $flash_deal->status == 1  && strtotime(date('d-m-Y')) >= $flash_deal->start_date && strtotime(date('d-m-Y')) <= $flash_deal->end_date && \App\FlashDealProduct::where('flash_deal_id', $flash_deal->id)->where('product_id', $product->id)->first() != null) {
                $flash_deal_product = \App\FlashDealProduct::where('flash_deal_id', $flash_deal->id)->where('product_id', $product->id)->first();
                if($flash_deal_product->discount_type == 'percent'){
                    $price -= ($price*$flash_deal_product->discount)/100;
                }
                elseif($flash_deal_product->discount_type == 'amount'){
                    $price -= $flash_deal_product->discount;
                }
                $inFlashDeal = true;
                break;
            }
        }
        if (!$inFlashDeal) {
            if($product->discount_type == 'percent'){
                $price -= ($price*$product->discount)/100;
            }
            elseif($product->discount_type == 'amount'){
                $price -= $product->discount;
            }
        }

        if($product->tax_type == 'percent'){
            $tax = ($price*$product->tax)/100;
        }
        elseif($product->tax_type == 'amount'){
            $tax = $product->tax;
        }

        $data['quantity'] = $request['quantity'];
        $data['price'] = $price;
        $data['tax'] = $tax;
        $data['shipping'] = 0;
        $data['product_referral_code'] = null;
        $data['digital'] = $product->digital;

        if ($request['quantity'] == null){
            $data['quantity'] = 1;
        }

        if(Cookie::has('referred_product_id') && Cookie::get('referred_product_id') == $product->id) {
            $data['product_referral_code'] = Cookie::get('product_referral_code');
        }

        if($request->session()->has('cart')){
            $foundInCart = false;
            $cart = collect();

            foreach ($request->session()->get('cart') as $key => $cartItem){
                if($cartItem['id'] == $request->id){
                    if($cartItem['variant'] == $str && $str != null){
                        $product_stock = $product->stocks->where('variant', $str)->first();
                        $quantity = $product_stock ? $product_stock->qty : $product->current_stock;

                        if($quantity < $cartItem['quantity'] + $request['quantity']){
                            return array('status' => 0, 'view' => view('frontend.partials.outOfStockCart')->render());
                        }
                        else{
                            $foundInCart = true;
                            $cartItem['quantity'] += $request['quantity'];
                        }
                    } elseif ($str == null && empty($cartItem['variant'])) {
                        if($product->digital != 1 && $product->current_stock < $cartItem['quantity'] + $request['quantity']){
                            return array('status' => 0, 'view' => view('frontend.partials.outOfStockCart')->render());
                        }
                        else{
                            $foundInCart = true;
                            $cartItem['quantity'] += $request['quantity'];
                        }
                    }
                }
                $cart->push($cartItem);
            }

            if (!$foundInCart) {
                $cart->push($data);
            }
            $request->session()->put('cart', $cart);
        }
        else{
            $cart = collect([$data]);
            $request->session()->put('cart', $cart);
        }

        $cartCount = count($request->session()->get('cart', collect([])));
        return array(
            'status' => 1,
            'cart_count' => $cartCount,
            'drawer_html' => view('frontend.partials.cart_drawer_items')->render(),
            'view' => view('frontend.partials.addedToCart', compact('product', 'data'))->render(),
        );
    }

    //removes from Cart
    public function removeFromCart(Request $request)
    {
        if($request->session()->has('cart')){
            $cart = $request->session()->get('cart', collect([]));
            $cart->forget($request->key);
            $request->session()->put('cart', $cart);
        }

        if ($request->input('from') === 'drawer') {
            $cart = $request->session()->get('cart', collect([]));
            return response()->json([
                'status' => 1,
                'cart_count' => count($cart),
                'drawer_html' => view('frontend.partials.cart_drawer_items')->render(),
            ]);
        }

        return view('frontend.partials.cart_details');
    }

    //updated the quantity for a cart item
    public function updateQuantity(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $cart = $cart->map(function ($object, $key) use ($request) {
            if($key == $request->key){
                $product = \App\Product::find($object['id']);
                if($object['variant'] != null && $product->variant_product){
                    $product_stock = $product->stocks->where('variant', $object['variant'])->first();
                    $quantity = $product_stock ? $product_stock->qty : $product->current_stock;
                    if($quantity >= $request->quantity){
                        if($request->quantity >= $product->min_qty){
                            $object['quantity'] = (int) $request->quantity;
                        }
                    }
                }
                elseif ($product->current_stock >= $request->quantity) {
                    if($request->quantity >= $product->min_qty){
                        $object['quantity'] = (int) $request->quantity;
                    }
                }
            }
            return $object;
        });
        $request->session()->put('cart', $cart);

        if ($request->input('from') === 'drawer') {
            return response()->json([
                'status' => 1,
                'cart_count' => count($cart),
                'drawer_html' => view('frontend.partials.cart_drawer_items')->render(),
            ]);
        }

        return view('frontend.partials.cart_details');
    }

    public function drawer(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        return response()->json([
            'status' => 1,
            'cart_count' => count($cart),
            'drawer_html' => view('frontend.partials.cart_drawer_items')->render(),
        ]);
    }

    public function updateSize(Request $request)
    {
        $cart = $request->session()->get('cart', collect([]));
        $targetKey = $request->input('key');
        $newSize = trim((string) $request->input('size'));
        $updated = false;

        $cart = $cart->map(function ($object, $key) use ($targetKey, $newSize, &$updated) {
            if ((string) $key !== (string) $targetKey || $newSize === '') {
                return $object;
            }
            $product = \App\Product::find($object['id']);
            if (!$product) {
                return $object;
            }

            $colorName = !empty($object['color'])
                ? optional(Color::where('code', $object['color'])->first())->name
                : null;
            $sizeVal = str_replace(' ', '', $newSize);
            $newVariant = $colorName ? ($colorName . '-' . $sizeVal) : $sizeVal;

            $object['variant'] = $newVariant;
            $object['size_label'] = $newSize;
            $object['size_measurements'] = $product->getMeasurementForSize($newSize);

            if ($product->variant_product) {
                $product_stock = $product->stocks->where('variant', $newVariant)->first();
                if (!$product_stock) {
                    $product_stock = $colorName
                        ? $product->stocks->first(fn ($s) => str_starts_with((string) $s->variant, $colorName . '-') || $s->variant === $colorName)
                        : $product->stocks->first();
                }
                if ($product_stock) {
                    $price = $product_stock->price;
                    // Apply flash deal or product discount
                    $flash_deals = \App\FlashDeal::where('status', 1)->get();
                    $inFlashDeal = false;
                    foreach ($flash_deals as $flash_deal) {
                        if ($flash_deal && $flash_deal->status == 1 && strtotime(date('d-m-Y')) >= $flash_deal->start_date && strtotime(date('d-m-Y')) <= $flash_deal->end_date) {
                            $fdp = \App\FlashDealProduct::where('flash_deal_id', $flash_deal->id)->where('product_id', $product->id)->first();
                            if ($fdp) {
                                $price -= $fdp->discount_type == 'percent' ? ($price * $fdp->discount) / 100 : $fdp->discount;
                                $inFlashDeal = true;
                                break;
                            }
                        }
                    }
                    if (!$inFlashDeal) {
                        if ($product->discount_type == 'percent') {
                            $price -= ($price * $product->discount) / 100;
                        } elseif ($product->discount_type == 'amount') {
                            $price -= $product->discount;
                        }
                    }
                    $tax = 0;
                    if ($product->tax_type == 'percent') {
                        $tax = ($price * $product->tax) / 100;
                    } elseif ($product->tax_type == 'amount') {
                        $tax = $product->tax;
                    }
                    $object['price'] = $price;
                    $object['tax'] = $tax;
                }
            }

            $updated = true;
            return $object;
        });

        $request->session()->put('cart', $cart);

        return response()->json([
            'status' => $updated ? 1 : 0,
            'cart_count' => count($cart),
            'drawer_html' => view('frontend.partials.cart_drawer_items')->render(),
        ]);
    }

    public function chooseSizeModal(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $color = $request->input('color');
        return view('frontend.partials.choose_size_modal_body', compact('product', 'color'));
    }
}
