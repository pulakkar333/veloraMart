@extends('layouts.app')

@section('title', 'Adjustment Details')

@push('page_css')
    @livewireStyles
@endpush

@section('third_party_stylesheets')
    <style>
        /* ── Grocery Fresh Palette ── */
        :root {
            --grocery-green: #22c55e;
            --grocery-green-dark: #16a34a;
            --grocery-orange: #f97316;
            --grocery-yellow: #facc15;
            --grocery-purple: #a855f7;
            --grocery-red: #ef4444;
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
            color: var(--grocery-green);
            text-decoration: none;
        }
        .breadcrumb-item a:hover {
            color: var(--grocery-green-dark);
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
        }
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--grocery-green), var(--grocery-green-dark));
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

        .btn-grocery-outline {
            background: transparent;
            border: 1.5px solid #fff;
            color: #fff;
            border-radius: 40px;
            padding: 0.3rem 1.2rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-grocery-outline:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
            border-color: #fff;
        }

        /* Info row styling */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem 2rem;
            background: #f9fafb;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .info-grid .info-item {
            display: flex;
            flex-direction: column;
        }
        .info-grid .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6b7280;
            font-weight: 600;
        }
        .info-grid .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1f2937;
            margin-top: 0.1rem;
        }
        .info-grid .info-value i {
            color: var(--grocery-green);
            margin-right: 0.3rem;
        }

        /* Table styling */
        .table-details {
            border-collapse: separate;
            border-spacing: 0 4px;
            width: 100%;
            margin-bottom: 0;
        }
        .table-details thead th {
            background: #f8fafc;
            color: #1f2937;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            padding: 0.8rem 0.8rem;
        }
        .table-details tbody tr {
            background: #ffffff;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        .table-details tbody tr:hover {
            background: #f9fff9;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.04);
        }
        .table-details tbody td {
            border: none;
            padding: 0.7rem 0.8rem;
            vertical-align: middle;
            color: #374151;
        }
        .table-details tbody tr:first-child td:first-child {
            border-top-left-radius: 12px;
        }
        .table-details tbody tr:first-child td:last-child {
            border-top-right-radius: 12px;
        }
        .table-details tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }
        .table-details tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        /* Badge for type */
        .badge-type {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.25rem 0.9rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid rgba(34, 197, 94, 0.1);
        }
        .badge-type.add {
            background: #ecfdf5;
            color: #065f46;
        }
        .badge-type.sub {
            background: #fef2f2;
            color: #991b1b;
            border-color: rgba(239, 68, 68, 0.1);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 2rem 0;
            color: #6b7280;
        }
        .empty-state i {
            font-size: 3rem;
            display: block;
            margin-bottom: 0.5rem;
            opacity: 0.3;
        }

        /* Responsive */
        @media (max-width: 767.98px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 0.5rem;
                padding: 0.8rem 1rem;
            }
            .info-grid .info-value {
                font-size: 1rem;
            }
            .card-header-custom {
                padding: 0.75rem 1rem;
            }
            .card-header-custom h5 {
                font-size: 1rem;
            }
            .btn-grocery-outline {
                font-size: 0.8rem;
                padding: 0.2rem 0.8rem;
            }
            .table-details thead th {
                font-size: 0.7rem;
                padding: 0.5rem 0.4rem;
            }
            .table-details tbody td {
                font-size: 0.85rem;
                padding: 0.5rem 0.4rem;
            }
            .badge-type {
                font-size: 0.7rem;
                padding: 0.15rem 0.6rem;
            }
        }
        @media (max-width: 575.98px) {
            .table-details thead {
                display: none;
            }
            .table-details tbody tr {
                display: block;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                margin-bottom: 0.8rem;
                padding: 0.5rem;
                background: #fff;
            }
            .table-details tbody tr td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.3rem 0.2rem;
                border: 0;
                border-bottom: 1px dashed #e5e7eb;
            }
            .table-details tbody tr td:last-child {
                border-bottom: 0;
            }
            .table-details tbody tr td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #1f2937;
                font-size: 0.7rem;
                text-transform: uppercase;
                letter-spacing: 0.3px;
            }
            .table-details tbody tr td:first-child {
                border-top: 0;
            }
        }
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('adjustments.index') }}">Adjustments</a></li>
        <li class="breadcrumb-item active">Details</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header-custom d-flex flex-wrap align-items-center justify-content-between">
                        <h5>
                            <i class="bi bi-receipt"></i> Adjustment Details
                        </h5>
                        <a href="{{ route('adjustments.index') }}" class="btn-grocery-outline">
                            <i class="bi bi-arrow-left"></i> Back to List
                        </a>
                    </div>
                    <div class="card-body p-4">
                        {{-- Info summary --}}
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label"><i class="bi bi-calendar3"></i> Date</span>
                                <span class="info-value">{{ $adjustment->date }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label"><i class="bi bi-hash"></i> Reference</span>
                                <span class="info-value">{{ $adjustment->reference }}</span>
                            </div>
                        </div>

                        {{-- Products table --}}
                        <div class="table-responsive">
                            <table class="table-details">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Code</th>
                                        <th>Quantity</th>
                                        <th>Type</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($adjustment->adjustedProducts as $adjustedProduct)
                                        <tr>
                                            <td data-label="Product">{{ $adjustedProduct->product->product_name }}</td>
                                            <td data-label="Code">{{ $adjustedProduct->product->product_code }}</td>
                                            <td data-label="Quantity">{{ $adjustedProduct->quantity }}</td>
                                            <td data-label="Type">
                                                @if($adjustedProduct->type == 'add')
                                                    <span class="badge-type add">
                                                        <i class="bi bi-plus-circle"></i> Addition
                                                    </span>
                                                @else
                                                    <span class="badge-type sub">
                                                        <i class="bi bi-dash-circle"></i> Subtraction
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-state">
                                                <i class="bi bi-box-seam"></i>
                                                No products found in this adjustment.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    @livewireScripts
@endpush
