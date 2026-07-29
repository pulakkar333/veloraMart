@extends('layouts.app')

@section('title', 'Edit Product Category')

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
        }
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 20px 20px 0 0 !important;
            padding: 1.2rem 1.5rem;
            border: none;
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
            font-size: 1.4rem;
        }

        .form-group label {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
        }
        .form-group label .text-danger {
            color: #ef4444;
        }

        .form-control {
            border-radius: 14px;
            border: 1.5px solid #e5e7eb;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fafcfa;
        }
        .form-control:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
            background: #ffffff;
        }

        .btn-grocery {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.7rem 1.8rem;
            border-radius: 40px;
            box-shadow: 0 8px 20px rgba(34, 197, 94, 0.25);
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .btn-grocery:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(34, 197, 94, 0.35);
            color: #fff;
        }
        .btn-grocery i {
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
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
        <li class="breadcrumb-item"><a href="{{ route('product-categories.index') }}">Categories</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid grocery-pattern">
        <div class="row justify-content-center">
            <div class="col-md-7">
                @include('utils.alerts')

                <div class="card">
                    <div class="card-header-custom">
                        <h5>
                            <i class="bi bi-pencil-square"></i> Edit Category
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('product-categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('patch')

                            <div class="form-group">
                                <label for="category_code">Category Code <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="category_code" id="category_code" required value="{{ $category->category_code }}" placeholder="e.g. FRU-001">
                            </div>

                            <div class="form-group">
                                <label for="category_name">Category Name <span class="text-danger">*</span></label>
                                <input class="form-control" type="text" name="category_name" id="category_name" required value="{{ $category->category_name }}" placeholder="e.g. Fresh Fruits">
                            </div>

                            <div class="form-group d-flex flex-wrap align-items-center gap-2 mt-4">
                                <button type="submit" class="btn btn-grocery">
                                    <i class="bi bi-check-circle"></i> Update Category
                                </button>
                                <a href="{{ route('product-categories.index') }}" class="btn btn-grocery-secondary">
                                    <i class="bi bi-arrow-left"></i> Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
