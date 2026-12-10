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
        yield 'Accordion:Button type' => ['<twig:Tabler:Accordion:Button target="faq-1" type="submit">Q</twig:Tabler:Accordion:Button>', 'type="submit"'];
        yield 'Alert:Dismiss type' => ['<twig:Tabler:Alert:Dismiss type="submit" />', 'type="submit"'];
        yield 'Avatar:Upload type' => ['<twig:Tabler:Avatar:Upload type="submit" />', 'type="submit"'];
        yield 'Banner:Dismiss type' => ['<twig:Tabler:Banner:Dismiss type="submit" />', 'type="submit"'];
        yield 'Card:Btn type' => ['<twig:Tabler:Card:Btn type="submit">Save</twig:Tabler:Card:Btn>', 'type="submit"'];
        yield 'Carousel:Indicator type' => ['<twig:Tabler:Carousel:Indicator target="hero" slideTo="0" type="submit" />', 'type="submit"'];
        yield 'Clipboard type' => ['<twig:Tabler:Clipboard text="abc" type="submit" />', 'type="submit"'];
        yield 'CodeBlock:Copy type' => ['<twig:Tabler:CodeBlock:Copy text="abc" type="submit" />', 'type="submit"'];
        yield 'Combobox:Item type' => ['<twig:Tabler:Combobox:Item value="fr" label="France" type="submit" />', 'type="submit"'];
        yield 'Combobox:Search type' => ['<twig:Tabler:Combobox:Search type="search" />', 'type="search"'];
        yield 'Combobox:Toggle type' => ['<twig:Tabler:Combobox:Toggle type="submit" />', 'type="submit"'];
        yield 'Dropzone:Input type' => ['<twig:Tabler:Dropzone:Input type="hidden" />', 'type="hidden"'];
        yield 'Legend type' => ['<twig:Tabler:Legend label="Sales" button type="submit" />', 'type="submit"'];
        yield 'ListGroup:Item type' => ['<twig:Tabler:ListGroup:Item button type="submit">One</twig:Tabler:ListGroup:Item>', 'type="submit"'];
        yield 'Modal:Close type' => ['<twig:Tabler:Modal:Close type="submit" />', 'type="submit"'];
        yield 'NumberInput:Button type' => ['<twig:Tabler:NumberInput:Button action="increment" type="submit" />', 'type="submit"'];
        yield 'Offcanvas:Close type' => ['<twig:Tabler:Offcanvas:Close type="submit" />', 'type="submit"'];
        yield 'PhoneInput type' => ['<twig:Tabler:PhoneInput type="text" />', 'type="text"'];
        yield 'SwitchIcon type' => ['<twig:Tabler:SwitchIcon iconA="heart" iconB="heart" type="submit" />', 'type="submit"'];
        yield 'Table:Check type' => ['<twig:Tabler:Table:Check type="radio" />', 'type="radio"'];
        yield 'Table:Sort type' => ['<twig:Tabler:Table:Sort type="submit">Name</twig:Tabler:Table:Sort>', 'type="submit"'];
        yield 'Tag:Check type' => ['<twig:Tabler:Tag:Check type="radio" />', 'type="radio"'];
        yield 'Tag:Close type' => ['<twig:Tabler:Tag:Close type="submit" />', 'type="submit"'];
        yield 'Toast:Close type' => ['<twig:Tabler:Toast:Close type="submit" />', 'type="submit"'];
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
