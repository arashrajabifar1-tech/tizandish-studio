<?php
if (!defined('TIZANDISH_APP')) { http_response_code(404); exit; }

/*
 * Only publicly visible projects belong here. Keep claims and links aligned
 * with the public repository README; hide a project until its public details
 * have been reviewed.
 */
return [
    [
        'title' => 'Smart Print Pro',
        'category' => 'اپلیکیشن اندروید',
        'description' => 'ابزار چاپ اندرویدی با مسیرهای چاپ شبکه‌ای IPP/IPPS و چیدمان چند تصویر در یک برگ.',
        'status' => 'نسخه مرجع 1.7.1',
        'url' => 'https://github.com/arashrajabifar1-tech/Smart-print-pro',
        'visible' => true,
    ],
    [
        'title' => 'Space Cadet Pinball XP',
        'category' => 'بازی اندروید',
        'description' => 'نسخه اندرویدی شخصی‌سازی‌شده با تنظیم صدا، تمام‌صفحه و جدول امتیازهای My Scores.',
        'status' => 'نسخه 1.2.9',
        'url' => 'https://github.com/arashrajabifar1-tech/Space-Cadet-Pinball-Xp',
        'visible' => true,
    ],
    [
        'title' => 'XP Paint',
        'category' => 'ابزار طراحی',
        'description' => 'ویرایشگر نقاشی سبک الهام‌گرفته از Paint کلاسیک، با نسخه مرورگری و مسیر بسته‌بندی اندروید.',
        'status' => 'نسخه 0.10.2',
        'url' => 'https://github.com/arashrajabifar1-tech/Paint-xp',
        'visible' => true,
    ],
    [
        'title' => 'Image Studio',
        'category' => 'ابزار تصویر',
        'description' => 'ویرایشگر تصویر در مرورگر برای ویرایش، برش، تبدیل و آماده‌سازی تصاویر؛ امکانات وابسته به سرویس بیرونی جداگانه ارزیابی می‌شوند.',
        'status' => 'در حال توسعه',
        'url' => 'https://github.com/arashrajabifar1-tech/image_cutter',
        'visible' => true,
    ],
    [
        'title' => 'Subtitle Studio',
        'category' => 'ابزار ویدئو',
        'description' => 'ویرایشگر سبک زیرنویس SRT با پشتیبانی فارسی و پیش‌نمایش ویدئوی محلی در مرورگر.',
        'status' => 'نسخه 0.1.0',
        'url' => 'https://github.com/arashrajabifar1-tech/Subtitle-Studio',
        'visible' => true,
    ],
];
