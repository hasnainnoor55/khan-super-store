<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Security headers (X-Frame-Options, nosniff, Referrer-Policy, ...)
    |--------------------------------------------------------------------------
    */
    'headers' => (bool) env('SECURITY_HEADERS', true),

    /*
    |--------------------------------------------------------------------------
    | Content-Security-Policy
    |--------------------------------------------------------------------------
    |  enforce : the browser blocks anything outside the allowed sources
    |  report  : the browser only complains in its console (use this if something breaks)
    |  off     : no policy
    */
    'csp' => env('SECURITY_CSP', 'enforce'),

    /*
    |--------------------------------------------------------------------------
    | HSTS (tells browsers to always use https). Sent only on https requests.
    |--------------------------------------------------------------------------
    */
    'hsts' => (bool) env('SECURITY_HSTS', true),

];