<?php
include 'db.php';

$page_title = "Admin Dashboard";
include 'header.php';

// 1. THỐNG KÊ NHANH (STAT CARDS)
$today = date('Y-m-d');

// Total Revenue Today
$rev_sql = $conn->query("SELECT SUM(total_amount) as total FROM orders WHERE status = 'Paid' AND DATE(paid_at) = '$today'");
$revenue = $rev_sql->fetch_assoc()['total'] ?? 0;

// Total Orders Today
$ord_sql = $conn->query("SELECT COUNT(id) as count FROM orders WHERE status = 'Paid' AND DATE(paid_at) = '$today'");
$orders_count = $ord_sql->fetch_assoc()['count'];

// Active Tables
$table_sql = $conn->query("SELECT COUNT(id) as count FROM dining_tables WHERE status = 'Occupied'");
$active_tables = $table_sql->fetch_assoc()['count'];

// 2. DỮ LIỆU BIỂU ĐỒ (Last 7 Days Revenue)
$chart_sql = $conn->query("SELECT DATE(paid_at) as order_date, SUM(total_amount) as daily_revenue 
                            FROM orders WHERE status = 'Paid' 
                            GROUP BY DATE(paid_at) ORDER BY order_date DESC LIMIT 7");
$dates = []; $revenues = [];
while($row = $chart_sql->fetch_assoc()) {
    $dates[] = date('M d', strtotime($row['order_date']));
    $revenues[] = $row['daily_revenue'];
}

// 3. TOP 5 BEST SELLERS
$top_sellers = $conn->query("SELECT m.item_name, SUM(od.quantity) as total_sold 
                             FROM order_details od 
                             JOIN menu_items m ON od.item_id = m.id 
                             GROUP BY od.item_id ORDER BY total_sold DESC LIMIT 5");
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
    
    .stat-card {
        background: var(--card-bg); padding: 20px; border-radius: 15px;
        display: flex; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: transform 0.3s;
    }
    .stat-card:hover { transform: translateY(-5px); }
    .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 15px; color: white; }
    
    .bg-1 { background: linear-gradient(135deg, #d4a373, #b98a5c); }
    .bg-2 { background: linear-gradient(135deg, #2ecc71, #27ae60); }
    .bg-3 { background: linear-gradient(135deg, #e74c3c, #c0392b); }

    .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
    .panel { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
    .panel h3 { font-family: 'Playfair Display', serif; margin-top: 0; color: var(--secondary-color); border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
</style>

<div class="dashboard-grid">
    <div class="stat-card">
        <div class="stat-icon bg-1"><i class="fas fa-coins"></i></div>
        <div><small style="color:#888">Today's Revenue</small><h2><?= number_format($revenue, 0, ',', '.') ?> đ</h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-2"><i class="fas fa-shopping-bag"></i></div>
        <div><small style="color:#888">Total Orders</small><h2><?= $orders_count ?></h2></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-3"><i class="fas fa-chair"></i></div>
        <div><small style="color:#888">Occupied Tables</small><h2><?= $active_tables ?></h2></div>
    </div>
</div>

<div class="main-grid">
    <div class="panel">
        <h3><i class="fas fa-chart-line"></i> Revenue Trend (Last 7 Days)</h3>
        <canvas id="revenueChart" style="max-height: 300px;"></canvas>
    </div>

    <div class="panel">
        <h3><i class="fas fa-trophy"></i> Best Sellers</h3>
        <table style="width:100%; border-collapse: collapse;">
            <?php while($item = $top_sellers->fetch_assoc()): ?>
            <tr style="border-bottom: 1px solid #f9f9f9;">
                <td style="padding: 12px 0;"><?= htmlspecialchars($item['item_name']) ?></td>
                <td style="text-align:right; font-weight:600; color:var(--primary-accent);"><?= $item['total_sold'] ?> <small>sold</small></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_reverse($dates)) ?>,
        datasets: [{
            label: 'Revenue',
            data: <?= json_encode(array_reverse($revenues)) ?>,
            borderColor: '#d4a373',
            backgroundColor: 'rgba(212, 163, 115, 0.1)',
            fill: true,
            tension: 0.4,
            pointRadius: 4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { callback: value => value.toLocaleString() + ' đ' } } }
    }
});
</script>

<?php include 'footer.php'; ?>