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

namespace Silarhi\TablerUxComponents\Form\Extension;

use function is_array;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Adds the `combobox` option to choices rendered as a `<select>`: tabler.js turns it into a combobox, with search,
 * rich options and tags for a multiple choice (`data-bs-toggle="combobox"`, Tabler 1.8+). The `<select>` stays in the
 * page, so the form, the validation and the placeholder work as before.
 */
final class ComboboxTypeExtension extends AbstractTypeExtension
{
    public static function getExtendedTypes(): iterable
    {
        return [ChoiceType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->define('combobox')
            ->default(false)
            ->allowedTypes('bool')
            ->info('Whether tabler.js turns the select into a combobox (Tabler 1.8+); ignored when expanded.');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        if (true !== $options['combobox'] || true === $options['expanded']) {
            return;
        }

        $attr = is_array($view->vars['attr'] ?? null) ? $view->vars['attr'] : [];
        // An explicit attribute wins
        $view->vars['attr'] = $attr + ['data-bs-toggle' => 'combobox'];
    }
}
