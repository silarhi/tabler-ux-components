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

use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

$builder
    ->add('country', ChoiceType::class, [
        'choices' => ['France' => 'fr', 'Germany' => 'de', 'Poland' => 'pl', 'Spain' => 'es', 'United Kingdom' => 'gb'],
        'choice_attr' => static fn (string $code): array => [
            'data-custom-properties' => \sprintf('<span class="flag flag-xs flag-country-%s"></span>', $code),
        ],
        'placeholder' => 'Pick a country',
        'combobox' => true,
    ])
    ->add('skills', ChoiceType::class, [
        'choices' => ['PHP' => 'php', 'JavaScript' => 'js', 'Go' => 'go', 'Rust' => 'rust'],
        'data' => ['php', 'js'],
        'multiple' => true,
        'combobox' => true,
        'attr' => ['data-placeholder' => 'Select skills'],
    ]);
