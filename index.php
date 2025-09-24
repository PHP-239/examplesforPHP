<?php
function esc_html(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>References</title>
</head>
<body>
<!--Unsafe behavior-->
    <a href="https://example.com/">Click this link</a>
    <!--if you echo that value directly, the page renders a clickable link inserted by the user. That’s XSS: injected content that can phish users, change your page, or lead people off-site.-->

    <input type="text" name="user" value="<?= esc_html($user) ?>">
    Thanks <?= esc_html($_GET['user'] ?? 'friend') ?>.


</body>
</html>