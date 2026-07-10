<?php
require_once 'config.php';

if (isUserLoggedIn()) redirect('planner.php');

$errors = [];
$f = ['name' => '', 'email' => '', 'password' => '', 'confirm' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = [
        'name'     => trim($_POST['name']     ?? ''),
        'email'    => trim($_POST['email']    ?? ''),
        'password' => trim($_POST['password'] ?? ''),
        'confirm'  => trim($_POST['confirm']  ?? ''),
    ];

    if (empty($f['name']))                         $errors[] = 'Full name is required.';
    if (empty($f['email']))                        $errors[] = 'Email address is required.';
    elseif (!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if (strlen($f['password']) < 6)               $errors[] = 'Password must be at least 6 characters.';
    if ($f['password'] !== $f['confirm'])          $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $stmt = db()->prepare("SELECT user_id FROM user WHERE email = ?");
        $stmt->bind_param('s', $f['email']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'This email address is already registered. Please login instead.';
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($f['password'], PASSWORD_BCRYPT);
        $stmt = db()->prepare("INSERT INTO user (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $f['name'], $f['email'], $hashed);

        if ($stmt->execute()) {
            $newId = db()->insert_id;
            
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id']        = $newId;
            $_SESSION['user_name']      = $f['name'];
            $_SESSION['visit_plan']     = [];

            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Account created! Welcome, ' . $f['name'] . '. Now start building your visit plan!'];
            redirect('planner.php');
        } else {
            $errors[] = 'Registration failed. Please try again.';
        }
    }
}

$pageTitle  = 'Register';
$activePage = '';
include 'includes/header.php';
?>
<main>
<div style="min-height:calc(100vh - 130px); display:flex; align-items:center; justify-content:center; padding:40px 16px; background:var(--light-bg);">
    <div style="background:var(--card-bg); border-radius:var(--radius); padding:40px; max-width:440px; width:100%; box-shadow:var(--sh-lg); border:1px solid var(--border);">

      
        <div style="text-align:center; margin-bottom:28px;">
            <div style="font-size:48px; margin-bottom:10px;">✍️</div>
            <h1 style="font-size:22px; color:var(--primary); margin-bottom:4px;">Create an Account</h1>
            <p style="font-size:13px; color:var(--text-light);">Register to plan and save your Kilinochchi day visit</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            &#10060;
            <ul style="margin:0; padding-left:18px;">
                <?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

      
        <form method="POST">
            <div class="form-group">
                <label class="form-label">Full Name <span class="form-req">*</span></label>
                <input class="form-control" type="text" name="name"
                       placeholder="e.g. Piraveena K"
                       value="<?= h($f['name']) ?>" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Email Address <span class="form-req">*</span></label>
                <input class="form-control" type="email" name="email"
                       placeholder="e.g. piraveena@email.com"
                       value="<?= h($f['email']) ?>" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password <span class="form-req">*</span></label>
                <input class="form-control" type="password" name="password"
                       placeholder="At least 6 characters" required>
            </div>
            <div class="form-group">
                <label class="form-label">Confirm Password <span class="form-req">*</span></label>
                <input class="form-control" type="password" name="confirm"
                       placeholder="Re-enter your password" required>
            </div>
            <button type="submit" class="btn btn-accent btn-block" style="padding:12px; font-size:15px; margin-top:8px;">
                Create Account &amp; Start Planning
            </button>
        </form>

        <div style="text-align:center; margin:22px 0; position:relative;">
            <hr style="border:none; border-top:1px solid var(--border);">
            <span style="position:absolute; top:-10px; left:50%; transform:translateX(-50%); background:var(--card-bg); padding:0 12px; font-size:13px; color:var(--text-light);">Already have an account?</span>
        </div>

        <a href="user_login.php" class="btn btn-outline btn-block" style="padding:11px; font-size:15px; justify-content:center;">
            Login
        </a>

        <div style="text-align:center; margin-top:20px;">
            <a href="places.php" style="font-size:13px; color:var(--text-light);">← Browse places without registering</a>
        </div>
    </div>
</div>
</main>
<?php include 'includes/footer.php'; ?>
