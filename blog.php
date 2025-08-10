<?php
session_start();
require_once 'config/database.php';

// Sample blog posts data
$blog_posts = [
    [
        'id' => 1,
        'title' => '10 Must-Visit Hidden Gems in Europe',
        'excerpt' => 'Discover the lesser-known destinations that will make your European adventure truly unforgettable.',
        'content' => 'Europe is full of amazing destinations, but some of the best experiences come from visiting places that aren\'t on every tourist\'s radar...',
        'author' => 'Travel Expert',
        'date' => '2024-01-15',
        'category' => 'Travel Tips',
        'image' => 'https://images.unsplash.com/photo-1499856871958-5b9627545d1a?ixlib=rb-4.0.3',
        'read_time' => 5
    ],
    [
        'id' => 2,
        'title' => 'Complete Bali Itinerary: 7 Days of Paradise',
        'excerpt' => 'Plan your perfect week in Bali with our comprehensive guide covering temples, beaches, and culture.',
        'content' => 'Bali is a paradise island that offers something for every type of traveler. From spiritual temples to pristine beaches...',
        'author' => 'Island Explorer',
        'date' => '2024-01-12',
        'category' => 'Itineraries',
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3',
        'read_time' => 8
    ],
    [
        'id' => 3,
        'title' => 'Budget Travel: How to See the World for Less',
        'excerpt' => 'Smart strategies to make your travel dreams come true without breaking the bank.',
        'content' => 'Traveling doesn\'t have to be expensive. With the right planning and mindset, you can explore amazing destinations...',
        'author' => 'Budget Traveler',
        'date' => '2024-01-10',
        'category' => 'Budget Travel',
        'image' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?ixlib=rb-4.0.3',
        'read_time' => 6
    ],
    [
        'id' => 4,
        'title' => 'Photography Tips for Travelers',
        'excerpt' => 'Capture your travel memories like a pro with these essential photography techniques.',
        'content' => 'Great travel photography is about more than just having a good camera. It\'s about capturing the essence of a place...',
        'author' => 'Photo Pro',
        'date' => '2024-01-08',
        'category' => 'Photography',
        'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3',
        'read_time' => 7
    ],
    [
        'id' => 5,
        'title' => 'Solo Travel Safety: Essential Tips for Women',
        'excerpt' => 'Empowering women to travel safely and confidently around the world.',
        'content' => 'Solo travel can be one of the most rewarding experiences, but safety should always be a priority...',
        'author' => 'Solo Adventurer',
        'date' => '2024-01-05',
        'category' => 'Safety',
        'image' => 'https://images.unsplash.com/photo-1501594907352-04cda38ebc29?ixlib=rb-4.0.3',
        'read_time' => 4
    ],
    [
        'id' => 6,
        'title' => 'Best Time to Visit Popular Destinations',
        'excerpt' => 'Timing is everything! Learn when to visit your dream destinations for the best experience.',
        'content' => 'Choosing the right time to visit a destination can make or break your travel experience...',
        'author' => 'Seasonal Traveler',
        'date' => '2024-01-03',
        'category' => 'Travel Tips',
        'image' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3',
        'read_time' => 6
    ]
];

$category_filter = $_GET['category'] ?? '';
$search_query = $_GET['search'] ?? '';

