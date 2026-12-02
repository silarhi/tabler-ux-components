<?php

declare(strict_types=1);

/*
 * This file is part of the Tabler UX Components Bundle package.
 *
 * (c) SILARHI <dev@silarhi.fr>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

use Symfony\Component\Form\Extension\Core\Type\TelType;

$builder->add('phone', TelType::class, [
    'data' => '+33612345678',
    'phone_input' => ['country' => 'fr', 'preferredCountries' => ['fr', 'be', 'ch']],
    'help' => 'Submitted as +33612345678.',
]);
