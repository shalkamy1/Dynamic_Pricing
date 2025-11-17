@extends('layouts.master')

@section('title', 'Edit Product Price - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="{{ route('product_prices.index') }}">Product Prices</a></li>
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Edit</li>
@endsection

@section('page-title', 'Edit Product Price')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary pb-0 border-radius-lg">
                    <div class="d-flex align-items-center">
                        <div>
                            <h6 class="text-white mb-0">Edit Price Entry</h6>
                            <p class="text-white text-sm mb-0 opacity-8">

                                Current Price: {{ $productPrice->currency }} {{ number_format($productPrice->price, 2) }}
                            </p>
                        </div>
                        <div class="ms-auto">
                            <a href="{{ route('product_prices.show', $productPrice->id) }}" class="btn btn-outline-white btn-sm me-2">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                            <a href="{{ route('product_prices.index') }}" class="btn btn-outline-white btn-sm">
                                <i class="fas fa-arrow-left me-2"></i>Back to Prices
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('product_prices.update', $productPrice->id) }}" method="POST" id="priceForm">
                        @csrf
                        @method("PATCH")

                        <!-- Product Information Section -->
                        <div class="section-header">
                            <h6 class="section-title">Product Information</h6>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
{{--                                    <label for="product_id" class="form-label">Product ID <span class="text-danger">*</span></label>--}}
{{--                                    <select class="form-select @error('product_id') is-invalid @enderror" name="product_id" id="product_id">--}}
{{--                                        <option value="">Select Product</option>--}}
{{--                                        <option value="{{ $productPrice->product_id }}" selected>--}}
{{--                                            Product ID: {{ $productPrice->product_id }}--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                    @error("product_id")--}}
{{--                                    <div class="invalid-feedback">{{ $message }}</div>--}}
{{--                                    @enderror--}}
{{--                                </div>--}}
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="price_type" class="form-label">Price Type <span class="text-danger">*</span></label>
                                    <select class="form-select @error('price_type') is-invalid @enderror" name="price_type" id="price_type">
                                        <option value="">Select Price Type</option>
                                        <option value="retail" {{ old("price_type", $productPrice->price_type) == 'retail' ? 'selected' : '' }}>Retail</option>
                                        <option value="wholesale" {{ old("price_type", $productPrice->price_type) == 'wholesale' ? 'selected' : '' }}>Wholesale</option>
                                        <option value="promotional" {{ old("price_type", $productPrice->price_type) == 'promotional' ? 'selected' : '' }}>Promotional</option>
                                        <option value="clearance" {{ old("price_type", $productPrice->price_type) == 'clearance' ? 'selected' : '' }}>Clearance</option>
                                    </select>
                                    @error("price_type")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pricing Details Section -->
                        <div class="section-header">
                            <h6 class="section-title">Pricing Details</h6>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="price" class="form-label">Current Price <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text currency-symbol" id="price-currency">$</span>
                                        <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror"
                                               name="price" id="price" value="{{ old('price', $productPrice->price) }}"
                                               placeholder="0.00" onchange="calculateMargin()">
                                        @error("price")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="button" class="btn btn-outline-info btn-sm mt-2 w-100" onclick="getRecommendedPrice()" id="recommendBtn">
                                        <i class="fas fa-magic me-2"></i>Get Recommended Price
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="original_price" class="form-label">Original Price</label>
                                    <div class="input-group">
                                        <span class="input-group-text currency-symbol">$</span>
                                        <input type="number" step="0.01" min="0" class="form-control @error('original_price') is-invalid @enderror"
                                               name="original_price" id="original_price" value="{{ old('original_price', $productPrice->original_price) }}"
                                               placeholder="0.00">
                                        @error("original_price")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Leave empty if same as current price</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="currency" class="form-label">Currency <span class="text-danger">*</span></label>
                                    <select class="form-select @error('currency') is-invalid @enderror" name="currency" id="currency" onchange="updateCurrencySymbol()">
                                        <option value="USD" {{ old("currency", $productPrice->currency) == 'USD' ? 'selected' : '' }}>USD ($)</option>
                                        <option value="EUR" {{ old("currency", $productPrice->currency) == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                                        <option value="GBP" {{ old("currency", $productPrice->currency) == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                                        <option value="JPY" {{ old("currency", $productPrice->currency) == 'JPY' ? 'selected' : '' }}>JPY (¥)</option>
                                        <option value="CAD" {{ old("currency", $productPrice->currency) == 'CAD' ? 'selected' : '' }}>CAD (C$)</option>
                                    </select>
                                    @error("currency")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="margin_percent" class="form-label">Margin Percentage</label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" min="0" max="100" class="form-control @error('margin_percent') is-invalid @enderror"
                                               name="margin_percent" id="margin_percent" value="{{ old('margin_percent', $productPrice->margin_percent) }}"
                                               placeholder="0.00">
                                        <span class="input-group-text">%</span>
                                        @error("margin_percent")
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div id="margin-indicator" class="mt-2"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="strategy_id" class="form-label">Pricing Strategy</label>
                                    <select class="form-select @error('strategy_id') is-invalid @enderror" name="strategy_id">
                                        <option value="">No Strategy</option>
                                        @foreach($strategies as $strategy)
                                            <option value="{{ $strategy->id }}"
                                                {{ old('strategy_id', $productPrice->strategy_id) == $strategy->id ? 'selected' : '' }}>
                                                {{ $strategy->strategy_type ?? 'Strategy ID: ' . $strategy->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('strategy_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Effective Period Section -->
                        <div class="section-header">
                            <h6 class="section-title">Effective Period</h6>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="effective_from" class="form-label">Effective From</label>
                                    <input type="datetime-local" class="form-control @error('effective_from') is-invalid @enderror"
                                           name="effective_from" id="effective_from"
                                           value="{{ old('effective_from', $productPrice->effective_from ? \Carbon\Carbon::parse($productPrice->effective_from)->format('Y-m-d\TH:i') : '') }}">
                                    @error("effective_from")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="effective_to" class="form-label">Effective To</label>
                                    <input type="datetime-local" class="form-control @error('effective_to') is-invalid @enderror"
                                           name="effective_to" id="effective_to"
                                           value="{{ old('effective_to', $productPrice->effective_to ? \Carbon\Carbon::parse($productPrice->effective_to)->format('Y-m-d\TH:i') : '') }}">
                                    @error("effective_to")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Leave empty for indefinite period</small>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="section-header">
                            <h6 class="section-title">Additional Information</h6>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="reason_for_change" class="form-label">Reason for Change</label>
                                    <textarea class="form-control @error('reason_for_change') is-invalid @enderror"
                                              name="reason_for_change" id="reason_for_change" rows="4"
                                              placeholder="Explain why this price is being changed...">{{ old('reason_for_change', $productPrice->reason_for_change) }}</textarea>
                                    @error("reason_for_change")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="auto_generated" class="form-label">Entry Type</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="auto_generated" id="auto_generated"
                                               value="1" {{ old('auto_generated', $productPrice->auto_generated) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="auto_generated">
                                            Auto Generated Entry
                                        </label>
                                    </div>
                                    <small class="text-muted">Check if this price was automatically generated</small>
                                    @error("auto_generated")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Price Status Display -->
                                <div class="status-card">
                                    <label class="form-label">Current Status</label>
                                    <div id="price-status" class="mt-2">
                                        @php
                                            $now = now();
                                            $effectiveFrom = $productPrice->effective_from ? \Carbon\Carbon::parse($productPrice->effective_from) : null;
                                            $effectiveTo = $productPrice->effective_to ? \Carbon\Carbon::parse($productPrice->effective_to) : null;

                                            if (!$effectiveFrom) {
                                                $status = 'Inactive';
                                                $badgeClass = 'bg-secondary';
                                            } elseif ($effectiveFrom > $now) {
                                                $status = 'Upcoming';
                                                $badgeClass = 'bg-info';
                                            } elseif ($effectiveTo && $effectiveTo < $now) {
                                                $status = 'Expired';
                                                $badgeClass = 'bg-dark';
                                            } else {
                                                $status = 'Active';
                                                $badgeClass = 'bg-success';
                                            }
                                        @endphp
                                        <span class="badge {{ $badgeClass }} status-badge">{{ $status }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-end mt-5 gap-2">
                            <a href="{{ route('product_prices.show', $productPrice->id) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="button" class="btn btn-outline-info" onclick="previewChanges()">
                                <i class="fas fa-eye me-2"></i>Preview Changes
                            </button>
                            <button type="submit" class="btn btn-gradient-primary">
                                <i class="fas fa-save me-2"></i>Update Price Entry
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Changes Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-info border-radius-lg">
                    <h5 class="modal-title text-white" id="previewModalLabel">
                        <i class="fas fa-eye me-2"></i>Preview Price Changes
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="preview-section">
                                <h6 class="text-uppercase text-sm font-weight-bolder text-danger mb-3">
                                    <i class="fas fa-arrow-left me-2"></i>Current Values
                                </h6>
                                <div id="current-values" class="preview-content">
                                    <div class="preview-item">
                                        <strong>Price:</strong> {{ $productPrice->currency }} {{ number_format($productPrice->price, 2) }}
                                    </div>
                                    <div class="preview-item">
                                        <strong>Type:</strong> {{ ucfirst($productPrice->price_type) }}
                                    </div>
                                    <div class="preview-item">
                                        <strong>Margin:</strong> {{ $productPrice->margin_percent ? number_format($productPrice->margin_percent, 1) . '%' : 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="preview-section">
                                <h6 class="text-uppercase text-sm font-weight-bolder text-success mb-3">
                                    <i class="fas fa-arrow-right me-2"></i>New Values
                                </h6>
                                <div id="new-values" class="preview-content">
                                    <!-- Will be populated by JavaScript -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="btn btn-gradient-primary" onclick="document.getElementById('priceForm').submit();">
                        <i class="fas fa-check me-2"></i>Confirm Update
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Price Modal -->
    <div class="modal fade" id="recommendedPriceModal" tabindex="-1" aria-labelledby="recommendedPriceModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-gradient-success border-radius-lg">
                    <h5 class="modal-title text-white" id="recommendedPriceModalLabel">
                        <i class="fas fa-magic me-2"></i>Recommended Price
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="recommendedPriceContent">
                        <div class="text-center">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3">Calculating recommended price...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Close
                    </button>
                    <button type="button" class="btn btn-gradient-success" id="applyRecommendedPrice" style="display: none;">
                        <i class="fas fa-check me-2"></i>Apply Recommended Price
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>

        // ============================================
        // DEBOUNCE UTILITY FUNCTION (NEW)
        // ============================================
        function debounce(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        }

        // ============================================
        // REAL-TIME STRATEGY PREVIEW (NEW)
        // ============================================
        let isPreviewLoading = false;

        async function previewPricingStrategy() {
            const priceInput = document.getElementById('price');
            const strategySelect = document.querySelector('select[name="strategy_id"]');
            const productId = "{{ $productPrice->product_id }}";

            const price = parseFloat(priceInput.value);
            const strategyId = strategySelect.value;

            // Only trigger if price is valid
            if (!price || price <= 0) {
                return;
            }

            // If no strategy selected, just calculate margin and return
            if (!strategyId) {
                calculateMargin();
                return;
            }

            // Prevent multiple simultaneous requests
            if (isPreviewLoading) {
                return;
            }

            isPreviewLoading = true;

            // Show loading spinner
            const spinner = document.createElement('span');
            spinner.id = 'strategy-spinner';
            spinner.className = 'spinner-border spinner-border-sm ms-2';
            spinner.setAttribute('role', 'status');
            priceInput.parentElement.appendChild(spinner);

            try {
                const response = await fetch('/pricing/preview', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        price: price,
                        strategy_id: strategyId
                    })
                });

                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }

                const data = await response.json();

                // Update price field with final calculated price
                const finalPrice = data.final_price;
                const oldPrice = price;

                if (finalPrice !== oldPrice) {
                    priceInput.value = finalPrice.toFixed(2);

                    // Recalculate margin with new price
                    calculateMargin();

                    // Show success notification
                    const currencySymbol = getCurrencySymbol();

                    Swal.fire({
                        icon: 'success',
                        title: 'Strategy Applied',
                        html: `
                    <div class="text-start">
                        <p><strong>Original Price:</strong> ${currencySymbol}${oldPrice.toFixed(2)}</p>
                        <p><strong>New Price:</strong> ${currencySymbol}${finalPrice.toFixed(2)}</p>
                        ${data.applied_strategies && data.applied_strategies.length > 0 ?
                            `<p class="mb-0"><strong>Applied Strategies:</strong></p>
                            <ul class="text-muted small">
                                ${data.applied_strategies.map(s => `<li>${s}</li>`).join('')}
                            </ul>` : ''}
                    </div>
                `,
                        timer: 3000,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end',
                        customClass: {
                            popup: 'colored-toast'
                        }
                    });
                }

            } catch (error) {
                console.error('Error previewing strategy:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Preview Failed',
                    text: 'Could not preview pricing strategy. Please try again.',
                    timer: 3000,
                    showConfirmButton: false,
                    toast: true,
                    position: 'top-end'
                });
            } finally {
                // Remove spinner
                const existingSpinner = document.getElementById('strategy-spinner');
                if (existingSpinner) {
                    existingSpinner.remove();
                }
                isPreviewLoading = false;
            }
        }

        // Debounced version (500ms delay) - NEW
        const debouncedPreview = debounce(previewPricingStrategy, 500);

        // ============================================
        // HELPER FUNCTION (NEW)
        // ============================================
        function getCurrencySymbol() {
            const currency = document.getElementById('currency').value;
            const symbols = {
                'USD': '$',
                'EUR': '€',
                'GBP': '£',
                'JPY': '¥',
                'CAD': 'C$'
            };
            return symbols[currency] || '$';
        }

        // ============================================
        // EXISTING FUNCTIONS (UNCHANGED)
        // ============================================
        function updateCurrencySymbol() {
            const currency = document.getElementById('currency').value;
            const symbols = {
                'USD': '$',
                'EUR': '€',
                'GBP': '£',
                'JPY': '¥',
                'CAD': 'C$'
            };
            const symbol = symbols[currency] || '$';
            document.querySelectorAll('.currency-symbol').forEach(el => {
                el.textContent = symbol;
            });
        }

        function calculateMargin() {
            const price = parseFloat(document.getElementById('price').value) || 0;
            const margin = parseFloat(document.getElementById('margin_percent').value) || 0;
            const indicator = document.getElementById('margin-indicator');

            if (margin > 0) {
                let color = 'text-danger';
                let text = 'Low margin';
                let icon = 'fas fa-arrow-down';

                if (margin >= 30) {
                    color = 'text-success';
                    text = 'Excellent margin';
                    icon = 'fas fa-arrow-up';
                } else if (margin >= 15) {
                    color = 'text-warning';
                    text = 'Good margin';
                    icon = 'fas fa-minus';
                }

                indicator.innerHTML = `<div class="margin-indicator ${color}">
            <i class="${icon} me-1"></i>
            <span class="fw-bold">${text}</span>
            <small class="d-block">${margin.toFixed(1)}% profit margin</small>
        </div>`;
            } else {
                indicator.innerHTML = '';
            }
        }

        function getRecommendedPrice() {
            const btn = document.getElementById('recommendBtn');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
            btn.disabled = true;

            const productId = "{{ $productPrice->product_id }}";
            const currency = getCurrencySymbol();

            fetch(`/predict-price/${productId}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({})
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Network response was not ok");
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.error) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Prediction Failed',
                            text: data.error,
                        });
                        return;
                    }

                    const recommendedPrice = data.recommended_price;
                    const confidence = Math.round(data.confidence_score * 100);
                    const margin = data.expected_margin_pct;

                    const factors = [
                        'Market competition analysis',
                        'Historical sales performance',
                        'Current inventory levels',
                        'Seasonal demand patterns'
                    ];

                    let htmlContent = `
                <div class="text-center mb-4">
                    <h2 class="text-success mb-0">${currency} ${recommendedPrice.toFixed(2)}</h2>
                    <small class="text-muted">Recommended Price</small>
                </div>
                <div class="mb-3">
                    <strong>Expected Margin:</strong> ${margin.toFixed(2)}%
                </div>
                <div class="mb-3">
                    <strong>Confidence Level:</strong>
                    <div class="progress mt-1" style="height: 20px;">
                        <div class="progress-bar bg-success" style="width: ${confidence}%">
                            ${confidence}%
                        </div>
                    </div>
                </div>
                <div class="text-start">
                    <h6 class="fw-bold mb-2">Based on:</h6>
                    <ul class="list-unstyled">
                        ${factors.map(factor => `
                            <li class="mb-1">
                                <i class="fas fa-check-circle text-success me-2"></i>${factor}
                            </li>
                        `).join('')}
                    </ul>
                </div>
            `;

                    Swal.fire({
                        title: 'Recommended Price',
                        html: htmlContent,
                        width: 600,
                        showCancelButton: true,
                        confirmButtonText: 'Apply Price',
                        cancelButtonText: 'Close',
                        customClass: {
                            popup: 'rounded-4 shadow-lg'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('price').value = recommendedPrice;
                            calculateMargin();
                            // MODIFIED: Trigger strategy preview after applying recommended price
                            debouncedPreview();

                            Swal.fire({
                                icon: 'success',
                                title: 'Applied!',
                                text: `Recommended price ${currency} ${recommendedPrice.toFixed(2)} applied successfully.`,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    });
                })
                .catch(error => {
                    console.error("Error:", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong while fetching recommended price.'
                    });
                })
                .finally(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                });
        }

        function previewChanges() {
            const form = document.getElementById('priceForm');
            const formData = new FormData(form);

            let newValues = '';
            newValues += `<div class="preview-item"><strong>Price:</strong> ${document.getElementById('currency').value} ${parseFloat(formData.get('price') || 0).toFixed(2)}</div>`;
            newValues += `<div class="preview-item"><strong>Type:</strong> ${formData.get('price_type') || 'Not selected'}</div>`;
            newValues += `<div class="preview-item"><strong>Margin:</strong> ${formData.get('margin_percent') ? parseFloat(formData.get('margin_percent')).toFixed(1) + '%' : 'N/A'}</div>`;

            if (formData.get('effective_from')) {
                newValues += `<div class="preview-item"><strong>Effective From:</strong> ${new Date(formData.get('effective_from')).toLocaleString()}</div>`;
            }

            if (formData.get('effective_to')) {
                newValues += `<div class="preview-item"><strong>Effective To:</strong> ${new Date(formData.get('effective_to')).toLocaleString()}</div>`;
            }

            document.getElementById('new-values').innerHTML = newValues;

            const modal = new bootstrap.Modal(document.getElementById('previewModal'));
            modal.show();
        }

        // ============================================
        // INITIALIZE (MODIFIED)
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            updateCurrencySymbol();
            calculateMargin();

            // Add event listeners
            document.getElementById('margin_percent').addEventListener('input', calculateMargin);
            document.getElementById('currency').addEventListener('change', updateCurrencySymbol);

            // NEW: Add real-time strategy preview listeners
            document.getElementById('price').addEventListener('input', debouncedPreview);
            document.querySelector('select[name="strategy_id"]').addEventListener('change', debouncedPreview);

            // Apply recommended price
            document.getElementById('applyRecommendedPrice').addEventListener('click', function() {
                const recommendedPrice = this.getAttribute('data-price');
                document.getElementById('price').value = recommendedPrice;
                calculateMargin();

                // Close modal
                bootstrap.Modal.getInstance(document.getElementById('recommendedPriceModal')).hide();

                // Show success message
                const alert = document.createElement('div');
                alert.className = 'alert alert-success alert-dismissible fade show';
                alert.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            Recommended price applied successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
                document.querySelector('.card-body').prepend(alert);

                setTimeout(() => {
                    alert.remove();
                }, 5000);
            });

            // Validate effective dates
            document.getElementById('effective_from').addEventListener('change', function() {
                const from = new Date(this.value);
                const to = document.getElementById('effective_to').value;

                if (to && from > new Date(to)) {
                    alert('Effective from date cannot be later than effective to date');
                    this.value = '';
                }
            });

            document.getElementById('effective_to').addEventListener('change', function() {
                const to = new Date(this.value);
                const from = document.getElementById('effective_from').value;

                if (from && to < new Date(from)) {
                    alert('Effective to date cannot be earlier than effective from date');
                    this.value = '';
                }
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        .card {
            transition: all 0.3s ease;
            border-radius: 1rem;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .section-header {
            position: relative;
            margin-bottom: 1.5rem;
            margin-top: 2rem;
        }

        .section-header:first-child {
            margin-top: 0;
        }

        .section-title {
            font-size: 0.875rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #344767;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: linear-gradient(90deg, #5e72e4 0%, #825ee4 100%);
            border-radius: 1px;
        }

        .form-label {
            font-weight: 600;
            color: #344767;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #d2d6da;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #5e72e4;
            box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
        }

        .input-group-text {
            min-width: 45px;
            justify-content: center;
            background-color: #f8f9fa;
            border-color: #d2d6da;
            color: #67748e;
            font-weight: 600;
        }

        .currency-symbol {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%);
            color: white !important;
            border-color: #5e72e4 !important;
        }

        .form-check-input:checked {
            background-color: #5e72e4;
            border-color: #5e72e4;
        }

        .status-badge {
            font-size: 0.75em;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        .status-card {
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            padding: 1rem;
            text-align: center;
        }

        .margin-indicator {
            padding: 0.75rem;
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.9);
            border-left: 4px solid;
            transition: all 0.3s ease;
        }

        .margin-indicator.text-success {
            border-left-color: #82d616;
            background-color: rgba(130, 214, 22, 0.1);
        }

        .margin-indicator.text-warning {
            border-left-color: #fb6340;
            background-color: rgba(251, 99, 64, 0.1);
        }

        .margin-indicator.text-danger {
            border-left-color: #f5365c;
            background-color: rgba(245, 54, 92, 0.1);
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-gradient-primary {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%);
            border: none;
            color: white;
        }

        .btn-gradient-primary:hover {
            background: linear-gradient(87deg, #4c63d2 0, #7047d2 100%);
            color: white;
        }

        .btn-outline-white {
            border-color: rgba(255, 255, 255, 0.5);
            color: white;
        }

        .btn-outline-white:hover {
            background-color: white;
            color: #5e72e4;
        }

        .gap-2 {
            gap: 0.5rem !important;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 1rem;
            overflow: hidden;
        }

        .modal-header.bg-gradient-primary,
        .modal-header.bg-gradient-info,
        .modal-header.bg-gradient-success {
            border-bottom: none;
        }

        .modal-header.bg-gradient-primary {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%);
        }

        .modal-header.bg-gradient-info {
            background: linear-gradient(87deg, #11cdef 0, #1171ef 100%);
        }

        .modal-header.bg-gradient-success {
            background: linear-gradient(87deg, #2dce89 0, #2dcecc 100%);
        }

        .preview-section {
            background: rgba(248, 249, 250, 0.5);
            border-radius: 0.75rem;
            padding: 1.5rem;
            height: 100%;
        }

        .preview-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
            font-size: 0.875rem;
        }

        .preview-item:last-child {
            border-bottom: none;
        }

        .preview-content {
            background: white;
            border-radius: 0.5rem;
            padding: 1rem;
            border: 1px solid #e9ecef;
        }

        /* Recommended Price Modal Styles */
        .recommended-price-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 1rem;
        }

        .recommended-price-display h3 {
            font-size: 2.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .confidence-meter .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
        }

        .confidence-meter .progress-bar {
            border-radius: 4px;
            background: linear-gradient(90deg, #2dce89 0%, #2dcecc 100%);
        }

        .factors-list ul li {
            padding: 0.5rem 0;
            transition: all 0.2s ease;
        }

        .factors-list ul li:hover {
            padding-left: 0.5rem;
        }

        /* Loading Animation */
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }

        .spinner-border {
            animation: pulse 1.5s ease-in-out infinite;
        }

        /* Alert Styles */
        .alert {
            border-radius: 0.75rem;
            border: none;
            font-weight: 500;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(45, 206, 137, 0.15) 0%, rgba(45, 206, 204, 0.15) 100%);
            color: #0f5132;
            border-left: 4px solid #2dce89;
        }

        /* Card Header Gradient */
        .bg-gradient-primary {
            background: linear-gradient(87deg, #5e72e4 0, #825ee4 100%);
        }

        .card-header.bg-gradient-primary {
            border-bottom: none;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .section-header {
                margin-bottom: 1rem;
                margin-top: 1.5rem;
            }

            .recommended-price-display h3 {
                font-size: 2rem;
            }

            .btn {
                margin-bottom: 0.5rem;
            }

            .gap-2 {
                flex-direction: column;
            }

            .gap-2 > * {
                width: 100%;
            }
        }

        /* Form Focus States */
        .form-control:focus,
        .form-select:focus {
            border-color: #5e72e4;
            box-shadow: 0 0 0 0.2rem rgba(94, 114, 228, 0.25);
        }

        /* Custom Scrollbar for Modal */
        .modal-body {
            scrollbar-width: thin;
            scrollbar-color: #5e72e4 #f1f1f1;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #5e72e4;
            border-radius: 3px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #4c63d2;
        }
    </style>
@endpush
