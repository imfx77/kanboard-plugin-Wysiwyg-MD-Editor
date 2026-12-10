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
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/Assets/easymde/theme.<?= $this->getEasyMDERenderTheme() ?>.css">
<link rel="stylesheet" href="/plugins/WysiwygMDEditor/Assets/easymde/container.css">

<?php

if ($this->getEasyMDEUseEmojiFont() == 1) {
    // Emoji Font
    print '<link rel="stylesheet" href="/plugins/WysiwygMDEditor/Assets/symbols/emojis.css">';
}

if ($this->getEasyMDERenderCodeHighlight() == 1) {
    // Highlight.js
    print '<link rel="stylesheet" href="/plugins/WysiwygMDEditor/vendor/highlightjs/highlight.js/github-' . $this->getEasyMDERenderTheme() . '.min.css">';
}

if ($this->getEasyMDERenderCodeHighlight() == 2) {
    // HighlightCodeSyntax plugin
    print '<link rel="stylesheet" type="text/css" href="/plugins/HighlightCodeSyntax/Assets/css/style.css">';
    print '<link rel="stylesheet" type="text/css" href="/plugins/HighlightCodeSyntax/Assets/css/prism.css">';
}

?>

</head>

<body>
<textarea id="easymde-textarea" style="display: none"></textarea>
</body>

</html>
