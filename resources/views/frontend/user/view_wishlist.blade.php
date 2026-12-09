@extends('frontend.layouts.app')

@section('customer_panel', true)

@section('css')
<style>
    .cp-wishlist-card {
        background: #ffffff;
        border: 1px solid #eaecf0;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 1px 3px rgba(16, 24, 40, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .cp-wishlist-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(16, 24, 40, 0.08);
    }
    .cp-wishlist-img-wrap {
        position: relative;
        background: #f6f5f2;
        aspect-ratio: 4 / 5;
        overflow: hidden;
    }
    .cp-wishlist-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .cp-wishlist-card:hover .cp-wishlist-img-wrap img {
        transform: scale(1.04);
    }
    .cp-wishlist-remove-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 32px;
        height: 32px;
        border-radius: 50% !important;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid #eaecf0 !important;
        color: #475467;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 !important;
        margin: 0 !important;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(16, 24, 40, 0.08);
        transition: all 0.15s ease;
        z-index: 2;
    }
    .cp-wishlist-remove-btn:hover {
        background: #fef3f2;
        color: #d92d20;
        border-color: #fecdca !important;
    }
    .cp-wishlist-title {
        font-size: 14px;
        font-weight: 600;
        color: #101828;
        line-height: 1.4;
        min-height: 39px;
        margin-bottom: 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .cp-wishlist-title a {
        color: inherit;
        text-decoration: none;
    }
    .cp-wishlist-title a:hover {
        color: #475467;
    }
</style>
@endsection

@section('content')
<section class="@if(Auth::user()->user_type == 'customer') cp-page-section @else py-5 @endif">
    <div class="container">
        <div class="@if(Auth::user()->user_type != 'customer') d-flex align-items-start @endif">
            @if(Auth::user()->user_type != 'customer') @include('frontend.inc.user_side_nav') @endif

            <div class="@if(Auth::user()->user_type != 'customer') aiz-user-panel @endif w-100">
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4" style="gap: 12px;">
                    <div>
                        <h1 class="cp-page-title">{{ translate('My Wishlist') }}</h1>
                        <p class="cp-page-subtitle">{{ translate('Saved items ready whenever you are') }}</p>
                    </div>
                    <span class="text-muted fs-13 fw-600">
                        {{ $wishlists->total() }} {{ translate('Item(s)') }}
                    </span>
                </div>

                @if(count($wishlists) > 0)
                    <div class="row gutters-10">
                        @foreach ($wishlists as $key => $wishlist)
                            @if ($wishlist->product != null)
                                <div class="col-6 col-md-4 col-lg-3 mb-4" id="wishlist_{{ $wishlist->id }}">
                                    <div class="cp-wishlist-card">
                                        <div>
                                            <div class="cp-wishlist-img-wrap">
                                                <a href="javascript:void(0);" onclick="showAddToCartModal({{ $wishlist->product->id }})" class="d-block w-100 h-100">
                                                    <img src="{{ uploaded_asset($wishlist->product->thumbnail_img) }}"
                                                         alt="{{ $wishlist->product->getTranslation('name') }}"
                                                         onerror="this.onerror=null;this.src='{{ static_asset('assets/img/placeholder.jpg') }}';">
                                                </a>
                                                <button type="button"
                                                        class="cp-wishlist-remove-btn"
                                                        title="{{ translate('Remove from wishlist') }}"
                                                        onclick="removeFromWishlist({{ $wishlist->id }})">
                                                    <i class="las la-trash fs-15"></i>
                                                </button>
                                            </div>

                                            <div class="p-3 pb-2">
                                                <h5 class="cp-wishlist-title">
                                                    <a href="{{ route('product', $wishlist->product->slug) }}">
                                                        {{ $wishlist->product->getTranslation('name') }}
                                                    </a>
                                                </h5>

                                                <div class="rating rating-sm mb-2">
                                                    {{ renderStarRating($wishlist->product->rating) }}
                                                </div>

                                                <div class="d-flex align-items-baseline" style="gap: 6px;">
                                                    <span class="fw-700 fs-15" style="color: #101828;">
                                                        {{ home_discounted_base_price($wishlist->product->id) }}
                                                    </span>
                                                    @if(home_base_price($wishlist->product->id) != home_discounted_base_price($wishlist->product->id))
                                                        <del class="text-muted fs-12">{{ home_base_price($wishlist->product->id) }}</del>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-3 pt-2">
                                            <button type="button"
                                                    class="cp-btn-dark w-100 py-2"
                                                    onclick="showAddToCartModal({{ $wishlist->product->id }})">
                                                <i class="las la-shopping-bag fs-16"></i>
                                                <span>{{ translate('Add to cart') }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="aiz-pagination mt-2">
                        {{ $wishlists->links() }}
                    </div>
                @else
                    <div class="card p-5 text-center">
                        <i class="la la-heart-o text-muted mb-3" style="font-size: 52px; color: #d0d5dd !important;"></i>
                        <h5 class="fw-700 mb-1" style="color: #101828;">{{ translate('Your Wishlist is Empty') }}</h5>
                        <p class="text-muted fs-13 mb-4">{{ translate('Save items you love so you can easily find them later.') }}</p>
                        <div>
                            <a href="{{ route('home') }}" class="cp-btn-dark">
                                {{ translate('Start Shopping') }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
    <script type="text/javascript">
        function removeFromWishlist(id){
            $.post('{{ route('wishlists.remove') }}',{_token:'{{ csrf_token() }}', id:id}, function(data){
                $('#wishlist').html(data);
                $('#wishlist_'+id).fadeOut(200, function() { $(this).remove(); });
                AIZ.plugins.notify('success', '{{ translate('Item has been removed from wishlist') }}');
            })
        }
    </script>
@endsection
