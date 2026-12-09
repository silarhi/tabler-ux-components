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

use PHPUnit\Framework\Attributes\DataProvider;
use Silarhi\TablerUxComponents\Tests\ComponentTestCase;

/**
 * An attribute passed to a component replaces the one it sets, instead of rendering twice.
 */
final class ExplicitAttributesTest extends ComponentTestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function attributes(): iterable
    {
        yield 'Accordion:Button data-bs-toggle' => ['<twig:Tabler:Accordion:Button target="faq-1" data-bs-toggle="custom">Q</twig:Tabler:Accordion:Button>', 'data-bs-toggle="custom"'];
        yield 'Card:Stamp aria-hidden' => ['<twig:Tabler:Card:Stamp icon="star" aria-hidden="false" />', 'aria-hidden="false"'];
        yield 'Dropdown:Toggle aria-expanded' => ['<twig:Tabler:Dropdown:Toggle aria-expanded="true">Menu</twig:Tabler:Dropdown:Toggle>', 'aria-expanded="true"'];
        yield 'Navbar:Toggler data-bs-target' => ['<twig:Tabler:Navbar:Toggler target="menu" data-bs-toggle="offcanvas" data-bs-target="#sidebar" />', 'data-bs-target="#sidebar"'];
        yield 'NumberInput data-bs-toggle' => ['<twig:Tabler:NumberInput name="qty" data-bs-toggle="custom-number" />', 'data-bs-toggle="custom-number"'];
        yield 'NumberInput:Button data-bs-number-input-action' => ['<twig:Tabler:NumberInput:Button action="increment" data-bs-number-input-action="decrement" />', 'data-bs-number-input-action="decrement"'];
        yield 'Progress:Bar role' => ['<twig:Tabler:Progress:Bar value="40" role="meter" />', 'role="meter"'];
        yield 'SegmentedControl:Item role' => ['<twig:Tabler:SegmentedControl:Item role="radio">Day</twig:Tabler:SegmentedControl:Item>', 'role="radio"'];
        yield 'Spinner role' => ['<twig:Tabler:Spinner role="presentation" />', 'role="presentation"'];
        yield 'SwitchIcon aria-pressed' => ['<twig:Tabler:SwitchIcon iconA="heart" iconB="heart" aria-pressed="mixed" />', 'aria-pressed="mixed"'];
        yield 'Tabs:Item data-bs-toggle' => ['<twig:Tabler:Tabs:Item target="tab-1" data-bs-toggle="pill">One</twig:Tabler:Tabs:Item>', 'data-bs-toggle="pill"'];
        yield 'Tabs:Pane role' => ['<twig:Tabler:Tabs:Pane id="tab-1" role="region">One</twig:Tabler:Tabs:Pane>', 'role="region"'];
        yield 'Toast aria-live' => ['<twig:Tabler:Toast title="Saved" aria-live="off" />', 'aria-live="off"'];
    }

    #[DataProvider('attributes')]
    public function testExplicitAttributeWins(string $template, string $attribute): void
    {
        $html = $this->renderComponent($template);
        $name = substr($attribute, 0, (int) strpos($attribute, '='));

        self::assertStringContainsString(' ' . $attribute, $html);
        self::assertSame(1, substr_count($html, ' ' . $name . '='), $html);
    }
}
