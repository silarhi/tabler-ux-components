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

use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;

$builder
    ->add('seats', IntegerType::class, ['stepper' => true, 'data' => 2, 'attr' => ['min' => 1, 'max' => 20]])
    ->add('hours', NumberType::class, ['stepper' => true, 'data' => 1.5, 'scale' => 2, 'attr' => ['min' => 0, 'step' => 0.25]]);
