<?php

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'microtango' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:microtango/Resources/Public/Icons/extension.svg',
    ],
    'microtango-course' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:microtango/Resources/Public/Icons/course.svg',
    ],
    'microtango-reservation' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:microtango/Resources/Public/Icons/reservation.svg',
    ],
    'microtango-video' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:microtango/Resources/Public/Icons/video.svg',
    ],
];
