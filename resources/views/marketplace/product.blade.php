@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="product-page">
    <a class="product-page-back" href="{{ route('products.index') }}">
        <span class="product-back-arrow" aria-hidden="true">←</span>
        {{ __('messages.back_to_products') }}
    </a>

    <article class="panel product-detail">
        <div class="product-detail-media">
            @if ($product->image_path)
                <img class="product-detail-image" src="{{ \Illuminate\Support\Facades\Storage::url($product->image_path) }}" alt="{{ $product->name }}">
            @else
                <span class="product-detail-placeholder" aria-hidden="true"><x-icon name="box" /></span>
            @endif
        </div>

        <div class="product-detail-info">
            <p class="product-detail-meta">
                @if ($product->category)
                    <span class="product-detail-meta-category">{{ $product->category->display_name }}</span>
                    <span class="product-detail-meta-sep" aria-hidden="true">·</span>
                @endif
                <span>{{ __("messages.{$product->product_type}") }}</span>
            </p>

            <h1>{{ $product->name }}</h1>

            <div class="product-detail-pricing">
                <p class="price-large">{{ number_format((float) $product->price, 2) }} <span>{{ __('messages.currency') }}</span></p>
                @if ($product->is_rentable)
                    <p class="product-detail-rent">{{ __('messages.rent') }}: {{ number_format((float) $product->rental_rate_per_day, 2) }} {{ __('messages.currency') }} / {{ __('messages.day') }}</p>
                @endif
            </div>

            <p class="product-detail-stock {{ $product->stock <= 0 ? 'is-out' : 'is-in' }}">
                <span class="product-detail-stock-dot" aria-hidden="true"></span>
                @if ($product->stock > 0)
                    {{ __('messages.available') }} · {{ $product->stock }}
                @else
                    {{ __('messages.unavailable') }}
                @endif
            </p>

            <p class="product-detail-seller">
                {{ __('messages.seller') }}:
                <a href="{{ route('professionals.show', $product->seller) }}">{{ $product->seller->business_name ?: $product->seller->name }}</a>
            </p>

            <div class="product-detail-action">
                @auth
                    @if (auth()->user()->id !== $product->seller_id && $product->stock > 0)
                        <form class="stack-form product-order-form" action="{{ route('cart.store', $product) }}" method="post">
                            @csrf
                            <div class="product-order-fields">
                                <label>{{ __('messages.order_type') }}
                                    <select name="fulfillment_type" data-fulfillment-select>
                                        <option value="purchase">{{ __('messages.purchase') }} — {{ number_format((float) $product->price, 2) }} {{ __('messages.currency') }}</option>
                                        @if ($product->is_rentable)
                                            <option value="rental">{{ __('messages.rent') }} — {{ number_format((float) $product->rental_rate_per_day, 2) }} {{ __('messages.currency') }} / {{ __('messages.day') }}</option>
                                        @endif
                                    </select>
                                </label>
                                <label>{{ __('messages.quantity') }}
                                    <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" placeholder="{{ __('messages.placeholder_quantity') }}" required>
                                </label>
                            </div>
                            @if ($product->is_rentable)
                                <div class="form-columns" data-rental-dates hidden>
                                    <label>{{ __('messages.rental_days') }}
                                        <input type="number" name="rental_days" min="1" max="365" value="1" placeholder="{{ __('messages.placeholder_quantity') }}" data-rental-required>
                                    </label>
                                    <label>{{ __('messages.rental_start_date') }}
                                        <input type="date" name="rental_start_date" min="{{ now()->toDateString() }}" value="{{ now()->toDateString() }}" data-rental-required>
                                    </label>
                                </div>
                            @endif
                            <button class="button button-dark product-order-submit" type="submit">{{ __('messages.add_to_cart') }}</button>
                        </form>
                    @endif
                @else
                    <a class="button button-dark product-order-submit" href="{{ route('login') }}">{{ __('messages.login') }}</a>
                @endauth
            </div>

            <p class="product-detail-description">{{ $product->description }}</p>

        </div>
    </article>

    @php
        $hasSpecs = $product->manufacturing_company
            || $product->manufacturing_country
            || $product->production_date
            || $product->expiry_date
            || $product->driver_name
            || $product->driver_phone;
        $hasUsage = $product->storage_info
            || $product->risk_info
            || $product->usage_info;
    @endphp

    @if ($hasSpecs || $hasUsage)
        <section class="product-detail-extra">
            @if ($hasSpecs)
                <div class="panel product-detail-panel">
                    <h2>{{ __('messages.specifications') }}</h2>
                    <dl class="product-detail-fact-list">
                        @if ($product->manufacturing_company)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.manufacturing_company') }}</dt>
                                <dd>{{ $product->manufacturing_company }}</dd>
                            </div>
                        @endif
                        @if ($product->manufacturing_country)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.manufacturing_country') }}</dt>
                                <dd>{{ $product->manufacturing_country }}</dd>
                            </div>
                        @endif
                        @if ($product->production_date)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.production_date') }}</dt>
                                <dd>{{ $product->production_date->toDateString() }}</dd>
                            </div>
                        @endif
                        @if ($product->expiry_date)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.expiry_date') }}</dt>
                                <dd>{{ $product->expiry_date->toDateString() }}</dd>
                            </div>
                        @endif
                        @if ($product->driver_name)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.driver_name') }}</dt>
                                <dd>{{ $product->driver_name }}</dd>
                            </div>
                        @endif
                        @if ($product->driver_phone)
                            <div class="product-detail-fact">
                                <dt>{{ __('messages.driver_phone') }}</dt>
                                <dd><span dir="ltr">{{ $product->driver_phone }}</span></dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            @if ($hasUsage)
                <div class="panel product-detail-panel">
                    <h2>{{ __('messages.usage_and_safety') }}</h2>
                    <div class="product-detail-usage">
                        @if ($product->usage_info)
                            <div class="product-detail-usage-item">
                                <h3>{{ __('messages.usage_info') }}</h3>
                                <p>{{ $product->usage_info }}</p>
                            </div>
                        @endif
                        @if ($product->storage_info)
                            <div class="product-detail-usage-item">
                                <h3>{{ __('messages.storage_info') }}</h3>
                                <p>{{ $product->storage_info }}</p>
                            </div>
                        @endif
                        @if ($product->risk_info)
                            <div class="product-detail-usage-item">
                                <h3>{{ __('messages.risk_info') }}</h3>
                                <p>{{ $product->risk_info }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </section>
    @endif
    </div>
@endsection
