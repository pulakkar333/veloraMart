@extends('layouts.app')

@section('title', 'Home')

@section('breadcrumb')
    <ol class="breadcrumb border-0 bg-transparent m-0 px-0" style="font-size: 0.9rem; letter-spacing: 0.5px;">
        <li class="breadcrumb-item text-muted">Dashboard</li>
        <li class="breadcrumb-item active text-primary font-weight-bold">Home</li>
    </ol>
@endsection

@section('content')
    {{-- Enhanced Dashboard Styles --}}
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
            background: #f0f6f0;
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
        .stat-card .stat-icon.teal {
            background: linear-gradient(135deg, #14b8a6, #0d9488);
            box-shadow: 0 8px 20px rgba(20, 184, 166, 0.3);
        }
        .stat-card .stat-icon.pink {
            background: linear-gradient(135deg, #ec4899, #db2777);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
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

        /* ── Table styling ── */
        .table-transaction td {
            vertical-align: middle;
            padding: 0.6rem 0.2rem;
            border-top: 1px solid #f0f4f0;
        }
        .table-transaction tr:last-child td {
            border-bottom: none;
        }
        .table-transaction .badge-status {
            font-weight: 500;
            padding: 0.25rem 0.8rem;
            border-radius: 20px;
        }
        .transaction-link {
            color: #1f2937;
            font-weight: 500;
            text-decoration: none;
        }
        .transaction-link:hover {
            color: #16a34a;
            text-decoration: underline;
        }
        .small-value {
            font-weight: 600;
            color: #1f2937;
        }
        .text-muted-sm {
            font-size: 0.75rem;
            color: #6b7280;
        }

        /* ── Responsive tweaks ── */
        @media (max-width: 768px) {
            .stat-card .stat-value {
                font-size: 1.3rem;
            }
        }
    </style>

    <div class="container-fluid dashboard-bg grocery-pattern">

        {{-- ===== 1. PRIMARY STATS CARDS ===== --}}
        @can('show_total_stats')
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(34, 197, 94, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon green"><i class="bi bi-basket2-fill"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Revenue</div>
                            <div class="stat-value">{{ format_currency($revenue) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(249, 115, 22, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon orange"><i class="bi bi-arrow-counterclockwise"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Sales Returns</div>
                            <div class="stat-value">{{ format_currency($sale_returns) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(250, 204, 21, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon yellow"><i class="bi bi-arrow-left-right"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Purchase Returns</div>
                            <div class="stat-value">{{ format_currency($purchase_returns) }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(168, 85, 247, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon purple"><i class="bi bi-graph-up-arrow"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Profit</div>
                            <div class="stat-value">{{ format_currency($profit) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        {{-- ===== 2. EXTRA STATS (Customers, Suppliers, Products, Invoices) ===== --}}
        @can('show_extra_stats')
        <div class="row mb-4">
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(20, 184, 166, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon teal"><i class="bi bi-people-fill"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Customers</div>
                            <div class="stat-value">{{ $totalCustomers ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(236, 72, 153, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon pink"><i class="bi bi-truck"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Suppliers</div>
                            <div class="stat-value">{{ $totalSuppliers ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(59, 130, 246, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon blue"><i class="bi bi-box-seam-fill"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Products</div>
                            <div class="stat-value">{{ $totalProducts ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 h-100" style="border-radius: 18px; box-shadow: 0 10px 30px rgba(168, 85, 247, 0.08); background: #fff;">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="stat-icon purple"><i class="bi bi-receipt"></i></div>
                        <div class="ml-4">
                            <div class="stat-label">Total Sales (Invoices)</div>
                            <div class="stat-value">{{ $totalSales ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endcan

        {{-- ===== 3. CHARTS SECTION (unchanged) ===== --}}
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

        {{-- ===== 4. MONTHLY CASHFLOW (unchanged) ===== --}}
        @can('show_monthly_cashflow')
        <div class="row mb-4">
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

        {{-- ===== 5. RECENT TRANSACTIONS (Sales & Purchases) ===== --}}
        @can('show_recent_transactions')
        <div class="row mb-4">
            {{-- Recent Sales --}}
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="card border-0 shadow-sm" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-receipt-cutoff text-grocery-green" style="color: #22c55e;"></i> Recent Sales</h5>
                        <a href="{{ route('sales.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
                    </div>
                    <div class="card-body p-0 px-4 pb-4">
                        @if(isset($recentSales) && count($recentSales) > 0)
                            <table class="table table-transaction w-100">
                                <tbody>
                                @foreach($recentSales as $sale)
                                    <tr>
                                        <td>
                                            <a href="{{ route('sales.show', $sale->id) }}" class="transaction-link">
                                                #{{ $sale->reference }}
                                            </a>
                                            <div class="text-muted-sm">{{ $sale->customer_name ?? 'Walk-in' }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="small-value">{{ format_currency($sale->total_amount) }}</span>
                                            <div class="text-muted-sm">{{ $sale->created_at->format('d M, Y') }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-status
                                                @if($sale->status == 'completed') badge-grocery-green
                                                @elseif($sale->status == 'pending') badge-grocery-orange
                                                @else badge-grocery-purple @endif">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted text-center py-3 mb-0">No recent sales</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Recent Purchases --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-bag-plus text-grocery-orange" style="color: #f97316;"></i> Recent Purchases</h5>
                        <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
                    </div>
                    <div class="card-body p-0 px-4 pb-4">
                        @if(isset($recentPurchases) && count($recentPurchases) > 0)
                            <table class="table table-transaction w-100">
                                <tbody>
                                @foreach($recentPurchases as $purchase)
                                    <tr>
                                        <td>
                                            <a href="{{ route('purchases.show', $purchase->id) }}" class="transaction-link">
                                                #{{ $purchase->reference }}
                                            </a>
                                            <div class="text-muted-sm">{{ $purchase->supplier_name ?? 'N/A' }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="small-value">{{ format_currency($purchase->total_amount) }}</span>
                                            <div class="text-muted-sm">{{ $purchase->created_at->format('d M, Y') }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-status
                                                @if($purchase->status == 'completed') badge-grocery-green
                                                @elseif($purchase->status == 'pending') badge-grocery-orange
                                                @else badge-grocery-purple @endif">
                                                {{ ucfirst($purchase->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted text-center py-3 mb-0">No recent purchases</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endcan

        {{-- ===== 6. TOP PRODUCTS & LOW STOCK ===== --}}
        @can('show_product_insights')
        <div class="row">
            {{-- Top Selling Products --}}
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="card border-0 shadow-sm" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-trophy text-grocery-yellow" style="color: #eab308;"></i> Top Selling Products</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View All</a>
                    </div>
                    <div class="card-body p-0 px-4 pb-4">
                        @if(isset($topProducts) && count($topProducts) > 0)
                            <table class="table table-transaction w-100">
                                <tbody>
                                @foreach($topProducts as $product)
                                    <tr>
                                        <td>
                                            <a href="{{ route('products.show', $product->id) }}" class="transaction-link">
                                                {{ $product->name }}
                                            </a>
                                            <div class="text-muted-sm">SKU: {{ $product->code ?? 'N/A' }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="small-value">{{ $product->total_sold ?? 0 }}</span>
                                            <div class="text-muted-sm">units sold</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="small-value">{{ format_currency($product->total_revenue ?? 0) }}</span>
                                            <div class="text-muted-sm">revenue</div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted text-center py-3 mb-0">No sales data yet</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Low Stock Alerts --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm" style="border-radius: 18px; background: #fff; box-shadow: 0 10px 30px rgba(0,0,0,0.02) !important;">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="m-0"><i class="bi bi-exclamation-triangle text-grocery-red" style="color: #ef4444;"></i> Low Stock Alert</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Manage Stock</a>
                    </div>
                    <div class="card-body p-0 px-4 pb-4">
                        @if(isset($lowStockProducts) && count($lowStockProducts) > 0)
                            <table class="table table-transaction w-100">
                                <tbody>
                                @foreach($lowStockProducts as $product)
                                    <tr>
                                        <td>
                                            <a href="{{ route('products.show', $product->id) }}" class="transaction-link">
                                                {{ $product->name }}
                                            </a>
                                            <div class="text-muted-sm">SKU: {{ $product->code ?? 'N/A' }}</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="small-value" style="color: #dc2626;">{{ $product->quantity }}</span>
                                            <div class="text-muted-sm">in stock</div>
                                        </td>
                                        <td class="text-right">
                                            <span class="badge badge-status badge-grocery-red" style="background:#fee2e2; color:#b91c1c;">
                                                Reorder soon
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted text-center py-3 mb-0">All products are well stocked!</p>
                        @endif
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
