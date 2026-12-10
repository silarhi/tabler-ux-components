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
 * The title sub-components take the element of the title as `tag`, and the components rendering them as `titleTag`.
 */
final class TitleTagTest extends ComponentTestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function titles(): iterable
    {
        yield 'Alert:Title' => ['<twig:Tabler:Alert:Title tag="h2">Saved</twig:Tabler:Alert:Title>', '<h2 class="alert-heading">Saved</h2>'];
        yield 'Card:Title' => ['<twig:Tabler:Card:Title tag="h2">Invoices</twig:Tabler:Card:Title>', '<h2 class="card-title">Invoices</h2>'];
        yield 'Modal:Title' => ['<twig:Tabler:Modal:Title tag="h1">Edit</twig:Tabler:Modal:Title>', '<h1 class="modal-title">Edit</h1>'];
        yield 'Offcanvas:Title' => ['<twig:Tabler:Offcanvas:Title tag="h2">Filters</twig:Tabler:Offcanvas:Title>', '<h2 class="offcanvas-title">Filters</h2>'];
        yield 'Timeline:Event:Title' => ['<twig:Tabler:Timeline:Event:Title tag="h3">Backup done</twig:Tabler:Timeline:Event:Title>', '<h3>Backup done</h3>'];
        yield 'Empty:Title' => ['<twig:Tabler:Empty:Title tag="h1">Page not found</twig:Tabler:Empty:Title>', '<h1 class="empty-title">Page not found</h1>'];
        yield 'div' => ['<twig:Tabler:Alert:Title tag="div" class="alert-title">Saved</twig:Tabler:Alert:Title>', '<div class="alert-heading alert-title">Saved</div>'];
    }

    #[DataProvider('titles')]
    public function testTitleTag(string $template, string $expected): void
    {
        self::assertHtmlSame($expected, $this->renderComponent($template));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function components(): iterable
    {
        yield 'Alert' => ['<twig:Tabler:Alert title="Saved" titleTag="h2" />', '<h2 class="alert-heading">Saved</h2>'];
        yield 'Card' => ['<twig:Tabler:Card title="Invoices" titleTag="h2" />', '<h2 class="card-title">Invoices</h2>'];
        yield 'Card:Header' => ['<twig:Tabler:Card:Header title="Invoices" titleTag="h2" />', '<h2 class="card-title">Invoices</h2>'];
        yield 'Modal' => ['<twig:Tabler:Modal id="edit" title="Edit" titleTag="h1" />', '<h1 class="modal-title">Edit</h1>'];
        yield 'Modal:Header' => ['<twig:Tabler:Modal:Header title="Edit" titleTag="h1" />', '<h1 class="modal-title">Edit</h1>'];
        yield 'Offcanvas' => ['<twig:Tabler:Offcanvas id="filters" title="Filters" titleTag="h2" />', '<h2 class="offcanvas-title">Filters</h2>'];
        yield 'Offcanvas:Header' => ['<twig:Tabler:Offcanvas:Header title="Filters" titleTag="h2" />', '<h2 class="offcanvas-title">Filters</h2>'];
        yield 'Timeline:Event' => ['<twig:Tabler:Timeline:Event title="Backup done" titleTag="h3" />', '<h3>Backup done</h3>'];
        yield 'Empty' => ['<twig:Tabler:Empty title="Page not found" titleTag="h1" />', '<h1 class="empty-title">Page not found</h1>'];
    }

    #[DataProvider('components')]
    public function testComponentPassesTheTitleTag(string $template, string $title): void
    {
        $html = $this->renderComponent($template);

        self::assertStringContainsString($title, $html);
        self::assertStringNotContainsString('tag=', $html);
    }
}
