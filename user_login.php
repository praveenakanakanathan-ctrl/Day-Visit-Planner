<?php
require_once 'config.php';

if (isUserLoggedIn()) redirect('planner.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please enter your email and password.';
    } else {
        $stmt = db()->prepare("SELECT * FROM user WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
           
            $_SESSION['user_logged_in'] = true;
            $_SESSION['user_id']        = $user['user_id'];
            $_SESSION['user_name']      = $user['name'];
            $_SESSION['visit_plan']     = $_SESSION['visit_plan'] ?? [];

            $go = $_SESSION['login_redirect'] ?? 'planner.php';
            unset($_SESSION['login_redirect']);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Welcome back, ' . $user['name'] . '!'];
            redirect($go);
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}

$pageTitle  = 'Login';
$activePage = '';
include 'includes/header.php';
?>
<main>
<div style="min-height:calc(100vh - 130px); display:flex; align-items:center; justify-content:center; padding:40px 16px; background:var(--light-bg);">
    <div style="background:var(--card-bg); border-radius:var(--radius); padding:40px; max-width:420px; width:100%; box-shadow:var(--sh-lg); border:1px solid var(--border);">

        <div style="text-align:center; margin-bottom:28px;">
            <div style="font-size:48px; margin-bottom:10px;">👤</div>
            <h1 style="font-size:22px; color:var(--primary); margin-bottom:4px;">Tourist Login</h1>
            <p style="font-size:13px; color:var(--text-light);">Login to create and manage your visit plan</p>
        </div>

        <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= h($_SESSION['flash']['type']) ?>"><?= h($_SESSION['flash']['msg']) ?></div>
        <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="alert alert-danger">&#10060; <?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input class="form-control" type="email" name="email"
                       placeholder="Enter your email"
                       value="<?= h($_POST['email'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password"
                       placeholder="Enter your password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="padding:12px; font-size:15px; margin-top:8px;">
                Login
            </button>
        </form>

        <div style="text-align:center; margin:22px 0; position:relative;">
            <hr style="border:none; border-top:1px solid var(--border);">
            <span style="position:absolute; top:-10px; left:50%; transform:translateX(-50%); background:var(--card-bg); padding:0 12px; font-size:13px; color:var(--text-light);">Don't have an account?</span>
        </div>

        <a href="register.php" class="btn btn-outline btn-block" style="padding:11px; font-size:15px; justify-content:center;">
            Register / Sign Up
        </a>

        <div style="text-align:center; margin-top:20px;">
            <a href="places.php" style="font-size:13px; color:var(--text-light);">← Browse places without logging in</a>
        </div>
    </div>
</div>
</main>
<?php include 'includes/footer.php'; ?>
