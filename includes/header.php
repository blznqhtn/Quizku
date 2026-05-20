<?php
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies
$base_url = (isset($is_admin) && $is_admin) ? '../' : '';
$base_url = (isset($is_api) && $is_api) ? '../' : $base_url;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'QuizKu'; ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'><path fill='%236a11cb' d='M208 0c-29.9 0-54.7 20.5-61.8 48.2-.8 0-1.4-.2-2.2-.2-35.3 0-64 28.7-64 64 0 4.8 .5 9.5 1.5 14C52.8 138 32 166.6 32 200c0 12.6 3.2 24.3 8.3 34.9C16.3 248.7 0 274.3 0 304c0 33.3 20.4 61.5 49.4 73.9-.9 4.6-1.4 9.3-1.4 14.1 0 39.8 32.2 72 72 72 4.1 0 8.1-.5 12-1.2 9.6 28.5 36.2 49.2 68 49.2 39.8 0 72-32.2 72-72V0H208zm32 0v512c39.8 0 72-32.2 72-72 31.8 0 58.4-20.7 68-49.2 3.9 .7 7.9 1.2 12 1.2 39.8 0 72-32.2 72-72 0-4.8-.5-9.5-1.4-14.1C491.6 365.5 512 337.3 512 304c0-29.7-16.3-55.3-40.3-69.1 5.2-10.6 8.3-22.3 8.3-34.9 0-33.4-20.8-62-49.5-74 1-4.5 1.5-9.2 1.5-14 0-35.3-28.7-64-64-64-.8 0-1.5 .2-2.2 .2C358.7 20.5 333.9 0 304 0H240z'/></svg>">
    <link rel="stylesheet" href="<?php echo $base_url; ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<?php
$logo_link = $base_url . 'index.php';
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $logo_link = $base_url . 'admin/index.php';
    } else {
        $logo_link = $base_url . 'dashboard.php';
    }
}
?>
    <div class="logo-fixed">
        <a href="<?php echo $logo_link; ?>">
            <i class="fas fa-brain"></i> QuizKu
        </a>
    </div>

    <div class="theme-switch-wrapper">
        <span>Dark Mode</span>
        <label class="theme-switch" for="checkbox">
            <input type="checkbox" id="checkbox" />
            <div class="slider"></div>
        </label>
    </div>
