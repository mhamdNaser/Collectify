<?php
return [
 'paths'=>['api/*'],
 'allowed_methods'=>['GET','POST','PUT','DELETE','OPTIONS'],
 'allowed_origins'=>['https://collectify.sbs','https://www.collectify.sbs'],
 'allowed_origins_patterns'=>[],
 'allowed_headers'=>['Content-Type','Accept','X-CSRF-TOKEN'],
 'exposed_headers'=>[],
 'max_age'=>600,
 'supports_credentials'=>true,
];
