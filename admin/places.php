<?php
require_once '../config.php';
requireAdmin();


if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $id = (int)($_POST['place_id'] ?? 0);
    if ($id > 0) {
        $s = db()->prepare("DELETE FROM plan_place WHERE place_id = ?");
        $s->bind_param('i', $id); $s->execute();
        $s = db()->prepare("DELETE FROM tourist_place WHERE place_id = ?");
        $s->bind_param('i', $id); $s->execute();
        $_SESSION['flash'] = ['type'=>'success','msg'=>'✅ Place deleted successfully.'];
    }
    redirect('places.php');
}

$places = db()->query("
    SELECT tp.*, c.category_name FROM tourist_place tp
    JOIN category c ON tp.category_id = c.category_id
    ORDER BY tp.place_id ASC
")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Manage Places – Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <a class="navbar-brand" href="../index.php">
        <div class="brand-icon" style="background:none;padding:0;width:42px;height:42px;flex-shrink:0;">
<svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" width="42" height="42">
  <circle cx="50" cy="50" r="48" fill="#1B4332"/>
  <circle cx="50" cy="50" r="43" fill="none" stroke="#D4A017" stroke-width="1.5" stroke-dasharray="4 3"/>
  <polygon points="50,10 46,32 50,28 54,32" fill="#D4A017"/>
  <polygon points="50,90 46,68 50,72 54,68" fill="#ffffff" opacity="0.7"/>
  <polygon points="90,50 68,46 72,50 68,54" fill="#ffffff" opacity="0.7"/>
  <polygon points="10,50 32,46 28,50 32,54" fill="#ffffff" opacity="0.7"/>
  <circle cx="50" cy="50" r="9" fill="#D4A017"/>
  <circle cx="50" cy="50" r="4" fill="#1B4332"/>
  <circle cx="50" cy="50" r="1.5" fill="#D4A017"/>
  <path d="M44,44 Q32,30 26,20 Q36,32 42,44" fill="#52B788" opacity="0.9"/>
  <path d="M56,44 Q68,30 74,20 Q64,32 58,44" fill="#52B788" opacity="0.9"/>
  <text x="50" y="16" text-anchor="middle" font-family="Georgia,serif" font-size="10" font-weight="700" fill="#D4A017">N</text>
</svg>
</div>
        <div><span class="brand-text">Kilinochchi Explorer</span><span class="brand-sub">Admin Panel</span></div>
    </a>
    <ul class="nav-links">
        <li><a href="../index.php" target="_blank">🌐 View Site</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</nav>

<div class="admin-wrap">
    <aside class="admin-sidebar">
        <ul class="sidebar-nav">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="places.php" class="active">📍 Manage Places</a></li>
            <li><a href="add_place.php">➕ Add New Place</a></li>
            <hr class="sidebar-divider">
            <li><a href="../index.php" target="_blank">🌐 View Public Site</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>
    </aside>

    <main class="admin-content">
        <h1>Manage Tourist Places</h1>
        <p class="page-sub">Add, edit, or delete tourist place records</p>

        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['msg']) ?></div>
        <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <div style="margin-bottom:20px;">
            <a href="add_place.php" class="btn btn-primary">➕ Add New Place</a>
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
                <?php if (empty($places)): ?>
                    <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-light);">No places found. <a href="add_place.php">Add one now →</a></td></tr>
                <?php else: ?>
                <?php foreach ($places as $i => $p): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= h($p['place_name']) ?></strong>
                        <div style="font-size:12px;color:var(--text-light);margin-top:2px;"><?= mb_strimwidth(strip_tags($p['description']), 0, 60, '…') ?></div>
                    </td>
                    <td><?= catEmoji($p['category_name']) ?> <?= h($p['category_name']) ?></td>
                    <td><?= $p['distance'] ?> km</td>
                    <td style="font-size:12px;color:var(--text-mid);"><?= h($p['opening_times'] ?: '—') ?></td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="edit_place.php?id=<?= $p['place_id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                            <a href="../place.php?id=<?= $p['place_id'] ?>" target="_blank" class="btn btn-sm btn-primary">👁️ View</a>
                            <form method="POST" data-confirm="Delete this place? This cannot be undone.">
                                <input type="hidden" name="action"   value="delete">
                                <input type="hidden" name="place_id" value="<?= $p['place_id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">🗑️ Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<script src="../js/main.js"></script>
</body>
</html>
