<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DBT Diary Card Application Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration settings for the DBT Diary Card
    | application. You can customize various aspects of the application here.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Emotion Rating Scale
    |--------------------------------------------------------------------------
    |
    | This defines the rating scale for emotions in the DBT diary card.
    |
    */
    'emotion_rating_scale' => [
        0 => 'Not at all',
        1 => 'A bit',
        2 => 'Somewhat',
        3 => 'Strong',
        4 => 'Very strong',
        5 => 'Extremely strong',
    ],

    /*
    |--------------------------------------------------------------------------
    | Skill Use Rating Scale
    |--------------------------------------------------------------------------
    |
    | This defines the rating scale for skill usage in the DBT diary card.
    |
    */
    'skill_use_rating_scale' => [
        0 => 'Not thought about or used',
        1 => 'Thought about, not used, didn\'t want to',
        2 => 'Thought about, not used, wanted to',
        3 => 'Tried but couldn\'t use them',
        4 => 'Tried, could do them, they didn\'t help',
        5 => 'Tried, could use them, helped',
        6 => 'Didn\'t try, used them, didn\'t help',
        7 => 'Didn\'t try, used them, helped',
    ],

    /*
    |--------------------------------------------------------------------------
    | Diary Card Frequency Options
    |--------------------------------------------------------------------------
    |
    | This defines the options for how often a diary card is filled out.
    |
    */
    'diary_card_frequency_options' => [
        'daily' => 'Daily',
        '2-3_times' => '2-3 times per week',
        'once' => 'Once per week',
    ],

    /*
    |--------------------------------------------------------------------------
    | High Risk Thresholds
    |--------------------------------------------------------------------------
    |
    | This defines the thresholds for identifying high-risk situations.
    |
    */
    'high_risk_thresholds' => [
        'urge_rating' => 4, // Urge ratings >= 4 are considered high risk
        'emotion_rating' => 4, // Emotion ratings >= 4 are considered high risk
    ],
];
