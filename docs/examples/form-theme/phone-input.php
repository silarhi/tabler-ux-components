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

// src/Form/ContactType.php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\FormBuilderInterface;

final class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('phone', TelType::class, [
            'phone_input' => ['country' => 'fr', 'preferredCountries' => ['fr', 'be', 'ch']],
            'help' => 'Submitted as +33612345678.',
        ]);
    }
}

// Preview data, left out of the documentation
return ['phone' => '+33612345678'];
