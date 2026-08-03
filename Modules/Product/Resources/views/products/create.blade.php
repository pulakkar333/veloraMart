@extends('layouts.app')

@section('title', 'Create Product')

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
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: box-shadow 0.3s ease;
            background: #ffffff;
            margin-bottom: 1.5rem;
        }
        .card:hover {
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
        }

        .card-header-custom {
            background: linear-gradient(135deg, #22c55e, #16a34a);
          
            padding: 1rem 1.5rem;
            border: none;
        }
        .card-header-custom h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }
        .card-header-custom h5 i {
            font-size: 1.3rem;
        }

        .card-header-alt {
            background: linear-gradient(135deg, #f97316, #fb923c);
            border-radius: 20px 20px 0 0 !important;
            padding: 1rem 1.5rem;
            border: none;
        }
        .card-header-alt h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }
        .card-header-alt h5 i {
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

        .form-control,
        .input-group .form-control {
            border-radius: 14px;
            border: 1.5px solid #e5e7eb;
            padding: 0.7rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #fafcfa;
            height: auto;
        }
        .form-control:focus,
        .input-group .form-control:focus {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1);
            background: #ffffff;
        }
        .form-control.is-invalid {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }

        .input-group .btn-outline-primary {
            border-radius: 0 14px 14px 0;
            border: 1.5px solid #e5e7eb;
            border-left: none;
            background: #fafcfa;
            color: #22c55e;
            font-weight: 600;
            padding: 0 1.2rem;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        .input-group .btn-outline-primary:hover {
            background: #22c55e;
            color: #fff;
            border-color: #22c55e;
        }

        .btn-grocery-primary {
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
            font-size: 0.95rem;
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

        /* Dropzone styling */
        .dropzone {
            border: 2px dashed #d1d5db;
            border-radius: 20px;
            background: #fafcfa;
            min-height: 180px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .dropzone:hover {
            border-color: #22c55e;
            background: #f0faf0;
        }
        .dropzone .dz-message {
            font-size: 1.8rem;
            color: #6b7280;
            margin: 0;
            text-align: center;
        }
        .dropzone .dz-message i {
            font-size: 3rem;
            display: block;
            color: #22c55e;
            opacity: 0.5;
            margin-bottom: 0.3rem;
        }
        .dropzone .dz-message span {
            display: block;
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

        .grocery-icon-hint {
            color: #22c55e;
            font-size: 0.8rem;
            margin-left: 0.2rem;
        }

        /* ── Mobile-first responsive tweaks ── */
        @media (max-width: 767.98px) {
            .card-header-custom h5,
            .card-header-alt h5 {
                font-size: 1rem;
            }
            .card-header-custom,
            .card-header-alt {
                padding: 0.75rem 1rem;
            }
            .form-group {
                margin-bottom: 1rem;
            }
            .btn-grocery-primary {
                width: 100%;
                justify-content: center;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }
            .btn-grocery-secondary {
                width: 100%;
                justify-content: center;
            }
            .d-flex.flex-wrap.align-items-center.justify-content-between {
                flex-direction: column;
                align-items: stretch !important;
            }
            .d-flex.flex-wrap.align-items-center.justify-content-between > div:first-child {
                margin-bottom: 0.75rem;
            }
            .breadcrumb {
                font-size: 0.8rem;
                padding: 0.5rem 0;
            }
            .dropzone {
                min-height: 150px;
                padding: 1rem;
            }
            .dropzone .dz-message {
                font-size: 1.4rem;
            }
            .dropzone .dz-message i {
                font-size: 2.2rem;
            }
            .input-group .btn-outline-primary {
                padding: 0 0.8rem;
                font-size: 0.85rem;
            }
            /* stack buttons in input-group on very small screens */
            @media (max-width: 575.98px) {
                .input-group {
                    flex-wrap: wrap;
                }
                .input-group .form-control {
                    flex: 0 0 100%;
                    border-radius: 14px 14px 0 0 !important;
                }
                .input-group .input-group-append {
                    flex: 0 0 100%;
                    margin-top: -1px;
                }
                .input-group .input-group-append .btn {
                    width: 100%;
                    border-radius: 0 0 14px 14px !important;
                    border: 1.5px solid #e5e7eb;
                    border-top: none;
                }
            }
        }

        /* small extra spacing for help icons */
        .form-text.text-muted {
            font-size: 0.8rem;
            margin-top: 0.2rem;
        }

        /* live validation feedback */
        .invalid-feedback {
            display: block;
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 0.25rem;
        }
    </style>
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-fill"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
        <li class="breadcrumb-item active">Add</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid grocery-pattern">
        <form id="product-form" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            <div class="row">
                <div class="col-12">
                    @include('utils.alerts')
                    <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                        <div>
                            <h4 class="mb-0 font-weight-bold" style="color: #1f2937;">
                                <i class="bi bi-plus-circle-fill" style="color: #22c55e;"></i> Add New Product
                            </h4>

                        </div>
                        <button type="submit" class="btn btn-grocery-primary" id="submitBtn">
                            </i> Create Product
                        </button>
                    </div>
                </div>

                {{-- Product Details Card --}}
                <div class="col-12">
                    <div class="card">
                        <div class="card-header-custom">
                            <h5><i class="bi bi-info-circle"></i> Product Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_name">Product Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('product_name') is-invalid @enderror" name="product_name" id="product_name" required value="{{ old('product_name') }}" placeholder=". Organic Avocado">
                                        @error('product_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_code">Code <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('product_code') is-invalid @enderror" name="product_code" id="product_code" required value="{{ old('product_code') }}" placeholder=". AVO-001">
                                        @error('product_code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="category_id">Category <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" id="category_id" required>
                                                <option value="" selected disabled>Select Category</option>
                                                @foreach(\Modules\Product\Entities\Category::all() as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="input-group-append">
                                                <button data-toggle="modal" data-target="#categoryCreateModal" class="btn btn-outline-primary" type="button" title="Add new category">
                                                    <i class="bi bi-plus-lg"></i> Add
                                                </button>
                                            </div>
                                        </div>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="barcode_symbology">Barcode Symbology <span class="text-danger">*</span></label>
                                        <select class="form-control @error('product_barcode_symbology') is-invalid @enderror" name="product_barcode_symbology" id="barcode_symbology" required>
                                            <option value="" selected disabled>Select Symbology</option>
                                            <option value="C128" {{ old('product_barcode_symbology') == 'C128' ? 'selected' : '' }}>Code 128</option>
                                            <option value="C39" {{ old('product_barcode_symbology') == 'C39' ? 'selected' : '' }}>Code 39</option>
                                            <option value="UPCA" {{ old('product_barcode_symbology') == 'UPCA' ? 'selected' : '' }}>UPC-A</option>
                                            <option value="UPCE" {{ old('product_barcode_symbology') == 'UPCE' ? 'selected' : '' }}>UPC-E</option>
                                            <option value="EAN13" {{ old('product_barcode_symbology', 'EAN13') == 'EAN13' ? 'selected' : '' }}>EAN-13</option>
                                            <option value="EAN8" {{ old('product_barcode_symbology') == 'EAN8' ? 'selected' : '' }}>EAN-8</option>
                                        </select>
                                        @error('product_barcode_symbology')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_cost">Cost <span class="text-danger">*</span></label>
                                        <input id="product_cost" type="text" class="form-control @error('product_cost') is-invalid @enderror" name="product_cost" required value="{{ old('product_cost') }}" placeholder="0.00">
                                        @error('product_cost')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_price">Price <span class="text-danger">*</span></label>
                                        <input id="product_price" type="text" class="form-control @error('product_price') is-invalid @enderror" name="product_price" required value="{{ old('product_price') }}" placeholder="0.00">
                                        @error('product_price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_quantity">Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('product_quantity') is-invalid @enderror" name="product_quantity" id="product_quantity" required value="{{ old('product_quantity') }}" min="1" placeholder=". 50">
                                        @error('product_quantity')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_stock_alert">Alert Quantity <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('product_stock_alert') is-invalid @enderror" name="product_stock_alert" id="product_stock_alert" required value="{{ old('product_stock_alert', 0) }}" min="0" max="100" placeholder=". 5">
                                        <small class="form-text text-muted">You'll be notified when stock drops below this number.</small>
                                        @error('product_stock_alert')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="product_order_tax">Tax (%)</label>
                                        <input type="number" class="form-control @error('product_order_tax') is-invalid @enderror" name="product_order_tax" id="product_order_tax" value="{{ old('product_order_tax') }}" min="0" step="0.01" placeholder="0">
                                        @error('product_order_tax')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="product_tax_type">Tax type</label>
                                        <select class="form-control @error('product_tax_type') is-invalid @enderror" name="product_tax_type" id="product_tax_type">
                                            <option value="" {{ old('product_tax_type') == '' ? 'selected' : '' }}>Select Tax Type</option>
                                            <option value="1" {{ old('product_tax_type') == '1' ? 'selected' : '' }}>Exclusive</option>
                                            <option value="2" {{ old('product_tax_type') == '2' ? 'selected' : '' }}>Inclusive</option>
                                        </select>
                                        @error('product_tax_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="product_unit">Unit <span class="text-danger">*</span> <i class="bi bi-question-circle-fill text-info" data-toggle="tooltip" data-placement="top" title="This short text will be placed after Product Quantity."></i></label>
                                        <select class="form-control @error('product_unit') is-invalid @enderror" name="product_unit" id="product_unit" required>
                                            <option value="" selected disabled>Select Unit</option>
                                            @foreach(\Modules\Setting\Entities\Unit::all() as $unit)
                                                <option value="{{ $unit->short_name }}" {{ old('product_unit') == $unit->short_name ? 'selected' : '' }}>{{ $unit->name . ' | ' . $unit->short_name }}</option>
                                            @endforeach
                                        </select>
                                        @error('product_unit')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="product_note">Note</label>
                                <textarea name="product_note" id="product_note" rows="4" class="form-control @error('product_note') is-invalid @enderror" placeholder="Additional details about this product...">{{ old('product_note') }}</textarea>
                                @error('product_note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Product Images Card --}}
                <div class="col-12">
                    <div class="card">
                        <div class="card-header-alt">
                            <h5><i class="bi bi-images"></i> Product Images</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="image">Product Images <i class="bi bi-question-circle-fill text-info" data-toggle="tooltip" data-placement="top" title="Max Files: 3, Max File Size: 1MB, Image Size: 400x400"></i></label>
                                <div class="dropzone d-flex flex-wrap align-items-center justify-content-center" id="document-dropzone">
                                    <div class="dz-message" data-dz-message>
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <span>Drop images here or click to upload</span>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Accepted formats: JPG, JPEG, PNG. Max 3 images.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Create Category Modal -->
    @include('product::includes.category-modal')
@endsection

@section('third_party_scripts')
    <script src="{{ asset('js/dropzone.js') }}"></script>
@endsection

@push('page_scripts')
    <script>
        var uploadedDocumentMap = {}
        Dropzone.options.documentDropzone = {
            url: '{{ route('dropzone.upload') }}',
            maxFilesize: 1,
            acceptedFiles: '.jpg, .jpeg, .png',
            maxFiles: 3,
            addRemoveLinks: true,
            dictRemoveFile: "<i class='bi bi-x-circle text-danger'></i> remove",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            success: function (file, response) {
                $('form').append('<input type="hidden" name="document[]" value="' + response.name + '">');
                uploadedDocumentMap[file.name] = response.name;
            },
            removedfile: function (file) {
                file.previewElement.remove();
                var name = '';
                if (typeof file.file_name !== 'undefined') {
                    name = file.file_name;
                } else {
                    name = uploadedDocumentMap[file.name];
                }
                $.ajax({
                    type: "POST",
                    url: "{{ route('dropzone.delete') }}",
                    data: {
                        '_token': "{{ csrf_token() }}",
                        'file_name': `${name}`
                    },
                });
                $('form').find('input[name="document[]"][value="' + name + '"]').remove();
            },
            init: function () {
                @if(isset($product) && $product->getMedia('images'))
                var files = {!! json_encode($product->getMedia('images')) !!};
                for (var i in files) {
                    var file = files[i];
                    this.options.addedfile.call(this, file);
                    this.options.thumbnail.call(this, file, file.original_url);
                    file.previewElement.classList.add('dz-complete');
                    $('form').append('<input type="hidden" name="document[]" value="' + file.file_name + '">');
                }
                @endif
            }
        }
    </script>

    <script src="{{ asset('js/jquery-mask-money.js') }}"></script>
    <script>
        $(document).ready(function () {
            // Initialize mask money
            $('#product_cost').maskMoney({
                prefix:'{{ settings()->currency->symbol }}',
                thousands:'{{ settings()->currency->thousand_separator }}',
                decimal:'{{ settings()->currency->decimal_separator }}',
            });
            $('#product_price').maskMoney({
                prefix:'{{ settings()->currency->symbol }}',
                thousands:'{{ settings()->currency->thousand_separator }}',
                decimal:'{{ settings()->currency->decimal_separator }}',
            });

            // Unmask before submit
            $('#product-form').submit(function () {
                var product_cost = $('#product_cost').maskMoney('unmasked')[0];
                var product_price = $('#product_price').maskMoney('unmasked')[0];
                $('#product_cost').val(product_cost);
                $('#product_price').val(product_price);
            });

            // Add client-side validation feedback
            // (Bootstrap 4 already does this with .is-invalid classes, but we add live feedback)
            $('form').on('blur', 'input, select, textarea', function () {
                if (this.checkValidity()) {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            // Tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endpush
