@extends('admin.layouts.app')

@section('title', 'الإحصائيات والتحليلات')

@section('content')
<div class="container-fluid px-4 py-6">
    <!-- Page Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 saudi-bold">الإحصائيات والتحليلات</h1>
                <p class="text-gray-600 saudi-regular mt-1">تحليل شامل لزيارات الموقع الحقيقية</p>
            </div>
            <button onclick="exportData()" class="bg-brand-gold text-white px-6 py-3 rounded-lg hover:bg-brand-gold-light transition-colors duration-200 flex items-center gap-2 saudi-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                تصدير CSV
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 saudi-regular">من تاريخ</label>
                <input type="date" id="dateFrom" class="w-full border border-gray-300 rounded-lg px-4 py-2 saudi-regular" value="{{ \Carbon\Carbon::today()->subDays(30)->format('Y-m-d') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 saudi-regular">إلى تاريخ</label>
                <input type="date" id="dateTo" class="w-full border border-gray-300 rounded-lg px-4 py-2 saudi-regular" value="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 saudi-regular">فترات سريعة</label>
                <select id="quickFilter" class="w-full border border-gray-300 rounded-lg px-4 py-2 saudi-regular">
                    <option value="today">اليوم</option>
                    <option value="week">آخر 7 أيام</option>
                    <option value="month" selected>آخر 30 يوم</option>
                    <option value="3months">آخر 3 شهور</option>
                    <option value="year">السنة الحالية</option>
                </select>
            </div>
            <div class="flex items-end">
                <button onclick="applyFilters()" class="w-full bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary/90 transition-colors duration-200 saudi-bold">
                    تطبيق الفلتر
                </button>
            </div>
        </div>
    </div>

    <!-- Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Visits -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 saudi-regular">إجمالي الزيارات</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2 saudi-bold" id="totalVisits">0</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Unique Visitors -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 saudi-regular">زوار فريدون</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2 saudi-bold" id="uniqueVisitors">0</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Today Visits -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 saudi-regular">زيارات اليوم</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2 saudi-bold" id="todayVisits">0</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Week Visits -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 saudi-regular">زيارات الأسبوع</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2 saudi-bold" id="weekVisits">0</p>
                </div>
                <div class="bg-orange-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Timeline Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 saudi-bold">الزيارات اليومية</h3>
            <canvas id="timelineChart" height="300"></canvas>
        </div>

        <!-- Device Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 saudi-bold">توزيع الأجهزة</h3>
            <canvas id="deviceChart" height="300"></canvas>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- OS Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 saudi-bold">أنظمة التشغيل</h3>
            <canvas id="osChart" height="300"></canvas>
        </div>

        <!-- Browser Chart -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4 saudi-bold">المتصفحات</h3>
            <canvas id="browserChart" height="300"></canvas>
        </div>
    </div>

    <!-- Top Pages Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4 saudi-bold">الصفحات الأكثر زيارة</h3>
        <div class="overflow-x-auto">
            <table class="w-full" id="pagesTable">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-right py-3 px-4 text-sm font-semibold text-gray-700 saudi-bold">#</th>
                        <th class="text-right py-3 px-4 text-sm font-semibold text-gray-700 saudi-bold">الصفحة</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 saudi-bold">الزيارات</th>
                        <th class="text-center py-3 px-4 text-sm font-semibold text-gray-700 saudi-bold">زوار فريدون</th>
                    </tr>
                </thead>
                <tbody id="pagesTableBody">
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500 saudi-regular">جاري تحميل البيانات...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// تكوين الرسوم البيانية
const chartColors = {
    primary: '#a4a46b',
    secondary: '#64564a',
    blue: '#3B82F6',
    green: '#10B981',
    purple: '#8B5CF6',
    orange: '#F59E0B',
    red: '#EF4444',
    gray: '#6B7280',
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                font: {
                    family: 'sans-serif',
                    size: 12
                },
                padding: 15,
                usePointStyle: true,
            }
        }
    }
};

let timelineChart, deviceChart, osChart, browserChart;

// تحميل البيانات
async function loadAnalytics() {
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;
    const params = new URLSearchParams({ from, to });

    try {
        // تحميل البيانات العامة
        const overview = await fetch(`/admin/analytics/api/overview?${params}`).then(r => r.json());
        updateOverviewCards(overview);

        // تحميل بيانات الأجهزة
        const devices = await fetch(`/admin/analytics/api/devices?${params}`).then(r => r.json());
        updateDeviceChart(devices);

        // تحميل بيانات أنظمة التشغيل
        const os = await fetch(`/admin/analytics/api/os?${params}`).then(r => r.json());
        updateOSChart(os);

        // تحميل بيانات المتصفحات
        const browsers = await fetch(`/admin/analytics/api/browsers?${params}`).then(r => r.json());
        updateBrowserChart(browsers);

        // تحميل الخط الزمني
        const timeline = await fetch(`/admin/analytics/api/timeline?${params}`).then(r => r.json());
        updateTimelineChart(timeline);

        // تحميل أكثر الصفحات زيارة
        const pages = await fetch(`/admin/analytics/api/pages?${params}`).then(r => r.json());
        updatePagesTable(pages);

    } catch (error) {
        console.error('Error loading analytics:', error);
        alert('حدث خطأ في تحميل البيانات');
    }
}

