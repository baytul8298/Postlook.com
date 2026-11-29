<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\ProductTranslation;
use App\ProductStock;
use App\Category;
use App\Language;
use Auth;
use App\SubSubCategory;
use Session;
use ImageOptimizer;
use DB;
use CoreComponentRepository;
use Illuminate\Support\Str;
use Artisan;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function admin_products(Request $request)
    {
        //CoreComponentRepository::instantiateShopRepository();

        $type = 'In House';
        $col_name = null;
        $query = null;
        $sort_search = null;

        $products = Product::where('added_by', 'admin');

        if ($request->type != null){
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }
        if ($request->search != null){
            $products = $products
                        ->where('name', 'like', '%'.$request->search.'%');
            $sort_search = $request->search;
        }

        $products = $products->where('digital', 0)->orderBy('created_at', 'desc')->paginate(15);

        return view('backend.product.products.index', compact('products','type', 'col_name', 'query', 'sort_search'));
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function seller_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        $products = Product::where('added_by', 'seller');
        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
            $seller_id = $request->user_id;
        }
        if ($request->search != null){
            $products = $products
                        ->where('name', 'like', '%'.$request->search.'%');
            $sort_search = $request->search;
        }
        if ($request->type != null){
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }

        $products = $products->where('digital', 0)->orderBy('created_at', 'desc')->paginate(15);
        $type = 'Seller';

        return view('backend.product.products.index', compact('products','type', 'col_name', 'query', 'seller_id', 'sort_search'));
    }

    public function all_products(Request $request)
    {
        $col_name = null;
        $query = null;
        $seller_id = null;
        $sort_search = null;
        $products = Product::orderBy('product_sl', 'asc');
        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
            $seller_id = $request->user_id;
        }
        if ($request->search != null){
            $products = $products
                        ->where('name', 'like', '%'.$request->search.'%');
            $sort_search = $request->search;
        }
        if ($request->type != null){
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
            $sort_type = $request->type;
        }

        $products = $products->orderBy('product_sl', 'asc')->paginate(15);
        $type = 'All';

        return view('backend.product.products.index', compact('products','type', 'col_name', 'query', 'seller_id', 'sort_search'));
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();
        return view('backend.product.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        
        $product_number= \App\Models\Product::all()->count();
        $product_all_data= \App\Models\Product::orderBy('product_sl', 'asc')->get();
        $product_data= \App\Models\Product::where('product_sl',$request->product_sl)->first();
        if (!empty($product_data)){
            $product_data->product_sl=$request->product_sl_number;
            $product_data->save();
        }

        // foreach ($product_all_data as $key=>$cat){
        //     $product_data= \App\Models\Product::find($cat->id);
        //     $product_data->product_sl= $key+1;
        //     $product_data->save();
        // }
        
        
        
        $refund_request_addon = \App\Addon::where('unique_identifier', 'refund_request')->first();
        $product = new Product;
        $product->name = $request->name;
        $product->subtitle = $request->subtitle;
        $product->short_description = $request->short_description;
        $product->badge_text = $request->badge_text;
        $product->is_eco_certified = $request->has('is_eco_certified') ? 1 : 0;
        $product->is_new_arrival = $request->has('is_new_arrival') ? 1 : 0;
        $product->fabric_composition = $request->fabric_composition;
        $product->fit_type = $request->fit_type;
        $product->model_info = $request->model_info;
        $product->care_instructions = $request->care_instructions;
        $product->size_guide_id = $request->size_guide_id ?: null;
        $product->size_chart_note = $request->size_chart_note ?: null;
        $product->trust_badges = $this->parseTrustBadges($request);
        $product->product_sl = $request->product_sl;
        $product->added_by = $request->added_by;
        if(Auth::user()->user_type == 'seller'){
            $product->user_id = Auth::user()->id;
        }
        else{
            $product->user_id = \App\User::where('user_type', 'admin')->first()->id;
        }
        $product->category_id = $request->category_id;
        $product->brand_id = $request->brand_id;
        $product->current_stock = $request->current_stock;
        $product->barcode = $request->barcode;

        if ($refund_request_addon != null && $refund_request_addon->activated == 1) {
            if ($request->refundable != null) {
                $product->refundable = 1;
            }
            else {
                $product->refundable = 0;
            }
        }
        $product->photos = $request->photos;
        $product->thumbnail_img = $request->thumbnail_img;
        $product->unit = $request->unit;
        $product->min_qty = $request->min_qty;

        $tags = $this->parseTagifyValues($request->tags[0] ?? null);
        $product->tags = implode(',', $tags);

        $product->description = $request->description;
        $product->video_provider = $request->video_provider;
        $product->video_link = $request->video_link;
        $product->unit_price = $request->unit_price;
        $product->purchase_price = $request->purchase_price;
        $product->tax = $request->tax;
        $product->tax_type = $request->tax_type;
        $product->discount = $request->discount;
        $product->discount_type = $request->discount_type;
        $product->shipping_type = $request->shipping_type;

        if ($request->has('shipping_type')) {
            if($request->shipping_type == 'free'){
                $product->shipping_cost = 0;
            }
            elseif ($request->shipping_type == 'flat_rate') {
                $product->shipping_cost = $request->flat_shipping_cost;
            }
        }
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;

        if($request->has('meta_img')){
            $product->meta_img = $request->meta_img;
        } else {
            $product->meta_img = $product->thumbnail_img;
        }

        if($product->meta_title == null) {
            $product->meta_title = $product->name;
        }

        if($product->meta_description == null) {
            $product->meta_description = $product->description;
        }

        if($request->hasFile('pdf')){
            $product->pdf = $request->pdf->store('uploads/products/pdf');
        }

        $product->slug = preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->name)).'-'.Str::random(5);

        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $product->colors = json_encode(array_values(array_unique($request->colors)));
        }
        else {
            $colors = array();
            $product->colors = json_encode($colors);
        }

        $choice_options = array();

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $str = 'choice_options_'.$no;

                $item['attribute_id'] = $no;
                $item['values'] = $this->parseTagifyValues($request[$str][0] ?? null);
                array_push($choice_options, $item);
            }
        }

        if (!empty($request->choice_no)) {
            $product->attributes = json_encode($request->choice_no);
        }
        else {
            $product->attributes = json_encode(array());
        }

        $product->choice_options = json_encode($choice_options);

        //$variations = array();

        $product->save();

        //combinations start
        $options = array();
        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $colors_active = 1;
            array_push($options, array_values(array_unique($request->colors)));
        }

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_'.$no;
                $data = $this->parseTagifyValues($request[$name][0] ?? null);
                if (!empty($data)) {
                    array_push($options, $data);
                }
            }
        }

        //Generates the combinations of customer choice options
        $combinations = combinations($options);
        if(count($combinations[0]) > 0){
            $product->variant_product = 1;
            foreach ($combinations as $key => $combination){
                $str = '';
                foreach ($combination as $key => $item){
                    if($key > 0 ){
                        $str .= '-'.str_replace(' ', '', $item);
                    }
                    else{
                        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
                            $color_name = \App\Color::where('code', $item)->first()->name;
                            $str .= $color_name;
                        }
                        else{
                            $str .= str_replace(' ', '', $item);
                        }
                    }
                }
                $product_stock = ProductStock::where('product_id', $product->id)->where('variant', $str)->first();
                if($product_stock == null){
                    $product_stock = new ProductStock;
                    $product_stock->product_id = $product->id;
                }

                $fieldKey = str_replace(['.', ' '], '_', $str);
                $dotKey = str_replace('.', '_', $str);
                $product_stock->variant = $str;
                $product_stock->price = $request['price_'.$fieldKey] ?? $request['price_'.$dotKey] ?? $product->unit_price;
                $product_stock->sku = $request['sku_'.$fieldKey] ?? $request['sku_'.$dotKey] ?? '';
                $product_stock->qty = $request['qty_'.$fieldKey] ?? $request['qty_'.$dotKey] ?? 0;
                $product_stock->image = $request['img_'.$fieldKey] ?? $request['img_'.$dotKey] ?? null;
                $product_stock->save();
            }
        }
        else{
            $product_stock = new ProductStock;
            $product_stock->product_id = $product->id;
            $product_stock->price = $request->unit_price;
            $product_stock->qty = $request->current_stock;
            $product_stock->save();
        }
        //combinations end

	    $product->save();
        $this->syncClothingRelations($product, $request);

        // Product Translations
        $product_translation = ProductTranslation::firstOrNew(['lang' => env('DEFAULT_LANGUAGE'), 'product_id' => $product->id]);
        $product_translation->name = $request->name;
        $product_translation->subtitle = $request->subtitle;
        $product_translation->short_description = $request->short_description;
        $product_translation->unit = $request->unit;
        $product_translation->description = $request->description;
        $product_translation->save();

        flash(translate('Product has been inserted successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        if(Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff'){
            return redirect()->route('products.admin');
        }
        else{
            if(\App\Addon::where('unique_identifier', 'seller_subscription')->first() != null && \App\Addon::where('unique_identifier', 'seller_subscription')->first()->activated){
                $seller = Auth::user()->seller;
                $seller->remaining_uploads -= 1;
                $seller->save();
            }
            return redirect()->route('seller.products');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
     public function admin_product_edit(Request $request, $id)
     {
        $product = Product::findOrFail($id);
        $lang = $request->lang;
        $tags = json_decode($product->tags);
        $categories = Category::all();
        return view('backend.product.products.edit', compact('product', 'categories', 'tags','lang'));
     }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function seller_product_edit(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $lang = $request->lang;
        $tags = json_decode($product->tags);
        $categories = Category::all();
        return view('backend.product.products.edit', compact('product', 'categories', 'tags','lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
        
        
        $product_data= \App\Models\Product::where('product_sl',$request->product_sl)->first();
        if (!empty($product_data)){
            $product_data->product_sl=$request->product_sl_number;
            $product_data->save();
        }
        
        $refund_request_addon       = \App\Addon::where('unique_identifier', 'refund_request')->first();
        $product                    = Product::findOrFail($id);
        $product->category_id       = $request->category_id;
        $product->brand_id          = $request->brand_id;
        $product->current_stock     = $request->current_stock;
        $product->product_sl = $request->product_sl;
        $product->barcode           = $request->barcode;


        if ($refund_request_addon != null && $refund_request_addon->activated == 1) {
            if ($request->refundable != null) {
                $product->refundable = 1;
            }
            else {
                $product->refundable = 0;
            }
        }

        if($request->lang == env("DEFAULT_LANGUAGE")){
            $product->name              = $request->name;
            $product->subtitle          = $request->subtitle;
            $product->short_description = $request->short_description;
            $product->unit              = $request->unit;
            $product->description       = $request->description;
            $product->slug              = strtolower($request->slug);
        }

        $product->badge_text         = $request->badge_text;
        $product->is_eco_certified   = $request->has('is_eco_certified') ? 1 : 0;
        $product->is_new_arrival     = $request->has('is_new_arrival') ? 1 : 0;
        $product->fabric_composition = $request->fabric_composition;
        $product->fit_type           = $request->fit_type;
        $product->model_info         = $request->model_info;
        $product->care_instructions  = $request->care_instructions;
        $product->size_guide_id      = $request->size_guide_id ?: null;
        $product->size_chart_note    = $request->size_chart_note ?: null;
        $product->trust_badges       = $this->parseTrustBadges($request);

        $product->photos         = $request->photos;
        $product->thumbnail_img  = $request->thumbnail_img;
        $product->min_qty        = $request->min_qty;

        $tags = $this->parseTagifyValues($request->tags[0] ?? null);
        $product->tags           = implode(',', $tags);

        $product->video_provider = $request->video_provider;
        $product->video_link     = $request->video_link;
        $product->unit_price     = $request->unit_price;
        $product->purchase_price = $request->purchase_price;
        $product->tax            = $request->tax;
        $product->tax_type       = $request->tax_type;
        $product->discount       = $request->discount;
        $product->shipping_type  = $request->shipping_type;
        if ($request->has('shipping_type')) {
            if($request->shipping_type == 'free'){
                $product->shipping_cost = 0;
            }
            elseif ($request->shipping_type == 'flat_rate') {
                $product->shipping_cost = $request->flat_shipping_cost;
            }
        }
        $product->discount_type     = $request->discount_type;
        $product->meta_title        = $request->meta_title;
        $product->meta_description  = $request->meta_description;
        $product->meta_img          = $request->meta_img;

        if($product->meta_title == null) {
            $product->meta_title = $product->name;
        }

        if($product->meta_description == null) {
            $product->meta_description = $product->description;
        }
        $product->pdf = $request->pdf;

        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $product->colors = json_encode(array_values(array_unique($request->colors)));
        }
        else {
            $colors = array();
            $product->colors = json_encode($colors);
        }

        $choice_options = array();

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $str = 'choice_options_'.$no;

                $item['attribute_id'] = $no;
                $item['values'] = $this->parseTagifyValues($request[$str][0] ?? null);
                array_push($choice_options, $item);
            }
        }

        if($product->attributes != json_encode($request->choice_attributes ?? [])){
            foreach ($product->stocks as $key => $stock) {
                $stock->delete();
            }
        }

        if (!empty($request->choice_no)) {
            $product->attributes = json_encode($request->choice_no);
        }
        else {
            $product->attributes = json_encode(array());
        }

        $product->choice_options = json_encode($choice_options);


        //combinations start
        $options = array();
        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $colors_active = 1;
            array_push($options, array_values(array_unique($request->colors)));
        }

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_'.$no;
                $data = $this->parseTagifyValues($request[$name][0] ?? null);
                if (!empty($data)) {
                    array_push($options, $data);
                }
            }
        }

        $combinations = combinations($options);
        if(count($combinations[0]) > 0){
            $product->variant_product = 1;
            $keptColors = [];
            foreach ($combinations as $key => $combination){
                $str = '';
                foreach ($combination as $cKey => $item){
                    if($cKey > 0 ){
                        $str .= '-'.str_replace(' ', '', $item);
                    }
                    else{
                        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
                            $color_name = \App\Color::where('code', $item)->first()->name;
                            $str .= $color_name;
                        }
                        else{
                            $str .= str_replace(' ', '', $item);
                        }
                    }
                }

                $fieldKey = str_replace(['.', ' '], '_', $str);
                $dotKey = str_replace('.', '_', $str);
                $product_stock = ProductStock::where('product_id', $product->id)->where('variant', $str)->first();

                if (!$request->has('price_'.$fieldKey) && !$request->has('price_'.$dotKey)) {
                    if ($product_stock) {
                        $product_stock->delete();
                    }
                    continue;
                }

                if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
                    $keptColors[] = $combination[0];
                }

                if($product_stock == null){
                    $product_stock = new ProductStock;
                    $product_stock->product_id = $product->id;
                }

                $imgVal = $request['img_'.$fieldKey] ?? $request['img_'.$dotKey] ?? null;
                $product_stock->variant = $str;
                $product_stock->price = $request['price_'.$fieldKey] ?? $request['price_'.$dotKey] ?? $product->unit_price;
                $product_stock->sku = $request['sku_'.$fieldKey] ?? $request['sku_'.$dotKey] ?? '';
                $product_stock->qty = $request['qty_'.$fieldKey] ?? $request['qty_'.$dotKey] ?? 0;
                $product_stock->image = ($imgVal !== null && trim((string) $imgVal) !== '') ? trim((string) $imgVal) : null;

                $product_stock->save();
            }

            if ($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0) {
                $product->colors = json_encode(array_values(array_unique($keptColors)));
            }
        }
        else{
            $product_stock              = new ProductStock;
            $product_stock->product_id  = $product->id;
            $product_stock->price       = $request->unit_price;
            $product_stock->qty         = $request->current_stock;
            $product_stock->save();
        }

        $product->save();
        $this->syncClothingRelations($product, $request);

        // Product Translations
        $product_translation                    = ProductTranslation::firstOrNew(['lang' => $request->lang, 'product_id' => $product->id]);
        $product_translation->name              = $request->name;
        $product_translation->subtitle          = $request->subtitle;
        $product_translation->short_description = $request->short_description;
        $product_translation->unit              = $request->unit;
        $product_translation->description       = $request->description;
        $product_translation->save();

        flash(translate('Product has been updated successfully'))->success();

        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        foreach ($product->product_translations as $key => $product_translations) {
            $product_translations->delete();
        }
        if(Product::destroy($id)){

            flash(translate('Product has been deleted successfully'))->success();

            Artisan::call('view:clear');
            Artisan::call('cache:clear');

            if(Auth::user()->user_type == 'admin'){
                return redirect()->route('products.admin');
            }
            else{
                return redirect()->route('seller.products');
            }
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    /**
     * Duplicates the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function duplicate(Request $request, $id)
    {
        $product = Product::find($id);
        $product_new = $product->replicate();
        $product_new->slug = substr($product_new->slug, 0, -5).Str::random(5);

        if($product_new->save()){
            flash(translate('Product has been duplicated successfully'))->success();
            if(Auth::user()->user_type == 'admin' || Auth::user()->user_type == 'staff'){
              if($request->type == 'In House')
                return redirect()->route('products.admin');
              elseif($request->type == 'Seller')
                return redirect()->route('products.seller');
              elseif($request->type == 'All')
                return redirect()->route('products.all');
            }
            else{
                return redirect()->route('seller.products');
            }
        }
        else{
            flash(translate('Something went wrong'))->error();
            return back();
        }
    }

    public function get_products_by_subcategory(Request $request)
    {
        $products = Product::where('subcategory_id', $request->subcategory_id)->get();
        return $products;
    }

    public function get_products_by_brand(Request $request)
    {
        $products = Product::where('brand_id', $request->brand_id)->get();
        return view('partials.product_select', compact('products'));
    }

    public function updateTodaysDeal(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->todays_deal = $request->status;
        if($product->save()){
            return 1;
        }
        return 0;
    }

    public function updatePublished(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->published = $request->status;

        if($product->added_by == 'seller' && \App\Addon::where('unique_identifier', 'seller_subscription')->first() != null && \App\Addon::where('unique_identifier', 'seller_subscription')->first()->activated){
            $seller = $product->user->seller;
            if($seller->invalid_at != null && Carbon::now()->diffInDays(Carbon::parse($seller->invalid_at), false) <= 0){
                return 0;
            }
        }

        $product->save();
        return 1;
    }

    public function updateFeatured(Request $request)
    {
        $product = Product::findOrFail($request->id);
        $product->featured = $request->status;
        if($product->save()){
            return 1;
        }
        return 0;
    }

    public function sku_combination(Request $request)
    {
        $options = array();
        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $colors_active = 1;
            array_push($options, array_values(array_unique($request->colors)));
        }
        else {
            $colors_active = 0;
        }

        $unit_price = $request->unit_price;
        $product_name = $request->name;

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_'.$no;
                $data = $this->parseTagifyValues($request[$name][0] ?? null);
                if (!empty($data)) {
                    array_push($options, $data);
                }
            }
        }

        $combinations = combinations($options);
        return view('backend.product.products.sku_combinations', compact('combinations', 'unit_price', 'colors_active', 'product_name'));
    }

    private function parseTagifyValues($raw): array
    {
        if (empty($raw)) {
            return [];
        }
        if (is_array($raw)) {
            return array_values(array_filter(array_map('trim', $raw), fn ($v) => $v !== ''));
        }
        $decoded = json_decode((string) $raw);
        if (is_array($decoded)) {
            $values = [];
            foreach ($decoded as $item) {
                if (is_object($item) && isset($item->value) && trim((string) $item->value) !== '') {
                    $values[] = trim((string) $item->value);
                } elseif (is_string($item) && trim($item) !== '') {
                    $values[] = trim($item);
                }
            }
            return $values;
        }
        return array_values(array_filter(array_map('trim', explode(',', (string) $raw)), fn ($v) => $v !== ''));
    }

    private function parseTrustBadges(Request $request): ?array
    {
        $texts = $request->input('trust_badge_text', []);
        $icons = $request->input('trust_badge_icon', []);
        $badges = [];
        foreach ($texts as $idx => $text) {
            $text = trim((string) $text);
            if ($text === '') {
                continue;
            }
            $badges[] = [
                'icon' => trim((string) ($icons[$idx] ?? 'las la-check')) ?: 'las la-check',
                'text' => $text,
            ];
        }
        return !empty($badges) ? $badges : null;
    }

    private function syncClothingRelations(Product $product, Request $request): void
    {
        if ($request->has('collection_ids')) {
            $product->collections()->sync(array_filter((array) $request->input('collection_ids', [])));
        } elseif ($request->has('collections_field_present')) {
            $product->collections()->sync([]);
        }

        if ($request->has('traceability_field_present')) {
            \App\ProductTraceability::where('product_id', $product->id)->delete();
            $suppliers = $request->input('trace_supplier_id', []);
            $stages = $request->input('trace_stage', []);
            $batches = $request->input('trace_batch', []);
            $carbons = $request->input('trace_carbon', []);
            foreach ($stages as $idx => $stage) {
                $stage = trim((string) $stage);
                if ($stage === '') {
                    continue;
                }
                \App\ProductTraceability::create([
                    'product_id' => $product->id,
                    'supplier_id' => !empty($suppliers[$idx]) ? (int) $suppliers[$idx] : null,
                    'stage' => $stage,
                    'batch_code' => $batches[$idx] ?? null,
                    'carbon_kg' => is_numeric($carbons[$idx] ?? null) ? (float) $carbons[$idx] : null,
                ]);
            }
        }

        if ($request->has('size_measurements_field_present')) {
            $rawCols = array_values(array_filter(
                array_map(fn ($c) => trim((string) $c), (array) $request->input('size_chart_columns', [])),
                fn ($c) => $c !== ''
            ));

            $product->size_chart_columns = !empty($rawCols) ? $rawCols : null;
            $product->size_chart_note = trim((string) $request->input('size_chart_note', '')) ?: null;
            $product->save();

            \App\ProductSizeMeasurement::where('product_id', $product->id)->delete();

            $sizes = (array) $request->input('sm_size', []);
            $inMatrix = (array) $request->input('sm_in', []);
            $cmMatrix = (array) $request->input('sm_cm', []);

            $sort = 0;
            foreach ($sizes as $rowIdx => $sizeLabel) {
                $sizeLabel = trim((string) $sizeLabel);
                if ($sizeLabel === '' || empty($rawCols)) {
                    continue;
                }
                $inRow = [];
                $cmRow = [];
                $hasAnyVal = false;
                foreach ($rawCols as $colIdx => $colName) {
                    $inVal = trim((string) ($inMatrix[$rowIdx][$colIdx] ?? ''));
                    $cmVal = trim((string) ($cmMatrix[$rowIdx][$colIdx] ?? ''));
                    if ($inVal !== '' && $cmVal === '') {
                        $cmVal = \App\ProductSizeMeasurement::toCm($inVal);
                    } elseif ($cmVal !== '' && $inVal === '') {
                        $inVal = \App\ProductSizeMeasurement::toIn($cmVal);
                    }
                    if ($inVal !== '' || $cmVal !== '') {
                        $hasAnyVal = true;
                    }
                    $inRow[$colName] = $inVal;
                    $cmRow[$colName] = $cmVal;
                }
                if (!$hasAnyVal) {
                    continue;
                }
                \App\ProductSizeMeasurement::create([
                    'product_id' => $product->id,
                    'size_label' => $sizeLabel,
                    'measurements_in' => $inRow,
                    'measurements_cm' => $cmRow,
                    'sort_order' => $sort++,
                ]);
            }
        }
    }

    public function sku_combination_edit(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $options = array();
        if($request->has('colors_active') && $request->has('colors') && count($request->colors) > 0){
            $colors_active = 1;
            array_push($options, array_values(array_unique($request->colors)));
        }
        else {
            $colors_active = 0;
        }

        $product_name = $request->name;
        $unit_price = $request->unit_price;

        if($request->has('choice_no')){
            foreach ($request->choice_no as $key => $no) {
                $name = 'choice_options_'.$no;
                $data = $this->parseTagifyValues($request[$name][0] ?? null);
                if (!empty($data)) {
                    array_push($options, $data);
                }
            }
        }

        $combinations = combinations($options);
        return view('backend.product.products.sku_combinations_edit', compact('combinations', 'unit_price', 'colors_active', 'product_name', 'product'));
    }

}
