<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Store information
    |--------------------------------------------------------------------------
    */
    'name' => 'Khan Super Store',
    'tagline' => 'Online Grocery & General Store',
    'description' => 'Khan Super Store brings groceries, daal, aata, rice, cooking essentials, snacks, chocolates and household products to your door in Karachi. Quality products, fair prices and convenient online shopping.',

    // Exact store address (do not change)
    'address' => 'Sector 6, Musharaf Colony, Hawksbay Road, Karachi',

    'phone' => env('STORE_PHONE', '+92 3XX XXXXXXX'),

    /*
     | WhatsApp number of the store. Write it in any style in .env, for example
     |   STORE_WHATSAPP=0300-1234567   or   +92 300 1234567   or   923001234567
     | It is turned into digits with the country code (923001234567).
     */
    'whatsapp' => (static function (): string {
        $digits = preg_replace('/\D+/', '', (string) env('STORE_WHATSAPP', ''));

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '00')) {
            return substr($digits, 2);
        }

        if (str_starts_with($digits, '0')) {
            return '92' . substr($digits, 1);
        }

        return $digits;
    })(),

    'email' => env('STORE_EMAIL', 'info@khansuperstore.com'),

    
/*
|--------------------------------------------------------------------------
| Order notification email recipients
|--------------------------------------------------------------------------
*/
'order_notify' => array_values(array_filter(array_map(
    'trim',
    explode(',', (string) env('ORDER_NOTIFY_EMAIL', ''))
))),


    'social' => [
        'facebook' => env('STORE_FACEBOOK', '#'),
        'instagram' => env('STORE_INSTAGRAM', '#'),
        'tiktok' => env('STORE_TIKTOK', '#'),
        'youtube' => env('STORE_YOUTUBE', '#'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Delivery charges (Rs.)
    |--------------------------------------------------------------------------
    | delivery_charge      : flat charge added to every order
    | free_delivery_above  : orders at or above this subtotal get free delivery
    |                        (set it to 0 to turn free delivery off)
    */
    'delivery_charge' => (float) env('DELIVERY_CHARGE', 150),
    'free_delivery_above' => (float) env('FREE_DELIVERY_ABOVE', 3000),

    /*
    |--------------------------------------------------------------------------
    | Admin account (used by AdminUserSeeder)
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'name' => env('ADMIN_NAME', 'Khan Super Store Admin'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];