$filtered_posts = array_filter($blog_posts, function($post) use ($category_filter, $search_query) {
    $matches_category = empty($category_filter) || $post['category'] === $category_filter;
    $matches_search = empty($search_query) || stripos($post['title'], $search_query) !== false || stripos($post['excerpt'], $search_query) !== false;
    
    return $matches_category && $matches_search;
});
$filtered_posts = array_values($filtered_posts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Guide - TravelEscape</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'partials/navbar.php'; ?>

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4 section-title">Travel Guide & Blog</h1>
                <p class="lead mb-4">Discover travel tips, itineraries, and inspiration for your next adventure</p>
            </div>
        </div>

        <!-- Search and Category Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Search articles..." value="<?php echo htmlspecialchars($search_query); ?>">
                            </div>
                            <div class="col-md-4">
                                <select name="category" class="form-select">
                                    <option value="">All Categories</option>
                                    <option value="Travel Tips" <?php echo $category_filter === 'Travel Tips' ? 'selected' : ''; ?>>Travel Tips</option>
                                    <option value="Itineraries" <?php echo $category_filter === 'Itineraries' ? 'selected' : ''; ?>>Itineraries</option>
                                    <option value="Budget Travel" <?php echo $category_filter === 'Budget Travel' ? 'selected' : ''; ?>>Budget Travel</option>
                                    <option value="Photography" <?php echo $category_filter === 'Photography' ? 'selected' : ''; ?>>Photography</option>
                                    <option value="Safety" <?php echo $category_filter === 'Safety' ? 'selected' : ''; ?>>Safety</option>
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

        <!-- Featured Post -->
        <?php if (!empty($filtered_posts)): ?>
            <div class="row mb-5">
                <div class="col-12">
                    <div class="card card-glass card-hover">
                        <div class="row g-0">
                            <div class="col-md-6">
                                <img src="<?php echo htmlspecialchars($filtered_posts[0]['image']); ?>" class="img-fluid h-100" style="object-fit: cover;" alt="<?php echo htmlspecialchars($filtered_posts[0]['title']); ?>">
                            </div>
                            <div class="col-md-6">
                                <div class="card-body p-4">
                                    <span class="badge badge-brand mb-2"><?php echo $filtered_posts[0]['category']; ?></span>
                                    <h2 class="card-title"><?php echo htmlspecialchars($filtered_posts[0]['title']); ?></h2>
                                    <p class="card-text"><?php echo htmlspecialchars($filtered_posts[0]['excerpt']); ?></p>
                                    <div class="d-flex align-items-center mb-3">
                                        <small class="text-muted me-3">
                                            <i class="fas fa-user me-1"></i><?php echo $filtered_posts[0]['author']; ?>
                                        </small>
                                        <small class="text-muted me-3">
                                            <i class="fas fa-calendar me-1"></i><?php echo date('M d, Y', strtotime($filtered_posts[0]['date'])); ?>
                                        </small>
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i><?php echo $filtered_posts[0]['read_time']; ?> min read
                                        </small>
                                    </div>
                                    <button class="btn btn-brand" onclick="readArticle(<?php echo $filtered_posts[0]['id']; ?>)">Read More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Blog Posts Grid -->
        <div class="row">
            <?php 
            $remaining_posts = array_slice($filtered_posts, 1);
            foreach ($remaining_posts as $post): 
            ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-glass card-hover h-100">
                        <img src="<?php echo htmlspecialchars($post['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($post['title']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <span class="badge badge-brand mb-2"><?php echo $post['category']; ?></span>
                            <h5 class="card-title"><?php echo htmlspecialchars($post['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                            <div class="d-flex align-items-center mb-3">
                                <small class="text-muted me-3">
                                    <i class="fas fa-user me-1"></i><?php echo $post['author']; ?>
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i><?php echo $post['read_time']; ?> min
                                </small>
                            </div>
                            <button class="btn btn-outline-brand btn-sm" onclick="readArticle(<?php echo $post['id']; ?>)">Read More</button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (empty($filtered_posts)): ?>
            <div class="text-center py-5">
                <h4 class="text-muted">No articles found matching your criteria</h4>
                <p class="text-muted">Try adjusting your search or category filter</p>
            </div>
        <?php endif; ?>

        <!-- Newsletter Signup -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card card-glass">
                    <div class="card-body text-center">
                        <h4>Get Travel Inspiration in Your Inbox</h4>
                        <p class="text-muted">Subscribe to our newsletter for the latest travel tips and destination guides</p>
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="email" class="form-control" placeholder="Enter your email">
                                    <button class="btn btn-brand" type="button">Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Article Modal -->
    <div class="modal fade" id="articleModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="articleTitle">Article Title</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="articleContent">
                    <!-- Article content will be loaded here -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-brand" onclick="saveArticle()">
                        <i class="fas fa-heart me-1"></i>Save Article
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'partials/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script>
        function readArticle(articleId) {
            // In a real app, this would fetch the full article content
            document.getElementById('articleTitle').textContent = 'Sample Article Title';
            document.getElementById('articleContent').innerHTML = `
                <p>This is a sample article content that would be loaded from the database in a real application.</p>
                <p>The article would contain the full text, images, and formatting as needed.</p>
                <p>Users can read the complete article and save it to their favorites for later reference.</p>
            `;
            new bootstrap.Modal(document.getElementById('articleModal')).show();
        }

        function saveArticle() {
            <?php if(!isset($_SESSION['user_id'])): ?>
                window.location.href = 'login.php';
            <?php else: ?>
                alert('Article saved to your favorites!');
            <?php endif; ?>
        }
    </script>
</body>
</html>
