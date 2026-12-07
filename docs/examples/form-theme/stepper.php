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

// src/Form/BookingType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;

final class stepper extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('seats', IntegerType::class, ['stepper' => true, 'attr' => ['min' => 1, 'max' => 20]])
            ->add('hours', NumberType::class, ['stepper' => true, 'scale' => 2, 'attr' => ['min' => 0, 'step' => 0.25]]);
    }
}

// Preview data, left out of the documentation
return ['seats' => 2, 'hours' => 1.5];
