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
use function array_filter;
use function array_keys;
use function implode;
use function is_array;
use function is_bool;
use function is_string;
use function sprintf;
use function strtolower;

use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Options;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Adds the `phone_input` option to telephone fields: tabler.js puts a country picker in front of the input and
 * formats the number (`data-bs-toggle="phone-input"`, Tabler 1.8+). The option takes `true` or the props of the
 * `PhoneInput` component, written as data attributes on the input.
 *
 * The field submits the international number (`+33612345678`): tabler.js adds a hidden input with the field's name
 * after the visible one, so its value wins, and without JavaScript the number as typed is sent. `hiddenInput: null`
 * submits the national number instead.
 */
final class PhoneInputTypeExtension extends AbstractTypeExtension
{
    public const OPTIONS = ['country', 'preferredCountries', 'onlyCountries', 'hiddenInput', 'format', 'autoDetect', 'countryLabel', 'searchPlaceholder', 'container'];

    public static function getExtendedTypes(): iterable
    {
        return [TelType::class];
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver
            ->define('phone_input')
            ->default(false)
            ->allowedTypes('bool', 'array')
            ->normalize(static function (Options $options, bool|array $value): bool|array {
                if (is_array($value) && [] !== $unknown = array_diff(array_keys($value), self::OPTIONS)) {
                    throw new InvalidOptionsException(sprintf('The "phone_input" option does not support "%s"; use %s.', implode('", "', $unknown), implode(', ', self::OPTIONS)));
                }

                return $value;
            })
            ->info('Whether tabler.js adds a country picker and formats the number (Tabler 1.8+): true, or the PhoneInput props (country, preferredCountries, onlyCountries…).');
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $phoneInput = $options['phone_input'];
        if (false === $phoneInput) {
            return;
        }

        $props = (is_array($phoneInput) ? $phoneInput : []) + ['hiddenInput' => $view->vars['full_name'] ?? null];

        $data = ['data-bs-toggle' => 'phone-input'];
        foreach ($props as $name => $value) {
            if (null === $value) {
                continue;
            }
            if (is_array($value)) {
                $value = implode(',', array_filter($value, is_string(...)));
            } elseif (is_bool($value)) {
                $value = $value ? 'true' : 'false';
            }
            if ('country' === $name && is_string($value)) {
                $value = strtolower($value);
            }
            $data['data-bs-' . strtolower((string) preg_replace('/[A-Z]/', '-$0', (string) $name))] = $value;
        }

        $attr = is_array($view->vars['attr'] ?? null) ? $view->vars['attr'] : [];
        // An explicit attribute wins
        $view->vars['attr'] = $attr + $data;
    }
}
