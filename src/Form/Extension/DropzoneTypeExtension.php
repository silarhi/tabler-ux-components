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

use function array_diff;
use function array_keys;
use function implode;
use function is_array;
use function sprintf;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Adds the `dropzone` option to file fields: the Tabler form theme renders them in a `Dropzone`, a large area to
 * drop files on, with the list of the chosen files (Tabler 1.8+). The option takes `true` or the props of the
 * `Dropzone` component: `title` and `hint` (translated with the field's domain), `icon`, `maxSize`, `maxFiles`,
 * `url`, `paramName` and `autoUpload`.
 */
final class DropzoneTypeExtension extends AbstractTypeExtension
{
    public const OPTIONS = ['title', 'hint', 'icon', 'maxSize', 'maxFiles', 'url', 'paramName', 'autoUpload'];

    public static function getExtendedTypes(): iterable
    {
        return [FileType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->define('dropzone')
            ->default(false)
            ->allowedTypes('bool', 'array')
            ->normalize(static function (Options $options, bool|array $value): bool|array {
                if (is_array($value) && [] !== $unknown = array_diff(array_keys($value), self::OPTIONS)) {
                    throw new InvalidOptionsException(sprintf('The "dropzone" option does not support "%s"; use %s.', implode('", "', $unknown), implode(', ', self::OPTIONS)));
                }

                return $value;
            })
            ->info('Whether to render the field in a Dropzone (Tabler 1.8+): true, or the Dropzone props (title, hint, icon, maxSize, maxFiles…).');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $dropzone = $options['dropzone'];
        $view->vars['tabler_dropzone'] = false === $dropzone ? null : (true === $dropzone ? [] : $dropzone);
    }
}
