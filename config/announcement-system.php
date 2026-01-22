<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Announcement System Configuration
    |--------------------------------------------------------------------------
    */

    'categories' => [
        'general' => '一般',
        'event' => 'イベント',
        'urgent' => '緊急',
        'system' => 'システム',
    ],

    'priorities' => [
        'normal' => '通常',
        'important' => '重要',
        'urgent' => '緊急',
    ],

    'delivery_types' => [
        'all' => '全体配信',
        'class' => 'クラス配信',
        'individual' => '個別配信',
    ],

    // Pagination
    'per_page' => 20,

    // Auto-expire announcements after X days (null = never expire)
    'auto_expire_days' => null,
];
