<?php

declare(strict_types=1);

use Illuminate\Http\Client\Factory;
use WTroiano\DigitalOcean\Client;
use WTroiano\DigitalOcean\Data\Fields;
use WTroiano\DigitalOcean\Facades\DigitalOcean;

arch()->preset()->php();
arch()->preset()->strict()->ignoring([Fields::class, DigitalOcean::class]);
arch()->expect(Fields::class)->toBeAbstract()->toBeReadonly()->toUseStrictTypes()->toUseStrictEquality();
arch()->expect(DigitalOcean::class)->toBeFinal()->not->toHaveProtectedMethodsBesides('getFacadeAccessor');
arch()->expect(Client::class)->toUse(Factory::class);
arch()->preset()->laravel();
arch()->preset()->security();

arch()->expect('WTroiano\\DigitalOcean')->toUseStrictTypes()->toUseStrictEquality();
arch()->expect('WTroiano\\DigitalOcean')->classes()->toBeFinal()->ignoring(Fields::class);
