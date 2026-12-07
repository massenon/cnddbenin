<?php

return [
    /*
    | Verrouillage automatique de l'espace admin après N minutes sans activité (0 = jamais).
    | L'utilisateur retrouve sa page en saisissant son mot de passe (écran « Session verrouillée »).
    */
    'lock_after_minutes' => (int) env('ADMIN_LOCK_AFTER_MINUTES', 30),
];
