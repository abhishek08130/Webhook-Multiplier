<?php include 'header.php'; ?>
<style>
    body { display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #121212; }
    .login-box { background: #1e1e1e; padding: 40px; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.5); width: 100%; max-width: 350px; text-align: center; }
    h2 { margin-top: 0; font-weight: 500; color: #fff; }
    input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #333; border-radius: 6px; background: #2a2a2a; color: #fff; box-sizing: border-box; }
    button { width: 100%; padding: 12px; background: #6366f1; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; margin-top: 15px; transition: background 0.2s; }
    button:hover { background: #4f46e5; }
    .error { color: #ef4444; margin-bottom: 15px; }
</style>
<div class="login-box">
    <h2>Webhook Admin</h2>
    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
</div>
</body>
</html>
