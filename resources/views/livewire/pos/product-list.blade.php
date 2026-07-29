<div>
    {{-- Grocery Theme Styles for this component --}}
    <style>
        /* ── CR80 Card (85.6mm × 54mm) ── */
        .grocery-product-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            cursor: pointer;
            background: #ffffff;
            width: 100%;
            aspect-ratio: 85.6 / 54;          /* CR80 exact proportion */
            min-height: 170px;                /* increased to fit text comfortably */
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .grocery-product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(34, 197, 94, 0.10);
        }

        /* image container – ~50% of card height to give more room for text */
        .grocery-product-card .card-img-top {
            object-fit: cover;
            width: 100%;
            height: 50%;
            background: #e5ebe5;
            flex-shrink: 0;
        }

        /* card body – the rest (50%) */
        .grocery-product-card .card-body {
            padding: 0.5rem 0.6rem 0.4rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            flex: 1;
            background: #ffffff;
            gap: 0.1rem;
        }

        .grocery-product-card .product-name {
            font-size: 0.85rem;               /* bigger for readability */
            font-weight: 600;
            color: #0077ff;
            margin: 0;
            line-height: 1.2;
            display: -webkit-box;
            -webkit-line-clamp: 1;             /* keep one line, but will show ellipsis if too long */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .grocery-product-card .product-code {
            background: #f0faf0;
            color: #16a34a;
            font-weight: 500;
            padding: 0.05rem 0.5rem;
            border-radius: 20px;
            font-size: 0.6rem;
            display: inline-block;
            align-self: flex-start;
        }
        .grocery-product-card .product-price {
            font-size: 1rem;                  /* slightly larger */
            font-weight: 700;
            color: #04d631;
            margin: 0.1rem 0 0;
        }

        /* Stock badge – top‑right, subtle */
        .grocery-product-card .stock-badge {
            position: absolute;
            top: 6px;
            right: 6px;
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(4px);
            color: #ff0000;
            font-weight: 600;
            padding: 0.1rem 0.6rem;
            border-radius: 30px;
            font-size: 0.6rem;
            border: 1px solid rgba(34, 197, 94, 0.2);
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
            line-height: 1.4;
        }

        /* wrapper for spacing between cards */
        .grocery-product-wrapper {
            padding: 0.25rem;
        }

        /* filter card styling – keeps consistent */
        .grocery-filter-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            background: #ffffff;
            overflow: hidden;
        }
        .grocery-filter-card .card-body {
            padding: 1.5rem;
        }

        /* pagination – unchanged */
        .grocery-pagination .pagination .page-link {
            border: none;
            border-radius: 30px;
            color: #6b7280;
            margin: 0 2px;
        }
        .grocery-pagination .pagination .page-item.active .page-link {
            background: #22c55e;
            color: #fff;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.25);
        }
        .grocery-pagination .pagination .page-link:hover {
            background: #ecfdf5;
            color: #16a34a;
        }
        .alert-grocery-warning {
            background: #fef9c3;
            border: 1px solid #facc15;
            color: #854d0e;
            border-radius: 16px;
        }

        /* Responsive fine-tuning */
        @media (max-width: 576px) {
            .grocery-product-card {
                min-height: 140px;             /* slightly smaller on mobile */
            }
            .grocery-product-card .product-name {
                font-size: 0.75rem;
            }
            .grocery-product-card .product-price {
                font-size: 0.85rem;
            }
        }
    </style>

    <div class="grocery-filter-card">
        <div class="card-body">
            <livewire:pos.filter :categories="$categories"/>

            <div class="row position-relative">
                {{-- Loading spinner --}}
                <div wire:loading.flex class="col-12 position-absolute justify-content-center align-items-center" style="top:0;right:0;left:0;bottom:0;background-color: rgba(255,255,255,0.6);z-index:99;backdrop-filter: blur(4px);border-radius:20px;">
                    <div class="spinner-border text-success" role="status" style="width:3rem;height:3rem;">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>

                @forelse($products as $product)
                    <div wire:click.prevent="selectProduct({{ $product }})" class="col-lg-4 col-md-6 col-xl-3 grocery-product-wrapper">
                        <div class="card grocery-product-card">
                            <div class="position-relative" style="height:50%;">
                                <img src="{{ $product->getFirstMediaUrl('images') }}" class="card-img-top" alt="{{ $product->product_name }}">
                                <div>
                                    <h6 class="product-name">{{ $product->product_name }}</h6>
                                </div>
                                <span class="stock-badge">Stock: {{ $product->product_quantity }}</span>
                            </div>
                            <div class="card-body">
                                <h6 class="product-name">{{ $product->product_name }}</h6>
                                <span class="product-code">{{ $product->product_code }}</span>
                                <p class="product-price">{{ format_currency($product->product_price) }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-grocery-warning mb-0">
                            <i class="bi bi-exclamation-triangle-fill mr-1"></i> Products Not Found...
                        </div>
                    </div>
                @endforelse
            </div>

            @if($products->hasPages())
                <div class="mt-3 grocery-pagination">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
