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

// src/Form/ProjectFilterType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;

final class ProjectFilterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('period', ChoiceType::class, [
                'choices' => ['Day' => 'day', 'Week' => 'week', 'Month' => 'month'],
                'expanded' => true,
                'choice_style' => 'segmented',
                'choice_icon' => ['Day' => 'sun', 'Week' => 'calendar-week', 'Month' => 'calendar'],
            ])
            ->add('tags', ChoiceType::class, [
                'choices' => ['Bug' => 'bug', 'Feature' => 'feature', 'Docs' => 'docs'],
                'expanded' => true,
                'multiple' => true,
                'choice_style' => 'pills',
            ])
            ->add('plan', ChoiceType::class, [
                'choices' => ['Free' => 'free', 'Pro' => 'pro', 'Team' => 'team'],
                'expanded' => true,
                'choice_style' => 'boxes',
            ]);
    }
}

// Preview data, left out of the documentation
return ['period' => 'week', 'tags' => ['feature']];
