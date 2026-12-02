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

use Symfony\Component\Form\Extension\Core\Type\FileType;

$builder->add('attachments', FileType::class, [
    'multiple' => true,
    'attr' => ['accept' => 'image/*,.pdf'],
    'dropzone' => [
        'icon' => 'cloud-upload',
        'hint' => 'Images or PDF, 5 MB each',
        'maxSize' => 5 * 1024 * 1024,
        'maxFiles' => 5,
    ],
]);
