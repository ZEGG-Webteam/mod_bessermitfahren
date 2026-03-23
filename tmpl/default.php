<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_bessermitfahren
 *
 * @author      Florian Hallay
 * @copyright   Copyright (C) 2022 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;

/** @var Joomla\CMS\WebAsset\WebAssetManager $wa */
$wa = Factory::getApplication()->getDocument()->getWebAssetManager();

$wa->registerAndUseScript('bessermitfahren.api', 'https://www.bessermitfahren.de/api.js', [], ['defer' => true]);
?>
<span id="bmflink"><a target="_blank" rel="noopener" class="btn" href="https://www.bessermitfahren.de/nach/belzig/mitfahrgelegenheiten">Zur Mitfahrbörse</a></span>

<br/>

<script type="text/javascript">bmf.init({api:"3ebda0d3141df5124c59490ced6b6e6b", date:"", wordpress: "", to:"2951134"})</script>
