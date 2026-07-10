<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect('places.php');

$stmt = db()->prepare("
    SELECT tp.*, c.category_name
    FROM tourist_place tp
    JOIN category c ON tp.category_id = c.category_id
    WHERE tp.place_id = ?
");
$stmt->bind_param('i', $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) redirect('places.php');

$pageTitle  = $p['place_name'];
$activePage = 'places';
$inPlan     = isset($_SESSION['visit_plan'][$p['place_id']]);


$mapEmbed = '';
if ($p['map_location']) {
    if (preg_match('/q=([\d.\-]+),([\d.\-]+)/', $p['map_location'], $m)) {
        $mapEmbed = "https://maps.google.com/maps?q={$m[1]},{$m[2]}&z=14&output=embed";
    }
}

$hasImage = !empty($p['image']) && file_exists($p['image']);

include 'includes/header.php';
?>
<main>

<div class="detail-hero">

    <?php if ($hasImage): ?>
       
        <img src="<?= h($p['image']) ?>" alt="<?= h($p['place_name']) ?>">
    <?php else: ?>
       
        <span style="position:relative;z-index:1;font-size:90px;"><?= catEmoji($p['category_name']) ?></span>
    <?php endif; ?>

    <div class="overlay"></div>
    <div class="hero-label">
        <h1><?= h($p['place_name']) ?></h1>
    </div>
</div>

<div class="detail-body">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
        <a href="places.php" class="btn btn-outline btn-sm">&larr; Back to Places</a>

        <?php if (isUserLoggedIn()): ?>
        <form method="POST" action="planner.php">
            <input type="hidden" name="action"   value="<?= $inPlan ? 'remove' : 'add' ?>">
            <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
            <input type="hidden" name="redirect" value="place.php?id=<?= $p['place_id'] ?>">
            <button type="submit" class="btn btn-lg <?= $inPlan ? 'btn-success' : 'btn-accent' ?>">
                <?= $inPlan ? '&#10003; Already in Your Plan' : '+ Add to Day Plan' ?>
            </button>
        </form>
        <?php else: ?>
        <a href="user_login.php" class="btn btn-lg btn-accent">&#128274; Login to Add to Plan</a>
        <?php endif; ?>
    </div>

    <div class="detail-meta">
        <span class="meta-tag green"><?= catEmoji($p['category_name']) ?> <?= h($p['category_name']) ?></span>
        <span class="meta-tag gold">&#128205; <?= $p['distance'] ?> km from Kilinochchi centre</span>
        <?php if ($p['opening_times']): ?>
        <span class="meta-tag blue">&#9200; <?= h($p['opening_times']) ?></span>
        <?php endif; ?>
        <?php if ($p['map_location']): ?>
        <a href="<?= h($p['map_location']) ?>" target="_blank" rel="noopener" class="meta-tag purple">&#128506; Open in Google Maps</a>
        <?php endif; ?>
    </div>

    
    <div class="detail-section">
        <h3>About This Place</h3>
        <p><?= h($p['description']) ?></p>
    </div>

    
    <?php if ($p['opening_times']): ?>
    <div class="detail-section">
        <h3>&#9200; Opening Times</h3>
        <div class="opening-box">
            <p><?= h($p['opening_times']) ?></p>
        </div>
    </div>
    <?php endif; ?>

   
    <?php if ($p['travel_tips']): ?>
    <div class="detail-section">
        <h3>&#9992; Travel Tips</h3>
        <div class="tips-box">
            <p><?= h($p['travel_tips']) ?></p>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if ($mapEmbed): ?>
    <div class="detail-section">
        <h3>&#128205; Location on Map</h3>
        <div class="map-embed">
            <iframe
                src="<?= h($mapEmbed) ?>"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
    <?php endif; ?>

    <div style="margin-top:36px;padding-top:24px;border-top:2px solid var(--border);display:flex;gap:12px;flex-wrap:wrap;">
        <?php if (isUserLoggedIn()): ?>
        <form method="POST" action="planner.php">
            <input type="hidden" name="action"   value="<?= $inPlan ? 'remove' : 'add' ?>">
            <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
            <input type="hidden" name="redirect" value="place.php?id=<?= $p['place_id'] ?>">
            <button type="submit" class="btn btn-lg <?= $inPlan ? 'btn-success' : 'btn-accent' ?>">
                <?= $inPlan ? '&#10003; In Your Plan' : '+ Add to Day Plan' ?>
            </button>
        </form>
        <a href="planner.php" class="btn btn-primary btn-lg">&#128467; View My Plan</a>
        <?php else: ?>
        <a href="user_login.php" class="btn btn-accent btn-lg">&#128274; Login to Add to Plan</a>
        <?php endif; ?>
        <a href="places.php" class="btn btn-outline btn-lg">&larr; All Places</a>
    </div>

</div>
</main>
<?php include 'includes/footer.php'; ?>