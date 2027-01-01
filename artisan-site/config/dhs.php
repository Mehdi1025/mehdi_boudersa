<?php

return [

    'brand' => "DREAM'S HOUSE SERVICES",
    'brand_short' => 'DHS',

    'phone_display' => env('DHS_PHONE', '07 49 33 90 15'),
    'phone_e164' => env('DHS_PHONE_E164', '+33749339015'),
    'email' => env('DHS_EMAIL', 'contact@dreamshouseservices.fr'),

    'owner' => 'Mehdi Boudersa',

    'google_rating' => env('DHS_GOOGLE_RATING', '4.9'),
    'google_reviews_count' => env('DHS_GOOGLE_REVIEWS', '120'),
    'google_maps_url' => env('DHS_GOOGLE_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=Mulhouse+DREAM+HOUSE+SERVICES'),

    'cities' => [
        'Mulhouse', 'Colmar', 'Saint-Louis', 'Cernay', 'Thann', 'Guebwiller', 'Altkirch', 'Rixheim',
    ],

    'og_image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=85&auto=format&fit=crop',

];