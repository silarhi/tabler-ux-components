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

use Symfony\Component\Form\Extension\Core\Type\CheckboxType;

$builder
    ->add('notifications', CheckboxType::class, ['switch' => true, 'required' => false, 'data' => true])
    ->add('newsletter', CheckboxType::class, ['switch' => true, 'required' => false]);
