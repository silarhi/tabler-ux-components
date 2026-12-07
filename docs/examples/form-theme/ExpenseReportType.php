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

// src/Form/ExpenseReportType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormBuilderInterface;

final class ExpenseReportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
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
    }
}
