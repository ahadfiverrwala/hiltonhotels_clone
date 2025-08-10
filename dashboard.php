<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user's trips
$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id = ? ORDER BY departure_date DESC");
$stmt->execute([$user_id]);
$trips = $stmt->fetchAll();

// Get user's saved destinations
$stmt = $pdo->prepare("SELECT * FROM saved_destinations WHERE user_id = ?");
$stmt->execute([$user_id]);
$saved_destinations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TravelEscape</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Welcome back, <span class="accent"><?php echo htmlspecialchars($username); ?></span>!</h1>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card card-glass">
                    <div class="card-body text-center">
                        <i class="fas fa-plane fa-2x mb-2"></i>
                        <h4><?php echo count($trips); ?></h4>
                        <p class="mb-0">Total Trips</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-glass">
                    <div class="card-body text-center">
                        <i class="fas fa-heart fa-2x mb-2"></i>
                        <h4><?php echo count($saved_destinations); ?></h4>
                        <p class="mb-0">Saved Destinations</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card card-glass">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x mb-2"></i>
                        <h4>4.8</h4>
                        <p class="mb-0">Average Rating</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Trips -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Upcoming Trips</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($trips)): ?>
                            <p class="text-muted">No trips booked yet. <a href="destinations.php" class="accent">Start exploring!</a></p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($trips as $trip): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-body">
                                                <h6><?php echo htmlspecialchars($trip['destination']); ?></h6>
                                                <p class="text-muted mb-1">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?php echo date('M d, Y', strtotime($trip['departure_date'])); ?>
                                                </p>
                                                <p class="text-muted mb-2">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?php echo $trip['duration']; ?> days
                                                </p>
                                                <span class="badge badge-brand">$<?php echo $trip['price']; ?></span>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Saved Destinations -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-heart me-2"></i>Saved Destinations</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($saved_destinations)): ?>
                            <p class="text-muted">No saved destinations yet. <a href="destinations.php" class="accent">Discover places!</a></p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($saved_destinations as $dest): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <img src="<?php echo htmlspecialchars($dest['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($dest['name']); ?>">
                                            <div class="card-body">
                                                <h6><?php echo htmlspecialchars($dest['name']); ?></h6>
                                                <p class="text-muted"><?php echo htmlspecialchars($dest['description']); ?></p>
                                                <a href="destinations.php" class="btn btn-outline-brand btn-sm">View Details</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="destinations.php" class="btn btn-brand w-100">
                                    <i class="fas fa-search me-2"></i>Search Trips
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="blog.php" class="btn btn-outline-brand w-100">
                                    <i class="fas fa-book me-2"></i>Travel Guides
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#" class="btn btn-outline-brand w-100" onclick="alert('Profile editing coming soon!'); return false;">
                                    <i class="fas fa-user me-2"></i>Edit Profile
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="#" class="btn btn-outline-brand w-100" onclick="alert('Support coming soon!'); return false;">
                                    <i class="fas fa-headset me-2"></i>Get Support
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