// تحديث البطاقات العامة
function updateOverviewCards(data) {
    document.getElementById('totalVisits').textContent = formatNumber(data.total_visits);
    document.getElementById('uniqueVisitors').textContent = formatNumber(data.unique_visitors);
    document.getElementById('todayVisits').textContent = formatNumber(data.today_visits);
    document.getElementById('weekVisits').textContent = formatNumber(data.week_visits);
}

// تحديث رسم الأجهزة
function updateDeviceChart(data) {
    const ctx = document.getElementById('deviceChart').getContext('2d');
    
    if (deviceChart) {
        deviceChart.destroy();
    }

    const deviceColors = {
        'Mobile': chartColors.blue,
        'Desktop': chartColors.green,
        'Tablet': chartColors.purple,
    };

    deviceChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: data.map(d => d.label),
            datasets: [{
                data: data.map(d => d.value),
                backgroundColor: data.map(d => deviceColors[d.label] || chartColors.gray),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            ...chartOptions,
            plugins: {
                ...chartOptions.plugins,
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return ` ${context.label}: ${context.parsed} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
}

// تحديث رسم أنظمة التشغيل
function updateOSChart(data) {
    const ctx = document.getElementById('osChart').getContext('2d');
    
    if (osChart) {
        osChart.destroy();
    }

    osChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(d => d.label),
            datasets: [{
                label: 'الزيارات',
                data: data.map(d => d.value),
                backgroundColor: chartColors.primary,
                borderRadius: 6,
            }]
        },
        options: {
            ...chartOptions,
            indexAxis: 'y',
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}

// تحديث رسم المتصفحات
function updateBrowserChart(data) {
    const ctx = document.getElementById('browserChart').getContext('2d');
    
    if (browserChart) {
        browserChart.destroy();
    }

    browserChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: data.map(d => d.label),
            datasets: [{
                data: data.map(d => d.value),
                backgroundColor: [
                    chartColors.blue,
                    chartColors.green,
                    chartColors.orange,
                    chartColors.purple,
                    chartColors.red,
                    chartColors.gray,
                ],
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: chartOptions
    });
}

// تحديث الخط الزمني
function updateTimelineChart(data) {
    const ctx = document.getElementById('timelineChart').getContext('2d');
    
    if (timelineChart) {
        timelineChart.destroy();
    }

    timelineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.map(d => d.period),
            datasets: [
                {
                    label: 'الزيارات',
                    data: data.map(d => d.visits),
                    borderColor: chartColors.primary,
                    backgroundColor: chartColors.primary + '20',
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'زوار فريدون',
                    data: data.map(d => d.unique_visitors),
                    borderColor: chartColors.secondary,
                    backgroundColor: chartColors.secondary + '20',
                    fill: true,
                    tension: 0.4,
                }
            ]
        },
        options: {
            ...chartOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}

// تحديث جدول الصفحات
function updatePagesTable(data) {
    const tbody = document.getElementById('pagesTableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center py-8 text-gray-500 saudi-regular">لا توجد بيانات</td></tr>';
        return;
    }

    tbody.innerHTML = data.map((page, index) => `
        <tr class="border-b border-gray-100 hover:bg-gray-50">
            <td class="py-3 px-4 text-sm text-gray-700 saudi-regular">${index + 1}</td>
            <td class="py-3 px-4 text-sm text-gray-900 saudi-regular"><code class="bg-gray-100 px-2 py-1 rounded">${page.path}</code></td>
            <td class="py-3 px-4 text-sm text-gray-700 text-center saudi-bold">${formatNumber(page.visits)}</td>
            <td class="py-3 px-4 text-sm text-gray-700 text-center saudi-bold">${formatNumber(page.unique_visitors)}</td>
        </tr>
    `).join('');
}

// تنسيق الأرقام
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// تطبيق الفلاتر
function applyFilters() {
    loadAnalytics();
}

// الفلتر السريع
document.getElementById('quickFilter').addEventListener('change', function() {
    const today = new Date();
    let from, to = today.toISOString().split('T')[0];

    switch(this.value) {
        case 'today':
            from = to;
            break;
        case 'week':
            from = new Date(today.setDate(today.getDate() - 7)).toISOString().split('T')[0];
            break;
        case 'month':
            from = new Date(today.setDate(today.getDate() - 30)).toISOString().split('T')[0];
            break;
        case '3months':
            from = new Date(today.setMonth(today.getMonth() - 3)).toISOString().split('T')[0];
            break;
        case 'year':
            from = new Date(today.getFullYear(), 0, 1).toISOString().split('T')[0];
            break;
    }

    document.getElementById('dateFrom').value = from;
    document.getElementById('dateTo').value = to;
    loadAnalytics();
});

// تصدير البيانات
function exportData() {
    const from = document.getElementById('dateFrom').value;
    const to = document.getElementById('dateTo').value;
    window.location.href = `/admin/analytics/export?from=${from}&to=${to}`;
}

// تحميل البيانات عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    loadAnalytics();
});
</script>

<style>
.bg-brand-gold {
    background-color: #a4a46b;
}

.bg-brand-gold-light {
    background-color: #b8b87a;
}

canvas {
    max-height: 300px;
}
</style>
@endsection

