<?php
require_once 'includes/db.php';
$page_title = 'Home';

// Get upcoming approved events (limit 6)
$events_query = "SELECT * FROM events WHERE approved = 1 AND event_date >= CURDATE() ORDER BY event_date ASC LIMIT 6";
$events_result = $conn->query($events_query);

// Get statistics
$total_events_query = "SELECT COUNT(*) as total FROM events WHERE approved = 1";
$total_events = $conn->query($total_events_query)->fetch_assoc()['total'];

$this_month_query = "SELECT COUNT(*) as total FROM events WHERE approved = 1 AND MONTH(event_date) = MONTH(CURDATE()) AND YEAR(event_date) = YEAR(CURDATE())";
$this_month_events = $conn->query($this_month_query)->fetch_assoc()['total'];

$categories_count = count(get_categories());

// Get testimonials
$testimonials_query = "SELECT * FROM testimonials ORDER BY created_at DESC LIMIT 3";
$testimonials_result = $conn->query($testimonials_query);

include 'includes/header.php';
?>

<section class="hero">
    <div class="container">
        <h1>Discover Youth Events in Raipur</h1>
        <p>InsiderX is your one-stop platform to explore, connect, and participate in exciting youth-focused events across Raipur. From academic competitions to cultural festivals, tech workshops to leadership programs - find opportunities that inspire and empower.</p>
        <a href="events.php" class="btn">Explore All Events</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Upcoming Events</h2>
        <p class="section-subtitle">Check out the latest events happening in Raipur designed specifically for youth</p>
        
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
                            </div>
                            <div class="event-meta-item">
                                <strong>📍 Venue:</strong> <?php echo htmlspecialchars($event['venue']); ?>
                            </div>
                        </div>
                        <p class="event-description">
                            <?php 
                            $description = htmlspecialchars($event['description']);
                            echo strlen($description) > 120 ? substr($description, 0, 120) . '...' : $description;
                            ?>
                        </p>
                        <a href="event-detail.php?id=<?php echo $event['id']; ?>" class="btn btn-primary">View Details</a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        
        <div style="text-align: center; margin-top: 2rem;">
            <a href="events.php" class="btn">View All Events</a>
        </div>
    </div>
</section>

<section class="section" style="background: white;">
    <div class="container">
        <h2 class="section-title">InsiderX By The Numbers</h2>
        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-number"><?php echo $total_events; ?></span>
                <span class="stat-label">Total Events Listed</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $this_month_events; ?></span>
                <span class="stat-label">Events This Month</span>
            </div>
            <div class="stat-card">
                <span class="stat-number"><?php echo $categories_count; ?></span>
                <span class="stat-label">Event Categories</span>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">What Students Say</h2>
        <p class="section-subtitle">Hear from youth who discovered amazing opportunities through InsiderX</p>
        
        <div class="testimonials-grid">
            <?php while($testimonial = $testimonials_result->fetch_assoc()): ?>
                <div class="testimonial-card">
                    <p class="testimonial-message">"<?php echo htmlspecialchars($testimonial['message']); ?>"</p>
                    <div class="testimonial-author">
                        <span class="testimonial-name"><?php echo htmlspecialchars($testimonial['name']); ?></span>
                        <span class="testimonial-role"><?php echo htmlspecialchars($testimonial['role']); ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
