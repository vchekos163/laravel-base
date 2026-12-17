<?php

/*
|--------------------------------------------------------------------------
| URL-mapped modules
|--------------------------------------------------------------------------
|
| /{module}/{controller}/{action}/{key}/{value}/... is mapped to
| App\Http\Controllers\{Module}\{Controller}Controller@{action}.
|
| Only the modules listed here are reachable. Each one requires a signed-in
| user plus the middleware given here.
|
*/

return [
    'index' => [],
    'admin' => ['role:admin'],
];
