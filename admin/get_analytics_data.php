<?php
session_start();
if (!isset($_SESSION['admin'])) {
    http_response_code(403);
    exit;
}
require_once '../config.php';

$time_period = isset($_GET['period']) ? $_GET['period'] : '30days';

// Calculate start date based on time period
$start_date = '';
switch ($time_period) {
    case 'today':
        $start_date = date('Y-m-d 00:00:00');
        break;
    case '7days':
        $start_date = date('Y-m-d 00:00:00', strtotime('-7 days'));
        break;
    case '30days':
    default:
        $start_date = date('Y-m-d 00:00:00', strtotime('-30 days'));
        break;
    case '90days':
        $start_date = date('Y-m-d 00:00:00', strtotime('-90 days'));
        break;
    case '1year':
        $start_date = date('Y-m-d 00:00:00', strtotime('-1 year'));
        break;
}

try {
    // REAL DATA QUERIES
    // Total Pageviews: count all rows in the visitors table
    $pageviews_stmt = $pdo->prepare("
        SELECT COUNT(*) FROM visitors
        WHERE created_at >= :start_date
    ");
    $pageviews_stmt->execute([':start_date' => $start_date]);
    $total_pageviews = $pageviews_stmt->fetchColumn();

    // Total Visitors: count distinct IP addresses
    $visitors_stmt = $pdo->prepare("
        SELECT COUNT(DISTINCT ip_address) FROM visitors
        WHERE created_at >= :start_date
    ");
    $visitors_stmt->execute([':start_date' => $start_date]);
    $total_visitors = $visitors_stmt->fetchColumn();

    // Traffic Sources: count visits by referrer
    $sources_stmt = $pdo->prepare("
        SELECT
            CASE
                WHEN referrer LIKE '%google%' THEN 'Organic Search'
                WHEN referrer LIKE '%bing%' THEN 'Organic Search'
                WHEN referrer LIKE '%yahoo%' THEN 'Organic Search'
                WHEN referrer LIKE '%facebook%' THEN 'Social Media'
                WHEN referrer LIKE '%twitter%' THEN 'Social Media'
                WHEN referrer LIKE '%linkedin%' THEN 'Social Media'
                WHEN referrer IS NULL OR referrer = '' THEN 'Direct'
                ELSE 'Referral'
            END as source,
            COUNT(*) as visitors_count
        FROM visitors
        WHERE created_at >= :start_date
        GROUP BY source
        ORDER BY visitors_count DESC
    ");
    $sources_stmt->execute([':start_date' => $start_date]);
    $traffic_sources_raw = $sources_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare traffic sources data for the dashboard
    $total_source_visits = array_sum(array_column($traffic_sources_raw, 'visitors_count'));
    $traffic_sources = array_map(function($source) use ($total_source_visits) {
        $source['percentage'] = $total_source_visits > 0 ? round(($source['visitors_count'] / $total_source_visits) * 100) : 0;
        $source['visitors'] = $source['visitors_count'];
        return $source;
    }, $traffic_sources_raw);

    // Popular Posts: count pageviews for each post URL
    $popular_posts_stmt = $pdo->prepare("
        SELECT page_url, COUNT(*) as views
        FROM visitors
        WHERE created_at >= :start_date
        GROUP BY page_url
        ORDER BY views DESC
        LIMIT 5
    ");
    $popular_posts_stmt->execute([':start_date' => $start_date]);
    $popular_posts_raw = $popular_posts_stmt->fetchAll(PDO::FETCH_ASSOC);

    $popular_posts = array_map(function($post) {
        return [
            'title' => htmlspecialchars($post['page_url']), // Using URL as a temporary title
            'views' => $post['views'],
            'engagement' => 0 // This still needs more advanced tracking
        ];
    }, $popular_posts_raw);
    
    // Total subscribers (still all-time)
    $subscribers_stmt = $pdo->query("SELECT COUNT(*) as total_subscribers FROM subscribers");
    $subscribers = $subscribers_stmt->fetchColumn();
    
    // Placeholder data for metrics that require more advanced logic
    $bounce_rate = rand(20, 50);
    $avg_session_duration = rand(60, 300);
    $conversion_rate = rand(1, 5);

    // Prepare chart data (this is still placeholder)
    $traffic_chart_data = [
        'labels' => [],
        'data' => []
    ];
    $num_days = ($time_period == 'today') ? 1 : ($time_period == '7days' ? 7 : 30);
    for ($i = $num_days - 1; $i >= 0; $i--) {
        $traffic_chart_data['labels'][] = date('M d', strtotime("-$i days"));
        $traffic_chart_data['data'][] = rand(50, 150);
    }

    // Combine all data into a single array
    $analytics_data = [
        'overview' => [
            'total_visitors' => $total_visitors,
            'total_pageviews' => $total_pageviews,
            'total_subscribers' => $subscribers,
            'bounce_rate' => $bounce_rate,
            'avg_session_duration' => $avg_session_duration,
            'conversion_rate' => $conversion_rate
        ],
        'traffic_sources' => $traffic_sources,
        'popular_posts' => $popular_posts,
        'top_countries' => [
            ['country' => 'Local', 'visitors' => $total_visitors, 'flag' => '🌐']
        ],
        'devices' => [
            ['device' => 'Desktop', 'percentage' => 100]
        ],
        'traffic_chart_data' => $traffic_chart_data
    ];

    header('Content-Type: application/json');
    echo json_encode($analytics_data);

} catch (PDOException $e) {
    error_log("Analytics API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'A database error occurred.']);
}
?>