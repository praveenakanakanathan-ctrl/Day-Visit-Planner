<?php
require_once 'config.php';
$pageTitle  = 'Tourist Places';
$activePage = 'places';

$filterCat = trim($_GET['category'] ?? '');


$categories = db()->query("SELECT * FROM category ORDER BY category_name")->fetch_all(MYSQLI_ASSOC);


if ($filterCat !== '') {
    $stmt = db()->prepare("
        SELECT tp.*, c.category_name
        FROM tourist_place tp
        JOIN category c ON tp.category_id = c.category_id
        WHERE c.category_name = ?
        ORDER BY tp.distance ASC
    ");
    $stmt->bind_param('s', $filterCat);
} else {
    $stmt = db()->prepare("
        SELECT tp.*, c.category_name
        FROM tourist_place tp
        JOIN category c ON tp.category_id = c.category_id
        ORDER BY tp.distance ASC
    ");
}
$stmt->execute();
$places = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>
<main>

<div class="page-hero">
    <h1>Tourist Places</h1>
    <p>Explore attractions within 25 km of Kilinochchi town centre</p>
</div>

<section class="section">
    <div class="container">

       
        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['msg']) ?></div>
        <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

      
        <div class="filter-bar">
            <a href="places.php" class="filter-btn <?= $filterCat === '' ? 'active' : '' ?>" data-category="all">🔍 All Places</a>
            <?php foreach ($categories as $cat): ?>
            <a href="places.php?category=<?= urlencode($cat['category_name']) ?>"
               class="filter-btn <?= $filterCat === $cat['category_name'] ? 'active' : '' ?>"
               data-category="<?= h($cat['category_name']) ?>">
                <?= catEmoji($cat['category_name']) ?> <?= h($cat['category_name']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <p id="resultCount" style="font-size:13px;color:var(--text-light);margin-bottom:20px;">
            Showing <strong><?= count($places) ?></strong> place<?= count($places) !== 1 ? 's' : '' ?>
            <?= $filterCat !== '' ? ' in <strong>' . h($filterCat) . '</strong>' : '' ?>
        </p>

       
        <?php if (empty($places)): ?>
        <div style="text-align:center;padding:60px 20px;">
            <div style="font-size:50px;margin-bottom:14px;">🔍</div>
            <h3 style="color:var(--text-mid);">No places found</h3>
            <p style="color:var(--text-light);margin:8px 0 20px;">Try a different category filter.</p>
            <a href="places.php" class="btn btn-outline">Clear Filter</a>
        </div>
        <?php else: ?>
        <div class="places-grid">
        <?php foreach ($places as $p):
            $inPlan = isset($_SESSION['visit_plan'][$p['place_id']]);
        ?>
            <div class="place-card" data-category="<?= h($p['category_name']) ?>">
                <a href="place.php?id=<?= $p['place_id'] ?>" style="display:contents;text-decoration:none;">
                    <div class="place-card-img" style="background:linear-gradient(135deg,<?= catColor($p['category_name']) ?>,#52B788);">
                        <span><?= catEmoji($p['category_name']) ?></span>
                        <?php if ($p['image'] && file_exists($p['image'])): ?>
                            <img src="<?= h($p['image']) ?>" alt="<?= h($p['place_name']) ?>">
                        <?php endif; ?>
                        <span class="cat-badge"><?= h($p['category_name']) ?></span>
                        <span class="dist-badge">📍 <?= $p['distance'] ?> km</span>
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
                        <input type="hidden" name="action"   value="<?= $inPlan ? 'remove' : 'add' ?>">
                        <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                        <input type="hidden" name="redirect" value="places.php<?= $filterCat !== '' ? '?category=' . urlencode($filterCat) : '' ?>">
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
        <?php endif; ?>

    </div>
</section>
</main>
<?php include 'includes/footer.php'; ?>
