<?php

/*
| Overrides of sunlitlabs/foundation defaults. Only list the keys you change: the rest
| deep-merges from vendor/sunlitlabs/foundation/config/foundation.php.
*/

return [

    // Once the first admin exists, /setup is gone (404) for good.
    'setup' => [
        'close_when_complete' => true,
    ],

    // Text messages with double opt-in. People tick an unchecked box at sign-up or on their
    // profile, then reply YES; nothing else is texted until they do. Drivers: log (default,
    // writes to the log), twilio, gateway. Point the provider's incoming-message webhook at
    // POST /sms/inbound. Set 'routes' => false (and drop the opt-in UI) to turn texts off.
    'sms' => [
        'routes' => true,
        'purpose' => 'account notices, reminders and sign-in verification codes',
    ],

    // Generic privacy policy at /privacy and SMS terms at /sms-terms. Fill in LEGAL_COMPANY
    // and LEGAL_CONTACT_EMAIL; the wording is a starting point, not legal advice.
    'legal' => [
        'routes' => true,
    ],

];
