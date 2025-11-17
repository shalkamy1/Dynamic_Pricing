@extends('layouts.master')

@section('title', 'Create Product Price - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('products.index') }}">Products</a></li>
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('product_prices.index') }}">Prices</a></li>
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Create Price</li>
@endsection

@section('page-title', 'Create Product Price')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            --shadow-primary: 0 15px 50px rgba(102, 126, 234, 0.2);
            --shadow-hover: 0 20px 70px rgba(102, 126, 234, 0.3);
        }

        .main-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .pricing-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--shadow-primary);
            overflow: hidden;
            border: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .pricing-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-3px);
        }

        .card-header {
            background: var(--primary-gradient);
            padding: 2rem;
            border: none;
            position: relative;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--success-gradient);
        }

        .header-content h1 {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }

        .product-info-banner {
            background: var(--info-gradient);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: none;
            box-shadow: 0 6px 25px rgba(168, 237, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .product-info-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-gradient);
        }

        .product-info-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .product-details h4 {
            margin: 0;
            color: #2d3748;
            font-weight: 700;
            font-size: 1.3rem;
        }

        .product-meta {
            color: #4a5568;
            font-size: 0.9rem;
            margin-top: 0.3rem;
        }

        .product-badge {
            background: white;
            color: #667eea;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .pricing-section {
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fd 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pricing-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0.7;
        }

        .pricing-section:hover {
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        .section-title {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .section-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .section-icon.pricing { background: var(--success-gradient); }
        .section-icon.strategy { background: var(--primary-gradient); }
        .section-icon.timing { background: var(--warning-gradient); }

        .form-floating {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-floating .form-control {
            background: linear-gradient(145deg, #fafbfc, #ffffff);
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.2rem 1rem 0.6rem 1rem;
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }

        .form-floating .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.12);
            background: white;
            transform: translateY(-1px);
        }

        .form-floating .form-control:hover:not(:focus) {
            border-color: #94a3d3;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .form-floating label {
            padding: 1.2rem 1rem 0.6rem 1rem;
            font-weight: 600;
            color: #4a5568;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .currency-input {
            position: relative;
        }

        .currency-symbol {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            font-weight: bold;
            color: #667eea;
            z-index: 10;
            font-size: 1.2rem;
        }

        .currency-input .form-control {
            padding-left: 2.5rem;
        }

        .price-calculator {
            background: var(--primary-gradient);
            border-radius: 16px;
            padding: 1.5rem;
            color: white;
            margin: 1.5rem 0;
            box-shadow: 0 8px 30px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .price-calculator::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .calculator-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .calc-item {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 1rem;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .calc-label {
            font-size: 0.8rem;
            opacity: 0.9;
            margin-bottom: 0.3rem;
        }

        .calc-value {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 0.9rem 2rem;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.5);
        }

        .btn-secondary {
            background: linear-gradient(145deg, #f8f9fa, #e9ecef);
            border: 2px solid #dee2e6;
            color: #495057;
            border-radius: 12px;
            padding: 0.9rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-secondary:hover {
            background: #e9ecef;
            border-color: #adb5bd;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .required-mark {
            color: #e53e3e;
            margin-left: 4px;
            font-weight: bold;
        }

        .help-text {
            font-size: 0.8rem;
            color: #718096;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
        }

        .help-icon {
            color: #667eea;
            margin-right: 0.5rem;
            font-size: 0.9rem;
        }

        .action-bar {
            background: linear-gradient(145deg, #f8f9fd, #ffffff);
            border-radius: 16px;
            padding: 1.5rem;
            margin-top: 2rem;
            border: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-info {
            display: flex;
            align-items: center;
            color: #718096;
            font-size: 0.9rem;
        }

        .info-icon {
            color: #667eea;
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }

        .price-type-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-left: 0.5rem;
        }

        .price-type-regular { background: #e6fffa; color: #38b2ac; }
        .price-type-sale { background: #fed7d7; color: #e53e3e; }
        .price-type-promotional { background: #fbb6ce; color: #d53f8c; }
        .price-type-clearance { background: #feebc8; color: #dd6b20; }

        @media (max-width: 768px) {
            .pricing-section {
                padding: 1.5rem;
                margin-bottom: 1rem;
            }

            .action-bar {
                flex-direction: column;
                gap: 1rem;
            }

            .product-info-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .pulse-effect {
            animation: pulse 0.6s ease-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
    </style>
@endpush

@section('content')
    <div class="main-container">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="pricing-card fade-in">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="header-content">
                                    <h1>Create Product Price</h1>
                                    <p class="header-subtitle mb-0">Set pricing strategy and manage price changes</p>
                                </div>
                                <a href="{{ route('product_prices.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Prices
                                </a>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <!-- Product Information Banner -->
                            <div class="product-info-banner fade-in" style="animation-delay: 0.1s;">
                                <div class="product-info-content">
                                    <div class="product-details">
                                        <h4 id="selectedProductName">
                                            @if(request('product_id'))
                                                Product ID: {{ request('product_id') }}
                                            @else
                                                Select a Product
                                            @endif
                                        </h4>
                                        <div class="product-meta" id="selectedProductMeta">
                                            <span id="productSku">SKU: Not selected</span> •
                                            <span id="productCategory">Category: Not selected</span>
                                        </div>
                                    </div>
                                    <div class="product-badge" id="productStatus">
                                        Ready for Pricing
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('product_prices.store') }}" method="POST" id="pricingForm">
                                @csrf

                                <!-- Product & Price Information -->
                                <div class="pricing-section fade-in" style="animation-delay: 0.2s;">
                                    <div class="section-title">
                                        <div class="section-icon pricing">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 font-weight-bold">Price Information</h5>
                                            <small class="text-muted">Set the primary pricing details</small>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="hidden"
                                                       class="form-control @error('product_id') is-invalid @enderror"
                                                       id="product_id"
                                                       name="product_id"
                                                       value="{{ old('product_id', request('product_id')) }}"
                                                       placeholder="Enter product ID"
                                                       required
                                                >

                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <select class="form-control @error('currency') is-invalid @enderror"
                                                        id="currency"
                                                        name="currency"
                                                        required>
                                                    <option value="">Choose currency...</option>
                                                    <option value="USD" {{ old('currency', 'USD') == 'USD' ? 'selected' : '' }}>🇺🇸 USD - US Dollar</option>
                                                    <option value="EUR" {{ old('currency') == 'EUR' ? 'selected' : '' }}>🇪🇺 EUR - Euro</option>
                                                    <option value="GBP" {{ old('currency') == 'GBP' ? 'selected' : '' }}>🇬🇧 GBP - British Pound</option>
                                                    <option value="EGP" {{ old('currency') == 'EGP' ? 'selected' : '' }}>🇪🇬 EGP - Egyptian Pound</option>
                                                </select>
                                                <label for="currency">
                                                    Currency<span class="required-mark">*</span>
                                                </label>
                                                @error('currency')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="currency-input">
                                                <div class="currency-symbol" id="currencySymbol">$</div>
                                                <div class="form-floating">
                                                    <input type="number"
                                                           step="0.01"
                                                           class="form-control @error('price') is-invalid @enderror"
                                                           id="price"
                                                           name="price"
                                                           value="{{ old('price') }}"
                                                           placeholder="0.00"
                                                           required>
                                                    <label for="price">
                                                        Current Price<span class="required-mark">*</span>
                                                    </label>
                                                </div>
                                                @error('price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-money-bill-wave help-icon"></i>
                                                    The active selling price for customers
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="currency-input">
                                                <div class="currency-symbol" id="originalCurrencySymbol">$</div>
                                                <div class="form-floating">
                                                    <input type="number"
                                                           step="0.01"
                                                           class="form-control @error('original_price') is-invalid @enderror"
                                                           id="original_price"
                                                           name="original_price"
                                                           value="{{ old('original_price') }}"
                                                           placeholder="0.00">
                                                    <label for="original_price">Original Price (MSRP)</label>
                                                </div>
                                                @error('original_price')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-tag help-icon"></i>
                                                    Manufacturer's suggested retail price
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Price Calculator -->
                                    <div class="price-calculator d-none" id="priceCalculator">
                                        <h6 class="mb-3">
                                            <i class="fas fa-calculator me-2"></i>Price Analysis
                                        </h6>
                                        <div class="calculator-grid">
                                            <div class="calc-item">
                                                <div class="calc-label">Discount Amount</div>
                                                <div class="calc-value" id="discountAmount">-</div>
                                            </div>
                                            <div class="calc-item">
                                                <div class="calc-label">Discount %</div>
                                                <div class="calc-value" id="discountPercent">-</div>
                                            </div>
                                            <div class="calc-item">
                                                <div class="calc-label">Customer Savings</div>
                                                <div class="calc-value" id="customerSavings">-</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing Strategy -->
                                <div class="pricing-section fade-in" style="animation-delay: 0.3s;">
                                    <div class="section-title">
                                        <div class="section-icon strategy">
                                            <i class="fas fa-chart-line"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 font-weight-bold">Pricing Strategy</h5>
                                            <small class="text-muted">Configure pricing approach and type</small>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <select class="form-control @error('price_type') is-invalid @enderror"
                                                        id="price_type"
                                                        name="price_type">
                                                    <option value="">Choose price type...</option>
                                                    <option value="regular" {{ old('price_type') == 'regular' ? 'selected' : '' }}>🏷️ Regular Price</option>
                                                    <option value="sale" {{ old('price_type') == 'sale' ? 'selected' : '' }}>🔥 Sale Price</option>
                                                    <option value="promotional" {{ old('price_type') == 'promotional' ? 'selected' : '' }}>⚡ Promotional</option>
                                                    <option value="clearance" {{ old('price_type') == 'clearance' ? 'selected' : '' }}>🏃 Clearance</option>
                                                </select>
                                                <label for="price_type">Price Type</label>
                                                @error('price_type')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-tags help-icon"></i>
                                                    Classification of this pricing strategy
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="number"
                                                       step="0.01"
                                                       class="form-control @error('margin_percent') is-invalid @enderror"
                                                       id="margin_percent"
                                                       name="margin_percent"
                                                       value="{{ old('margin_percent') }}"
                                                       placeholder="0.00">
                                                <label for="margin_percent">Target Margin %</label>
                                                @error('margin_percent')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-percentage help-icon"></i>
                                                    Expected profit margin for this price
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Effective Period -->
                                <div class="pricing-section fade-in" style="animation-delay: 0.4s;">
                                    <div class="section-title">
                                        <div class="section-icon timing">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 font-weight-bold">Effective Period</h5>
                                            <small class="text-muted">Set when this pricing should be active</small>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="datetime-local"
                                                       class="form-control @error('effective_from') is-invalid @enderror"
                                                       id="effective_from"
                                                       name="effective_from"
                                                       value="{{ old('effective_from') }}">
                                                <label for="effective_from">Effective From</label>
                                                @error('effective_from')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-play help-icon"></i>
                                                    When this price becomes active
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-floating">
                                                <input type="datetime-local"
                                                       class="form-control @error('effective_to') is-invalid @enderror"
                                                       id="effective_to"
                                                       name="effective_to"
                                                       value="{{ old('effective_to') }}">
                                                <label for="effective_to">Effective To</label>
                                                @error('effective_to')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="help-text">
                                                    <i class="fas fa-stop help-icon"></i>
                                                    When this price expires (optional)
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-floating">
                                        <textarea class="form-control @error('reason_for_change') is-invalid @enderror"
                                                  id="reason_for_change"
                                                  name="reason_for_change"
                                                  style="height: 100px"
                                                  placeholder="Enter reason for price change">{{ old('reason_for_change') }}</textarea>
                                        <label for="reason_for_change">Reason for Change</label>
                                        @error('reason_for_change')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="help-text">
                                            <i class="fas fa-edit help-icon"></i>
                                            Document why this price change is being made for audit purposes
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Bar -->
                                <div class="action-bar">
                                    <div class="form-info">
                                        <i class="fas fa-shield-alt info-icon"></i>
                                        <div>
                                            <small class="d-block">Secure pricing management</small>
                                            <small class="text-muted">All changes are logged and tracked</small>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <a href="{{ route('product_prices.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Cancel
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-plus me-2"></i>Create Price
                                            <span class="spinner-border spinner-border-sm ms-2 d-none" id="submitSpinner"></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Currency symbol mapping
            const currencySymbols = {
                'USD': ',
                'EUR': '€',
                'GBP': '£',
                'EGP': 'E£'
            };

            // Elements
            const form = document.getElementById('pricingForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitSpinner = document.getElementById('submitSpinner');
            const currencySelect = document.getElementById('currency');
            const currencySymbol = document.getElementById('currencySymbol');
            const originalCurrencySymbol = document.getElementById('originalCurrencySymbol');
            const priceInput = document.getElementById('price');
            const originalPriceInput = document.getElementById('original_price');
            const priceCalculator = document.getElementById('priceCalculator');
            const priceTypeSelect = document.getElementById('price_type');
            const productIdInput = document.getElementById('product_id');

            // Update currency symbols
            function updateCurrencySymbols() {
                const selectedCurrency = currencySelect.value;
                const symbol = currencySymbols[selectedCurrency] || ';

                if (currencySymbol) currencySymbol.textContent = symbol;
                if (originalCurrencySymbol) originalCurrencySymbol.textContent = symbol;
            }

            currencySelect.addEventListener('change', function() {
                updateCurrencySymbols();
                calculatePriceAnalysis();
                this.closest('.pricing-section').classList.add('pulse-effect');
                setTimeout(() => {
                    this.closest('.pricing-section').classList.remove('pulse-effect');
                }, 600);
            });

            // Price analysis calculator
            function calculatePriceAnalysis() {
                const currentPrice = parseFloat(priceInput.value) || 0;
                const originalPrice = parseFloat(originalPriceInput.value) || 0;
                const currency = currencySelect.value;
                const symbol = currencySymbols[currency] || ';

                if (currentPrice > 0 && originalPrice > 0 && currentPrice !== originalPrice) {
                    const discountAmount = originalPrice - currentPrice;
                    const discountPercent = ((discountAmount / originalPrice) * 100);

                    document.getElementById('discountAmount').textContent =
                        `${symbol}${Math.abs(discountAmount).toFixed(2)}`;
                    document.getElementById('discountPercent').textContent =
                        `${Math.abs(discountPercent).toFixed(1)}%`;
                    document.getElementById('customerSavings').textContent =
                        discountAmount > 0 ? `${symbol}${discountAmount.toFixed(2)} saved` :
                            `${symbol}${Math.abs(discountAmount).toFixed(2)} increase`;

                    priceCalculator.classList.remove('d-none');
                    priceCalculator.classList.add('fade-in');
                } else {
                    priceCalculator.classList.add('d-none');
                }
            }

            // Real-time price calculation
            [priceInput, originalPriceInput].forEach(input => {
                if (input) {
                    input.addEventListener('input', calculatePriceAnalysis);
                    input.addEventListener('blur', function() {
                        if (this.value && !isNaN(this.value)) {
                            this.value = parseFloat(this.value).toFixed(2);
                        }
                    });
                }
            });

            // Price type indicator
            function updatePriceTypeIndicator() {
                const selectedType = priceTypeSelect.value;
                const existingIndicator = document.querySelector('.price-type-indicator');

                if (existingIndicator) {
                    existingIndicator.remove();
                }

                if (selectedType) {
                    const indicator = document.createElement('span');
                    indicator.className = `price-type-indicator price-type-${selectedType}`;
                    indicator.textContent = selectedType.charAt(0).toUpperCase() + selectedType.slice(1);
                    priceTypeSelect.closest('.form-floating').appendChild(indicator);
                }
            }

            priceTypeSelect.addEventListener('change', updatePriceTypeIndicator);

            // Date validation
            function validateDates() {
                const effectiveFrom = document.getElementById('effective_from');
                const effectiveTo = document.getElementById('effective_to');

                if (effectiveFrom.value && effectiveTo.value) {
                    const fromDate = new Date(effectiveFrom.value);
                    const toDate = new Date(effectiveTo.value);

                    if (toDate <= fromDate) {
                        effectiveTo.setCustomValidity('End date must be after start date');
                        return false;
                    } else {
                        effectiveTo.setCustomValidity('');
                        return true;
                    }
                }
                return true;
            }

            document.getElementById('effective_from').addEventListener('change', validateDates);
            document.getElementById('effective_to').addEventListener('change', validateDates);

            // Auto-set current date/time for effective_from if empty
            const effectiveFromInput = document.getElementById('effective_from');
            if (effectiveFromInput && !effectiveFromInput.value) {
                const now = new Date();
                now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
                effectiveFromInput.value = now.toISOString().slice(0, 16);
            }

            // Product validation (simulate API call)
            if (productIdInput) {
                let validationTimeout;

                productIdInput.addEventListener('input', function() {
                    clearTimeout(validationTimeout);
                    const productId = this.value.trim();

                    if (productId) {
                        validationTimeout = setTimeout(() => {
                            // Simulate product lookup
                            validateProduct(productId);
                        }, 800);
                    } else {
                        resetProductInfo();
                    }
                });

                function validateProduct(productId) {
                    // Simulate API call - replace with actual implementation
                    const mockProducts = {
                        '1': { name: 'iPhone 15 Pro', sku: 'IPH15P-256', category: 'Electronics', status: 'active' },
                        '2': { name: 'Samsung Galaxy S24', sku: 'SGS24-128', category: 'Electronics', status: 'active' },
                        '3': { name: 'MacBook Air M3', sku: 'MBA-M3-256', category: 'Electronics', status: 'active' }
                    };

                    const product = mockProducts[productId];

                    if (product) {
                        updateProductInfo(product);
                        productIdInput.style.borderColor = '#28a745';
                        productIdInput.style.boxShadow = '0 0 0 3px rgba(40, 167, 69, 0.15)';
                    } else {
                        resetProductInfo();
                        productIdInput.style.borderColor = '#dc3545';
                        productIdInput.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.15)';
                    }
                }

                function updateProductInfo(product) {
                    document.getElementById('selectedProductName').textContent = product.name;
                    document.getElementById('productSku').textContent = `SKU: ${product.sku}`;
                    document.getElementById('productCategory').textContent = `Category: ${product.category}`;
                    document.getElementById('productStatus').textContent = product.status === 'active' ? 'Active Product' : 'Inactive Product';
                }

                function resetProductInfo() {
                    document.getElementById('selectedProductName').textContent = 'Select a Product';
                    document.getElementById('productSku').textContent = 'SKU: Not selected';
                    document.getElementById('productCategory').textContent = 'Category: Not selected';
                    document.getElementById('productStatus').textContent = 'Ready for Pricing';
                }
            }

            // Form submission with SweetAlert
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                if (!validateDates()) {
                    Swal.fire({
                        title: 'Invalid Dates',
                        text: 'Please check that the effective dates are valid.',
                        icon: 'error',
                        confirmButtonColor: '#667eea'
                    });
                    return;
                }

                // Show loading state
                submitBtn.disabled = true;
                submitSpinner.classList.remove('d-none');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Price...';

                // Simulate form submission
                const formData = new FormData(form);
                const productId = formData.get('product_id');
                const price = formData.get('price');
                const currency = formData.get('currency');
                const symbol = currencySymbols[currency] || ';

                setTimeout(() => {
                    Swal.fire({
                        title: '✅ Price Added Successfully!',
                        html: `<p>Price <strong>${symbol}${price}</strong> has been set for the product!</p><p>What would you like to do next?</p>`,
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: '📦 View Product',
                        cancelButtonText: '🏠 Go to Dashboard',
                        confirmButtonColor: '#667eea',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true,
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        customClass: {
                            popup: 'swal-custom-popup',
                            title: 'swal-custom-title',
                            confirmButton: 'swal-custom-confirm',
                            cancelButton: 'swal-custom-cancel'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Redirect to product details/edit page
                            window.location.href = `{{ route('products.index') }}?highlight=${productId}`;
                        } else {
                            // Redirect to dashboard
                            window.location.href = "{{ route('dashboard') }}";
                        }
                    });

                    // Reset button state
                    submitBtn.disabled = false;
                    submitSpinner.classList.add('d-none');
                    submitBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Create Price';
                }, 1500);

                // In a real implementation, replace with actual form submission:
                /*
                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const price = data.price.price;
                        const currency = data.price.currency;
                        const symbol = currencySymbols[currency] || ';

                        Swal.fire({
                            title: '✅ Price Added Successfully!',
                            html: `<p>Price <strong>${symbol}${price}</strong> has been set for the product!</p><p>What would you like to do next?</p>`,
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: '📦 View Product',
                            cancelButtonText: '🏠 Go to Dashboard',
                            confirmButtonColor: '#667eea',
                            cancelButtonColor: '#6c757d',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = `{{ route('products.show', '$product->id') }}/${data.price.product_id}`;
                            } else {
                                window.location.href = "{{ route('dashboard') }}";
                            }
                        });
                    }
                })
                .catch(error => {
                    Swal.fire('Error!', 'Something went wrong. Please try again.', 'error');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitSpinner.classList.add('d-none');
                    submitBtn.innerHTML = '<i class="fas fa-plus me-2"></i>Create Price';
                });
                */
            });

            // Enhanced field interactions
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('focus', function() {
                    this.closest('.pricing-section').style.borderColor = '#667eea';
                    this.closest('.pricing-section').style.boxShadow = '0 10px 35px rgba(102, 126, 234, 0.15)';
                });

                input.addEventListener('blur', function() {
                    this.closest('.pricing-section').style.borderColor = '#e2e8f0';
                    this.closest('.pricing-section').style.boxShadow = '0 15px 50px rgba(0,0,0,0.1)';
                });

                if (input.value.trim() !== '') {
                    input.classList.add('filled');
                }

                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.classList.add('filled');
                    } else {
                        this.classList.remove('filled');
                    }

                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    }
                });
            });

            // Auto-focus first input
            setTimeout(() => {
                const firstInput = document.getElementById('product_id');
                if (firstInput && !firstInput.value) firstInput.focus();
            }, 300);

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    form.submit();
                }

                if (e.key === 'Escape') {
                    const hasChanges = Array.from(form.elements).some(el =>
                        el.value !== (el.defaultValue || '')
                    );

                    if (!hasChanges || confirm('Are you sure you want to cancel? Any unsaved changes will be lost.')) {
                        window.location.href = "{{ route('product_prices.index') }}";
                    }
                }
            });

            // Smart suggestions for reason field
            const reasonTextarea = document.getElementById('reason_for_change');
            if (reasonTextarea) {
                const suggestions = [
                    'Market competition adjustment',
                    'Seasonal pricing update',
                    'Cost increase from supplier',
                    'Promotional campaign pricing',
                    'Inventory clearance sale',
                    'New product launch pricing',
                    'Customer demand analysis adjustment'
                ];

                reasonTextarea.addEventListener('focus', function() {
                    if (!this.value.trim()) {
                        this.placeholder = 'e.g., ' + suggestions[Math.floor(Math.random() * suggestions.length)];
                    }
                });
            }

            // Initialize everything
            updateCurrencySymbols();
            calculatePriceAnalysis();
            updatePriceTypeIndicator();

            // Initialize tooltips
            const tooltipElements = document.querySelectorAll('[title]');
            tooltipElements.forEach(el => {
                new bootstrap.Tooltip(el, {
                    placement: 'top',
                    trigger: 'hover'
                });
            });
        });

        // Additional CSS for enhanced styling
        const additionalCSS = `
            .swal-custom-popup {
                border-radius: 20px !important;
                box-shadow: 0 25px 80px rgba(0,0,0,0.3) !important;
            }

            .swal-custom-title {
                font-size: 1.6rem !important;
                font-weight: 700 !important;
                background: linear-gradient(135deg, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .swal-custom-confirm {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
                border-radius: 12px !important;
                padding: 0.8rem 1.8rem !important;
                font-weight: 600 !important;
                font-size: 1rem !important;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                transition: all 0.3s ease !important;
            }

            .swal-custom-confirm:hover {
                transform: translateY(-2px) !important;
                box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4) !important;
            }

            .swal-custom-cancel {
                background: #f8f9fa !important;
                color: #6c757d !important;
                border: 2px solid #dee2e6 !important;
                border-radius: 12px !important;
                padding: 0.8rem 1.8rem !important;
                font-weight: 600 !important;
                font-size: 1rem !important;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                transition: all 0.3s ease !important;
            }

            .swal-custom-cancel:hover {
                background: #e9ecef !important;
                transform: translateY(-1px) !important;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
            }

            .form-control.filled {
                background: white !important;
                border-color: #28a745 !important;
                box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.1) !important;
            }

            .form-control:invalid:not(:focus) {
                border-color: #dc3545 !important;
                box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
                animation: shake 0.5s ease-in-out;
            }

            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }

            @keyframes slideInUp {
                from {
                    opacity: 0;
                    transform: translateY(50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .pricing-section {
                animation: slideInUp 0.6s ease-out;
            }

            .price-type-indicator {
                position: absolute;
                right: 1rem;
                top: 50%;
                transform: translateY(-50%);
                z-index: 10;
            }

            .currency-input:hover .currency-symbol {
                color: #5a67d8;
                transform: translateY(-50%) scale(1.1);
            }

            .btn-primary:disabled {
                background: linear-gradient(45deg, #6c757d, #868e96) !important;
                cursor: not-allowed;
                transform: none !important;
                box-shadow: none !important;
            }

            .product-info-banner:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 30px rgba(168, 237, 234, 0.4);
            }

            .section-icon:hover {
                transform: scale(1.05);
            }

            /* Floating labels enhancement */
            .form-floating .form-control:focus + label,
            .form-floating .form-control:not(:placeholder-shown) + label {
                opacity: 0.8;
                transform: scale(0.85) translateY(-0.5rem) translateX(0.15rem);
            }

            /* Custom scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }

            ::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 4px;
            }

            ::-webkit-scrollbar-thumb {
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 4px;
            }

            ::-webkit-scrollbar-thumb:hover {
                background: linear-gradient(135deg, #5a67d8, #6b46c1);
            }
        `;

        const styleElement = document.createElement('style');
        styleElement.textContent = additionalCSS;
        document.head.appendChild(styleElement);
    </script>
@endpush
