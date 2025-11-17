@extends('layouts.master')

@section('title', 'Create Inventory - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('inventories.index') }}">Inventories</a></li>
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Create</li>
@endsection

@section('page-title', 'Create New Inventory')

@push('styles')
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

        .inventory-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--shadow-primary);
            overflow: hidden;
            border: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .inventory-card:hover {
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
            background: linear-gradient(145deg, #ffffff 0%, #f8f9fd 100%);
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

        .section-icon.inventory { background: var(--primary-gradient); }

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
                    <div class="inventory-card fade-in">
                        <div class="card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="header-content">
                                    <h1>Create New Inventory</h1>
                                    <p class="header-subtitle mb-0">Manage stock levels and warehouse information</p>
                                </div>
                                <a href="{{ route('inventories.index') }}" class="btn btn-outline-light">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Inventories
                                </a>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="p-4">
                                <form action="{{ route('inventories.store') }}" method="POST" id="inventoryForm">
                                    @csrf

                                    <!-- Inventory Information -->
                                    <div class="form-section fade-in">
                                        <div class="section-title">
                                            <div class="section-icon inventory">
                                                <i class="fas fa-warehouse"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold">Inventory Details</h5>
                                                <small class="text-muted">Stock levels and warehouse information</small>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <select class="form-control @error('product_id') is-invalid @enderror"
                                                            id="product_id"
                                                            name="product_id"
                                                            required>
                                                        <option value="">Select a product...</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                                                {{ $product->product_name }} (SKU: {{ $product->sku }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <label for="product_id">
                                                        Product<span class="required-asterisk">*</span>
                                                    </label>
                                                    @error('product_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-box help-icon"></i>
                                                        Select the product to manage inventory for
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-floating">
                                                    <input type="text"
                                                           class="form-control @error('warehouse_location') is-invalid @enderror"
                                                           id="warehouse_location"
                                                           name="warehouse_location"
                                                           value="{{ old('warehouse_location') }}"
                                                           placeholder="A1-B2-C3"
                                                           required>
                                                    <label for="warehouse_location">
                                                        Warehouse Location<span class="required-asterisk">*</span>
                                                    </label>
                                                    @error('warehouse_location')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-map-marker-alt help-icon"></i>
                                                        Storage location in warehouse (e.g., A1-B2-C3)
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('current_stock') is-invalid @enderror"
                                                           id="current_stock"
                                                           name="current_stock"
                                                           value="{{ old('current_stock') }}"
                                                           placeholder="0"
                                                           min="0"
                                                           required>
                                                    <label for="current_stock">
                                                        Current Stock<span class="required-asterisk">*</span>
                                                    </label>
                                                    @error('current_stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-cubes help-icon"></i>
                                                        Total units currently in stock
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('reserved_stock') is-invalid @enderror"
                                                           id="reserved_stock"
                                                           name="reserved_stock"
                                                           value="{{ old('reserved_stock') }}"
                                                           placeholder="0"
                                                           min="0">
                                                    <label for="reserved_stock">Reserved Stock</label>
                                                    @error('reserved_stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-lock help-icon"></i>
                                                        Units reserved for pending orders
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('pending_orders') is-invalid @enderror"
                                                           id="pending_orders"
                                                           name="pending_orders"
                                                           value="{{ old('pending_orders') }}"
                                                           placeholder="0"
                                                           min="0">
                                                    <label for="pending_orders">Pending Orders</label>
                                                    @error('pending_orders')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-shopping-cart help-icon"></i>
                                                        Number of pending customer orders
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('available_stock') is-invalid @enderror"
                                                           id="available_stock"
                                                           name="available_stock"
                                                           value="{{ old('available_stock') }}"
                                                           placeholder="0"
                                                           min="0"
                                                           readonly>
                                                    <label for="available_stock">Available Stock</label>
                                                    @error('available_stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-check-circle help-icon"></i>
                                                        Calculated: Current - Reserved - Pending
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('reorder_point') is-invalid @enderror"
                                                           id="reorder_point"
                                                           name="reorder_point"
                                                           value="{{ old('reorder_point') }}"
                                                           placeholder="0"
                                                           min="0">
                                                    <label for="reorder_point">Reorder Point</label>
                                                    @error('reorder_point')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-exclamation-triangle help-icon"></i>
                                                        Stock level to trigger reorder
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-floating">
                                                    <input type="number"
                                                           class="form-control @error('max_stock_level') is-invalid @enderror"
                                                           id="max_stock_level"
                                                           name="max_stock_level"
                                                           value="{{ old('max_stock_level') }}"
                                                           placeholder="0"
                                                           min="0">
                                                    <label for="max_stock_level">Max Stock Level</label>
                                                    @error('max_stock_level')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="input-help">
                                                        <i class="fas fa-arrow-up help-icon"></i>
                                                        Maximum allowed stock level
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-floating">
                                            <input type="datetime-local"
                                                   class="form-control @error('last_updated') is-invalid @enderror"
                                                   id="last_updated"
                                                   name="last_updated"
                                                   value="{{ old('last_updated') ?: date('Y-m-d\TH:i') }}"
                                                   required>
                                            <label for="last_updated">
                                                Last Updated<span class="required-asterisk">*</span>
                                            </label>
                                            @error('last_updated')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="input-help">
                                                <i class="fas fa-clock help-icon"></i>
                                                When the inventory was last updated
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Action Bar -->
                                    <div class="action-bar">
                                        <div class="form-info">
                                            <i class="fas fa-info-circle info-icon"></i>
                                            <div>
                                                <small class="d-block">All fields marked with * are required</small>
                                                <small class="text-muted">Available stock is automatically calculated</small>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-3">
                                            <a href="{{ route('inventories.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-times me-2"></i>Cancel
                                            </a>
                                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                                <i class="fas fa-save me-2"></i>Create Inventory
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('inventoryForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitSpinner = document.getElementById('submitSpinner');
            const currentStockInput = document.getElementById('current_stock');
            const reservedStockInput = document.getElementById('reserved_stock');
            const pendingOrdersInput = document.getElementById('pending_orders');
            const availableStockInput = document.getElementById('available_stock');

            // حساب الـ available stock
            function calculateAvailableStock() {
                const current = parseFloat(currentStockInput.value) || 0;
                const reserved = parseFloat(reservedStockInput.value) || 0;
                const pending = parseFloat(pendingOrdersInput.value) || 0;
                const available = current - reserved - pending;

                availableStockInput.value = Math.max(0, available);

                if (available < 0) {
                    availableStockInput.classList.add('is-invalid');
                    availableStockInput.setCustomValidity('Stock cannot be negative');
                } else {
                    availableStockInput.classList.remove('is-invalid');
                    availableStockInput.setCustomValidity('');
                }
            }

            [currentStockInput, reservedStockInput, pendingOrdersInput].forEach(input => {
                input.addEventListener('input', calculateAvailableStock);
            });

            form.addEventListener('submit', function() {
                calculateAvailableStock();
            });

            // تحسينات UI
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('focus', function() {
                    this.closest('.form-section').style.borderColor = '#667eea';
                    this.closest('.form-section').style.boxShadow = '0 8px 30px rgba(102, 126, 234, 0.15)';
                });

                input.addEventListener('blur', function() {
                    this.closest('.form-section').style.borderColor = '#e2e8f0';
                    this.closest('.form-section').style.boxShadow = '0 10px 40px rgba(0,0,0,0.1)';
                });
            });

            calculateAvailableStock();
        });
    </script>
@endpush



