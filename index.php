<?php
require_once 'config.php';
$pageTitle  = 'Home';
$activePage = 'home';

$totalPlaces = db()->query("SELECT COUNT(*) AS n FROM tourist_place")->fetch_assoc()['n'];
$totalCats   = db()->query("SELECT COUNT(*) AS n FROM category")->fetch_assoc()['n'];


$featured = db()->query("
    SELECT tp.*, c.category_name
    FROM tourist_place tp
    JOIN category c ON tp.category_id = c.category_id
    ORDER BY tp.distance ASC
    LIMIT 6
")->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>
<main>

    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">📍 Within 25 km Radius · Kilinochchi, Northern Province</div>
            <h1>Discover Kilinochchi's<br>Hidden Treasures</h1>
            <p>Plan your perfect one-day trip through the historical, natural, and cultural wonders of Northern Sri Lanka.</p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="num"><?= $totalPlaces ?>+</span>
                    <span class="lbl">Attractions</span>
                </div>
                <div class="hero-stat">
                    <span class="num">25</span>
                    <span class="lbl">km Radius</span>
                </div>
                <div class="hero-stat">
                    <span class="num"><?= $totalCats ?></span>
                    <span class="lbl">Categories</span>
                </div>
            </div>
            <div class="hero-btns">
                <a href="places.php" class="btn btn-accent btn-lg">Explore Places</a>
                <a href="planner.php" class="btn btn-lg" style="color:#fff;border:2px solid rgba(255,255,255,.45);background:transparent;">Plan My Day</a>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-hdr">
                <h2>Browse by Category</h2>
                <p>Explore different types of attractions in the Kilinochchi area</p>
            </div>
            <div class="cat-cards">
                <?php
                $cats = [
                    ['Heritage', '#6B3A2A', '#A0522D', '🏛️', 'Historical monuments and memorials that tell the story of Kilinochchi\'s past.'],
                    ['Nature',   '#1B4332', '#52B788', '🌿', 'Serene lakes, tanks, and parks offering peaceful natural retreats.'],
                    ['Religious', '#3C1464', '#7B3FA0', '🕌', 'Sacred temples and spiritual sites with deep cultural significance.'],
                    ['Cultural', '#7A3B00', '#C06000', '🎭', 'Experience the vibrant culture and traditions of Northern Sri Lanka.'],
                ];
                foreach ($cats as [$name, $c1, $c2, $emoji, $desc]):
                ?>
                    <a href="places.php?category=<?= urlencode($name) ?>" class="cat-card">
                        <div class="cat-card-img" style="background:linear-gradient(135deg,<?= $c1 ?>,<?= $c2 ?>);"><?= $emoji ?></div>
                        <div class="cat-card-body">
                            <h3><?= $name ?></h3>
                            <p><?= h($desc) ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    
    <section class="section" style="background:var(--card-bg);padding-top:52px;padding-bottom:64px;">
        <div class="container">
            <div class="section-hdr">
                <h2>Featured Attractions</h2>
                <p>Explore the most popular places within 25 km of Kilinochchi town</p>
            </div>

            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['msg']) ?></div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="places-grid">
                <?php foreach ($featured as $p):
                    $inPlan = isset($_SESSION['visit_plan'][$p['place_id']]);
                ?>
                    <div class="place-card">
                        <a href="place.php?id=<?= $p['place_id'] ?>" style="display:contents;text-decoration:none;">
                            <div class="place-card-img" style="background:linear-gradient(135deg,<?= catColor($p['category_name']) ?>,#52B788);">
                                <?php if (!empty($p['image']) && file_exists($p['image'])): ?>
                                    <img src="<?= h($p['image']) ?>" alt="<?= h($p['place_name']) ?>">
                                <?php else: ?>
                                    <span><?= catEmoji($p['category_name']) ?></span>
                                <?php endif; ?>
                                <span class="cat-badge"><?= h($p['category_name']) ?></span>
                                <span class="dist-badge">&#128205; <?= $p['distance'] ?> km</span>
                            </div>
                            <div class="place-card-body">
                                <h3><?= h($p['place_name']) ?></h3>
                                <div class="card-meta">
                                    <span>⏰ <?= h($p['opening_times'] ?: 'See details') ?></span>
                                </div>
                                <p><?= h($p['description']) ?></p>
                            </div>
                        </a>
                        <div class="place-card-footer">
                            <?php if (isUserLoggedIn()): ?>
                                <form method="POST" action="planner.php">
                                    <input type="hidden" name="action" value="<?= $inPlan ? 'remove' : 'add' ?>">
                                    <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                                    <input type="hidden" name="redirect" value="index.php">
                                    <button type="submit" class="btn btn-sm <?= $inPlan ? 'btn-success' : 'btn-accent' ?>">
                                        <?= $inPlan ? '✓ In Plan' : '+ Add to Plan' ?>
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="user_login.php" class="btn btn-sm btn-accent">&#128274; Login to Plan</a>
                            <?php endif; ?>
                            <a href="place.php?id=<?= $p['place_id'] ?>" class="btn btn-sm btn-primary">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="text-align:center;margin-top:36px;">
                <a href="places.php" class="btn btn-primary btn-lg">View All Places →</a>
            </div>
        </div>
    </section>

    
    <section class="section">
        <div class="container">
            <div class="section-hdr">
                <h2>How to Plan Your Visit</h2>
                <p>Four simple steps to create your perfect one-day Kilinochchi itinerary</p>
            </div>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="icon">🔍</div>
                    <h3>1. Browse Places</h3>
                    <p>Explore all tourist attractions and filter by category of interest.</p>
                </div>
                <div class="step-card">
                    <div class="icon">📋</div>
                    <h3>2. Add to Plan</h3>
                    <p>Select the places you want to visit and add them to your day plan.</p>
                </div>
                <div class="step-card">
                    <div class="icon">🗺️</div>
                    <h3>3. View Details</h3>
                    <p>Get descriptions, opening times, travel tips, and map locations.</p>
                </div>
                <div class="step-card">
                    <div class="icon">🎒</div>
                    <h3>4. Go Explore!</h3>
                    <p>Print or save your plan and enjoy your day trip around Kilinochchi.</p>
                </div>
            </div>
        </div>
    </section>

</main>
<?php include 'includes/footer.php'; ?>