<?php
// A direct Git checkout uses Laravel's normal project paths.
// Existing installations with a separate environment can keep using it.
function hostingRoot(string $root): string
{
    if (is_file($root.'/.env')) {
        return $root;
    }
    $legacy = dirname($root, 2).'/private';
    return (is_file($root.'/bootstrap/hostinger.flag') || basename($root)==='api')
        && @is_file($legacy.'/.env') ? $legacy : $root;
}
