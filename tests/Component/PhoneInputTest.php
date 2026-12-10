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

namespace Silarhi\TablerUxComponents\Tests\Component;

use Silarhi\TablerUxComponents\Tests\ComponentTestCase;

final class PhoneInputTest extends ComponentTestCase
{
    public function testBare(): void
    {
        self::assertHtmlSame(
            '<input type="tel" class="form-control" data-bs-toggle="phone-input">',
            $this->renderComponent('<twig:Tabler:PhoneInput />'),
        );
    }

    public function testAllProps(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:PhoneInput name="phone_national" id="phone" value="600 100 200" placeholder="Phone number" country="PL"
                preferredCountries="{{ ['pl', 'de'] }}" onlyCountries="pl,de,fr" hiddenInput="phone_full" format="{{ false }}"
                autoDetect="{{ false }}" countryLabel="Pays" searchPlaceholder="Rechercher…" container="body" disabled />
            TWIG);

        self::assertHtmlSame(
            '<input type="tel" class="form-control" data-bs-toggle="phone-input" name="phone_national" id="phone" value="600 100 200" placeholder="Phone number"'
            . ' data-bs-country="pl" data-bs-preferred-countries="pl,de" data-bs-only-countries="pl,de,fr" data-bs-hidden-input="phone_full"'
            . ' data-bs-format="false" data-bs-auto-detect="false" data-bs-country-label="Pays" data-bs-search-placeholder="Rechercher…"'
            . ' data-bs-container="body" disabled>',
            $html,
        );
    }

    public function testSizes(): void
    {
        self::assertStringStartsWith('<input type="tel" class="form-control form-control-sm"', $this->renderComponent('<twig:Tabler:PhoneInput size="sm" />'));
        self::assertStringStartsWith('<input type="tel" class="form-control form-control-lg"', $this->renderComponent('<twig:Tabler:PhoneInput size="lg" />'));
    }

    public function testMergesAttributes(): void
    {
        self::assertHtmlSame(
            '<input type="text" class="form-control is-invalid" data-bs-toggle="phone-input" data-bs-country="fr" form="profile" autocomplete="tel-national">',
            $this->renderComponent('<twig:Tabler:PhoneInput country="fr" class="is-invalid" type="text" form="profile" autocomplete="tel-national" />'),
        );
    }
}
