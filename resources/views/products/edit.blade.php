@extends('layouts.master')

@section('title', 'Edit Product - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('products.index') }}">Products</a></li>
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Edit</li>
@endsection

@section('page-title', 'Edit Product')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --shadow-primary: 0 10px 40px rgba(102, 126, 234, 0.2);
            --shadow-hover: 0 15px 60px rgba(102, 126, 234, 0.3);
        }

        .main-container {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .product-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--shadow-primary);
            overflow: hidden;
            border: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover {
            box-shadow: var(--shadow-hover);
            transform: translateY(-5px);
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
            background: var(--secondary-gradient);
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

        .form-section {
            background: linear-gradient(145degබ:1deg, #ffffff 0%, #f8f9fd 100%);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .form-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0.7;
        }

        .form-section:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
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

        .section-icon.basic { background: var(--primary-gradient); }
        .section-icon.pricing { background: var(--success-gradient); }
        .section-icon.physical { background: var(--secondary-gradient); }
        .section-icon.additional { background: var(--warning-gradient); }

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

        .required-asterisk {
            color: #e53e3e;
            margin-left: 4px;
            font-weight: bold;
        }

        .input-help {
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

        .progress-tracker {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
            padding: 1rem;
            background: rgba(255,255,255,0.9);
            border-radius: 16px;
            backdrop-filter: blur(10px);
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            flex: 1;
            max-width: 200px;
        }

        .progress-step:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 20px;
            left: 70%;
            right: -30%;
            height: 3px;
            background: #e2e8f0;
            border-radius: 2px;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #718096;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            z-index: 2;
            position: relative;
        }

        .progress-step.active .step-circle {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .step-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #4a5568;
            text-align: center;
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

        .input-group-text {
            background: var(--primary-gradient);
            color: white;
            border: none;
            border-radius: 12px 0 0 12px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .progress-tracker {
                display: none;
            }

            .form-section {
                padding: 1.5rem;
                margin-bottom: 1rem;
            }

            .action-bar {
                flex-direction: column;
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
    </style>
@endpush

@section('content')
    <div class="main-container">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="product-card fade-in">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="header-content">
                                    <h1>Edit Product</h1>
                                    <p class="header-subtitle mb-0">Update product details and information</p>
                                </div>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Products
                                </a>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <!-- Progress Tracker -->
{{--                            <div class="progress-tracker">--}}
{{--                                <div class="progress-step active">--}}
{{--                                    <div class="step-circle">1</div>--}}
{{--                                    <div class="step-label">Basic Info</div>--}}
{{--                                </div>--}}
{{--                                <div class="progress-step">--}}
{{--                                    <div class="step-circle">2</div>--}}
{{--                                    <div class="step-label">Pricing</div>--}}
{{--                                </div>--}}
{{--                                <div class="progress-step">--}}
{{--                                    <div class="step-circle">3</div>--}}
{{--                                    <div class="step-label">Physical</div>--}}
{{--                                </div>--}}
{{--                                <div class="progress-step">--}}
{{--                                    <div class="step-circle">4</div>--}}
{{--                                    <div class="step-label">Additional</div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="p-4">
                                <form action="{{ route('products.update', $product->id) }}" method="POST" id="productForm">
                                    @csrf
                                    @method("PATCH")

                                    <!-- Basic Information -->
                                    <div class="form-section fade-in" style="animation-delay: 0.1s;">
                                        <div class="section-title">
                                            <div class="section-icon basic">
                                                <i class="fas fa-info-circle"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold">Basic Information</h5>
                                                <small class="text-muted">Essential product details and identification</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           class="form-control @error('product_name') is-invalid @enderror"
                                                           id="product_name"
                                                           name="product_name"
                                                           value="{{ old('product_name', $product->product_name ?? '') }}"
                                                           placeholder="Enter product name"
                                                           wsp
                                                           required>
                                                    <label for="product_name">
                                                        Product Name<span class="required-asterisk">*</span>
                                                    </label>
                                                    @error('product_name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-lightbulb help-icon"></i>
                                                        Choose a clear, descriptive name for your product
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           class="form-control @error('sku') is-invalid @enderror"
                                                           id="sku"
                                                           name="sku"
                                                           value="{{ old('sku', $product->sku ?? '') }}"
                                                           placeholder="Enter SKU"
                                                           required>
                                                    <label for="sku">
                                                        SKU<span class="required-asterisk">*</span>
                                                    </label>
                                                    @error('sku')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-barcode help-icon"></i>
                                                        Unique identifier for inventory tracking
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           class="form-control @error('brand') is-invalid @enderror"
                                                           id="brand"
                                                           name="brand"
                                                           value="{{ old('brand', $product->brand ?? '') }}"
                                                           placeholder="Enter brand name">
                                                    <label for="brand">Brand</label>
                                                    @error('brand')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-copyright help-icon"></i>
                                                        Manufacturer or brand name
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select class="form-control @error('category_id') is-invalid @enderror"
                                                            id="category_id"
                                                            name="category_id">
                                                        <option value="">Choose category...</option>
                                                        @if(isset($categories) && count($categories) > 0)
                                                            @foreach($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        @else
                                                            <option value="">No categories available</option>
                                                        @endif
                                                    </select>
                                                    <label for="category_id">Category</label>
                                                    @error('category_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-floating">
                                            <textarea class="form-control @error('description') is-invalid @enderror"
                                                      id="description"
                                                      name="description"
                                                      style="height: 120px"
                                                      placeholder="Enter product description">{{ old('description', $product->description ?? '') }}</textarea>
                                            <label for="description">Product Description</label>
                                            @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="input-help">
                                                <i class="fas fa-align-left help-icon"></i>
                                                Provide detailed information to help customers make informed decisions
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pricing Information -->
                                    <div class="form-section fade-in" style="animation-delay: 0.2s;">
                                        <div class="section-title">
                                            <div class="section-icon pricing">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold">Pricing & Margins</h5>
                                                <small class="text-muted">Set costs and profit margins</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-dollar-sign"></i>
                                                    </span>
                                                    <div class="form-floating flex-fill">
                                                        <input type="number"
                                                               step="0.01"
                                                               class="form-control @error('cost_price') is-invalid @enderror"
                                                               id="cost_price"
                                                               name="cost_price"
                                                               value="{{ old('cost_price', $product->cost_price ?? '') }}"
                                                               placeholder="0.00"
                                                               required>
                                                        <label for="cost_price">Cost Price<span class="required-asterisk">*</span></label>
                                                    </div>
                                                </div>
                                                <div class="input-help">
                                                    <i class="fas fa-receipt help-icon"></i>
                                                    Your cost to acquire this item
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-percentage"></i>
                                                    </span>
                                                    <div class="form-floating flex-fill">
                                                        <input type="number"
                                                               step="0.01"
                                                               class="form-control @error('min_margin_percent') is-invalid @enderror"
                                                               id="min_margin_percent"
                                                               name="min_margin_percent"
                                                               value="{{ old('min_margin_percent', $product->min_margin_percent ?? '') }}"
                                                               placeholder="0.00">
                                                        <label for="min_margin_percent">Min Margin %</label>
                                                    </div>
                                                </div>
                                                <div class="input-help">
                                                    <i class="fas fa-arrow-down help-icon"></i>
                                                    Minimum acceptable profit margin
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-bullseye"></i>
                                                    </span>
                                                    <div class="form-floating flex-fill">
                                                        <input type="number"
                                                               step="0.01"
                                                               class="form-control @error('target_margin_percent') is-invalid @enderror"
                                                               id="target_margin_percent"
                                                               name="target_margin_percent"
                                                               value="{{ old('target_margin_percent', $product->target_margin_percent ?? '') }}"
                                                               placeholder="0.00">
                                                        <label for="target_margin_percent">Target Margin %</label>
                                                    </div>
                                                </div>
                                                <div class="input-help">
                                                    <i class="fas fa-chart-line help-icon"></i>
                                                    Ideal profit margin to achieve
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert alert-info d-none" id="pricePreview" style="background: var(--success-gradient); border: none; color: white; border-radius: 12px;">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-calculator me-3 fs-4"></i>
                                                <div>
                                                    <strong>Price Calculations:</strong>
                                                    <div id="priceCalculations" class="mt-2"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="input-group mb-3">
                                            <span class="input-group-text">
                                                <i class="fas fa-dollar-sign"></i>
                                            </span>
                                            <div class="form-floating flex-fill">
                                                <input type="number"
                                                       step="0.01"
                                                       class="form-control @error('price') is-invalid @enderror"
                                                       id="price"
                                                       name="price"
                                                       value="{{ old('price', optional($product->productprice)->price ?? '') }}"
                                                       placeholder="0.00">
                                                <label for="price">Price</label>
                                            </div>
                                        </div>
                                        <div class="input-help">
                                            <i class="fas fa-tag help-icon"></i>
                                            Final selling price for the product
                                        </div>
                                        @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Physical Properties -->
                                    <div class="form-section fade-in" style="animation-delay: 0.3s;">
                                        <div class="section-title">
                                            <div class="section-icon physical">
                                                <i class="fas fa-cube"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold">Physical Properties</h5>
                                                <small class="text-muted">Size, weight, and shipping details</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-weight-hanging"></i>
                                                    </span>
                                                    <div class="form-floating flex-fill">
                                                        <input type="number"
                                                               step="0.01"
                                                               class="form-control @error('weight_kg') is-invalid @enderror"
                                                               id="weight_kg"
                                                               name="weight_kg"
                                                               value="{{ old('weight_kg', $product->weight_kg ?? '') }}"
                                                               placeholder="0.00">
                                                        <label for="weight_kg">Weight (kg)</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="input-group mb-3">
                                                    <span class="input-group-text">
                                                        <i class="fas fa-ruler-combined"></i>
                                                    </span>
                                                    <div class="form-floating flex-fill">
                                                        <input type="text"
                                                               class="form-control @error('dimensions_cm') is-invalid @enderror"
                                                               id="dimensions_cm"
                                                               name="dimensions_cm"
                                                               value="{{ old('dimensions_cm', $product->dimensions_cm ?? '') }}"
                                                               placeholder="L x W x H">
                                                        <label for="dimensions_cm">Dimensions (cm)</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Additional Information -->
                                    <div class="form-section fade-in" style="animation-delay: 0.4s;">
                                        <div class="section-title">
                                            <div class="section-icon additional">
                                                <i class="fas fa-cogs"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold">Additional Information</h5>
                                                <small class="text-muted">Retailer details and product status</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <select class="form-control @error('retailer_id') is-invalid @enderror"
                                                            id="retailer_id"
                                                            name="retailer_id">
                                                        <option value="">Choose retailer...</option>
                                                        <option value="1" {{ old('retailer_id', $product->retailer_id ?? '') == '1' ? 'selected' : '' }}>Amazon</option>
                                                        <option value="2" {{ old('retailer_id', $product->retailer_id ?? '') == '2' ? 'selected' : '' }}>eBay</option>
                                                        <option value="3" {{ old('retailer_id', $product->retailer_id ?? '') == '3' ? 'selected' : '' }}>Shopify Store</option>
                                                        <option value="4" {{ old('retailer_id', $product->retailer_id ?? '') == '4' ? 'selected' : '' }}>Local Store</option>
                                                    </select>
                                                    <label for="retailer_id">Primary Retailer</label>
                                                    @error('retailer_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           class="form-control @error('barcode') is-invalid @enderror"
                                                           id="barcode"
                                                           name="barcode"
                                                           value="{{ old('barcode', $product->barcode ?? '') }}"
                                                           placeholder="Enter barcode">
                                                    <label for="barcode">Barcode/UPC</label>
                                                    @error('barcode')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-qrcode help-icon"></i>
                                                        12-13 digit UPC/EAN code
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <select class="form-control @error('is_active') is-invalid @enderror"
                                                            id="is_active"
                                                            name="is_active">
                                                        <option value="">Select status...</option>
                                                        <option value="1" {{ old('is_active', $product->is_active ?? '') == '1' ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ old('is_active', $product->is_active ?? '') == '0' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                    <label for="is_active">Product Status</label>
                                                    @error('is_active')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-toggle-on help-icon"></i>
                                                        Whether product is available for sale
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

{{--                                        <div class="form-floating">--}}
{{--                                            <textarea class="form-control @error('supplier_info') is-invalid @enderror"--}}
{{--                                                      id="supplier_info"--}}
{{--                                                      name="supplier_info"--}}
{{--                                                      style="height: 100px"--}}
{{--                                                      placeholder="Enter supplier details">{{ old('supplier_info', $product->supplier_info ?? '') }}</textarea>--}}
{{--                                            <label for="supplier_info">Supplier Information</label>--}}
{{--                                            @error('supplier_info')--}}
{{--                                            <div class="invalid-feedback">{{ $message }}</div>--}}
{{--                                            @enderror--}}
{{--                                            <div class="input-help">--}}
{{--                                                <i class="fas fa-truck help-icon"></i>--}}
{{--                                                Contact details, lead times, minimum orders, etc.--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
                                    </div>

                                    <!-- Action Bar -->
                                    <div class="action-bar">
                                        <div class="form-info">
                                            <i class="fas fa-info-circle info-icon"></i>
                                            <div>
                                                <small class="d-block">All fields marked with * are required</small>
                                                <small class="text-muted">Changes are automatically saved as drafts</small>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-3">
                                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times me-2"></i>Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                                <i class="fas fa-save me-2"></i>Update Product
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
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('productForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitSpinner = document.getElementById('submitSpinner');
            const costPriceInput = document.getElementById('cost_price');
            const minMarginInput = document.getElementById('min_margin_percent');
            const targetMarginInput = document.getElementById('target_margin_percent');
            const pricePreview = document.getElementById('pricePreview');
            const priceCalculations = document.getElementById('priceCalculations');

            // Progress tracking
            const sections = document.querySelectorAll('.form-section');
            const progressSteps = document.querySelectorAll('.progress-step');

            function updateProgress() {
                let currentSection = 1;
                const scrollPosition = window.scrollY + window.innerHeight / 2;

                sections.forEach((section, index) => {
                    const rect = section.getBoundingClientRect();
                    const sectionTop = rect.top + window.scrollY;
                    const sectionBottom = sectionTop + rect.height;

                    if (scrollPosition >= sectionTop && scrollPosition <= sectionBottom) {
                        currentSection = index + 1;
                    }
                });

                progressSteps.forEach((step, index) => {
                    if (index + 1 <= currentSection) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
            }

            window.addEventListener('scroll', updateProgress);

            // Price calculations
            function calculatePricing() {
                const costPrice = parseFloat(costPriceInput.value) || 0;
                const minMargin = parseFloat(minMarginInput.value) || 0;
                const targetMargin = parseFloat(targetMarginInput.value) || 0;

                if (costPrice > 0) {
                    const minPrice = costPrice * (1 + minMargin / 100);
                    const targetPrice = costPrice * (1 + targetMargin / 100);

                    priceCalculations.innerHTML = `
                    <div class="row text-center">
                        <div class="col-md-6">
                            <strong>Min Sale Price: ${minPrice.toFixed(2)}</strong>
                            <small class="d-block">Minimum recommended price</small>
                        </div>
                        <div class="col-md-6">
                            <strong>Target Sale Price: ${targetPrice.toFixed(2)}</strong>
                            <small class="d-block">Optimal pricing target</small>
                        </div>
                    </div>
                `;
                    pricePreview.classList.remove('d-none');
                } else {
                    pricePreview.classList.add('d-none');
                }
            }

            [costPriceInput, minMarginInput, targetMarginInput].forEach(input => {
                if (input) {
                    input.addEventListener('input', calculatePricing);
                }
            });

            // Form validation enhancements
            const skuInput = document.getElementById('sku');
            if (skuInput) {
                skuInput.addEventListener('input', function() {
                    this.value = this.value.replace(/\s+/g, '').toUpperCase();

                    const skuPattern = /^[A-Z0-9-_]+$/;
                    if (this.value && !skuPattern.test(this.value)) {
                        this.setCustomValidity('SKU can only contain letters, numbers, hyphens, and underscores');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }

            const barcodeInput = document.getElementById('barcode');
            if (barcodeInput) {
                barcodeInput.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '');

                    if (this.value && this.value.length !== 12 && this.value.length !== 13) {
                        this.setCustomValidity('Barcode must be 12 or 13 digits');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }

            // Form submission with SweetAlert
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                // Show loading state
                submitBtn.disabled = true;
                submitSpinner.classList.remove('d-none');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating Product...';

                // Get form data
                const formData = new FormData(form);
                const productName = formData.get('product_name') || 'Product';

                // Get CSRF token safely
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                const csrfValue = csrfToken ? csrfToken.getAttribute('content') : formData.get('_token');

                // Submit form via AJAX
                fetch(form.action, {
                    method: 'POST', // Laravel handles PATCH via POST with _method field
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfValue,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => {
                        return response.json().then(data => ({
                            ok: response.ok,
                            status: response.status,
                            data: data
                        }));
                    })
                    .then(result => {
                        if (result.ok && result.data.success) {
                            const updatedProductId = result.data.product.id;
                            const updatedProductName = result.data.product.product_name;

                            Swal.fire({
                                title: 'Product Updated!',
                                html: `<p>Product "<strong>${updatedProductName}</strong>" has been updated successfully!</p>`,
                                icon: 'success',
                                showCancelButton: true,
                                confirmButtonText: 'Edit Product Price',
                                cancelButtonText: 'Go to Products',
                                confirmButtonColor: '#667eea',
                                cancelButtonColor: '#6c757d',
                                allowEscapeKey: false,
                                allowOutsideClick: false,
                                customClass: {
                                    popup: 'swal-custom-popup',
                                    title: 'swal-custom-title',
                                    confirmButton: 'swal-custom-confirm',
                                    cancelButton: 'swal-custom-cancel'
                                }
                            }).then((resultSwal) => {
                                if (resultSwal.isConfirmed) {
                                    // زرار Edit Product Price
                                    window.location.href = `/products/${updatedProductId}/prices/edit`;                                    // أو لو عندك route helper في blade
                                    // window.location.href = "{{ url('/products') }}/" + updatedProductId + "/price/edit";
                                } else if (resultSwal.dismiss === Swal.DismissReason.cancel) {
                                    // زرار Go to Products
                                    window.location.href = "{{ route('products.index') }}";
                                }
                            });

                        } else {
                            // Handle validation errors
                            if (result.data.errors) {
                                let errorMessage = 'Please fix the following errors:\n';
                                Object.keys(result.data.errors).forEach(field => {
                                    errorMessage += `• ${result.data.errors[field][0]}\n`;
                                });

                                Swal.fire({
                                    title: 'Validation Error',
                                    text: errorMessage,
                                    icon: 'error',
                                    confirmButtonColor: '#667eea'
                                });
                            } else {
                                throw new Error(result.data.message || 'Unknown error occurred');
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);

                        // Fallback: submit form normally
                        if (error.message.includes('fetch')) {
                            form.removeEventListener('submit', arguments.callee);
                            form.submit();
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Something went wrong while updating the product. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#667eea'
                            });
                        }
                    })
                    .finally(() => {
                        // Reset button state
                        submitBtn.disabled = false;
                        submitSpinner.classList.add('d-none');
                        submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Update Product';
                    });
            });

            // Enhanced field interactions
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('focus', function() {
                    this.closest('.form-section').style.borderColor = '#667eea';
                    this.closest('.form-section').style.boxShadow = '0 8px 30px rgba(102, 126, 234, 0.15)';
                });

                input.addEventListener('blur', function() {
                    this.closest('.form-section').style.borderColor = '#e2e8f0';
                    this.closest('.form-section').style.boxShadow = '0 10px 40px rgba(0,0,0,0.1)';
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
                });
            });

            // Auto-focus first input
            setTimeout(() => {
                const firstInput = document.getElementById('product_name');
                if (firstInput) firstInput.focus();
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
                        window.location.href = "{{ route('products.index') }}";
                    }
                }
            });

            // Initialize calculations
            calculatePricing();

            // Additional CSS
            const additionalCSS = `
            .swal-custom-popup {
                border-radius: 20px !important;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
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
            }

            .form-control:invalid:not(:focus) {
                border-color: #dc3545 !important;
                box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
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

            .form-section {
                animation: slideInUp 0.6s ease-out;
            }

            .btn-primary:disabled {
                background: linear-gradient(45deg, #6c757d, #868e96) !important;
                cursor: not-allowed;
                transform: none !important;
                box-shadow: none !important;
            }

            .section-icon:hover {
                transform: scale(1.05);
            }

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
                background: linear-gradient(135deg, #5a67d8, #6f42c1);
            }
        `;

            const styleElement = document.createElement('style');
            styleElement.textContent = additionalCSS;
            document.head.appendChild(styleElement);
        });
    </script>
@endpush


