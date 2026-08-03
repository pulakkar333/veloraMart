<div>
    @if (session()->has('message'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <div class="alert-body">
                <span>{{ session('message') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-gradient-green text-white py-3 rounded-top-4">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-arrow-repeat me-2"></i> Adjust Stock
            </h5>
            <small class="text-white-50">Manage product quantities</small>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive position-relative">
                <!-- Loading Overlay -->
                <div wire:loading.flex class="col-12 position-absolute justify-content-center align-items-center" style="top:0;right:0;left:0;bottom:0;background-color: rgba(255,255,255,0.6);z-index: 99;border-radius: 0 0 20px 20px;">
                    <div class="spinner-border text-success" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>

                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">#</th>
                            <th class="border-0">Product Name</th>
                            <th class="border-0">Code</th>
                            <th class="border-0 text-center">Stock</th>
                            <th class="border-0">Quantity</th>
                            <th class="border-0">Type</th>
                            <th class="border-0 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($products))
                            @foreach($products as $key => $product)
                                <tr>
                                    <td class="text-muted">{{ $key + 1 }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $product['product_name'] ?? $product['product']['product_name'] }}</span>
                                    </td>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $product['product_code'] ?? $product['product']['product_code'] }}</span></td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-15 text-success px-3 py-2 rounded-pill">
                                            {{ $product['product_quantity'] ?? $product['product']['product_quantity'] }} {{ $product['product_unit'] ?? $product['product']['product_unit'] }}
                                        </span>
                                    </td>
                                    <input type="hidden" name="product_ids[]" value="{{ $product['product']['id'] ?? $product['id'] }}">
                                    <td>
                                        <input type="number" name="quantities[]" min="1" class="form-control form-control-sm" value="{{ $product['quantity'] ?? 1 }}">
                                    </td>
                                    <td>
                                        @if(isset($product['type']))
                                            @if($product['type'] == 'add')
                                                <select name="types[]" class="form-select form-select-sm">
                                                    <option value="add" selected>(+) Addition</option>
                                                    <option value="sub">(-) Subtraction</option>
                                                </select>
                                            @elseif($product['type'] == 'sub')
                                                <select name="types[]" class="form-select form-select-sm">
                                                    <option value="sub" selected>(-) Subtraction</option>
                                                    <option value="add">(+) Addition</option>
                                                </select>
                                            @endif
                                        @else
                                            <select name="types[]" class="form-select form-select-sm">
                                                <option value="add">(+) Addition</option>
                                                <option value="sub">(-) Subtraction</option>
                                            </select>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle p-1" wire:click="removeProduct({{ $key }})" style="width:32px;height:32px;">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-box-seam fs-2 text-muted d-block mb-2"></i>
                                    <span class="text-muted">No products selected yet.</span>
                                    <div class="small text-secondary">Please search &amp; select products above.</div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Custom Styles (inline) -->
    <style>
        .bg-gradient-green {
            background: linear-gradient(135deg, #22c55e, #16a34a);
        }
        .rounded-4 {
            border-radius: 20px;
        }
        .rounded-top-4 {
            border-radius: 20px 20px 0 0;
        }
        .table th {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #1f2937;
        }
        .table td {
            vertical-align: middle;
            padding: 0.75rem 0.5rem;
        }
        .form-control-sm, .form-select-sm {
            border-radius: 12px;
            border: 1.5px solid #e5e7eb;
            background: #fafcfa;
            transition: all 0.2s;
        }
        .form-control-sm:focus, .form-select-sm:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.15);
        }
        .btn-outline-danger {
            border-color: #fecaca;
            color: #dc2626;
        }
        .btn-outline-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }
        .badge.bg-success.bg-opacity-15 {
            background-color: rgba(34, 197, 94, 0.15) !important;
        }
        .badge.bg-secondary.bg-opacity-10 {
            background-color: rgba(107, 114, 128, 0.1) !important;
        }

        /* Responsive tweaks */
        @media (max-width: 767.98px) {
            .table th, .table td {
                font-size: 0.8rem;
                padding: 0.4rem 0.3rem;
            }
            .form-control-sm, .form-select-sm {
                font-size: 0.75rem;
                padding: 0.25rem 0.4rem;
            }
            .btn-sm {
                font-size: 0.7rem;
                padding: 0.2rem 0.4rem;
            }
            .badge {
                font-size: 0.7rem;
            }
            .card-header h5 {
                font-size: 1rem;
            }
        }
        @media (max-width: 575.98px) {
            /* Stack table rows into cards */
            .table-responsive .table {
                border: 0;
            }
            .table-responsive .table thead {
                display: none;
            }
            .table-responsive .table tbody tr {
                display: block;
                border: 1px solid #e5e7eb;
                border-radius: 16px;
                margin-bottom: 1rem;
                padding: 0.5rem;
                background: #fff;
            }
            .table-responsive .table tbody tr td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 0.3rem 0.2rem;
                border: 0;
                border-bottom: 1px dashed #e5e7eb;
            }
            .table-responsive .table tbody tr td:last-child {
                border-bottom: 0;
            }
            .table-responsive .table tbody tr td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #1f2937;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 0.3px;
            }
            .table-responsive .table tbody tr td:first-child {
                border-top: 0;
            }
            /* Ensure hidden input doesn't break layout */
            .table-responsive .table tbody tr td input[type="hidden"] {
                display: none;
            }
            /* Add data-label attributes dynamically via JS or manually in HTML */
        }
    </style>

    <!-- Add data-label attributes for mobile stacking (optional) -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // For responsive mobile table stacking, add data-label to each td
            const labels = ['#', 'Product', 'Code', 'Stock', 'Qty', 'Type', 'Action'];
            document.querySelectorAll('.table tbody tr').forEach(row => {
                const cells = row.querySelectorAll('td');
                cells.forEach((cell, index) => {
                    if (index < labels.length) {
                        cell.setAttribute('data-label', labels[index]);
                    }
                });
            });
        });
    </script>
</div>
