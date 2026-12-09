@php
    $cart = Session::get('cart', collect([]));
    $cartTotal = 0;
@endphp

<div class="cd-items-scroll">
    @if($cart && count($cart) > 0)
        @foreach($cart as $key => $cartItem)
            @php
                $product = \App\Product::find($cartItem['id']);
                if (!$product) continue;

                $unitPrice = (float) ($cartItem['price'] ?? $product->unit_price);
                $unitTax = (float) ($cartItem['tax'] ?? 0);
                $qty = (int) ($cartItem['quantity'] ?? 1);
                $lineTotal = ($unitPrice + $unitTax) * $qty;
                $cartTotal += $lineTotal;

                // Original price before discount for strikethrough
                $origUnitPrice = (float) $product->unit_price;
                if ($product->variant_product && !empty($cartItem['variant'])) {
                    $st = $product->stocks->where('variant', $cartItem['variant'])->first();
                    if ($st) $origUnitPrice = (float) $st->price;
                }
                $origLineTotal = ($origUnitPrice + $unitTax) * $qty;
                $hasDiscount = $origUnitPrice > $unitPrice;

                // Available sizes for dropdown
                $choices = json_decode($product->choice_options ?? '[]') ?: [];
                $availableSizes = [];
                $isSinglePerAttr = count($choices) > 1 && collect($choices)->every(fn($c) => count($c->values ?? []) === 1);
                if ($isSinglePerAttr) {
                    $availableSizes = collect($choices)->flatMap(fn($c) => $c->values ?? [])->values()->all();
                } elseif (!empty($choices)) {
                    $availableSizes = $choices[0]->values ?? [];
                }
                if (empty($availableSizes)) {
                    $chart = $product->getSizeChartData();
                    if ($chart['has_data']) {
                        $availableSizes = array_map(fn($r) => $r['size'], $chart['rows']);
                    }
                }
                $currentSize = $cartItem['size_label'] ?? ($cartItem['variant'] ?? '');
                $maxQty = 10;
            @endphp

            <div class="cd-item-card">
                <div class="d-flex justify-content-between align-items-start mb-2" style="gap: 10px;">
                    <div class="flex-grow-1">
                        <a href="{{ route('product', $product->slug) }}" class="fs-14 fw-500 text-dark d-block" style="line-height: 1.35;">
                            {{ $product->getTranslation('name') }}
                        </a>
                        @if(!empty($cartItem['size_measurements']['display']))
                            <small class="text-muted d-block mt-1 fs-11">{{ $cartItem['size_measurements']['display'] }}</small>
                        @endif
                    </div>
                    <img src="{{ uploaded_asset($product->thumbnail_img) }}"
                         alt="{{ $product->getTranslation('name') }}"
                         class="rounded flex-shrink-0"
                         style="width: 64px; height: 74px; object-fit: cover; border: 1px solid #eee;"
                         onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                </div>

                <table class="table table-sm cd-meta-table mb-2">
                    <tbody>
                        <tr>
                            <td class="text-muted">{{ translate('Price') }}</td>
                            <td class="text-right">
                                @if($hasDiscount)
                                    <del class="text-muted mr-1 fs-12">{{ single_price($origUnitPrice) }}</del>
                                @endif
                                <span class="fw-600 text-dark">{{ single_price($unitPrice) }}</span>
                            </td>
                        </tr>
                        @if(!empty($availableSizes))
                        <tr>
                            <td class="text-muted align-middle">{{ translate('Size') }}</td>
                            <td class="text-right">
                                <select class="form-control form-control-sm cd-select d-inline-block"
                                        onchange="cartDrawerUpdateSize({{ $key }}, this.value)">
                                    @foreach($availableSizes as $sz)
                                        <option value="{{ $sz }}" @if(strtolower(trim((string)$currentSize)) === strtolower(trim((string)$sz))) selected @endif>{{ $sz }}</option>
                                    @endforeach
                                </select>
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted align-middle">{{ translate('Quantity') }}</td>
                            <td class="text-right">
                                <select class="form-control form-control-sm cd-select d-inline-block"
                                        onchange="cartDrawerUpdateQty({{ $key }}, this.value)">
                                    @for($q = 1; $q <= $maxQty; $q++)
                                        <option value="{{ $q }}" @if($qty == $q) selected @endif>{{ $q }}</option>
                                    @endfor
                                    @if($qty > $maxQty)
                                        <option value="{{ $qty }}" selected>{{ $qty }}</option>
                                    @endif
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted">{{ translate('Subtotal') }}</td>
                            <td class="text-right">
                                @if($hasDiscount)
                                    <del class="text-muted mr-1 fs-12">{{ single_price($origLineTotal) }}</del>
                                @endif
                                <span class="fw-600 text-dark">{{ single_price($lineTotal) }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex align-items-center justify-content-between pt-1">
                    @if(!empty($availableSizes))
                        <button type="button"
                                class="btn btn-dark btn-sm px-3 fw-600"
                                style="background:#141414; border-color:#141414;"
                                onclick="openChooseSizeModal({{ $product->id }}, '{{ $cartItem['color'] ?? '' }}')">
                            <i class="las la-plus"></i> {{ translate('Add another Size') }}
                        </button>
                    @else
                        <span></span>
                    @endif
                    <button type="button"
                            class="btn btn-sm btn-soft-danger px-2"
                            onclick="cartDrawerRemove({{ $key }})"
                            title="{{ translate('Remove') }}">
                        <i class="las la-trash fs-16"></i>
                    </button>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-5 px-3">
            <i class="las la-shopping-cart la-3x text-muted mb-3"></i>
            <p class="fs-15 fw-600 text-muted mb-0">{{ translate('Your Cart is empty') }}</p>
        </div>
    @endif
</div>

<div class="cd-drawer-footer">
    <div class="cd-footer-total">
        <small class="d-block text-muted fs-11">{{ translate('Cart Total') }}</small>
        <strong class="fs-16 text-dark">{{ single_price($cartTotal) }}</strong>
    </div>
    <a href="{{ route('checkout.shipping_info') }}"
       class="cd-footer-checkout {{ (!$cart || count($cart) === 0) ? 'disabled' : '' }}">
        <span>{{ translate('Checkout') }}</span>
        <i class="las la-angle-right ml-1"></i>
    </a>
</div>
