<?php

namespace Kanboard\Plugin\WysiwygMDEditor\Controller;

use Kanboard\Controller\BaseController;

/**
 * Class WysiwygMDEditorController
 * @package Kanboard\Plugin\WysiwygMDEditor\Controller
 * @author  Im[F(x)]
 */

class WysiwygMDEditorController extends BaseController
{
    public function getEasyMDEDefaultTheme()
    {
        print $this->configModel->get('WysiwygMDEditor_easymde_default_theme', 'dimmed');
    }

    public function getEasyMDERenderTheme()
    {
        print $this->configModel->get('WysiwygMDEditor_easymde_render_theme', 'dimmed');
    }

    public function getEasyMDERenderTransparentBackground()
    {
        print $this->configModel->get('WysiwygMDEditor_easymde_render_transparent_background', 0);
    }

    public function getEasyMDERenderCodeHighlight()
    {
        print $this->configModel->get('WysiwygMDEditor_easymde_render_code_highlight', 1);
    }

    public function getEasyMDEUseEmojiFont()
    {
        print $this->configModel->get('WysiwygMDEditor_enable_emojifont', 0);
    }
}
