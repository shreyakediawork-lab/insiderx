<?php
require_once 'includes/db.php';
$page_title = 'Events';

// Get filter parameters
$search = isset($_GET['q']) ? clean_input($_GET['q']) : '';
$category = isset($_GET['category']) ? clean_input($_GET['category']) : '';
$date_filter = isset($_GET['date']) ? clean_input($_GET['date']) : '';

// Build query
$query = "SELECT * FROM events WHERE approved = 1";
$params = [];
$types = '';

// Add search condition
if (!empty($search)) {
    $query .= " AND (title LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= 'ss';
}

// Add category filter
if (!empty($category)) {
    $query .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

// Add date filter
if ($date_filter === 'week') {
    $query .= " AND event_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
} elseif ($date_filter === 'month') {
    $query .= " AND MONTH(event_date) = MONTH(CURDATE()) AND YEAR(event_date) = YEAR(CURDATE())";
} else {
    $query .= " AND event_date >= CURDATE()";
}

$query .= " ORDER BY event_date ASC";

// Prepare and execute
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$events_result = $stmt->get_result();

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <h1 class="section-title">Browse Events</h1>
        
        <div class="filter-section">
            <form method="GET" action="events.php" class="filter-form">
                <div class="form-group">
                    <label for="search">Search Events</label>
                    <input type="text" id="search" name="q" class="form-control" 
                           placeholder="Search by title or description..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="form-control">
                        <option value="">All Categories</option>
                        <?php foreach(get_categories() as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="date">Date</label>
                    <select id="date" name="date" class="form-control">
                        <option value="" <?php echo $date_filter === '' ? 'selected' : ''; ?>>All Dates</option>
                        <option value="week" <?php echo $date_filter === 'week' ? 'selected' : ''; ?>>This Week</option>
                        <option value="month" <?php echo $date_filter === 'month' ? 'selected' : ''; ?>>This Month</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
        
        <?php if ($events_result->num_rows > 0): ?>
            <div class="events-grid">
                <?php while($event = $events_result->fetch_assoc()): ?>
                    <div class="event-card">
                        <div class="event-card-header">
                            <span class="event-category"><?php echo htmlspecialchars($event['category']); ?></span>
                            <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        </div>
                        <div class="event-card-body">
                            <div class="event-meta">
                                <div class="event-meta-item">
                                    <strong>📅 Date:</strong> <?php echo date('d M Y', strtotime($event['event_date'])); ?>
                                </div>
                                <div class="event-meta-item">
                                    <strong>🕐 Time:</strong> <?php echo date('g:i A', strtotime($event['start_time'])); ?>
                                    <?php if ($event['end_time']): ?>
                                        - <?php echo date('g:i A', strtotime($event['end_time'])); ?>
                                    <?php endif; ?>
                                </div>
                                <div class="event-meta-item">
                                    <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                                </div>
                                <div class="event-meta-item">
                                    <strong>👥 For:</strong> <?php echo htmlspecialchars($event['target_audience']); ?>
                                </div>
                            </div>
                            <p class="event-description">
                                <?php 
                                $description = htmlspecialchars($event['description']);
                                echo strlen($description) > 150 ? substr($description, 0, 150) . '...' : $description;
                                ?>
                            </p>
                            <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-events">
                <h3>No events found</h3>
                <p>No events match your search criteria. Try adjusting your filters or search terms.</p>
                <a href="events.php" class="btn btn-primary">View All Events</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
