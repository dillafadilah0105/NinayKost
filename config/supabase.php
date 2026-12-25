<?php

return [
    'url' => env('SUPABASE_URL'),

    /*
     * Gunakan service_role key di server.
     * Jangan pernah menaruh key ini di Blade atau JavaScript.
     */
    'service_role_key' => env('SUPABASE_SERVICE_ROLE_KEY'),

    'profile_bucket' => env(
        'SUPABASE_PROFILE_BUCKET',
        'profile-photos'
    ),

    'signed_url_ttl' => 3600,

    'max_profile_photo_size' => 2 * 1024 * 1024,
];