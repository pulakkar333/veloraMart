<div>
    {{-- Card Grid Theme --}}
    <style>
        .grocery-filter-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: 0 8px 30px rgba(0,0,0,0.03);
            padding: 1.25rem;
        }

        /* ── Product Card ── */
        .product-card {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(34,197,94,0.10);
        }

        .product-card .card-img-top {
            width: 100%;
            height: 180px;
            object-fit: cover;
            background: #e5ebe5;
            flex-shrink: 0;
        }

        .product-card .card-body {
            padding: 0.75rem 1rem 1rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .product-card .product-name {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0 0 0.1rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            min-height: 2.6rem;
        }

        .product-card .product-code {
            background: #f0faf0;
            color: #16a34a;
            font-weight: 500;
            padding: 0.1rem 0.7rem;
            border-radius: 30px;
            font-size: 0.7rem;
            display: inline-block;
            align-self: flex-start;
            margin: 0.2rem 0 0.4rem;
        }

        .product-card .product-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #22c55e;
            margin: 0.25rem 0 0;
        }

        .product-card .stock-badge {
            background: rgba(239,68,68,0.08);
            color: #dc2626;
            font-weight: 600;
            padding: 0.1rem 0.8rem;
            border-radius: 30px;
            font-size: 0.7rem;
            align-self: flex-start;
            margin-top: 0.3rem;
        }

        /* ── Wrapper for spacing ── */
        .product-wrapper {
            padding: 0.5rem;
        }

        /* ── Filter (already exists) ── */
        .filter-wrapper {
            margin-bottom: 1.5rem;
        }

        /* ── Pagination ── */
        .grocery-pagination .pagination .page-link {
            border: none;
            border-radius: 30px;
            color: #6b7280;
            margin: 0 2px;
        }
        .grocery-pagination .pagination .page-item.active .page-link {
            background: #22c55e;
            color: #fff;
            box-shadow: 0 4px 12px rgba(34,197,94,0.25);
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

        /* Responsive */
        @media (max-width: 576px) {
            .product-card .card-img-top {
                height: 140px;
            }
            .product-card .product-name {
                font-size: 0.9rem;
                min-height: 2.2rem;
            }
            .product-card .product-price {
                font-size: 1rem;
            }
        }
    </style>

    <div class="grocery-filter-card">
        {{-- Category Filter (unchanged) --}}
        <div class="filter-wrapper">
            <livewire:pos.filter :categories="$categories" />
        </div>

        {{-- Product Grid --}}
        <div class="position-relative">
            <div class="row">
                @forelse($products as $product)
                    <div wire:click.prevent="selectProduct({{ $product }})" class="col-lg-4 col-md-6 col-xl-3 product-wrapper">
                        <div class="card product-card">
                            {{-- Image --}}
                            <img src="{{ $product->getFirstMediaUrl('images') }}" class="card-img-top" alt="{{ $product->product_name }}">

                            {{-- Body --}}
                            <div class="card-body">
                                <h6 class="product-name" title="{{ $product->product_name }}">{{ $product->product_name }}</h6>
                                <span class="product-code">{{ $product->product_code }}</span>
                                <div class="d-flex justify-content-between align-items-end mt-auto">
                                    <span class="product-price">{{ format_currency($product->product_price) }}</span>
                                    <span class="stock-badge">Stock: {{ $product->product_quantity }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-grocery-warning mb-0">
                            <i class="bi bi-exclamation-triangle-fill mr-1"></i> No products found.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="mt-3 grocery-pagination">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
