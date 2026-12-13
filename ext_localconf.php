<?php

use DMS\Microtango\Controller\MicrotangoController;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

defined('TYPO3') || die();

(static function() {
    ExtensionUtility::configurePlugin(
        'Microtango',
        'Course',
        [
         MicrotangoController::class => 'course',
        ]
     );

     ExtensionUtility::configurePlugin(
        'Microtango',
        'Video',
        [
         MicrotangoController::class => 'video',
        ]
     );

     ExtensionUtility::configurePlugin(
        'Microtango',
        'Reservation',
        [
         MicrotangoController::class => 'reservation',
        ]
     );
 })();
