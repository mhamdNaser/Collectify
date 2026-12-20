<?php
function prepareHostingerStorage(string $private, string $bootstrap): void
{
    $paths = [$bootstrap.'/cache'];
    foreach (['logs', 'framework/views', 'framework/sessions', 'framework/cache/data'] as $folder) {
        $paths[] = $private.'/storage/'.$folder;
    }
    foreach ($paths as $path) {
        if (!is_dir($path) && !@mkdir($path, 0750, true) && !is_dir($path)) {
            error_log('Collectify: cannot create directory '.$path);
            throw new RuntimeException('Application storage unavailable.');
        }
    }
}
