<?php
session_start();
require_once 'config/database.php';

// Sample destinations data (in real app, this would come from database)
$destinations = [
    [
        'id' => 1,
        'name' => 'Bali, Indonesia',
        'description' => 'Tropical paradise with beautiful beaches and rich culture',
        'price' => 899,
        'duration' => 7,
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3',
        'rating' => 4.8,
        'type' => 'Beach'
    ],
    [
        'id' => 2,
        'name' => 'Paris, France',
        'description' => 'The city of love with iconic landmarks and amazing cuisine',
        'price' => 1299,
        'duration' => 5,
        'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3',
        'rating' => 4.9,
        'type' => 'City'
    ],
    [
        'id' => 3,
        'name' => 'Santorini, Greece',
        'description' => 'Stunning sunsets and white-washed buildings by the sea',
        'price' => 1199,
        'duration' => 6,
        'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?ixlib=rb-4.0.3',
        'rating' => 4.7,
        'type' => 'Island'
    ],
    [
        'id' => 4,
        'name' => 'Tokyo, Japan',
        'description' => 'Modern metropolis with ancient traditions and amazing food',
        'price' => 1499,
        'duration' => 8,
        'image' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?ixlib=rb-4.0.3',
        'rating' => 4.6,
        'type' => 'City'
    ],
    [
        'id' => 5,
        'name' => 'Maldives',
        'description' => 'Crystal clear waters and overwater bungalows',
        'price' => 2499,
        'duration' => 7,
        'image' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8?ixlib=rb-4.0.3',
        'rating' => 4.9,
        'type' => 'Beach'
    ],
    [
        'id' => 6,
        'name' => 'New York, USA',
        'description' => 'The city that never sleeps with endless entertainment',
        'price' => 999,
        'duration' => 4,
        'image' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?ixlib=rb-4.0.3',
        'rating' => 4.5,
        'type' => 'City'
    ]
];

// Filter destinations based on search
$search = $_GET['search'] ?? '';
$type_filter = $_GET['type'] ?? '';
$price_filter = $_GET['price'] ?? '';

$filtered_destinations = array_filter($destinations, function($dest) use ($search, $type_filter, $price_filter) {
    $matches_search = empty($search) || stripos($dest['name'], $search) !== false || stripos($dest['description'], $search) !== false;
    $matches_type = empty($type_filter) || $dest['type'] === $type_filter;
    $matches_price = empty($price_filter) || $dest['price'] <= (int)$price_filter;
    
    return $matches_search && $matches_type && $matches_price;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinations - TravelEscape</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4 section-title">Explore Destinations</h1>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Search destinations..." value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                            <div class="col-md-3">
                                <select name="type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="Beach" <?php echo $type_filter === 'Beach' ? 'selected' : ''; ?>>Beach</option>
                                    <option value="City" <?php echo $type_filter === 'City' ? 'selected' : ''; ?>>City</option>
                                    <option value="Island" <?php echo $type_filter === 'Island' ? 'selected' : ''; ?>>Island</option>
                                    <option value="Mountain" <?php echo $type_filter === 'Mountain' ? 'selected' : ''; ?>>Mountain</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="price" class="form-select">
                                    <option value="">All Prices</option>
                                    <option value="1000" <?php echo $price_filter === '1000' ? 'selected' : ''; ?>>Under $1000</option>
                                    <option value="1500" <?php echo $price_filter === '1500' ? 'selected' : ''; ?>>Under $1500</option>
                                    <option value="2000" <?php echo $price_filter === '2000' ? 'selected' : ''; ?>>Under $2000</option>
                                    <option value="2500" <?php echo $price_filter === '2500' ? 'selected' : ''; ?>>Under $2500</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-brand w-100">Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Destinations Grid -->
        <div class="row">
            <?php foreach ($filtered_destinations as $dest): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-glass card-hover h-100 destination-card">
                        <img src="<?php echo htmlspecialchars($dest['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($dest['name']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title"><?php echo htmlspecialchars($dest['name']); ?></h5>
                                <span class="badge badge-brand"><?php echo $dest['type']; ?></span>
                            </div>
                            <p class="card-text"><?php echo htmlspecialchars($dest['description']); ?></p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fas fa-star accent"></i>
                                    <span class="ms-1"><?php echo $dest['rating']; ?></span>
                                </div>
                                <div>
                                    <i class="fas fa-clock text-muted"></i>
                                    <span class="ms-1"><?php echo $dest['duration']; ?> days</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="accent mb-0">$<?php echo number_format($dest['price']); ?></h6>
                                <div>
                                    <?php if(isset($_SESSION['user_id'])): ?>
                                        <button class="btn btn-outline-brand btn-sm me-2" onclick="saveDestination(<?php echo $dest['id']; ?>)">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    <?php endif; ?>
                                    <button class="btn btn-brand btn-sm" onclick="bookTrip(<?php echo $dest['id']; ?>)">
                                        Book Now
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($filtered_destinations)): ?>
            <div class="text-center py-5">
                <h4 class="text-muted">No destinations found matching your criteria</h4>
                <p class="text-muted">Try adjusting your search or filters</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Book Your Trip</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="bookingForm">
                        <div class="mb-3">
                            <label class="form-label">Departure Date</label>
                            <input type="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Number of Travelers</label>
                            <select class="form-select" required>
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                <option>4+</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Special Requests</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-brand" onclick="confirmBooking()">Confirm Booking</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function bookTrip(destinationId) {
            <?php if(!isset($_SESSION['user_id'])): ?>
                window.location.href = 'login.php';
            <?php else: ?>
                new bootstrap.Modal(document.getElementById('bookingModal')).show();
            <?php endif; ?>
        }

        function saveDestination(destinationId) {
            // In a real app, this would make an AJAX call to save the destination
            alert('Destination saved to your wishlist!');
        }

        function confirmBooking() {
            // In a real app, this would submit the booking form
            alert('Booking confirmed! You will receive a confirmation email shortly.');
            bootstrap.Modal.getInstance(document.getElementById('bookingModal')).hide();
        }
    </script>
</body>
</html>
