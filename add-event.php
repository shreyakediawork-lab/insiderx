<?php
require_once 'includes/db.php';
$page_title = 'Submit Event';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean_input($_POST['title']);
    $category = clean_input($_POST['category']);
    $description = clean_input($_POST['description']);
    $event_date = clean_input($_POST['event_date']);
    $start_time = clean_input($_POST['start_time']);
    $end_time = !empty($_POST['end_time']) ? clean_input($_POST['end_time']) : null;
    $venue = clean_input($_POST['venue']);
    $target_audience = clean_input($_POST['target_audience']);
    $registration_link = !empty($_POST['registration_link']) ? clean_input($_POST['registration_link']) : null;
    
    $errors = [];
    
    if (empty($title)) {
        $errors[] = 'Event title is required';
    }
    
    if (empty($category) || !in_array($category, get_categories())) {
        $errors[] = 'Please select a valid category';
    }
    
    if (empty($description)) {
        $errors[] = 'Event description is required';
    } elseif (strlen($description) < 50) {
        $errors[] = 'Event description should be at least 50 characters';
    }
    
    if (empty($event_date)) {
        $errors[] = 'Event date is required';
    } elseif (strtotime($event_date) < strtotime(date('Y-m-d'))) {
        $errors[] = 'Event date cannot be in the past';
    }
    
    if (empty($start_time)) {
        $errors[] = 'Start time is required';
    }
    
    if (empty($venue)) {
        $errors[] = 'Venue is required';
    }
    
    if (empty($target_audience)) {
        $errors[] = 'Target audience is required';
    }
    
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO events (title, category, description, event_date, start_time, end_time, venue, target_audience, registration_link, approved) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 0)");
        $stmt->bind_param("sssssssss", $title, $category, $description, $event_date, $start_time, $end_time, $venue, $target_audience, $registration_link);
        
        if ($stmt->execute()) {
            $success_message = 'Event submitted successfully! It will appear on InsiderX after admin approval.';
            $_POST = array();
        } else {
            $error_message = 'Something went wrong. Please try again later.';
        }
    } else {
        $error_message = implode('<br>', $errors);
    }
}

include 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-container" style="max-width: 800px;">
            <h1>Submit Your Event</h1>
            <p style="text-align: center; color: var(--text-light); margin-bottom: 2rem;">
                Organizing a youth event in Raipur? Share it with the community! All submissions are reviewed before publishing.
            </p>
            
            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo $success_message; ?></div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="add-event.php" id="eventForm">
                <div class="form-group">
                    <label for="title">Event Title *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="category">Category *</label>
                    <select id="category" name="category" class="form-control" required>
                        <option value="">Select a category</option>
                        <?php foreach(get_categories() as $cat): ?>
                            <option value="<?php echo $cat; ?>" <?php echo (isset($_POST['category']) && $_POST['category'] === $cat) ? 'selected' : ''; ?>>
                                <?php echo $cat; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="description">Event Description * (minimum 50 characters)</label>
                    <textarea id="description" name="description" class="form-control" rows="6" required><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="event_date">Event Date *</label>
                    <input type="date" id="event_date" name="event_date" class="form-control" 
                           value="<?php echo isset($_POST['event_date']) ? htmlspecialchars($_POST['event_date']) : ''; ?>" 
                           min="<?php echo date('Y-m-d'); ?>"
                           required>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="form-group">
                        <label for="start_time">Start Time *</label>
                        <input type="time" id="start_time" name="start_time" class="form-control" 
                               value="<?php echo isset($_POST['start_time']) ? htmlspecialchars($_POST['start_time']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="end_time">End Time (optional)</label>
                        <input type="time" id="end_time" name="end_time" class="form-control" 
                               value="<?php echo isset($_POST['end_time']) ? htmlspecialchars($_POST['end_time']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="venue">Venue *</label>
                    <input type="text" id="venue" name="venue" class="form-control" 
                           placeholder="e.g., Pt. Ravishankar Shukla University, Raipur"
                           value="<?php echo isset($_POST['venue']) ? htmlspecialchars($_POST['venue']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="target_audience">Target Audience *</label>
                    <input type="text" id="target_audience" name="target_audience" class="form-control" 
                           placeholder="e.g., College students, School students, Open to all"
                           value="<?php echo isset($_POST['target_audience']) ? htmlspecialchars($_POST['target_audience']) : ''; ?>" 
                           required>
                </div>
                
                <div class="form-group">
                    <label for="registration_link">Registration Link (optional)</label>
                    <input type="url" id="registration_link" name="registration_link" class="form-control" 
                           placeholder="https://example.com/register"
                           value="<?php echo isset($_POST['registration_link']) ? htmlspecialchars($_POST['registration_link']) : ''; ?>">
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Submit Event for Review</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
