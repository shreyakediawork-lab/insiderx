<?php
require_once 'includes/db.php';

// Get event ID
$event_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch event details
$stmt = $conn->prepare("SELECT * FROM events WHERE id = ? AND approved = 1");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    $page_title = 'Event Not Found';
    include 'includes/header.php';
    ?>
    <section class="section">
        <div class="container">
            <div class="no-events">
                <h1>Event Not Found</h1>
                <p>Sorry, the event you're looking for doesn't exist or hasn't been approved yet.</p>
                <a href="events.php" class="btn btn-primary">Browse All Events</a>
            </div>
        </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

$page_title = $event['title'];
include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="event-detail-container">
            <div class="event-detail-header">
                <span class="event-category" style="font-size: 1rem; padding: 0.5rem 1rem;">
                    <?php echo htmlspecialchars($event['category']); ?>
                </span>
                <h1><?php echo htmlspecialchars($event['title']); ?></h1>
            </div>
            
            <div class="event-detail-meta">
                <div class="meta-item">
                    <span class="meta-label">📅 Date</span>
                    <span class="meta-value"><?php echo date('l, F d, Y', strtotime($event['event_date'])); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">🕐 Time</span>
                    <span class="meta-value">
                        <?php echo date('g:i A', strtotime($event['start_time'])); ?>
                        <?php if ($event['end_time']): ?>
                            - <?php echo date('g:i A', strtotime($event['end_time'])); ?>
                        <?php endif; ?>
                    </span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">📍 Venue</span>
                    <span class="meta-value"><?php echo htmlspecialchars($event['venue']); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">🏙️ City</span>
                    <span class="meta-value"><?php echo htmlspecialchars($event['city']); ?></span>
                </div>
                
                <div class="meta-item">
                    <span class="meta-label">👥 Target Audience</span>
                    <span class="meta-value"><?php echo htmlspecialchars($event['target_audience']); ?></span>
                </div>
            </div>
            
            <div class="event-detail-description">
                <h2 style="margin-bottom: 1rem; color: var(--text-dark);">About This Event</h2>
                <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
            </div>
            
            <?php if (!empty($event['registration_link'])): ?>
                <div class="event-detail-actions">
                    <a href="<?php echo htmlspecialchars($event['registration_link']); ?>" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn btn-primary" 
                       style="font-size: 1.1rem; padding: 1rem 2.5rem;">
                        Register Now →
                    </a>
                    <p style="margin-top: 1rem; color: var(--text-light); font-size: 0.9rem;">
                        Registration opens in a new tab
                    </p>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-color); text-align: center;">
                <a href="events.php" style="color: var(--primary-color); text-decoration: none; font-weight: 500;">
                    ← Back to All Events
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
