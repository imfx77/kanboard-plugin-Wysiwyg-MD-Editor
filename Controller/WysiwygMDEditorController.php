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
        return $this->configModel->get('WysiwygMDEditor_easymde_render_theme', 'dimmed');
    }

    public function getEasyMDERenderTransparentBackground()
    {
        return $this->configModel->get('WysiwygMDEditor_easymde_render_transparent_background', 0);
    }

    public function getEasyMDERenderCodeHighlight()
    {
        return $this->configModel->get('WysiwygMDEditor_easymde_render_code_highlight', 1);
    }

    public function getEasyMDEUseEmojiFont()
    {
        return $this->configModel->get('WysiwygMDEditor_enable_emojifont', 0);
    }

    public  function getEasyMDEEditor()
    {
        include __DIR__ . '/../Template/editor/easymde.php';
    }

    public  function getEasyMDERender()
    {
        include __DIR__ . '/../Template/render/easymde.php';
    }
}
