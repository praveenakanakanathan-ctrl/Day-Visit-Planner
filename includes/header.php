<?php

$planCount = count($_SESSION['visit_plan'] ?? []);
$cssPath   = ($isAdmin ?? false) ? '../css/style.css' : 'css/style.css';
$basePath  = ($isAdmin ?? false) ? '../' : '';
$loggedIn  = isUserLoggedIn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?> - Kilinochchi Explorer</title>
    <link rel="stylesheet" href="<?= $cssPath ?>">
</head>
<body>
<nav class="navbar">
    <a class="navbar-brand" href="<?= $basePath ?>index.php">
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
        <div>
            <span class="brand-text">Kilinochchi Explorer</span>
            <span class="brand-sub">Northern Province, Sri Lanka</span>
        </div>
    </a>
    <ul class="nav-links">
        <li>
            <a href="<?= $basePath ?>index.php" <?= ($activePage??'')==='home' ? 'class="active"':'' ?>>
                &#127968; Home
            </a>
        </li>
        <li>
            <a href="<?= $basePath ?>places.php" <?= ($activePage??'')==='places' ? 'class="active"':'' ?>>
                &#128205; Places
            </a>
        </li>
        <li>
            <a href="<?= $basePath ?>planner.php" <?= ($activePage??'')==='planner' ? 'class="active"':'' ?>>
                &#128467; Day Planner
                <?php if ($planCount > 0 && $loggedIn): ?>
                <span class="plan-badge"><?= $planCount ?></span>
                <?php endif; ?>
            </a>
        </li>
        <?php if (!($isAdmin ?? false)): ?>
            <?php if ($loggedIn): ?>
            <li style="margin-left:8px;">
                <div class="user-menu" id="userMenu">
                    <button class="user-menu-btn" onclick="document.getElementById('userMenu').classList.toggle('open')">
                        &#128100; <?= h(userName()) ?> &#9660;
                    </button>
                    <div class="user-dropdown">
                        <a href="<?= $basePath ?>planner.php">&#128467; My Plan (<?= $planCount ?>)</a>
                        <a href="<?= $basePath ?>user_logout.php" style="color:var(--danger);">&#128682; Logout</a>
                    </div>
                </div>
            </li>
            <?php else: ?>
            <li style="margin-left:8px;">
                <a href="<?= $basePath ?>user_login.php" style="border:2px solid rgba(255,255,255,0.4);padding:7px 14px;">
                    &#128100; Login
                </a>
            </li>
            <li>
                <a href="<?= $basePath ?>register.php" style="background:var(--accent);color:var(--primary);padding:7px 14px;font-weight:700;">
                    Register
                </a>
            </li>
            <?php endif; ?>
        <?php endif; ?>
    </ul>
</nav>
<style>
.user-menu{position:relative}
.user-menu-btn{background:rgba(255,255,255,.12);border:2px solid rgba(255,255,255,.3);color:#fff;padding:7px 14px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Source Sans 3',sans-serif;white-space:nowrap}
.user-menu-btn:hover{background:rgba(255,255,255,.22)}
.user-dropdown{display:none;position:absolute;top:calc(100% + 8px);right:0;background:#fff;border-radius:10px;min-width:180px;box-shadow:0 8px 32px rgba(0,0,0,.18);border:1px solid var(--border);overflow:hidden;z-index:9999}
.user-menu.open .user-dropdown{display:block}
.user-dropdown a{display:flex;align-items:center;gap:8px;padding:12px 16px;font-size:14px;font-weight:600;color:var(--text-dark);text-decoration:none}
.user-dropdown a:hover{background:var(--light-bg)}
</style>
<script>
document.addEventListener('click',function(e){
    var m=document.getElementById('userMenu');
    if(m&&!m.contains(e.target))m.classList.remove('open');
});
</script>
