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

];
