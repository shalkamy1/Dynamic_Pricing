@extends('layouts.master')

@section('title', 'Competitors - Argon Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item text-sm text-white active" aria-current="page">Competitors</li>
@endsection

@section('page-title', 'Competitors Management')

@section('content')
    <!-- Dashboard Stats Row -->
    <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Competitors</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $competitors->count() }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                <i class="ni ni-building text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Competitors</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $competitors->where('is_active', 1)->count() }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-success shadow text-center border-radius-md">
                                <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Premium Tier</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $competitors->where('market_position', 'premium')->count() }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-warning shadow text-center border-radius-md">
                                <i class="ni ni-diamond text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-8">
                            <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">High Priority (8-10)</p>
                                <h5 class="font-weight-bolder mb-0">
                                    {{ $competitors->where('monitoring_priority', '>=', 8)->count() }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-4 text-end">
                            <div class="icon icon-shape bg-gradient-info shadow text-center border-radius-md">
                                <i class="ni ni-favourite-28 text-lg opacity-10" aria-hidden="true"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mt-4">
        <div class="col-lg-7 mb-lg-0 mb-4">
            <div class="card">
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="d-flex flex-column h-100">
                                <p class="mb-1 pt-2 text-bold">Market Position</p>
                                <h5 class="font-weight-bolder">Distribution Analysis</h5>
                                <p class="mb-0 text-sm">
                                    <span class="text-success text-sm font-weight-bolder">Premium: {{ $competitors->where('market_position', 'premium')->count() }}</span><br>
                                    <span class="text-warning text-sm font-weight-bolder">Mid-Market: {{ $competitors->where('market_position', 'mid-market')->count() }}</span><br>
                                    <span class="text-info text-sm font-weight-bolder">Discount: {{ $competitors->where('market_position', 'discount')->count() }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-5 my-auto text-end">
                            <canvas id="marketPositionChart" width="100" height="70"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header pb-0">
                    <h6>Business Type Distribution</h6>
                    <p class="text-sm">
                        <span class="font-weight-bold">Competitor categories breakdown</span>
                    </p>
                </div>
                <div class="card-body p-3">
                    <canvas id="businessTypeChart" width="100" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Priority and Scraping Frequency Chart -->
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Monitoring Priority Distribution</h6>
                    <p class="text-sm mb-0">
                        Priority levels (1-10 scale)
                    </p>
                </div>
                <div class="card-body p-3">
                    <canvas id="priorityChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header pb-0">
                    <h6>Scraping Frequency Analysis</h6>
                    <p class="text-sm mb-0">
                        Average scraping intervals by competitor
                    </p>
                </div>
                <div class="card-body p-3">
                    <canvas id="scrapingChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Competitors Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="d-flex align-items-center">
                        <h6>Competitors List</h6>
                        <div class="ms-auto">
                            <button class="btn btn-info btn-sm me-2" onclick="exportCompetitors()">
                                <i class="fas fa-download me-2"></i>Export Data
                            </button>
                            <a href="{{ route('competitors.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-2"></i>Add New Competitor
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0" id="competitorsTable">
                            <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Competitor</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Business Type</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Position</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Priority (1-10)</th>
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Frequency</th>
{{--                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Last Scraped</th>--}}
                                <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                                <th class="text-secondary opacity-7">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($competitors as $competitor)
                                <tr>
                                    <td>
                                        <div class="d-flex px-2 py-1">
                                            <div class="d-flex flex-column justify-content-center">
                                                <h6 class="mb-0 text-sm">{{ $competitor->competitor_name }}</h6>
                                                <p class="text-xs text-secondary mb-0">
                                                    <a href="{{ $competitor->website_url }}" target="_blank" class="text-info">
                                                        {{ Str::limit($competitor->website_url, 30) }}
                                                    </a>
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <p class="text-xs font-weight-bold mb-0">{{ ucfirst(str_replace('_', ' ', $competitor->business_type ?? 'N/A')) }}</p>
                                    </td>
                                    <td class="align-middle text-center text-sm">
                                        @switch($competitor->market_position)
                                            @case('premium')
                                                <span class="badge badge-sm bg-gradient-warning">Premium</span>
                                                @break
                                            @case('mid-market')
                                                <span class="badge badge-sm bg-gradient-info">Mid-Market</span>
                                                @break
                                            @case('discount')
                                                <span class="badge badge-sm bg-gradient-success">Discount</span>
                                                @break
                                            @default
                                                <span class="badge badge-sm bg-gradient-dark">Unknown</span>
                                        @endswitch
                                    </td>
                                    <td class="align-middle text-center">
                                        @php
                                            $priority = $competitor->monitoring_priority;
                                            $badgeClass = 'bg-gradient-secondary';
                                            if($priority >= 8) $badgeClass = 'bg-gradient-danger';
                                            elseif($priority >= 6) $badgeClass = 'bg-gradient-warning';
                                            elseif($priority >= 4) $badgeClass = 'bg-gradient-info';
                                            else $badgeClass = 'bg-gradient-success';
                                        @endphp
                                        <span class="badge badge-sm {{ $badgeClass }}">{{ $priority ?? 'N/A' }}</span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <span class="text-secondary text-xs font-weight-bold">
                                            {{ $competitor->scraping_frequency_hours ? $competitor->scraping_frequency_hours . 'h' : 'N/A' }}
                                        </span>
                                    </td>
{{--                                    <td class="align-middle text-center">--}}
{{--                                        <span class="text-secondary text-xs font-weight-bold">--}}
{{--                                            @if($competitor->last_scraped_at)--}}
{{--                                                {{ $competitor->last_scraped_at->diffForHumans() }}--}}
{{--                                            @else--}}
{{--                                                Never--}}
{{--                                            @endif--}}
{{--                                        </span>--}}
{{--                                    </td>--}}
                                    <td class="align-middle text-center text-sm">
                                        @if($competitor->is_active)
                                            <span class="badge badge-sm bg-gradient-success">Active</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        {{--                                        <a href="{{ route('competitors.show', $competitor->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="View competitor">--}}
                                        {{--                                            <i class="fas fa-eye"></i>--}}
                                        {{--                                        </a>--}}
                                        {{--                                        <a href="{{ route('competitors.edit', $competitor->id) }}" class="text-secondary font-weight-bold text-xs me-2" data-toggle="tooltip" data-original-title="Edit competitor">--}}
                                        {{--                                            <i class="fas fa-edit"></i>--}}
                                        {{--                                        </a>--}}
                                        <a href="javascript:;" class="text-danger font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Delete competitor" onclick="deleteCompetitor({{ $competitor->id }})">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        @if($competitor->website_url)
                                            <a href="{{ $competitor->website_url }}" target="_blank" class="text-info font-weight-bold text-xs ms-2" data-toggle="tooltip" data-original-title="Visit website">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this competitor? This action cannot be undone and will remove all associated monitoring data.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

    <script>
        // Market Position Chart
        const marketPositionCtx = document.getElementById('marketPositionChart').getContext('2d');
        const marketPositionData = {
            premium: {{ $competitors->where('market_position', 'premium')->count() }},
            'mid-market': {{ $competitors->where('market_position', 'mid-market')->count() }},
            discount: {{ $competitors->where('market_position', 'discount')->count() }}
        };

        new Chart(marketPositionCtx, {
            type: 'doughnut',
            data: {
                labels: ['Premium', 'Mid-Market', 'Discount'],
                datasets: [{
                    data: Object.values(marketPositionData),
                    backgroundColor: ['#ffc107', '#17a2b8', '#28a745'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                cutout: '60%'
            }
        });

        // Business Type Chart
        const businessTypeCtx = document.getElementById('businessTypeChart').getContext('2d');
        const businessTypes = @json($competitors->groupBy('business_type')->map->count());

        new Chart(businessTypeCtx, {
            type: 'pie',
            data: {
                labels: Object.keys(businessTypes).map(type => type.charAt(0).toUpperCase() + type.slice(1).replace('_', ' ')),
                datasets: [{
                    data: Object.values(businessTypes),
                    backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#28a745', '#6f42c1', '#fd7e14'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: {
                                size: 10
                            }
                        }
                    }
                }
            }
        });

        // Priority Distribution Chart
        const priorityCtx = document.getElementById('priorityChart').getContext('2d');
        const priorities = @json($competitors->pluck('monitoring_priority')->filter()->values());
        const priorityDistribution = {};

        // Group priorities into ranges
        priorities.forEach(priority => {
            if (priority >= 8) priorityDistribution['High (8-10)'] = (priorityDistribution['High (8-10)'] || 0) + 1;
            else if (priority >= 6) priorityDistribution['Medium (6-7)'] = (priorityDistribution['Medium (6-7)'] || 0) + 1;
            else if (priority >= 4) priorityDistribution['Low (4-5)'] = (priorityDistribution['Low (4-5)'] || 0) + 1;
            else priorityDistribution['Very Low (1-3)'] = (priorityDistribution['Very Low (1-3)'] || 0) + 1;
        });

        new Chart(priorityCtx, {
            type: 'bar',
            data: {
                labels: Object.keys(priorityDistribution),
                datasets: [{
                    label: 'Number of Competitors',
                    data: Object.values(priorityDistribution),
                    backgroundColor: ['#dc3545', '#ffc107', '#17a2b8', '#28a745'],
                    borderColor: ['#dc3545', '#ffc107', '#17a2b8', '#28a745'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Count'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Scraping Frequency Chart
        const scrapingCtx = document.getElementById('scrapingChart').getContext('2d');
        const frequencies = @json($competitors->pluck('scraping_frequency_hours')->filter()->values());
        const competitorNames = @json($competitors->whereNotNull('scraping_frequency_hours')->pluck('competitor_name')->values());

        new Chart(scrapingCtx, {
            type: 'bar',
            data: {
                labels: competitorNames,
                datasets: [{
                    label: 'Scraping Frequency (Hours)',
                    data: frequencies,
                    backgroundColor: 'rgba(54, 162, 235, 0.8)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Hours'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Competitors'
                        },
                        ticks: {
                            maxRotation: 45
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Delete competitor function
        function deleteCompetitor(competitorId) {
            const form = document.getElementById('deleteForm');
            form.action = `/competitors/${competitorId}`;
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // Export competitors function
        function exportCompetitors() {
            // Simple CSV export
            let csv = 'ID,Name,Website,Business Type,Market Position,Priority (1-10),Frequency (Hours),Last Scraped,Status\n';

            @foreach($competitors as $competitor)
                csv += '"{{ $competitor->id }}",' +
                '"{{ $competitor->competitor_name }}",' +
                '"{{ $competitor->website_url }}",' +
                '"{{ $competitor->business_type }}",' +
                '"{{ $competitor->market_position }}",' +
                '"{{ $competitor->monitoring_priority }}",' +
                '"{{ $competitor->scraping_frequency_hours }}",' +
                '"{{ $competitor->last_scraped_at }}",' +
                '"{{ $competitor->is_active ? 'Active' : 'Inactive' }}"\n';
            @endforeach

            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.setAttribute('hidden', '');
            a.setAttribute('href', url);
            a.setAttribute('download', 'competitors_' + new Date().toISOString().split('T')[0] + '.csv');
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
        }

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-toggle="tooltip"]'));
            const tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endpush
