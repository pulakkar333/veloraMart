@extends('layouts.app')

@section('title', 'POS')

@section('third_party_stylesheets')
    {{-- Additional fonts or icons if needed --}}
@endsection

@section('breadcrumb')
    <ol class="breadcrumb border-0 m-0">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active">POS</li>
    </ol>
@endsection

@section('content')
    <div class="container-fluid py-3">
        <div class="row">
            <div class="col-12">
                @include('utils.alerts')
            </div>
            <div class="col-lg-7 pr-lg-3">
                <livewire:search-product/>
                <livewire:pos.product-list :categories="$product_categories"/>
            </div>
            <div class="col-lg-5 pl-lg-3">
                <livewire:pos.checkout :cart-instance="'sale'" :customers="$customers"/>
            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    <script src="{{ asset('js/jquery-mask-money.js') }}"></script>
    <script>
        $(document).ready(function () {
            window.addEventListener('showCheckoutModal', event => {
                $('#checkoutModal').modal('show');

                $('#paid_amount').maskMoney({
                    prefix:'{{ settings()->currency->symbol }}',
                    thousands:'{{ settings()->currency->thousand_separator }}',
                    decimal:'{{ settings()->currency->decimal_separator }}',
                    allowZero: false,
                });

                $('#total_amount').maskMoney({
                    prefix:'{{ settings()->currency->symbol }}',
                    thousands:'{{ settings()->currency->thousand_separator }}',
                    decimal:'{{ settings()->currency->decimal_separator }}',
                    allowZero: true,
                });

                $('#paid_amount').maskMoney('mask');
                $('#total_amount').maskMoney('mask');

                $('#checkout-form').submit(function () {
                    var paid_amount = $('#paid_amount').maskMoney('unmasked')[0];
                    $('#paid_amount').val(paid_amount);
                    var total_amount = $('#total_amount').maskMoney('unmasked')[0];
                    $('#total_amount').val(total_amount);
                });
            });
        });
    </script>
@endpush

{{-- Global custom styles for the whole POS --}}
<style>
    /* ─── Modern POS Theme ─── */
    .container-fluid {
        background: #f6f9fc;
        min-height: 100vh;
    }
    .card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.04);
        transition: box-shadow 0.2s;
    }
    .card:hover {
        box-shadow: 0 12px 40px rgba(0,0,0,0.06);
    }
    .btn-pill {
        border-radius: 50px;
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    .btn-primary {
        background: #22c55e;
        border-color: #22c55e;
    }
    .btn-primary:hover {
        background: #16a34a;
        border-color: #16a34a;
    }
    .btn-danger {
        background: #ef4444;
        border-color: #ef4444;
    }
    .btn-danger:hover {
        background: #dc2626;
        border-color: #dc2626;
    }
    .text-success {
        color: #22c55e !important;
    }
    .badge-success {
        background: #dcfce7;
        color: #16a34a;
    }
</style>
