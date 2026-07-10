<?php
require_once '../config.php';
requireAdmin();

$user_id = (int)($_GET['user_id'] ?? 0);
if ($user_id <= 0) {
    redirect('dashboard.php');
}


$stmt = db()->prepare("SELECT * FROM user WHERE user_id = ?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
    redirect('dashboard.php');
}


$stmt = db()->prepare("
    SELECT vp.plan_id, vp.plan_date, vp.created_at,
           tp.place_name, tp.distance, tp.opening_times,
           c.category_name
    FROM visit_plan vp
    LEFT JOIN plan_place pp ON pp.plan_id = vp.plan_id
    LEFT JOIN tourist_place tp ON tp.place_id = pp.place_id
    LEFT JOIN category c ON c.category_id = tp.category_id
    WHERE vp.user_id = ?
    ORDER BY vp.plan_id DESC, tp.distance ASC
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);


$plans = [];
foreach ($rows as $row) {
    $pid = $row['plan_id'];
    if (!isset($plans[$pid])) {
        $plans[$pid] = [
            'plan_id'    => $pid,
            'plan_date'  => $row['plan_date'],
            'created_at' => $row['created_at'],
            'places'     => []
        ];
    }
    if ($row['place_name']) {
        $plans[$pid]['places'][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Plan – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar">
    <a class="navbar-brand" href="../index.php">
        <div class="brand-icon">&#127807;</div>
        <div>
            <span class="brand-text">Kilinochchi Explorer</span>
            <span class="brand-sub">Admin Panel</span>
        </div>
    </a>
    <ul class="nav-links">
        <li><a href="../index.php" target="_blank">&#127760; View Site</a></li>
        <li><a href="logout.php">&#128682; Logout</a></li>
    </ul>
</nav>

<div class="admin-wrap">
    <aside class="admin-sidebar">
        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="active">&#128202; Dashboard</a></li>
            <li><a href="places.php">&#128205; Manage Places</a></li>
            <li><a href="add_place.php">&#10133; Add New Place</a></li>
            <hr class="sidebar-divider">
            <li><a href="../index.php" target="_blank">&#127760; View Public Site</a></li>
            <li><a href="logout.php">&#128682; Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">

       
        <div style="margin-bottom:20px;">
            <a href="dashboard.php" class="btn btn-outline btn-sm">&#8592; Back to Dashboard</a>
        </div>

        
        <div style="background:var(--card-bg);border-radius:var(--radius);padding:24px 28px;border:1px solid var(--border);margin-bottom:28px;display:flex;align-items:center;gap:20px;flex-wrap:wrap;">
            <div style="width:56px;height:56px;background:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:24px;flex-shrink:0;">
                &#128100;
            </div>
            <div>
                <h1 style="font-size:22px;color:var(--primary);margin-bottom:4px;"><?= h($user['name']) ?></h1>
                <p style="color:var(--text-mid);font-size:14px;margin-bottom:2px;">&#9993; <?= h($user['email']) ?></p>
                <p style="color:var(--text-light);font-size:12px;">
                    Registered: <?= date('d M Y, h:i A', strtotime($user['created_at'])) ?>
                    &nbsp;|&nbsp;
                    <?= count($plans) ?> plan<?= count($plans) != 1 ? 's' : '' ?> created
                </p>
            </div>
            <div style="margin-left:auto;display:flex;gap:12px;flex-wrap:wrap;">
                <div style="text-align:center;background:var(--light-bg);padding:12px 20px;border-radius:10px;border:1px solid var(--border);">
                    <div style="font-size:22px;font-weight:700;color:var(--primary);font-family:'Playfair Display',serif;"><?= count($plans) ?></div>
                    <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;letter-spacing:.05em;">Plans</div>
                </div>
                <div style="text-align:center;background:var(--light-bg);padding:12px 20px;border-radius:10px;border:1px solid var(--border);">
                    <div style="font-size:22px;font-weight:700;color:var(--primary);font-family:'Playfair Display',serif;">
                        <?= array_sum(array_map(fn($p) => count($p['places']), $plans)) ?>
                    </div>
                    <div style="font-size:11px;color:var(--text-light);text-transform:uppercase;letter-spacing:.05em;">Total Places</div>
                </div>
            </div>
        </div>

        
        <?php if (empty($plans)): ?>
        <div style="background:var(--card-bg);border-radius:var(--radius);padding:48px;text-align:center;border:1px solid var(--border);">
            <div style="font-size:48px;margin-bottom:12px;">&#128467;</div>
            <h3 style="color:var(--text-mid);">No visit plans yet</h3>
            <p style="color:var(--text-light);margin-top:6px;font-size:14px;">This user has not created any visit plans yet.</p>
        </div>

        <?php else: ?>
        <?php foreach ($plans as $plan): ?>
        <div style="background:var(--card-bg);border-radius:var(--radius);border:1px solid var(--border);margin-bottom:20px;overflow:hidden;">

            
            <div style="background:var(--primary);padding:16px 22px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                <div>
                    <span style="color:#fff;font-family:'Playfair Display',serif;font-size:16px;font-weight:600;">
                        &#128467; Plan #<?= $plan['plan_id'] ?>
                    </span>
                    <span style="color:rgba(255,255,255,0.65);font-size:12px;margin-left:12px;">
                        Created: <?= date('d M Y, h:i A', strtotime($plan['created_at'])) ?>
                    </span>
                </div>
                <span style="background:rgba(255,255,255,0.15);color:#fff;padding:4px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                    <?= count($plan['places']) ?> place<?= count($plan['places']) != 1 ? 's' : '' ?>
                </span>
            </div>

            
            <?php if (empty($plan['places'])): ?>
            <div style="padding:20px 22px;color:var(--text-light);font-size:13px;">No places added to this plan.</div>
            <?php else: ?>
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--light-bg);">
                        <th style="padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--primary);font-weight:700;">#</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--primary);font-weight:700;">Place Name</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--primary);font-weight:700;">Category</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--primary);font-weight:700;">Distance</th>
                        <th style="padding:10px 16px;text-align:left;font-size:11px;text-transform:uppercase;letter-spacing:.05em;color:var(--primary);font-weight:700;">Opening Times</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($plan['places'] as $i => $place): ?>
                <tr style="border-top:1px solid var(--border);">
                    <td style="padding:12px 16px;color:var(--text-light);font-size:13px;"><?= $i + 1 ?></td>
                    <td style="padding:12px 16px;">
                        <strong style="color:var(--primary);font-size:14px;"><?= h($place['place_name']) ?></strong>
                    </td>
                    <td style="padding:12px 16px;font-size:13px;color:var(--text-mid);">
                        <?= catEmoji($place['category_name']) ?> <?= h($place['category_name']) ?>
                    </td>
                    <td style="padding:12px 16px;font-size:13px;color:var(--text-mid);"><?= $place['distance'] ?> km</td>
                    <td style="padding:12px 16px;font-size:12px;color:var(--text-light);"><?= h($place['opening_times'] ?: '—') ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>

    </main>
</div>
</body>
</html>
