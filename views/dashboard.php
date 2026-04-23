<?php include 'header.php'; ?>
<style>
    .header { background: #1a1d24; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #2d3748; }
    .header h1 { margin: 0; font-size: 20px; font-weight: 500; }
    .logout { color: #f87171; text-decoration: none; font-weight: 500; }
    .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
    .card { background: #1a1d24; padding: 30px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 20px; border: 1px solid #2d3748; }
    .form-group { display: flex; gap: 10px; margin-bottom: 20px; }
    input[type="url"], input[type="text"] { flex: 1; padding: 12px; border: 1px solid #4a5568; border-radius: 6px; background: #2d3748; color: #fff; outline: none; }
    input[type="url"]:focus, input[type="text"]:focus { border-color: #6366f1; }
    button { padding: 12px 24px; background: #6366f1; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-weight: 500; transition: background 0.2s; white-space: nowrap; }
    button:hover { background: #4f46e5; }
    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 15px; border-bottom: 1px solid #2d3748; }
    th { color: #a0aec0; font-weight: 500; font-size: 14px; text-transform: uppercase; letter-spacing: 0.05em; }
    .btn { text-decoration: none; padding: 6px 12px; border-radius: 4px; transition: background 0.2s; display: inline-block; margin-right: 5px; font-size: 14px; }
    .delete-btn { color: #ef4444; background: rgba(239, 68, 68, 0.1); }
    .delete-btn:hover { background: rgba(239, 68, 68, 0.2); }
    .toggle-btn { color: #f59e0b; background: rgba(245, 158, 11, 0.1); }
    .toggle-btn:hover { background: rgba(245, 158, 11, 0.2); }
    .status-badge { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
    .status-active { background: #10b981; color: #fff; }
    .status-inactive { background: #6b7280; color: #fff; }
    .msg { color: #34d399; margin-bottom: 15px; }
    .error { color: #ef4444; margin-bottom: 15px; }
    .empty { text-align: center; color: #718096; padding: 20px; }
</style>
<div class="header">
    <h1>Webhook Management</h1>
    <a href="logout.php" class="logout">Logout</a>
</div>
<div class="container">
    <div class="card" style="border-left: 4px solid #10b981;">
        <h2 style="margin-top: 0;">WhatsApp Configuration Details</h2>
        <p style="color: #a0aec0; margin-bottom: 20px;">Use these details in your Meta/WhatsApp Developer Portal.</p>
        
        <?php
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $domain = $_SERVER['HTTP_HOST'];
        $dir = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
        $main_webhook_url = $protocol . '://' . $domain . $dir . '/webhook.php';
        ?>
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; color: #a0aec0; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Callback URL</label>
            <div style="display: flex;">
                <input type="text" value="<?php echo htmlspecialchars($main_webhook_url); ?>" readonly style="background: #111827; cursor: text; margin: 0; border-radius: 6px 0 0 6px; border-right: none;">
            </div>
        </div>
        
        <div>
            <label style="display: block; color: #a0aec0; font-size: 12px; text-transform: uppercase; margin-bottom: 5px;">Verify Token</label>
            <div style="display: flex;">
                <input type="text" value="<?php echo htmlspecialchars($config['verify_token']); ?>" readonly style="background: #111827; cursor: text; margin: 0; border-radius: 6px 0 0 6px; border-right: none;">
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Add New Webhook</h2>
        <?php if(!empty($msg)) echo "<p class='msg'>$msg</p>"; ?>
        <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="post" class="form-group">
            <input type="url" name="new_url" placeholder="https://example.com/webhook" required>
            <input type="text" name="new_token" placeholder="Verify Token (Optional)">
            <button type="submit" name="add_webhook">Add Webhook</button>
        </form>
    </div>

    <div class="card">
        <h2>Active Webhooks</h2>
        <?php if(empty($webhooks)): ?>
            <p class="empty">No webhooks added yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>URL</th>
                        <th>Token</th>
                        <th>Status</th>
                        <th>Last Response</th>
                        <th style="width: 150px; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($webhooks as $index => $webhook): ?>
                    <tr>
                        <td style="max-width:200px; word-wrap:break-word;"><?php echo htmlspecialchars($webhook['url']); ?></td>
                        <td><?php echo htmlspecialchars($webhook['token'] ?: '-'); ?></td>
                        <td>
                            <span class="status-badge <?php echo $webhook['active'] ? 'status-active' : 'status-inactive'; ?>">
                                <?php echo $webhook['active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($webhook['last_status'] ?? 'Not Tested'); ?></td>
                        <td style="text-align: right;">
                            <a href="?toggle=<?php echo $index; ?>" class="btn toggle-btn"><?php echo $webhook['active'] ? 'Disable' : 'Enable'; ?></a>
                            <a href="?delete=<?php echo $index; ?>" class="btn delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
