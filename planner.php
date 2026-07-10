<?php
require_once 'config.php';

requireUserLogin();
$pageTitle  = 'Day Planner';
$activePage = 'planner';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action']   ?? '';
    $place_id = (int)($_POST['place_id'] ?? 0);
    $raw_redir = $_POST['redirect'] ?? 'planner.php';

   
    $allowed = ['index.php', 'places.php', 'planner.php', 'place.php'];
    $base = strtok($raw_redir, '?');
    $redirect = in_array($base, $allowed) ? $raw_redir : 'planner.php';

    if (!isset($_SESSION['visit_plan'])) {
        $_SESSION['visit_plan'] = [];
    }

    if ($action === 'add' && $place_id > 0) {
    if (isset($_SESSION['visit_plan'][$place_id])) {
        $_SESSION['flash'] = ['type' => 'info', 'msg' => 'This place is already in your visit plan.'];
    } else {
        $stmt = db()->prepare("
            SELECT tp.*, c.category_name
            FROM tourist_place tp
            JOIN category c ON tp.category_id = c.category_id
            WHERE tp.place_id = ?
        ");
        $stmt->bind_param('i', $place_id);
        $stmt->execute();
        $place = $stmt->get_result()->fetch_assoc();
        if ($place) {
            $_SESSION['visit_plan'][$place_id] = $place;

            $uid = userId(); 
          
            $today = date('Y-m-d');
            $chk = db()->prepare(
                "SELECT plan_id FROM visit_plan WHERE user_id = ? AND plan_date = ?"
            );
            $chk->bind_param('is', $uid, $today);
            $chk->execute();
            $existing = $chk->get_result()->fetch_assoc();

            if ($existing) {
                $plan_id = $existing['plan_id'];
            } else {
                $ins = db()->prepare(
                    "INSERT INTO visit_plan (user_id, plan_date) VALUES (?, ?)"
                );
                $ins->bind_param('is', $uid, $today);
                $ins->execute();
                $plan_id = db()->insert_id;
            }

          
            $dup = db()->prepare(
                "SELECT plan_place_id FROM plan_place WHERE plan_id = ? AND place_id = ?"
            );
            $dup->bind_param('ii', $plan_id, $place_id);
            $dup->execute();
            if ($dup->get_result()->num_rows === 0) {
                $pp = db()->prepare(
                    "INSERT INTO plan_place (plan_id, place_id) VALUES (?, ?)"
                );
                $pp->bind_param('ii', $plan_id, $place_id);
                $pp->execute();
            }
           

            $_SESSION['flash'] = ['type' => 'success', 'msg' => '"' . $place['place_name'] . '" added to your visit plan!'];
        }
    }
    redirect($redirect);
}

    if ($action === 'remove' && $place_id > 0) {
    unset($_SESSION['visit_plan'][$place_id]);

    $uid = userId();
    $today = date('Y-m-d');
    $chk = db()->prepare(
        "SELECT plan_id FROM visit_plan WHERE user_id = ? AND plan_date = ?"
    );
    $chk->bind_param('is', $uid, $today);
    $chk->execute();
    $existing = $chk->get_result()->fetch_assoc();
    if ($existing) {
        $del = db()->prepare(
            "DELETE FROM plan_place WHERE plan_id = ? AND place_id = ?"
        );
        $del->bind_param('ii', $existing['plan_id'], $place_id);
        $del->execute();
    }
    

    $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Place removed from your visit plan.'];
    redirect($redirect);
}

    if ($action === 'clear') {
    $_SESSION['visit_plan'] = [];

    
    $uid = userId();
    $today = date('Y-m-d');
    $chk = db()->prepare(
        "SELECT plan_id FROM visit_plan WHERE user_id = ? AND plan_date = ?"
    );
    $chk->bind_param('is', $uid, $today);
    $chk->execute();
    $existing = $chk->get_result()->fetch_assoc();
    if ($existing) {
        $del = db()->prepare("DELETE FROM plan_place WHERE plan_id = ?");
        $del->bind_param('i', $existing['plan_id']);
        $del->execute();
    }
    
    $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Your visit plan has been cleared.'];
    redirect('planner.php');
}
}


$plan    = array_values($_SESSION['visit_plan'] ?? []);
$planIds = array_column($plan, 'place_id');


if (!empty($planIds)) {
    $inList = implode(',', array_map('intval', $planIds));
    $sql    = "SELECT tp.*, c.category_name FROM tourist_place tp
               JOIN category c ON tp.category_id = c.category_id
               WHERE tp.place_id NOT IN ($inList) ORDER BY tp.distance ASC LIMIT 6";
} else {
    $sql = "SELECT tp.*, c.category_name FROM tourist_place tp
            JOIN category c ON tp.category_id = c.category_id
            ORDER BY tp.distance ASC LIMIT 6";
}
$suggestions = db()->query($sql)->fetch_all(MYSQLI_ASSOC);

