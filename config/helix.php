<?php

return [

    /*
    | Where new waitlist sign-up alerts are emailed. Several addresses can be
    | given, separated by commas.
    */
    'waitlist_alert_email' => env('WAITLIST_ALERT_EMAIL'),

    /*
    | Google Tag Manager container ID, e.g. GTM-XXXXXXX. Leave empty to load no
    | tracking at all.
    */
    'gtm_id' => env('GTM_ID'),

];
