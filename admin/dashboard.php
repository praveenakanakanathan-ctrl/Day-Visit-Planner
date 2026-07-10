<?php
require_once '../config.php';
requireAdmin();

$totalUsers = db()->query("SELECT COUNT(*) AS n FROM user")->fetch_assoc()['n'];
$totalPlaces = db()->query("SELECT COUNT(*) AS n FROM tourist_place")->fetch_assoc()['n'];

$users = db()->query("
    SELECT u.user_id, u.name, u.email, u.created_at,
           COUNT(DISTINCT vp.plan_id) AS plan_count,
           COUNT(DISTINCT pp.place_id) AS places_count
    FROM user u
    LEFT JOIN visit_plan vp ON vp.user_id = u.user_id
    LEFT JOIN plan_place pp ON pp.plan_id = vp.plan_id
    GROUP BY u.user_id, u.name, u.email, u.created_at
    ORDER BY u.created_at DESC
")->fetch_all(MYSQLI_ASSOC);
$totalCats   = db()->query("SELECT COUNT(*) AS n FROM category")->fetch_assoc()['n'];
$totalPlans  = db()->query("SELECT COUNT(*) AS n FROM visit_plan")->fetch_assoc()['n'];

$byCat = db()->query("
    SELECT c.category_name, COUNT(tp.place_id) AS cnt
    FROM category c
    LEFT JOIN tourist_place tp ON c.category_id = tp.category_id
    GROUP BY c.category_id, c.category_name ORDER BY cnt DESC
")->fetch_all(MYSQLI_ASSOC);

$recent = db()->query("
    SELECT tp.*, c.category_name FROM tourist_place tp
    JOIN category c ON tp.category_id = c.category_id
    ORDER BY tp.place_id DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Dashboard – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <nav class="navbar">
        <a class="navbar-brand" href="../index.php">
            <div class="brand-icon" style="background:none;padding:0;width:42px;height:42px;flex-shrink:0;">
                <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" width="42" height="42">
                    <circle cx="50" cy="50" r="48" fill="#1B4332" />
                    <circle cx="50" cy="50" r="43" fill="none" stroke="#D4A017" stroke-width="1.5" stroke-dasharray="4 3" />
                    <polygon points="50,10 46,32 50,28 54,32" fill="#D4A017" />
                    <polygon points="50,90 46,68 50,72 54,68" fill="#ffffff" opacity="0.7" />
                    <polygon points="90,50 68,46 72,50 68,54" fill="#ffffff" opacity="0.7" />
                    <polygon points="10,50 32,46 28,50 32,54" fill="#ffffff" opacity="0.7" />
                    <circle cx="50" cy="50" r="9" fill="#D4A017" />
                    <circle cx="50" cy="50" r="4" fill="#1B4332" />
                    <circle cx="50" cy="50" r="1.5" fill="#D4A017" />
                    <path d="M44,44 Q32,30 26,20 Q36,32 42,44" fill="#52B788" opacity="0.9" />
                    <path d="M56,44 Q68,30 74,20 Q64,32 58,44" fill="#52B788" opacity="0.9" />
                    <text x="50" y="16" text-anchor="middle" font-family="Georgia,serif" font-size="10" font-weight="700" fill="#D4A017">N</text>
                </svg>
            </div>
            <div><span class="brand-text">Kilinochchi Explorer</span><span class="brand-sub">Admin Panel</span></div>
        </a>
        <ul class="nav-links">
            <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
            <li><a href="logout.php">🚪 Logout (<?= h($_SESSION['admin_username']) ?>)</a></li>
        </ul>
    </nav>

    <div class="admin-wrap">
        <aside class="admin-sidebar">
            <ul class="sidebar-nav">
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="places.php">📍 Manage Places</a></li>
                <li><a href="add_place.php">➕ Add New Place</a></li>
                <hr class="sidebar-divider">
                <li><a href="../index.php" target="_blank">🌐 View Public Site</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </aside>

        <main class="admin-content">
            <h1>Dashboard</h1>
            <p class="page-sub">Overview of the Kilinochchi Tourist Planner system</p>

            <div class="stat-grid">
                <div class="stat-card">
                    <div class="s-icon">📍</div>
                    <div class="s-num"><?= $totalPlaces ?></div>
                    <div class="s-lbl">Tourist Places</div>
                </div>
                <div class="stat-card">
                    <div class="s-icon">🏷️</div>
                    <div class="s-num"><?= $totalCats ?></div>
                    <div class="s-lbl">Categories</div>
                </div>
                <div class="stat-card">
                    <div class="s-icon">🗓️</div>
                    <div class="s-num"><?= $totalPlans ?></div>
                    <div class="s-lbl">Visit Plans Saved</div>
                </div>
                <div class="stat-card">
                    <div class="s-icon">👥</div>
                    <div class="s-num"><?= $totalUsers ?></div>
                    <div class="s-lbl">Registered Users</div>
                </div>
            </div>

            <h2 style="font-size:18px;color:var(--primary);margin-bottom:14px;">Places by Category</h2>
            <div class="stat-grid" style="margin-bottom:32px;">
                <?php foreach ($byCat as $c): ?>
                    <div class="stat-card">
                        <div class="s-icon"><?= catEmoji($c['category_name']) ?></div>
                        <div class="s-num"><?= $c['cnt'] ?></div>
                        <div class="s-lbl"><?= h($c['category_name']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;flex-wrap:wrap;gap:8px;">
                <h2 style="font-size:18px;color:var(--primary);">Recently Added Places</h2>
                <a href="places.php" class="btn btn-outline btn-sm">View All →</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Place Name</th>
                            <th>Category</th>
                            <th>Distance</th>
                            <th>Opening Times</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $p): ?>
                            <tr>
                                <td><?= $p['place_id'] ?></td>
                                <td><strong><?= h($p['place_name']) ?></strong></td>
                                <td><?= catEmoji($p['category_name']) ?> <?= h($p['category_name']) ?></td>
                                <td><?= $p['distance'] ?> km</td>
                                <td style="font-size:12px;color:var(--text-light);"><?= h($p['opening_times'] ?: '—') ?></td>
                                <td>
                                    <div style="display:flex;gap:6px;">
                                        <a href="edit_place.php?id=<?= $p['place_id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                                        <a href="../place.php?id=<?= $p['place_id'] ?>" target="_blank" class="btn btn-sm btn-primary">👁️ View</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin:32px 0 14px;flex-wrap:wrap;gap:8px;">
                <h2 style="font-size:18px;color:var(--primary);">Registered Users & Visit Plans</h2>
                <span style="font-size:13px;color:var(--text-light);"><?= $totalUsers ?> user<?= $totalUsers != 1 ? 's' : '' ?> registered</span>
            </div>

            <?php if (empty($users)): ?>
                <div style="background:var(--card-bg);border-radius:var(--radius);padding:32px;text-align:center;border:1px solid var(--border);color:var(--text-light);">
                    No users have registered yet.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Registered On</th>
                                <th>Plans Created</th>
                                <th>Places in Plans</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $i => $u): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><strong><?= h($u['name']) ?></strong></td>
                                    <td style="color:var(--text-mid);"><?= h($u['email']) ?></td>
                                    <td style="font-size:12px;color:var(--text-light);"><?= date('d M Y, h:i A', strtotime($u['created_at'])) ?></td>
                                    <td>
                                        <span style="background:#e8f5e9;color:#1b5e20;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:700;">
                                            <?= $u['plan_count'] ?> plan<?= $u['plan_count'] != 1 ? 's' : '' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span style="background:#e3f2fd;color:#0d47a1;padding:3px 10px;border-radius:12px;font-size:12px;font-weight:700;">
                                            <?= $u['places_count'] ?> place<?= $u['places_count'] != 1 ? 's' : '' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="user_plan.php?user_id=<?= $u['user_id'] ?>" class="btn btn-sm btn-outline">📋 View Plan</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>