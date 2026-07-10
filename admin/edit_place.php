<?php
require_once '../config.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) redirect('places.php');


$stmt = db()->prepare("SELECT * FROM tourist_place WHERE place_id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$place = $stmt->get_result()->fetch_assoc();
if (!$place) redirect('places.php');

$errors     = [];
$f          = $place;
$categories = db()->query("SELECT * FROM category ORDER BY category_name")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = [
        'place_id'     => $id,
        'place_name'   => trim($_POST['place_name']   ?? ''),
        'category_id'  => (int)($_POST['category_id'] ?? 0),
        'distance'     => trim($_POST['distance']      ?? ''),
        'opening_times' => trim($_POST['opening_times'] ?? ''),
        'description'  => trim($_POST['description']   ?? ''),
        'travel_tips'  => trim($_POST['travel_tips']   ?? ''),
        'map_location' => trim($_POST['map_location']  ?? ''),
        'image'        => trim($_POST['image']         ?? ''),
    ];


    if (empty($f['place_name'])) $errors[] = 'Place Name is required.';
    if ($f['category_id'] <= 0)  $errors[] = 'Please select a Category.';
    if (!is_numeric($f['distance']) || (float)$f['distance'] <= 0 || (float)$f['distance'] > 25)
        $errors[] = 'Distance must be between 0.1 and 25 km.';

    if (empty($errors)) {
        $conn = db();
        $stmt = $conn->prepare(
            "UPDATE tourist_place
             SET place_name=?, category_id=?, description=?, opening_times=?, distance=?, map_location=?, image=?, travel_tips=?
             WHERE place_id=?"
        );
        $dist = (float)$f['distance'];

        $stmt->bind_param(
            'sissdsssi',
            $f['place_name'],
            $f['category_id'],
            $f['description'],
            $f['opening_times'],
            $dist,
            $f['map_location'],
            $f['image'],
            $f['travel_tips'],
            $id
        );

        if ($stmt->execute()) {
            $_SESSION['flash'] = ['type' => 'success', 'msg' => '✅ Place updated successfully!'];
            redirect('places.php');
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Edit Place – Admin</title>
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
            <h1>Edit Place</h1>
            <p class="page-sub">Updating: <strong><?= h($place['place_name']) ?></strong></p>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    ❌ Please fix the following:<br>
                    <ul style="margin-top:8px;margin-left:20px;">
                        <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-card">

                    <div class="form-group">
                        <label class="form-label">Place Name <span class="form-req">*</span></label>
                        <input class="form-control" type="text" name="place_name"
                            value="<?= h($f['place_name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Category <span class="form-req">*</span></label>
                        <select class="form-control" name="category_id" required>
                            <option value="">-- Select Category --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>"
                                    <?= $f['category_id'] == $cat['category_id'] ? 'selected' : '' ?>>
                                    <?= catEmoji($cat['category_name']) ?> <?= h($cat['category_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Distance from Centre (km) <span class="form-req">*</span></label>
                        <input class="form-control" type="number" step="0.1" min="0.1" max="25"
                            name="distance" value="<?= h($f['distance']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Opening Times</label>
                        <input class="form-control" type="text" name="opening_times"
                            value="<?= h($f['opening_times']) ?>"
                            placeholder="e.g. Open daily: 6:00 AM – 6:00 PM. Free entry.">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4" data-maxlength="500"><?= h($f['description']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Travel Tips</label>
                        <textarea class="form-control" name="travel_tips" rows="3" data-maxlength="300"><?= h($f['travel_tips']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Google Maps URL</label>
                        <input class="form-control" type="url" name="map_location"
                            value="<?= h($f['map_location']) ?>"
                            placeholder="https://maps.google.com/?q=LATITUDE,LONGITUDE">
                        <div class="form-hint">Format: https://maps.google.com/?q=LATITUDE,LONGITUDE</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Image Filename</label>
                        <input class="form-control" type="text" name="image"
                            value="<?= h($f['image']) ?>" placeholder="images/place_name.jpg">
                        <div class="form-hint">Place the image in the /images/ folder.</div>
                    </div>

                    <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:10px;">
                        <button type="submit" class="btn btn-primary">💾 Update Place</button>
                        <a href="../place.php?id=<?= $id ?>" target="_blank" class="btn btn-outline">👁️ Preview</a>
                        <a href="places.php" class="btn btn-outline">← Back to Places</a>
                    </div>
                </div>
            </form>
        </main>
    </div>
    <script src="../js/main.js"></script>
</body>

</html>