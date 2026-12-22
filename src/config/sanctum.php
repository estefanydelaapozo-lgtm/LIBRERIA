<?php
return [
    // minutos de validez de los tokens
    'expiration' => (int) env('SANCTUM_EXPIRATION', 480),
];
