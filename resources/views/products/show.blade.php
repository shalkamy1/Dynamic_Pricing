@extends('layouts.master')

@section('title', $product->product_name . ' - Product Details')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm">
        <a class="opacity-5 text-white" href="{{ route('products.index') }}">Products</a>
    </li>
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">
        {{ Str::limit($product->product_name, 30) }}
    </li>
@endsection

@section('page-title', 'Product Details')

@push('styles')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --warning-gradient: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);
            --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --shadow-primary: 0 8px 32px rgba(31, 38, 135, 0.37);
            --shadow-hover: 0 15px 45px rgba(31, 38, 135, 0.5);
            --border-radius-lg: 20px;
            --border-radius-md: 12px;
            --border-radius-sm: 8px;
            --animation-smooth: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --animation-bounce: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .product-detail-card {
            background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-primary);
            backdrop-filter: blur(20px);
            transition: var(--animation-smooth);
            position: relative;
            overflow: hidden;
        }

        .product-detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
            z-index: 1;
        }

        .product-detail-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: var(--shadow-hover);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .card-header {
            background: transparent !important;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 2rem 2rem 1rem 2rem;
            position: relative;
        }

        .card-body {
            padding: 2rem;
        }

        .detail-section {
            background: linear-gradient(145deg, rgba(255, 255, 255, 0.8) 0%, rgba(248, 250, 252, 0.6) 100%);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--border-radius-md);
            padding: 1.5rem;
            margin-bottom: 2rem;
            backdrop-filter: blur(10px);
            transition: var(--animation-smooth);
            position: relative;
            overflow: hidden;
        }

        .detail-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0.8;
        }

        .detail-section:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .detail-section:last-child {
            margin-bottom: 0;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: var(--animation-smooth);
            position: relative;
        }

        .detail-item:hover {
            background: rgba(102, 126, 234, 0.05);
            margin: 0 -1rem;
            padding: 1rem;
            border-radius: var(--border-radius-sm);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #4a5568;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            flex: 0 0 40%;
            position: relative;
        }

        .detail-value {
            color: #2d3748;
            font-weight: 500;
            text-align: right;
            flex: 1;
            transition: var(--animation-smooth);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            position: relative;
            overflow: hidden;
            transition: var(--animation-bounce);
        }

        .status-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s;
        }

        .status-badge:hover::before {
            left: 100%;
        }

        .status-active {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(72, 187, 120, 0.4);
        }

        .status-inactive {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.4);
        }

        .price-highlight {
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s infinite;
        }

        .price-original {
            font-size: 1.1rem;
            font-weight: 600;
            color: #a0aec0;
            text-decoration: line-through;
            position: relative;
        }

        .price-current {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: glow 2s ease-in-out infinite alternate;
        }

        .margin-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: var(--animation-smooth);
        }

        .margin-indicator:hover {
            transform: scale(1.05);
        }

        .margin-bar {
            width: 100px;
            height: 8px;
            background: linear-gradient(90deg, #e2e8f0 0%, #cbd5e0 100%);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .margin-fill {
            height: 100%;
            border-radius: 20px;
            position: relative;
            transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .margin-fill::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer 2s infinite;
        }

        .margin-fill.bg-info {
            background: linear-gradient(90deg, #63b3ed 0%, #4299e1 100%);
            box-shadow: 0 2px 8px rgba(66, 153, 225, 0.4);
        }

        .margin-fill.bg-warning {
            background: linear-gradient(90deg, #f6ad55 0%, #ed8936 100%);
            box-shadow: 0 2px 8px rgba(237, 137, 54, 0.4);
        }

        .margin-fill.bg-success {
            background: linear-gradient(90deg, #68d391 0%, #48bb78 100%);
            box-shadow: 0 2px 8px rgba(72, 187, 120, 0.4);
        }

        .section-header {
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
        }

        .section-header::after {
            content: '';
            flex: 1;
            height: 2px;
            background: linear-gradient(90deg, var(--primary-gradient), transparent);
            border-radius: 1px;
            margin-left: 1rem;
        }

        .section-icon {
            width: 24px;
            height: 24px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            animation: rotate 4s linear infinite;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-action {
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: var(--animation-bounce);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-action::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-action:hover::before {
            left: 100%;
        }

        .btn-primary-action {
            background: var(--primary-gradient);
            color: white;
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-primary-action:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
            color: white;
        }

        .btn-secondary-action {
            background: linear-gradient(145deg, #ffffff 0%, #f7fafc 100%);
            color: #4a5568;
            border: 2px solid transparent;
            background-clip: padding-box;
            position: relative;
        }

        .btn-secondary-action::after {
            content: '';
            position: absolute;
            inset: 0;
            padding: 2px;
            background: var(--primary-gradient);
            border-radius: inherit;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            z-index: -1;
        }

        .btn-secondary-action:hover {
            transform: translateY(-3px) scale(1.05);
            background: var(--primary-gradient);
            color: white;
        }

        .price-type-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            position: relative;
            overflow: hidden;
            transition: var(--animation-bounce);
        }

        .price-type-regular {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            color: #1565c0;
            border: 1px solid #90caf9;
        }

        .price-type-sale {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            color: #ef6c00;
            border: 1px solid #ffcc02;
        }

        .price-type-clearance {
            background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%);
            color: #c2185b;
            border: 1px solid #f48fb1;
        }

        .auto-generated-indicator {
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%);
            color: #7b1fa2;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            animation: pulse 2s infinite;
        }

        .quick-stats-card {
            background: linear-gradient(145deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-primary);
            position: relative;
            overflow: hidden;
        }

        .quick-stats-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 10s linear infinite;
        }

        .quick-stats-card .card-header {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .quick-stats-card .card-body {
            position: relative;
            z-index: 2;
        }

        .price-display {
            font-size: 2.5rem;
            font-weight: 900;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            margin-bottom: 0.5rem;
            animation: glow 3s ease-in-out infinite alternate;
        }

        .system-info-card {
            background: linear-gradient(145deg, #2d3748 0%, #4a5568 100%);
            color: white;
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-primary);
            position: relative;
            overflow: hidden;
        }

        .system-info-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(50%, -50%);
        }

        .system-info-card .card-header {
            background: rgba(255, 255, 255, 0.1) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .system-info-card .detail-item {
            border-bottom-color: rgba(255, 255, 255, 0.1);
        }

        .system-info-card .detail-label {
            color: #e2e8f0;
        }

        .system-info-card .detail-value {
            color: white;
        }

        .effective-dates {
            font-size: 0.85rem;
            color: #718096;
            background: rgba(113, 128, 150, 0.1);
            padding: 0.5rem;
            border-radius: var(--border-radius-sm);
            border-left: 3px solid #4299e1;
        }

        .currency-display {
            font-weight: 700;
            color: #4a5568;
            font-size: 0.9em;
        }

        .expired-pricing {
            opacity: 0.8;
            position: relative;
        }

        .expired-pricing::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(220, 53, 69, 0.1) 10px,
                rgba(220, 53, 69, 0.1) 20px
            );
            pointer-events: none;
            border-radius: var(--border-radius-md);
        }

        .expired-pricing .section-header {
            color: #e53e3e !important;
        }

        .product-name-header {
            font-size: 2rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            animation: glow 3s ease-in-out infinite alternate;
        }

        .sku-display {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }

        .stats-item {
            text-align: center;
            padding: 1rem;
            border-radius: var(--border-radius-md);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: var(--animation-bounce);
            position: relative;
            overflow: hidden;
        }

        .stats-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, 0.3);
        }

        .stats-item:hover {
            transform: translateY(-5px) scale(1.05);
            background: rgba(255, 255, 255, 0.2);
        }

        .stats-value {
            font-size: 1.8rem;
            font-weight: 900;
            margin-bottom: 0.25rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .stats-label {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            opacity: 0.9;
        }

        .discount-badge {
            background: linear-gradient(135deg, #fc8181 0%, #f56565 100%);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 700;
            animation: bounce 2s infinite;
        }

        /* Animations */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        @keyframes glow {
            from { text-shadow: 0 0 20px rgba(102, 126, 234, 0.5); }
            to { text-shadow: 0 0 30px rgba(102, 126, 234, 0.8), 0 0 40px rgba(102, 126, 234, 0.6); }
        }

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% { transform: translateY(0); }
            40%, 43% { transform: translateY(-10px); }
            70% { transform: translateY(-5px); }
            90% { transform: translateY(-2px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .detail-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .detail-value {
                text-align: left;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .btn-action {
                justify-content: center;
            }

            .product-name-header {
                font-size: 1.5rem;
            }

            .price-display {
                font-size: 2rem;
            }
        }

        /* Hover effects for interactive elements */
        .detail-item:hover .detail-label {
            color: #667eea;
            transform: translateX(5px);
        }

        .detail-item:hover .detail-value {
            transform: translateX(-5px);
        }

        /* Loading states */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <!-- Main Product Information -->
        <div class="col-lg-8">
            <div class="card product-detail-card mb-4">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                        <div class="flex-grow-1">
                            <h1 class="product-name-header">{{ $product->product_name }}</h1>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="sku-display">SKU: {{ $product->sku }}</span>
                                @if($product->barcode)
                                    <span class="sku-display">{{ $product->barcode }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="action-buttons">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn-action btn-primary-action">
                                <i class="fas fa-edit"></i>
                                Edit Product
                            </a>
                            <a href="{{ route('products.index') }}" class="btn-action btn-secondary-action">
                                <i class="fas fa-arrow-left"></i>
                                Back to List
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Basic Information Section -->
                    <div class="detail-section">
                        <h4 class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            Product Information
                        </h4>

                        <div class="detail-item">
                            <span class="detail-label">Brand</span>
                            <span class="detail-value">{{ $product->brand ?: 'No brand specified' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Category</span>
                            <span class="detail-value">
                                {{ $product->category?->category_name ?? 'Uncategorized' }}
                            </span>
                        </div>

                        @if($product->description)
                            <div class="detail-item">
                                <span class="detail-label">Description</span>
                                <span class="detail-value">{{ Str::limit($product->description, 150) }}</span>
                            </div>
                        @endif

                        <div class="detail-item">
                            <span class="detail-label">Status</span>
                            <span class="detail-value">
                                <span class="status-badge {{ $product->is_active ? 'status-active' : 'status-inactive' }}">
                                    <i class="fas fa-{{ $product->is_active ? 'check-circle' : 'times-circle' }}"></i>
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <!-- Current Pricing Information Section -->
                    @if($product->productPrice)
                        <div class="detail-section {{ \Carbon\Carbon::parse($product->productPrice->effective_to ?? '2099-12-31')->isPast() ? 'expired-pricing' : '' }}" id="current-pricing-section">
                            <h4 class="section-header" id="current-pricing-header">
                                <div class="section-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                                Current Pricing
                                @if(\Carbon\Carbon::parse($product->productPrice->effective_to ?? '2099-12-31')->isPast())
                                    <small class="text-danger">(Expired)</small>
                                @endif
                            </h4>

                            <div class="detail-item">
                                <span class="detail-label">Current Price</span>
                                <span class="detail-value">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <span class="currency-display">{{ $product->productPrice->currency ?: 'USD' }}</span>
                                        <span class="price-current">${{ number_format($product->productPrice->price, 2) }}</span>
                                    </div>
                                </span>
                            </div>

                            @if($product->productPrice->original_price && $product->productPrice->original_price != $product->productPrice->price)
                                <div class="detail-item">
                                    <span class="detail-label">Original Price</span>
                                    <span class="detail-value">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <span class="currency-display">{{ $product->productPrice->currency ?: 'USD' }}</span>
                                            <span class="price-original">${{ number_format($product->productPrice->original_price, 2) }}</span>
                                            <span class="discount-badge">
                                                {{ number_format((($product->productPrice->original_price - $product->productPrice->price) / $product->productPrice->original_price) * 100, 1) }}% OFF
                                            </span>
                                        </div>
                                    </span>
                                </div>
                            @endif

                            <div class="detail-item">
                                <span class="detail-label">Price Type</span>
                                <span class="detail-value">
                                    <span class="price-type-badge price-type-{{ strtolower($product->productPrice->price_type ?: 'regular') }}">
                                        {{ $product->productPrice->price_type ?: 'Regular' }}
                                    </span>
                                </span>
                            </div>

                            @if($product->productPrice->strategy)
                                <div class="detail-item">
                                    <span class="detail-label">Pricing Strategy</span>
                                    <span class="detail-value">
                                        {{ $product->productPrice->strategy->strategy_name }}
                                    </span>
                                </div>
                            @endif

                            @if($product->productPrice->margin_percent)
                                <div class="detail-item">
                                    <span class="detail-label">Current Margin</span>
                                    <span class="detail-value">
                                        <div class="margin-indicator">
                                            <span class="font-weight-bold">{{ number_format($product->productPrice->margin_percent, 1) }}%</span>
                                            <div class="margin-bar">
                                                <div class="margin-fill bg-info"
                                                     style="width: {{ min($product->productPrice->margin_percent, 100) }}%"></div>
                                            </div>
                                        </div>
                                    </span>
                                </div>
                            @endif

                            @if($product->productPrice->calculated_margin)
                                <div class="detail-item">
                                    <span class="detail-label">Calculated Margin</span>
                                    <span class="detail-value">
                                        <div class="d-flex align-items-center justify-content-end gap-2">
                                            <span class="currency-display">{{ $product->productPrice->currency ?: 'USD' }}</span>
                                            <span class="price-highlight">${{ number_format($product->productPrice->calculated_margin, 2) }}</span>
                                        </div>
                                    </span>
                                </div>
                            @endif

                            @if($product->productPrice->effective_from || $product->productPrice->effective_to)
                                <div class="detail-item">
                                    <span class="detail-label">Effective Period</span>
                                    <span class="detail-value">
                                        <div class="effective-dates">
                                            @if($product->productPrice->effective_from)
                                                <div><i class="fas fa-calendar-alt"></i> From: {{ \Carbon\Carbon::parse($product->productPrice->effective_from)->format('M d, Y') }}</div>
                                            @endif
                                            @if($product->productPrice->effective_to)
                                                <div><i class="fas fa-calendar-times"></i> To: {{ \Carbon\Carbon::parse($product->productPrice->effective_to)->format('M d, Y') }}</div>
                                            @endif
                                        </div>
                                    </span>
                                </div>
                            @endif

                            @if($product->productPrice->auto_generated)
                                <div class="detail-item">
                                    <span class="detail-label">Price Generation</span>
                                    <span class="detail-value">
                                        <span class="auto-generated-indicator">
                                            <i class="fas fa-robot"></i>
                                            Auto-Generated
                                        </span>
                                    </span>
                                </div>
                            @endif

                            @if($product->productPrice->reason_for_change)
                                <div class="detail-item">
                                    <span class="detail-label">Change Reason</span>
                                    <span class="detail-value">{{ $product->productPrice->reason_for_change }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Cost & Margin Analysis Section -->
                    <div class="detail-section">
                        <h4 class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            Cost & Margin Analysis
                        </h4>

                        <div class="detail-item">
                            <span class="detail-label">Cost Price</span>
                            <span class="detail-value">
                                <span class="price-highlight">${{ number_format($product->cost_price, 2) }}</span>
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Minimum Margin</span>
                            <span class="detail-value">
                                <div class="margin-indicator">
                                    <span class="font-weight-bold">{{ $product->min_margin_percent }}%</span>
                                    <div class="margin-bar">
                                        <div class="margin-fill bg-warning"
                                             style="width: {{ min($product->min_margin_percent, 100) }}%"></div>
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Target Margin</span>
                            <span class="detail-value">
                                <div class="margin-indicator">
                                    <span class="font-weight-bold">{{ $product->target_margin_percent }}%</span>
                                    <div class="margin-bar">
                                        <div class="margin-fill bg-success"
                                             style="width: {{ min($product->target_margin_percent, 100) }}%"></div>
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Min. Sell Price</span>
                            <span class="detail-value">
                                <span class="currency-display">USD</span>
                                <span class="font-weight-bold text-warning">
                                    ${{ number_format($product->cost_price * (1 + $product->min_margin_percent/100), 2) }}
                                </span>
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Target Sell Price</span>
                            <span class="detail-value">
                                <span class="currency-display">USD</span>
                                <span class="font-weight-bold text-info">
                                    ${{ number_format($product->cost_price * (1 + $product->target_margin_percent/100), 2) }}
                                </span>
                            </span>
                        </div>
                    </div>

                    <!-- Product Specifications Section -->
                    <div class="detail-section">
                        <h4 class="section-header">
                            <div class="section-icon">
                                <i class="fas fa-cube"></i>
                            </div>
                            Specifications
                        </h4>

                        <div class="detail-item">
                            <span class="detail-label">Weight</span>
                            <span class="detail-value">
                                @if($product->weight_kg)
                                    <span class="font-weight-bold">{{ $product->weight_kg }} kg</span>
                                    <small class="text-muted ml-2">({{ number_format($product->weight_kg * 2.20462, 2) }} lbs)</small>
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Dimensions</span>
                            <span class="detail-value">
                                @if($product->dimensions_cm)
                                    <span class="font-weight-bold">{{ $product->dimensions_cm }}</span>
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </span>
                        </div>

                        @if($product->barcode)
                            <div class="detail-item">
                                <span class="detail-label">Barcode</span>
                                <span class="detail-value">
                                    <code class="bg-light p-2 rounded">{{ $product->barcode }}</code>
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Supplier Information Section -->
                    @if($product->supplier_info)
                        <div class="detail-section">
                            <h4 class="section-header">
                                <div class="section-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                Supplier Information
                            </h4>

                            @if(isset($product->supplier_info['supplier']))
                                <div class="detail-item">
                                    <span class="detail-label">Supplier</span>
                                    <span class="detail-value font-weight-bold">{{ $product->supplier_info['supplier'] }}</span>
                                </div>
                            @endif

                            @if(isset($product->supplier_info['lead_time_days']))
                                <div class="detail-item">
                                    <span class="detail-label">Lead Time</span>
                                    <span class="detail-value">
                                        <span class="font-weight-bold">{{ $product->supplier_info['lead_time_days'] }} days</span>
                                    </span>
                                </div>
                            @endif

                            @if(isset($product->supplier_info['moq']))
                                <div class="detail-item">
                                    <span class="detail-label">Min. Order Qty</span>
                                    <span class="detail-value font-weight-bold">{{ $product->supplier_info['moq'] }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Enhanced Sidebar -->
        <div class="col-lg-4">
            <!-- Quick Stats Card -->
            @if($product->productPrice)
                <div class="card quick-stats-card mb-4">
                    <div class="card-header">
                        <h4 class="mb-0 d-flex align-items-center gap-2">
                            <i class="fas fa-chart-bar"></i>
                            Pricing Overview
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <div class="price-display">
                                <span class="currency-display">{{ $product->productPrice->currency ?: 'USD' }}</span>
                                ${{ number_format($product->productPrice->price, 2) }}
                            </div>
                            <div class="text-white-50">Current Selling Price</div>
                            @if($product->productPrice->original_price && $product->productPrice->original_price != $product->productPrice->price)
                                <div class="mt-2">
                                    <small class="text-white-75">
                                        <s>${{ number_format($product->productPrice->original_price, 2) }}</s>
                                        <span class="discount-badge ml-2">
                                            {{ number_format((($product->productPrice->original_price - $product->productPrice->price) / $product->productPrice->original_price) * 100, 1) }}% OFF
                                        </span>
                                    </small>
                                </div>
                            @endif
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="stats-item">
                                    <div class="stats-value">
                                        ${{ number_format($product->cost_price * (1 + $product->min_margin_percent/100), 2) }}
                                    </div>
                                    <div class="stats-label">Min. Price</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stats-item">
                                    <div class="stats-value">
                                        ${{ number_format($product->cost_price * (1 + $product->target_margin_percent/100), 2) }}
                                    </div>
                                    <div class="stats-label">Target Price</div>
                                </div>
                            </div>
                        </div>

                        @if($product->productPrice->calculated_margin)
                            <hr class="my-4" style="border-color: rgba(255, 255, 255, 0.2);">
                            <div class="text-center">
                                <div class="stats-value">
                                    ${{ number_format($product->productPrice->calculated_margin, 2) }}
                                </div>
                                <div class="stats-label">Profit Margin</div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- System Information Card -->
            <div class="card system-info-card">
                <div class="card-header">
                    <h4 class="mb-0 d-flex align-items-center gap-2">
                        <i class="fas fa-cog"></i>
                        System Information
                    </h4>
                </div>
                <div class="card-body">
                    <div class="detail-item">
                        <span class="detail-label">Retailer ID</span>
                        <span class="detail-value">
                            <code class="bg-dark text-light p-1 rounded">{{ $product->retailer_id }}</code>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Created</span>
                        <span class="detail-value">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <i class="fas fa-calendar-plus text-success"></i>
                                {{ $product->created_at ? $product->created_at->format('M d, Y') : 'N/A' }}
                            </div>
                        </span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Last Updated</span>
                        <span class="detail-value">
                            <div class="d-flex align-items-center justify-content-end gap-2">
                                <i class="fas fa-edit text-info"></i>
                                {{ $product->updated_at ? $product->updated_at->format('M d, Y') : 'N/A' }}
                            </div>
                        </span>
                    </div>

                    @if($product->productPrice && $product->productPrice->effective_from && \Carbon\Carbon::parse($product->productPrice->effective_from)->isFuture())
                        <div class="detail-item">
                            <span class="detail-label">Price Active In</span>
                            <span class="detail-value">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <i class="fas fa-clock text-warning"></i>
                                    <span class="text-warning font-weight-bold">
                                        {{ \Carbon\Carbon::parse($product->productPrice->effective_from)->diffForHumans() }}
                                    </span>
                                </div>
                            </span>
                        </div>
                    @endif

                    @if($product->productPrice && $product->productPrice->effective_to && \Carbon\Carbon::parse($product->productPrice->effective_to)->isFuture())
                        <div class="detail-item">
                            <span class="detail-label">Price Expires In</span>
                            <span class="detail-value">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <i class="fas fa-exclamation-triangle text-danger"></i>
                                    <span class="text-danger font-weight-bold">
                                        {{ \Carbon\Carbon::parse($product->productPrice->effective_to)->diffForHumans() }}
                                    </span>
                                </div>
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Enhanced tooltips for margin bars
            const marginBars = document.querySelectorAll('.margin-indicator');
            marginBars.forEach(bar => {
                const percentage = bar.querySelector('span').textContent;
                bar.setAttribute('title', `Margin: ${percentage} - Click for details`);
                bar.style.cursor = 'pointer';

                bar.addEventListener('click', function() {
                    // Add a subtle bounce animation on click
                    this.style.transform = 'scale(1.1)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 200);
                });
            });

            // Enhanced tooltips for price type badges
            const priceTypeBadges = document.querySelectorAll('.price-type-badge');
            priceTypeBadges.forEach(badge => {
                const priceType = badge.textContent.trim().toLowerCase();
                let tooltip = '';
                switch(priceType) {
                    case 'regular':
                        tooltip = 'Standard retail pricing strategy';
                        break;
                    case 'sale':
                        tooltip = 'Promotional discount pricing';
                        break;
                    case 'clearance':
                        tooltip = 'Deep discount for inventory clearance';
                        break;
                    default:
                        tooltip = 'Current pricing type';
                }
                badge.setAttribute('title', tooltip);
            });

            // Add interactive hover effects to detail items
            const detailItems = document.querySelectorAll('.detail-item');
            detailItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    const label = this.querySelector('.detail-label');
                    const value = this.querySelector('.detail-value');

                    if (label) label.style.color = '#667eea';
                    if (value) value.style.transform = 'translateX(-5px)';
                });

                item.addEventListener('mouseleave', function() {
                    const label = this.querySelector('.detail-label');
                    const value = this.querySelector('.detail-value');

                    if (label) label.style.color = '#4a5568';
                    if (value) value.style.transform = 'translateX(0)';
                });
            });

            // Add click-to-copy functionality for codes
            const codeElements = document.querySelectorAll('code');
            codeElements.forEach(code => {
                code.style.cursor = 'pointer';
                code.setAttribute('title', 'Click to copy');

                code.addEventListener('click', function() {
                    navigator.clipboard.writeText(this.textContent).then(() => {
                        // Visual feedback
                        const originalBg = this.style.backgroundColor;
                        this.style.backgroundColor = '#48bb78';
                        this.style.color = 'white';

                        setTimeout(() => {
                            this.style.backgroundColor = originalBg;
                            this.style.color = '';
                        }, 1000);
                    });
                });
            });

            // Animate margin fills on page load
            setTimeout(() => {
                const marginFills = document.querySelectorAll('.margin-fill');
                marginFills.forEach(fill => {
                    const width = fill.style.width;
                    fill.style.width = '0%';
                    fill.style.transition = 'width 1.5s cubic-bezier(0.4, 0, 0.2, 1)';

                    setTimeout(() => {
                        fill.style.width = width;
                    }, 100);
                });
            }, 300);

            // Add floating animation to status badges
            const statusBadges = document.querySelectorAll('.status-badge');
            statusBadges.forEach(badge => {
                badge.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px) scale(1.05)';
                });

                badge.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Enhanced pricing section interaction
            const pricingSection = document.getElementById('current-pricing-section');
            if (pricingSection) {
                // Add pulse effect to current price
                const currentPrice = pricingSection.querySelector('.price-current');
                if (currentPrice) {
                    currentPrice.addEventListener('mouseenter', function() {
                        this.style.animation = 'glow 0.5s ease-in-out infinite alternate';
                    });

                    currentPrice.addEventListener('mouseleave', function() {
                        this.style.animation = 'glow 3s ease-in-out infinite alternate';
                    });
                }
            }

            // Add smooth scroll to sections when clicking section headers
            const sectionHeaders = document.querySelectorAll('.section-header');
            sectionHeaders.forEach(header => {
                header.style.cursor = 'pointer';
                header.addEventListener('click', function() {
                    this.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });

                    // Add a brief highlight effect
                    const section = this.closest('.detail-section');
                    if (section) {
                        section.style.transform = 'scale(1.02)';
                        section.style.boxShadow = '0 15px 40px rgba(102, 126, 234, 0.3)';

                        setTimeout(() => {
                            section.style.transform = 'scale(1)';
                            section.style.boxShadow = '';
                        }, 500);
                    }
                });
            });

            // Add loading skeleton effect for future use
            function showLoadingSkeleton(element) {
                element.classList.add('loading-shimmer');
            }

            function hideLoadingSkeleton(element) {
                element.classList.remove('loading-shimmer');
            }

            // Pricing alerts
            const effectiveTo = @json($product->productPrice->effective_to ?? null);
            if (effectiveTo) {
                const expiryDate = new Date(effectiveTo);
                const now = new Date();
                const daysUntilExpiry = Math.ceil((expiryDate - now) / (1000 * 60 * 60 * 24));

                if (daysUntilExpiry <= 7 && daysUntilExpiry > 0) {
                    // Show warning for prices expiring soon
                    const pricingHeader = document.getElementById('current-pricing-header');
                    if (pricingHeader) {
                        const warningBadge = document.createElement('small');
                        warningBadge.className = 'text-warning font-weight-bold ml-2';
                        warningBadge.innerHTML = `<i class="fas fa-exclamation-triangle"></i> Expires in ${daysUntilExpiry} days`;
                        pricingHeader.appendChild(warningBadge);
                    }
                } else if (daysUntilExpiry <= 0) {
                    // Mark as expired
                    const pricingSection = document.getElementById('current-pricing-section');
                    if (pricingSection) {
                        pricingSection.classList.add('expired-pricing');
                    }
                }
            }

            // Add breathing animation to action buttons
            const actionButtons = document.querySelectorAll('.btn-action');
            actionButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.animation = 'pulse 1s infinite';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.animation = '';
                });
            });

            console.log('Enhanced product details page loaded successfully');
        });
    </script>
@endpush
