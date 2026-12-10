<!DOCTYPE html>
<html lang="en-us">
<!-- ----------------- -->
<!-- @author  Im[F(x)] -->
<!-- ----------------- -->

<head>
<meta charset="UTF-8">
<title>EasyMDE</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="/assets/css/vendor.min.css">
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/vendor/Ionaru/easy-markdown-editor/easymde.min.css">
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/vendor/Ionaru/easy-markdown-editor/stylesheet.min.css">
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/vendor/highlightjs/highlight.js/github-<?= $this->getEasyMDEDefaultTheme() ?>.min.css" id="highlight-link">
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/Assets/easymde/theme.<?= $this->getEasyMDEDefaultTheme() ?>.css" id="theme-link">

<?php

if ($this->getEasyMDEUseEmojiFont() == 1) {
    // Emoji Font
    print '<link rel="stylesheet" href="/plugins/WysiwygMDEditor/Assets/symbols/emojis.css">';
}

?>

</head>

<body>
<textarea id="easymde-textarea"></textarea>
<button id="easymde-emoji-picker-btn" style="display:none"></button>
<input id="easymde-emoji-input" type="text" style="display:none">
<input id="easymde-faicons-input" type="text" style="display:none">
</body>

</html>
