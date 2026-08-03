@extends('layouts.app')

@section('title', 'Edit Adjustment')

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
            margin-bottom: 1.5rem;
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

        .form-group label {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        .form-group label .text-danger {
            color: #ef4444;
        }

        .form-control, .input-group .form-control {
            border-radius: 14px;
            border: 1.5px solid #e5e7eb;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fafcfa;
            height: auto;
        }
        .form-control:focus, .input-group .form-control:focus {
            border-color: var(--grocery-green);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
            background: #ffffff;
        }
        .form-control[readonly] {
            background: #f3f4f6;
            cursor: not-allowed;
        }

        textarea.form-control {
            border-radius: 14px;
            resize: vertical;
        }

        .btn-grocery-primary {
            background: linear-gradient(135deg, var(--grocery-green), var(--grocery-green-dark));
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem 2rem;
            border-radius: 40px;
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.25);
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-grocery-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(34, 197, 94, 0.35);
            color: #fff;
        }
        .btn-grocery-primary i {
            font-size: 1.1rem;
        }

        .btn-grocery-secondary {
            background: #f3f4f6;
            color: #374151;
            border: none;
            font-weight: 500;
            padding: 0.7rem 1.8rem;
            border-radius: 40px;
            transition: all 0.3s ease;
        }
        .btn-grocery-secondary:hover {
            background: #e5e7eb;
            color: #1f2937;
        }

        /* responsive */
        @media (max-width: 767.98px) {
            .card-header-custom {
                padding: 0.75rem 1rem;
            }
            .card-header-custom h5 {
                font-size: 1rem;
            }
            .btn-grocery-primary {
                width: 100%;
                justify-content: center;
                padding: 0.6rem 1rem;
            }
            .form-group {
                margin-bottom: 1rem;
            }
        }
        @media (max-width: 575.98px) {
            .container-fluid {
                padding-left: 10px;
                padding-right: 10px;
            }
        }
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('adjustments.index') }}">Adjustments</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid mb-4">
        <div class="row">
            <div class="col-12">
                <livewire:search-product/>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header-custom">
                        <h5>
                            <i class="bi bi-pencil-square"></i> Edit Adjustment
                            <small class="ms-auto text-white-50" style="font-size:0.8rem; font-weight:400;">
                                Update stock adjustment details
                            </small>
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        @include('utils.alerts')
                        <form action="{{ route('adjustments.update', $adjustment) }}" method="POST">
                            @csrf
                            @method('patch')

                            <div class="form-row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="reference">Reference <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="reference" required value="{{ $adjustment->getAttributes()['reference'] }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="date">Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date" required value="{{ $adjustment->getAttributes()['date'] }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Livewire Product Table --}}
                            <livewire:adjustment.product-table :adjustedProducts="$adjustment->adjustedProducts->toArray()"/>

                            <div class="form-group">
                                <label for="note">Note (If Needed)</label>
                                <textarea name="note" id="note" rows="4" class="form-control">{{ $adjustment->note }}</textarea>
                            </div>

                            <div class="mt-4 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <a href="{{ route('adjustments.index') }}" class="btn-grocery-secondary">
                                    <i class="bi bi-arrow-left"></i> Cancel
                                </a>
                                <button type="submit" class="btn-grocery-primary">
                                    <i class="bi bi-check-lg"></i> Update Adjustment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    @livewireScripts
@endpush
