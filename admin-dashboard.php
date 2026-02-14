<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

$page_title = 'Admin Dashboard';

// Handle approve action
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $event_id = intval($_GET['approve']);
    $stmt = $conn->prepare("UPDATE events SET approved = 1 WHERE id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    header('Location: admin-dashboard.php');
    exit;
}

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $event_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    header('Location: admin-dashboard.php');
    exit;
}

// Get statistics
$total_events = $conn->query("SELECT COUNT(*) as total FROM events")->fetch_assoc()['total'];
$pending_events = $conn->query("SELECT COUNT(*) as total FROM events WHERE approved = 0")->fetch_assoc()['total'];
$approved_events = $conn->query("SELECT COUNT(*) as total FROM events WHERE approved = 1")->fetch_assoc()['total'];
$total_contacts = $conn->query("SELECT COUNT(*) as total FROM contacts")->fetch_assoc()['total'];

// Get pending events
$pending_events_query = "SELECT * FROM events WHERE approved = 0 ORDER BY created_at DESC";
$pending_events_result = $conn->query($pending_events_query);

include 'includes/header.php';
?>

<div class="admin-container">
    <div class="admin-header">
        <div>
            <h1>Admin Dashboard</h1>
            <p style="color: var(--text-light);">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
        </div>
        <a href="admin-logout.php" class="btn btn-danger">Logout</a>
    </div>
    
    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-number"><?php echo $total_events; ?></div>
            <div class="admin-stat-label">Total Events</div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-number"><?php echo $pending_events; ?></div>
            <div class="admin-stat-label">Pending Approval</div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-number"><?php echo $approved_events; ?></div>
            <div class="admin-stat-label">Approved Events</div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-number"><?php echo $total_contacts; ?></div>
            <div class="admin-stat-label">Contact Messages</div>
        </div>
    </div>
    
    <div class="admin-section">
        <h2>Pending Events (<?php echo $pending_events; ?>)</h2>
        
        <?php if ($pending_events_result->num_rows > 0): ?>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Venue</th>
                            <th>Submitted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($event = $pending_events_result->fetch_assoc()): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                                <td><?php echo htmlspecialchars($event['category']); ?></td>
                                <td><?php echo date('d M Y', strtotime($event['event_date'])); ?></td>
                                <td><?php echo htmlspecialchars($event['venue']); ?></td>
                                <td><?php echo date('d M Y', strtotime($event['created_at'])); ?></td>
                                <td>
                                    <a href="admin-dashboard.php?approve=<?php echo $event['id']; ?>" 
                                       class="btn btn-small btn-success"
                                       onclick="return confirm('Approve this event?')">
                                        Approve
                                    </a>
                                    <a href="admin-dashboard.php?delete=<?php echo $event['id']; ?>" 
                                       class="btn btn-small btn-danger"
                                       onclick="return confirm('Delete this event?')">
                                        Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="text-align: center; padding: 2rem; color: var(--text-light);">
                No pending events. All submissions have been reviewed.
            </p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
