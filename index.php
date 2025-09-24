<?php
#using helpers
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

    <h1>Unsafe Behavior:</h1>
    <a href="https://example.com/">Click this link</a>
    <!--Unsafe Behavior: if you echo that value directly, the page renders a clickable link inserted by the user. That’s XSS: injected content that can phish users, change your page, or lead people off-site.-->

    <!--Escaping with special characters-->
    <h1>Escaping with special characters</h1>
    <?php
        echo htmlspecialchars('<a href="https://example.com/">Click</a>', ENT_QUOTES, 'UTF-8');
    ?>  

    <!--Using helpers-->
    <h1>User Input & Helpers</h1>

    <label for="user">Input name:</label>
    <input type="text" name="user" value="<?= esc_html($user) ?>">
    Thanks <?= esc_html($_GET['user'] ?? 'friend') ?>.

</body>
</html>