include 'includes/header.php';
?>
<main>

    <div class="page-hero">
        <h1>🗓️ My One-Day Visit Plan</h1>
        <p>Select places, organise your day, then print and go explore!</p>
    </div>

    <section class="section">
        <div class="container">

           
            <?php if (isset($_SESSION['flash'])): ?>
                <div class="alert alert-<?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['msg']) ?></div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <div class="planner-layout">

               
                <div>
                    <?php if (empty($plan)): ?>
                       
                        <div class="plan-summary" style="text-align:center;padding:52px 24px;">
                            <div style="font-size:68px;margin-bottom:18px;">🗺️</div>
                            <h2 style="color:var(--primary);">Your Plan is Empty</h2>
                            <p style="color:var(--text-light);margin:12px 0 24px;max-width:400px;margin-left:auto;margin-right:auto;">
                                Browse tourist places below and click <strong>"+ Add to Plan"</strong> to build your personalised one-day visit plan.
                            </p>
                            <a href="places.php" class="btn btn-primary btn-lg">Browse All Places →</a>
                        </div>

                    <?php else: ?>
                       
                        <div class="plan-summary">
                            <div class="plan-summary-hdr">
                                <h2>🗓️ My Kilinochchi Day Visit</h2>
                                <p><?= date('l, d F Y') ?> &nbsp;·&nbsp; <?= count($plan) ?> place<?= count($plan) > 1 ? 's' : '' ?> selected &nbsp;·&nbsp; Starting from Kilinochchi town</p>
                            </div>

                            <?php
                            $startHour = 7; 
                            $hoursSpan = 11; 
                            $step = count($plan) > 1 ? round($hoursSpan / count($plan)) : 2;
                            foreach ($plan as $i => $p):
                                $h  = $startHour + ($step * $i);
                                $ts = ($h % 12 ?: 12) . ':00 ' . ($h < 12 ? 'AM' : 'PM');
                            ?>
                                <div class="plan-row">
                                    <div class="plan-row-num"><?= $i + 1 ?></div>
                                    <div class="plan-row-info">
                                        <h4><?= h($p['place_name']) ?></h4>
                                        <p>
                                            <?= catEmoji($p['category_name']) ?> <?= h($p['category_name']) ?>
                                            &nbsp;·&nbsp; 📍 <?= $p['distance'] ?> km
                                            &nbsp;·&nbsp; ⏰ Approx. <?= $ts ?>
                                            <?= $p['opening_times'] ? '&nbsp;·&nbsp; 🕐 ' . h($p['opening_times']) : '' ?>
                                        </p>
                                    </div>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                                        <input type="hidden" name="redirect" value="planner.php">
                                        <button type="submit" class="btn btn-sm btn-danger">Remove</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>

                            <div style="margin-top:20px;padding:14px 16px;background:var(--light-bg);border-radius:8px;font-size:13px;color:var(--text-mid);display:flex;gap:24px;flex-wrap:wrap;">
                                <span><strong>Total Places:</strong> <?= count($plan) ?></span>
                                <span><strong>Farthest Stop:</strong> <?= max(array_column($plan, 'distance')) ?> km from centre</span>
                            </div>

                            <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;padding-top:18px;border-top:1px solid var(--border);">
                                <button onclick="window.print()" class="btn btn-primary">🖨️ Print / Save Plan</button>
                                <form method="POST" onsubmit="return confirm('This will remove all places from your plan. Are you sure?');">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-danger">🗑️ Clear All</button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                   
                    <?php if (!empty($suggestions)): ?>
                        <div style="margin-top:36px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;flex-wrap:wrap;gap:8px;">
                                <h3 style="color:var(--primary);font-size:18px;">
                                    <?= empty($plan) ? 'Start Adding Places' : 'Add More Places' ?>
                                </h3>
                                <a href="places.php" class="btn btn-outline btn-sm">Browse All →</a>
                            </div>
                            <div class="places-grid">
                                <?php foreach ($suggestions as $p): ?>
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
                                            <form method="POST">
                                                <input type="hidden" name="action" value="add">
                                                <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                                                <input type="hidden" name="redirect" value="planner.php">
                                                <button type="submit" class="btn btn-sm btn-accent">+ Add to Plan</button>
                                            </form>
                                            <a href="place.php?id=<?= $p['place_id'] ?>" class="btn btn-sm btn-primary">View Details</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

               
                <div>
                    <div class="sidebar-panel">
                        <h3>📋 Your Plan</h3>
                        <div class="sub"><?= count($plan) ?> place<?= count($plan) !== 1 ? 's' : '' ?> selected</div>

                        <?php if (empty($plan)): ?>
                            <div class="plan-empty">
                                <div class="icon">🗺️</div>
                                <p>No places added yet.<br>Browse places and click<br>"+ Add to Plan".</p>
                            </div>
                        <?php else: ?>
                            <ul class="plan-list">
                                <?php foreach ($plan as $i => $p): ?>
                                    <li class="plan-item">
                                        <div class="plan-num"><?= $i + 1 ?></div>
                                        <div class="plan-info">
                                            <div class="name"><?= h($p['place_name']) ?></div>
                                            <div class="meta">📍 <?= $p['distance'] ?> km &nbsp;·&nbsp; <?= h($p['category_name']) ?></div>
                                        </div>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                                            <input type="hidden" name="redirect" value="planner.php">
                                            <button type="submit" class="plan-rm-btn" title="Remove">✕</button>
                                        </form>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--border);display:flex;flex-direction:column;gap:10px;">
                                <button onclick="window.print()" class="btn btn-primary btn-block">🖨️ Print Plan</button>
                                <form method="POST" onsubmit="return confirm('Clear your entire plan?');">
                                    <input type="hidden" name="action" value="clear">
                                    <button type="submit" class="btn btn-danger btn-block">🗑️ Clear All</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>

                   
                    <div class="tips-sidebar">
                        <h4>💡 Day Trip Tips</h4>
                        <ul>
                            <li>🌅 Start early — aim for 6:30–7:00 AM</li>
                            <li>🥤 Carry drinking water and snacks</li>
                            <li>👗 Dress modestly for temple visits</li>
                            <li>🚗 Hire a local tuk-tuk or car for the day</li>
                            <li>🌞 Avoid outdoor visits between 11 AM–2 PM</li>
                            <li>📷 Best photography at golden hour</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>
<?php include 'includes/footer.php'; ?>