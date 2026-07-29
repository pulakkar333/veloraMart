@extends('layouts.app')

@section('title', 'Home')

@section('breadcrumb')
    <ol class="breadcrumb border-0 bg-transparent m-0 px-0" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <li class="breadcrumb-item text-muted">Dashboard</li>
        <li class="breadcrumb-item active text-primary font-weight-bold">Home</li>
    </ol>
@endsection

@section('content')
    {{-- Grocery Shop Theme Styles --}}
    <style>
        /* ── Grocery Fresh Palette ── */
        :root {
            --grocery-green: #22c55e;
            --grocery-green-dark: #16a34a;
            --grocery-orange: #f97316;
            --grocery-orange-dark: #ea580c;
            --grocery-yellow: #facc15;
            --grocery-yellow-dark: #eab308;
            --grocery-purple: #a855f7;
            --grocery-purple-dark: #7c3aed;
            --grocery-red: #ef4444;
            --grocery-blue: #3b82f6;
        }

        body {
            background: #f0f6f0; /* subtle green-tinted background */
        }

        .card {
            transition: transform 0.25s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06) !important;
        }

        /* ── Status Cards ── */
        .stat-card .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fff;
            flex-shrink: 0;
        }

        .stat-card .stat-icon.green {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.3);
        }
        .stat-card .stat-icon.orange {
            background: linear-gradient(135deg, #f97316, #ea580c);
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
        }
        .stat-card .stat-icon.yellow {
            background: linear-gradient(135deg, #facc15, #eab308);
            box-shadow: 0 8px 20px rgba(250, 204, 21, 0.3);
        }
        .stat-card .stat-icon.purple {
            background: linear-gradient(135deg, #a855f7, #7c3aed);
            box-shadow: 0 8px 20px rgba(168, 85, 247, 0.3);
        }
        .stat-card .stat-icon.blue {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3);
        }

        .stat-card .stat-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #6b7280;
            font-weight: 600;
        }
        .stat-card .stat-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1f2937;
            letter-spacing: -0.02em;
            margin-top: 0.15rem;
        }

        /* ── Chart Cards ── */
        .chart-card .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.02);
        }
        .chart-card .card-header h5 {
            font-weight: 700;
            color: #1f2937;
        }
        .chart-card .card-header .badge {
            font-weight: 500;
            border-radius: 30px;
            padding: 0.4rem 1rem;
            font-size: 0.75rem;
        }

        .badge-grocery-green {
            background: #dcfce7;
            color: #16a34a;
        }
        .badge-grocery-orange {
            background: #ffedd5;
            color: #ea580c;
        }
        .badge-grocery-yellow {
            background: #fef9c3;
            color: #ca8a04;
        }
        .badge-grocery-purple {
            background: #f3e8ff;
            color: #7c3aed;
        }

        /* ── Dashboard Container ── */
        .dashboard-bg {
            background: #f8fafc;
            background-image: radial-gradient(circle at 10% 20%, rgba(34, 197, 94, 0.02) 0%, transparent 50%),
                              radial-gradient(circle at 90% 80%, rgba(249, 115, 22, 0.02) 0%, transparent 50%);
        }

        /* small decorative touch for grocery */
        .grocery-pattern {
            position: relative;
        }
        .grocery-pattern::after {
            content: "🍎 🥑 🍊 🥬 🍇";
            position: absolute;
            bottom: 8px;
            right: 16px;
            font-size: 1.2rem;
            opacity: 0.06;
            pointer-events: none;
            letter-spacing: 6px;
        }
    </style>

    <div class="container-fluid py-4 dashboard-bg grocery-pattern">

        {{-- Status Cards Section --}}
        @can('show_total_stats')
        <div class="row mb-4">
            {{-- Total Revenue --}}
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100 position-relative overflow-hidden"
                      style="border-radius: 18px; box-shadow: 0 10px 30px rgba(34, 197, 94, 0.08); background: #ffffff; transition: all 0.3s ease;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon green">
                            <i class="bi bi-basket2-fill"></i>
                        </div>
                        <div class="ml-4">
                            <div class="stat-label">Total Revenue</div>
                            <div class="stat-value">{{ format_currency($revenue) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sales Returns --}}
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100 position-relative overflow-hidden"
                      style="border-radius: 18px; box-shadow: 0 10px 30px rgba(249, 115, 22, 0.08); background: #ffffff; transition: all 0.3s ease;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon orange">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </div>
                        <div class="ml-4">
                            <div class="stat-label">Sales Returns</div>
                            <div class="stat-value">{{ format_currency($sale_returns) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Purchase Returns --}}
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100 position-relative overflow-hidden"
                      style="border-radius: 18px; box-shadow: 0 10px 30px rgba(250, 204, 21, 0.08); background: #ffffff; transition: all 0.3s ease;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon yellow">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div class="ml-4">
                            <div class="stat-label">Purchase Returns</div>
                            <div class="stat-value">{{ format_currency($purchase_returns) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Profit --}}
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 h-100 position-relative overflow-hidden"
                      style="border-radius: 18px; box-shadow: 0 10px 30px rgba(168, 85, 247, 0.08); background: #ffffff; transition: all 0.3s ease;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon purple">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                        <div class="ml-4">
                            <div class="stat-label">Total Profit</div>
                            <div class="stat-value">{{ format_currency($profit) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        {{-- Chart Section 1 --}}
        @can('show_weekly_sales_purchases|show_month_overview')
        <div class="row mb-4">
            @can('show_weekly_sales_purchases')
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="card chart-card border-0 shadow-sm h-100" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-calendar-week text-grocery-green" style="color: #22c55e;"></i> Sales & Purchases (Last 7 Days)</h5>
                        <span class="badge badge-grocery-green">Weekly Tracking</span>
                    </div>
                    <div class="card-body px-4 pb-4 pt-2">
                        <canvas id="salesPurchasesChart" style="max-height: 320px;"></canvas>
                    </div>
                </div>
            </div>
            @endcan

            @can('show_month_overview')
            <div class="col-lg-5">
                <div class="card chart-card border-0 shadow-sm h-100" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="m-0"><i class="bi bi-calendar-month text-grocery-orange" style="color: #f97316;"></i> Overview of {{ now()->format('F, Y') }}</h5>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center p-4">
                        <div class="chart-container" style="position: relative; height:auto; width:260px">
                            <canvas id="currentMonthChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endcan
        </div>
        @endcan

        {{-- Monthly Cashflow Section --}}
        @can('show_monthly_cashflow')
        <div class="row">
            <div class="col-lg-12">
                <div class="card chart-card border-0 shadow-sm" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-cash-stack text-grocery-blue" style="color: #3b82f6;"></i> Monthly Cashflow <span class="text-muted font-weight-normal" style="font-size: 0.9rem;">(Payments Sent & Received)</span></h5>
                        <span class="badge badge-grocery-purple">Net Flow</span>
                    </div>
                    <div class="card-body px-4 pb-4 pt-2">
                        <canvas id="paymentChart" style="max-height: 350px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
        @endcan
    </div>
@endsection

@section('third_party_scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.5.0/chart.min.js"
            integrity="sha512-asxKqQghC1oBShyhiBwA+YgotaSYKxGP1rcSYTDrB0U6DxwlJjU59B67U8+5/++uFjcuVM8Hh5cokLjZlhm3Vg=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection

@push('page_scripts')
    @vite('resources/js/chart-config.js')
@endpush
``
