@extends('layouts.app')

@section('title', 'Adjustments')

@section('third_party_stylesheets')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
    {{-- Grocery Shop Theme Overrides (matching Categories page) --}}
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
        }
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .btn-grocery {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 40px;
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.25);
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
        }
        .btn-grocery:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(34, 197, 94, 0.35);
            color: #fff;
        }
        .btn-grocery i {
            margin-left: 0.3rem;
        }

        .table-responsive {
            border-radius: 16px;
            overflow: hidden;
        }

        .dataTable {
            border-collapse: separate;
            border-spacing: 0 6px;
        }
        .dataTable thead th {
            background: #f8fafc;
            color: #1f2937;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: none;
            padding: 0.9rem 0.8rem;
        }
        .dataTable tbody tr {
            background: #ffffff;
            border-radius: 12px;
            transition: all 0.2s ease;
        }
        .dataTable tbody tr:hover {
            background: #f9fff9;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.04);
        }
        .dataTable tbody td {
            border: none;
            padding: 0.8rem;
            vertical-align: middle;
            color: #374151;
        }
        .dataTable tbody tr:first-child td:first-child {
            border-top-left-radius: 12px;
        }
        .dataTable tbody tr:first-child td:last-child {
            border-top-right-radius: 12px;
        }
        .dataTable tbody tr:last-child td:first-child {
            border-bottom-left-radius: 12px;
        }
        .dataTable tbody tr:last-child td:last-child {
            border-bottom-right-radius: 12px;
        }

        /* adjustment badge (optional) */
        .adjustment-badge {
            display: inline-block;
            padding: 0.25rem 0.9rem;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid rgba(34, 197, 94, 0.1);
        }

        /* action buttons in table */
        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: none;
            transition: all 0.2s ease;
            color: #6b7280;
            background: transparent;
        }
        .action-btn:hover {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }
        .action-btn.edit:hover {
            background: rgba(59, 130, 246, 0.1);
            color: #2563eb;
        }
        .action-btn.delete:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        /* DataTable pagination & search styling (exactly as categories page) */
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 30px;
            border: 1px solid #e5e7eb;
            padding: 0.4rem 1rem 0.4rem 2.2rem;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 0.8rem center;
            background-size: 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
            outline: none;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border-radius: 30px !important;
            border: none !important;
            margin: 0 2px;
            padding: 0.3rem 0.9rem !important;
            color: #6b7280 !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #22c55e !important;
            color: #fff !important;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.25);
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #ecfdf5 !important;
            color: #16a34a !important;
        }
        .dataTables_wrapper .dataTables_length select {
            border-radius: 30px;
            border: 1px solid #e5e7eb;
            padding: 0.3rem 1.5rem 0.3rem 0.8rem;
            font-size: 0.9rem;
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

        /* responsive tweaks (same as categories) */
        @media (max-width: 767.98px) {
            .btn-grocery {
                padding: 0.5rem 1.2rem;
                font-size: 0.9rem;
                width: 100%;
                justify-content: center;
            }
            .dataTables_wrapper .dataTables_filter input,
            .dataTables_wrapper .dataTables_length select {
                width: 100% !important;
            }
            .dataTables_wrapper .dataTables_filter {
                margin-top: 0.5rem;
                text-align: left !important;
            }
            .dataTables_wrapper .dataTables_length {
                margin-bottom: 0.5rem;
            }
            .dataTables_wrapper .dataTables_paginate {
                margin-top: 0.5rem;
            }
            .dataTable thead th {
                font-size: 0.7rem;
                padding: 0.6rem 0.4rem;
            }
            .dataTable tbody td {
                font-size: 0.8rem;
                padding: 0.5rem 0.4rem;
            }
        }
        @media (max-width: 575.98px) {
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.1rem 0.5rem !important;
                font-size: 0.75rem;
            }
        }
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item active">Adjustments</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid grocery-pattern">
        <div class="row">
            <div class="col-12">
                @include('utils.alerts')

                <div class="card">
                    <div class="card-body p-4">
                        {{-- Header with grocery flair (exactly like categories page) --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                            <div>
                                <h4 class="mb-0 font-weight-bold" style="color: #1f2937;">
                                    <i class="bi bi-arrow-left-right" style="color: #22c55e;"></i> Inventory Adjustments
                                </h4>
                            </div>
                            <a href="{{ route('adjustments.create') }}" class="btn btn-grocery">
                                Add Adjustment <i class="bi bi-plus-circle"></i>
                            </a>
                        </div>

                        <hr style="border-color: #f0f6f0;">

                        <div class="table-responsive">
                            {!! $dataTable->table(['class' => 'table table-hover w-100']) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    {!! $dataTable->scripts() !!}

    <script>
        $(document).ready(function() {
            // Add custom class to table wrapper for better spacing
            $('.dataTables_wrapper').addClass('pt-2');
        });
    </script>
@endpush
