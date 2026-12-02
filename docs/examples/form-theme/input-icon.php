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

use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SearchType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

$builder
    ->add('email', EmailType::class, ['icon' => 'mail', 'icon_position' => 'start'])
    ->add('search', SearchType::class, ['icon' => 'search', 'help' => 'Search by name or email.'])
    ->add('username', TextType::class, ['loader' => true]);
