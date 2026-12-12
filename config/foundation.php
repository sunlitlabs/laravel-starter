<?php

/*
| Overrides of sunlitlabs/foundation defaults. Only list the keys you change: the rest
| deep-merges from vendor/sunlitlabs/foundation/config/foundation.php.
*/

return [

    // The package's one-time setup page at /setup: the first account becomes the system admin, and
    // it asks for the site name and who may sign up. Once an admin exists, /setup is gone (404).
    'setup' => [
        'routes' => true,
        'close_when_complete' => true,
        'site_name_key' => 'site.name',
        'registration' => [
            'key' => 'registration.mode',
            'modes' => ['closed', 'invite', 'approval', 'open'],
            'default' => 'closed',
        ],
    ],

    // The Admin area at /admin/system: people (add, approve, roles), site name and sign-up mode,
    // health checks and links to the app's own admin screens. users.is_admin is System Admin;
    // Admin and Support sit beneath it (package README, "Admin levels").
    'admin' => [
        'routes' => true,
        'roles' => ['enabled' => true],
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

    // Invitation links, "Invite someone" and Admin > Invitations (sunlitlabs/foundation). Who may
    // invite, and how many, is set on Admin > Site.
    'invitations' => [
        'enabled' => true,
    ],

];
