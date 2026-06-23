<?php

// bootstrap/providers.php — Laravel 13
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\SportServiceProvider::class, // <- реєстрація кастомного провайдера
];
