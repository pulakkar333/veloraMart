@extends('layouts.app')

@section('title', 'Product Details')

@section('third_party_stylesheets')
    {{-- Grocery Shop Theme Overrides --}}
    <style>
        /* ── Grocery Fresh Palette ── */
        :root {
            --grocery-green: #22c55e;
            --grocery-green-dark: #16a34a;
            --grocery-orange: #f97316;
            --grocery-yellow: #facc15;
            --grocery-purple: #a855f7;
        }

        body {
            background: #f0f6f0;
        }

        .breadcrumb {
            background: transparent;
            padding: 0.75rem 0;
            font-size: 0.9rem;
        }
        .breadcrumb-item a {
            color: #22c55e;
            text-decoration: none;
        }
        .breadcrumb-item a:hover {
            color: #16a34a;
        }
        .breadcrumb-item.active {
            color: #1f2937;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: box-shadow 0.3s ease;
            background: #ffffff;
            overflow: hidden;
            position: relative;
        }
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 20px 20px 0 0 !important;
        }
        .card-header-custom h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .card-header-custom h5 i {
            font-size: 1.3rem;
        }

        .card-header-alt {
            background: linear-gradient(135deg, #f97316, #fb923c);
            padding: 1rem 1.5rem;
            border: none;
            border-radius: 20px 20px 0 0 !important;
        }
        .card-header-alt h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .card-header-alt h5 i {
            font-size: 1.3rem;
        }

        /* ── Enhanced Details Table ── */
        .table-details {
            border-collapse: separate;
            border-spacing: 0 8px;
            width: 100%;
        }
        .table-details tr {
            background: #fafcfa;
            border-radius: 12px;
            transition: background 0.2s ease;
        }
        .table-details tr:hover {
            background: #f0faf0;
        }
        .table-details th {
            font-weight: 600;
            color: #1f2937;
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 12px 0 0 12px;
            width: 35%;
            background: transparent;
        }
        .table-details td {
            padding: 0.8rem 1rem;
            border: none;
            border-radius: 0 12px 12px 0;
            color: #374151;
            background: transparent;
        }
        .table-details tr {
            display: table-row;
            border-radius: 12px;
            overflow: hidden;
        }

        .barcode-container {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 16px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
            border: 1px solid #f0f6f0;
        }
        .barcode-container .barcode-label {
            font-size: 0.75rem;
            color: #6b7280;
            margin-top: 0.3rem;
            text-align: center;
        }

        .grocery-pattern {
            position: relative;
        }
        .grocery-pattern::after {
            content: "🍎 🥑 🍊 🥬 🍇";
            position: absolute;
            bottom: 12px;
            right: 20px;
            font-size: 1.4rem;
            opacity: 0.04;
            pointer-events: none;
            letter-spacing: 8px;
        }

        .product-image-card img {
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        .product-image-card img:hover {
            transform: scale(1.02);
        }

        .badge-grocery {
            background: #dcfce7;
            color: #16a34a;
            padding: 0.2rem 0.8rem;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.75rem;
        }
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
        <li class="breadcrumb-item active">Details</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid grocery-pattern">
        {{-- Barcode Section --}}
        {{-- <div class="row mb-4">
            <div class="col-md-12">
                <div class="d-flex justify-content-center">
                    <div class="barcode-container text-center">
                        @php
                            $code = $product->product_code;
                            $symbology = $product->product_barcode_symbology;
                            // Check if the code is numeric for barcode generation
                            $isNumeric = ctype_digit($code);
                            // For symbologies that require digits (EAN, UPC), we need numeric.
                            // If not numeric, we either generate a fallback barcode from product ID or show a message.
                            // We'll try to generate if numeric, else show fallback.
                            $canGenerate = $isNumeric;
                        @endphp

                        @if($canGenerate)
                            {!! \Milon\Barcode\Facades\DNS1DFacade::getBarCodeSVG($code, $symbology, 2, 110) !!}
                            <div class="barcode-label">{{ $code }}</div>
                        @else
                            <div class="py-3">
                                <i class="bi bi-upc-scan" style="font-size: 3rem; color: #d1d5db;"></i>
                                <p class="text-muted mt-2" style="font-size: 0.9rem;">
                                    Barcode unavailable for non‑numeric code <br>
                                    <span class="badge badge-grocery">{{ $code }}</span>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="row">
            {{-- Product Details Card --}}
            <div class="col-lg-9">
                <div class="card h-100">
                    <div class="card-header-custom">
                        <h5><i class="bi bi-info-circle"></i> Product Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table-details">
                                <tr>
                                    <th>Product Code</th>
                                    <td>{{ $product->product_code }}</td>
                                </tr>
                                <tr>
                                    <th>Barcode Symbology</th>
                                    <td>{{ $product->product_barcode_symbology }}</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>{{ $product->product_name }}</td>
                                </tr>
                                <tr>
                                    <th>Category</th>
                                    <td>{{ $product->category->category_name }}</td>
                                </tr>
                                <tr>
                                    <th>Cost</th>
                                    <td>{{ format_currency($product->product_cost) }}</td>
                                </tr>
                                <tr>
                                    <th>Price</th>
                                    <td>{{ format_currency($product->product_price) }}</td>
                                </tr>
                                <tr>
                                    <th>Quantity</th>
                                    <td>{{ $product->product_quantity . ' ' . $product->product_unit }}</td>
                                </tr>
                                <tr>
                                    <th>Stock Worth</th>
                                    <td>
                                        COST: {{ format_currency($product->product_cost * $product->product_quantity) }} /
                                        PRICE: {{ format_currency($product->product_price * $product->product_quantity) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alert Quantity</th>
                                    <td>{{ $product->product_stock_alert }}</td>
                                </tr>
                                <tr>
                                    <th>Tax (%)</th>
                                    <td>{{ $product->product_order_tax ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Tax Type</th>
                                    <td>
                                        @if($product->product_tax_type == 1)
                                            Exclusive
                                        @elseif($product->product_tax_type == 2)
                                            Inclusive
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Note</th>
                                    <td>{{ $product->product_note ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product Images Card --}}
            <div class="col-lg-3">
                <div class="card h-100 product-image-card">
                    <div class="card-header-alt">
                        <h5><i class="bi bi-images"></i> Images</h5>
                    </div>
                    <div class="card-body text-center">
                        @forelse($product->getMedia('images') as $media)
                            <img src="{{ $media->getUrl() }}" alt="Product Image" class="img-fluid img-thumbnail mb-2" style="border-radius: 12px;">
                        @empty
                            <img src="{{ $product->getFirstMediaUrl('images') }}" alt="Product Image" class="img-fluid img-thumbnail mb-2" style="border-radius: 12px;">
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
