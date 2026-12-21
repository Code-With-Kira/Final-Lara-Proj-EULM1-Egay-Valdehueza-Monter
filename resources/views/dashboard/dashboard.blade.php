<x-app-layout>
    <x-slot name="header">
        <div class="ka-dashboard-heading">
            <div>
                <p class="ka-eyebrow">AGRICULTURAL OVERVIEW</p>
                <h2>Good day, {{ explode(' ', auth()->user()->name)[0] }}</h2>
                <p>Here is today's performance across your farm operations.</p>
            </div>
            <div class="ka-date-chip" aria-label="{{ now()->format('l, F d, Y') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="16" rx="3"/>
                    <path d="M8 3v4M16 3v4M3 10h18"/>
                </svg>
                {{ now()->format('M d, Y') }}
            </div>
        </div>
    </x-slot>

    <div class="ka-dashboard">
        <section class="ka-focus-hero">
            <div class="ka-focus-copy">
                <p class="ka-eyebrow">DAILY FOCUS</p>
                <h3>Keep every harvest moving with purpose.</h3>
                <p>
                    {{ $lowStockProducts->count() }}
                    {{ $lowStockProducts->count() === 1 ? 'product needs' : 'products need' }}
                    inventory attention today.
                </p>
                <a href="{{ route('inventory-alerts.index') }}" class="ka-focus-action">
                    Review inventory
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </a>
            </div>

            <div class="ka-focus-visual" aria-hidden="true">
                <div class="ka-focus-orbit ka-focus-orbit-one"></div>
                <div class="ka-focus-orbit ka-focus-orbit-two"></div>
                <div class="ka-focus-ring-pulse"></div>
                <div class="ka-focus-core">
                    <span data-count-up="{{ $lowStockProducts->count() }}">{{ number_format($lowStockProducts->count()) }}</span>
                    <small>Alerts</small>
                </div>
            </div>
        </section>

        <div class="ka-stat-grid">
            <article class="ka-stat-card ka-stat-featured">
                <div class="ka-stat-top">
                    <span class="ka-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/>
                            <path d="m4 9 6-4 6 7 5-5"/>
                        </svg>
                    </span>
                    <span class="ka-stat-badge">Today</span>
                </div>
                <p class="ka-stat-label">Today's Sales</p>
                <p class="ka-stat-value" data-count-up="{{ (float) $todaySales }}" data-count-prefix="₱" data-count-decimals="2">₱{{ number_format((float) $todaySales, 2) }}</p>
                <p class="ka-stat-meta">{{ $todaySaleCount }} completed {{ Str::plural('sale', $todaySaleCount) }}</p>
            </article>

            <article class="ka-stat-card">
                <div class="ka-stat-top">
                    <span class="ka-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                        </svg>
                    </span>
                </div>
                <p class="ka-stat-label">Monthly Sales</p>
                <p class="ka-stat-value" data-count-up="{{ (float) $monthlySales }}" data-count-prefix="₱" data-count-decimals="2">₱{{ number_format((float) $monthlySales, 2) }}</p>
                <p class="ka-stat-meta">Completed this month</p>
            </article>

            <article class="ka-stat-card">
                <div class="ka-stat-top">
                    <span class="ka-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M3 7h18l-2 11H5L3 7Z"/><path d="M8 7V5a4 4 0 0 1 8 0v2"/>
                        </svg>
                    </span>
                </div>
                <p class="ka-stat-label">Today's Purchases</p>
                <p class="ka-stat-value" data-count-up="{{ (float) $todayPurchases }}" data-count-prefix="₱" data-count-decimals="2">₱{{ number_format((float) $todayPurchases, 2) }}</p>
                <p class="ka-stat-meta">{{ $todayPurchaseCount }} purchases today</p>
            </article>

            <article class="ka-stat-card">
                <div class="ka-stat-top">
                    <span class="ka-stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 20V9l8-5 8 5v11"/><path d="M8 20v-7h8v7M8 10h.01M12 10h.01M16 10h.01"/>
                        </svg>
                    </span>
                </div>
                <p class="ka-stat-label">Total Products</p>
                <p class="ka-stat-value" data-count-up="{{ (int) $totalProducts }}">{{ number_format((int) $totalProducts) }}</p>
                <p class="ka-stat-meta">Registered products</p>
            </article>
        </div>

        <div class="ka-dashboard-grid">
            <section class="ka-panel ka-chart-panel">
                <div class="ka-panel-header">
                    <div>
                        <p class="ka-panel-kicker">PERFORMANCE</p>
                        <h3>Sales Overview</h3>
                    </div>
                    <span class="ka-period-chip">This month</span>
                </div>
                <div class="ka-chart-wrap">
                    <canvas id="salesChart" aria-label="Daily sales chart" role="img"></canvas>
                </div>
            </section>

            <div class="ka-insight-column">
                <a href="{{ route('inventory-alerts.index') }}" class="ka-panel ka-insight-card">
                    <div class="ka-insight-icon ka-insight-warning">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M12 3 2.8 20h18.4L12 3Z"/><path d="M12 9v5M12 17h.01"/>
                        </svg>
                    </div>
                    <div>
                        <p class="ka-stat-label">Low Stock Products</p>
                        <p class="ka-insight-value" data-count-up="{{ $lowStockProducts->count() }}">{{ number_format($lowStockProducts->count()) }}</p>
                        <p class="ka-stat-meta">At or below reorder level</p>
                    </div>
                    <svg class="ka-insight-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m9 18 6-6-6-6"/>
                    </svg>
                </a>

                @if (auth()->user()?->role === 'admin')
                    <a href="{{ route('users.index') }}" class="ka-panel ka-insight-card">
                        <div class="ka-insight-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                        </div>
                        <div>
                            <p class="ka-stat-label">Registered Users</p>
                            <p class="ka-insight-value" data-count-up="{{ (int) $totalUsers }}">{{ number_format((int) $totalUsers) }}</p>
                            <p class="ka-stat-meta">Admin and staff accounts</p>
                        </div>
                        <svg class="ka-insight-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="m9 18 6-6-6-6"/>
                        </svg>
                    </a>
                @endif
            </div>
        </div>

        <section class="ka-panel ka-recent-panel">
            <div class="ka-panel-header ka-table-header">
                <div>
                    <p class="ka-panel-kicker">LATEST ACTIVITY</p>
                    <h3>Recent Completed Sales</h3>
                </div>

                <a href="{{ route('sales.index') }}" class="ka-text-action">
                    View all
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="ka-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Recorded By</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentSales as $sale)
                            <tr>
                                <td class="ka-invoice">
                                    <span class="ka-invoice-dot"></span>{{ $sale->invoice_number }}
                                </td>
                                <td>{{ $sale->customer?->name ?? 'Walk-in Customer' }}</td>
                                <td>{{ $sale->sale_date?->format('M d, Y') ?? '—' }}</td>
                                <td>{{ $sale->user?->name ?? 'Unknown' }}</td>
                                <td class="text-right ka-table-total">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                                <td class="text-right"><a href="{{ route('sales.show', $sale) }}" class="ka-table-action">View</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="ka-empty-state">No completed sales have been recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', async function() {
            const countUpElements = document.querySelectorAll('[data-count-up]');
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            countUpElements.forEach(function(element) {
                const target = Number(element.dataset.countUp);
                const decimals = Number(element.dataset.countDecimals || 0);
                const prefix = element.dataset.countPrefix || '';
                const duration = 1400;
                const formatter = new Intl.NumberFormat('en-PH', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals
                });
                const formatValue = function(value) {
                    return prefix + formatter.format(value);
                };

                if (prefersReducedMotion) {
                    element.textContent = formatValue(target);
                    return;
                }

                const startTime = performance.now();
                const animateCount = function(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const easedProgress = 1 - Math.pow(1 - progress, 3);
                    element.textContent = formatValue(target * easedProgress);

                    if (progress < 1) {
                        requestAnimationFrame(animateCount);
                    } else {
                        element.textContent = formatValue(target);
                    }
                };

                requestAnimationFrame(animateCount);
            });

            const chartCanvas = document.getElementById('salesChart');

            if (!chartCanvas) {
                return;
            }

            const Chart = await window.loadDashboardChart();
            const labels = @json($chartLabels);
            const values = @json($chartValues);
            const formatSalesValue = function(value) {
                return '₱' + Number(value).toLocaleString('en-PH', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            };
            const salesValueLabels = {
                id: 'salesValueLabels',
                afterDatasetsDraw: function(chart) {
                    const dataset = chart.data.datasets[0];
                    const points = chart.getDatasetMeta(0).data;

                    chart.ctx.save();
                    chart.ctx.font = '600 11px sans-serif';
                    chart.ctx.fillStyle = '#166534';
                    chart.ctx.textAlign = 'center';

                    points.forEach(function(point, index) {
                        const value = Number(dataset.data[index]);

                        if (!Number.isFinite(value) || value <= 0) {
                            return;
                        }

                        const labelAbovePoint = point.y - 8 >= chart.chartArea.top + 12;
                        chart.ctx.textBaseline = labelAbovePoint ? 'bottom' : 'top';
                        chart.ctx.fillText(
                            formatSalesValue(value),
                            point.x,
                            point.y + (labelAbovePoint ? -8 : 8)
                        );
                    });

                    chart.ctx.restore();
                }
            };

            new Chart(chartCanvas, {
                type: 'line',
                plugins: [salesValueLabels],
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Sales (₱)',
                        data: values,
                        borderColor: '#24512f',
                        backgroundColor: 'rgba(110, 156, 71, 0.12)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3,
                        pointHoverRadius: 5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#24512f',
                        pointBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#173522',
                            titleColor: '#dfeadb',
                            bodyColor: '#ffffff',
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return '₱' + Number(context.parsed.y).toLocaleString(
                                        'en-PH', {
                                            minimumFractionDigits: 2,
                                            maximumFractionDigits: 2
                                        }
                                    );
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            border: { display: false },
                            grid: { color: '#edf1eb', drawTicks: false },
                            ticks: {
                                padding: 8,
                                color: '#929c94',
                                font: { size: 10 },
                                callback: function(value) {
                                    return '₱' + Number(value).toLocaleString('en-PH');
                                }
                            }
                        },
                        x: {
                            border: { display: false },
                            grid: { display: false },
                            ticks: {
                                color: '#929c94',
                                font: { size: 10 },
                                maxRotation: 0,
                                autoSkip: true,
                                maxTicksLimit: 8
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
