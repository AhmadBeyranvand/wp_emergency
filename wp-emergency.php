<?php
// اسکریپت مدیریت اضطراری کاربران وردپرس
// هشدار: بعد از استفاده حتماً فایل را حذف کنید!

// فایل های اصلی وردپرس رو بارگذاری می‌کنیم
require_once __DIR__ . '/wp-load.php';

global $wpdb;

// تابع ساده برای ضد XSS
function esc_html_safe($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ریست پسورد
if (isset($_GET['reset_pass'])) {
    $user_id = intval($_GET['reset_pass']);
    $new_password = '123456789';

    $wpdb->update(
        $wpdb->users,
        ['user_pass' => wp_hash_password($new_password)],
        ['ID' => $user_id]
    );
    echo "<p style='color:green'>رمز کاربر با موفقیت به <b>{$new_password}</b> تغییر کرد.</p>";
}

// تغییر نقش کاربر
if (isset($_POST['change_role'])) {
    $user_id = intval($_POST['user_id']);
    $new_role = sanitize_text_field($_POST['new_role']);

    // متادیتای نقش در usermeta
    $meta_key = $wpdb->prefix . 'capabilities';

    // پاک کردن نقش قبلی
    $wpdb->delete($wpdb->usermeta, ['user_id' => $user_id, 'meta_key' => $meta_key]);

    // اختصاص نقش جدید
    $wpdb->insert(
        $wpdb->usermeta,
        [
            'user_id' => $user_id,
            'meta_key' => $meta_key,
            'meta_value' => serialize([$new_role => true])
        ]
    );
    echo "<p style='color:blue'>نقش کاربر تغییر کرد به <b>{$new_role}</b>.</p>";
}

// گرفتن لیست کاربران
$users = $wpdb->get_results("SELECT ID, user_login, user_email FROM $wpdb->users");

?>
<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>مدیریت اضطراری کاربران وردپرس</title>
    <style>
        body { font-family: tahoma; background: #f8f8f8; padding:20px; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { padding: 8px 12px; border: 1px solid #ccc; text-align:center; }
        th { background: #eee; }
        form { margin: 0; }
        a.button { padding: 5px 10px; background:#d33; color:#fff; text-decoration:none; border-radius:5px; }
        input[type=submit] { padding:5px 10px; border:none; background:#0073aa; color:#fff; border-radius:5px; cursor:pointer; }
    </style>
</head>
<body>

<h2>مدیریت اضطراری کاربران</h2>
<table>
    <tr>
        <th>ID</th>
        <th>نام کاربری</th>
        <th>ایمیل</th>
        <th>ریست پسورد</th>
        <th>تغییر نقش</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= esc_html_safe($user->ID) ?></td>
            <td><?= esc_html_safe($user->user_login) ?></td>
            <td><?= esc_html_safe($user->user_email) ?></td>
            <td><a class="button" href="?reset_pass=<?= $user->ID ?>" onclick="return confirm('آیا مطمئنید؟');">ریست به 123456789</a></td>
            <td>
                <form method="post">
                    <input type="hidden" name="user_id" value="<?= $user->ID ?>">
                    <select name="new_role">
                        <option value="subscriber">Subscriber</option>
                        <option value="contributor">Contributor</option>
                        <option value="author">Author</option>
                        <option value="editor">Editor</option>
                        <option value="administrator">Administrator</option>
                    </select>
                    <input type="submit" name="change_role" value="اعمال">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
