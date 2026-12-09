<?php

return [

    'website_url' => rtrim((string) env('SUNNY_WEBSITE_URL'), '/'),

    'docs_url' => 'https://sunnyhome.app/docs',

    'feedback_url' => 'https://sunnyhome.app/roadmap#feedback',

    'feedback_email' => env('SUNNY_FEEDBACK_EMAIL', 'andy@sunnyhome.app'),

];
