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
 * The list items rendering a link in an `<li>` give it the attributes prefixed with `link:`.
 */
final class LinkAttributesTest extends ComponentTestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function items(): iterable
    {
        yield 'Navbar:Item' => [
            '<twig:Tabler:Navbar:Item href="/reports" active class="dropdown" link:class="px-2" link:data-turbo="false">Reports</twig:Tabler:Navbar:Item>',
            '<li class="nav-item active dropdown"><a class="nav-link px-2" href="/reports" aria-current="page" data-turbo="false"><span class="nav-link-title">Reports</span></a></li>',
        ];
        yield 'Footer:Item' => [
            '<twig:Tabler:Footer:Item href="/docs" link:class="link-primary" link:target="_blank">Docs</twig:Tabler:Footer:Item>',
            '<li class="list-inline-item"><a href="/docs" class="link-secondary link-primary" target="_blank">Docs</a></li>',
        ];
        yield 'Pagination:Item' => [
            '<twig:Tabler:Pagination:Item href="?page=2" direction="next" link:data-turbo-action="replace">Next</twig:Tabler:Pagination:Item>',
            '<li class="page-item page-next"><a class="page-link" href="?page=2" rel="next" data-turbo-action="replace">Next</a></li>',
        ];
        yield 'disabled Pagination:Item' => [
            '<twig:Tabler:Pagination:Item disabled link:title="No previous page">Prev</twig:Tabler:Pagination:Item>',
            '<li class="page-item disabled"><a class="page-link" aria-disabled="true" title="No previous page">Prev</a></li>',
        ];
        yield 'Breadcrumb:Item' => [
            '<twig:Tabler:Breadcrumb:Item href="/invoices" link:data-turbo-frame="_top">Invoices</twig:Tabler:Breadcrumb:Item>',
            '<li class="breadcrumb-item"><a href="/invoices" data-turbo-frame="_top">Invoices</a></li>',
        ];
    }

    #[DataProvider('items')]
    public function testLinkAttributes(string $template, string $expected): void
    {
        self::assertHtmlSame($expected, $this->renderComponent($template));
    }
}
