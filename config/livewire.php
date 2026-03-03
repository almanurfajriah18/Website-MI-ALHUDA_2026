<?php

return array_replace_recursive(
    require __DIR__ . '/../vendor/livewire/livewire/config/livewire.php',
    [
        'temporary_file_upload' => [
            'disk' => 'public',
            'directory' => 'livewire-tmp',
        ],
    ],
);
