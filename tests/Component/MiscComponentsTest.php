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

final class MiscComponentsTest extends ComponentTestCase
{
    public function testRibbon(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Ribbon variant="success" position="top-start">NEW</twig:Tabler:Ribbon>');

        self::assertHtmlSame('<div class="ribbon bg-success ribbon-top ribbon-start">NEW</div>', $html);
    }

    public function testRibbonBookmark(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Ribbon variant="warning" bookmark>★</twig:Tabler:Ribbon>');

        self::assertHtmlSame('<div class="ribbon bg-warning ribbon-bookmark">★</div>', $html);
    }

    public function testRibbonWithUnknownVariantRendersNoColorClass(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Ribbon variant="orange" bookmark>★</twig:Tabler:Ribbon>');

        // an unknown color falls through to no color class; the bookmark class still applies
        self::assertHtmlSame('<div class="ribbon ribbon-bookmark">★</div>', $html);
    }

    public function testPlaceholder(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Placeholder width="9" />');

        self::assertHtmlSame('<div class="placeholder col-9"></div>', $html);
    }

    public function testPlaceholderSized(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Placeholder width="6" size="xs" />');

        self::assertHtmlSame('<div class="placeholder placeholder-xs col-6"></div>', $html);
    }

    public function testTooltip(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Tooltip title="More info">Hover</twig:Tabler:Tooltip>');

        self::assertHtmlSame('<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="More info">Hover</span>', $html);
    }

    public function testTooltipOnTheTargetItself(): void
    {
        self::assertHtmlSame(
            '<a data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="Paid on March 3" href="/invoices/42" class="fw-bold">INV-0042</a>',
            $this->renderComponent('<twig:Tabler:Tooltip tag="a" href="/invoices/42" class="fw-bold" title="Paid on March 3" placement="right">INV-0042</twig:Tabler:Tooltip>'),
        );
        self::assertHtmlSame(
            '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="More info" data-bs-trigger="focus">Hover</span>',
            $this->renderComponent('<twig:Tabler:Tooltip title="More info" data-bs-trigger="focus">Hover</twig:Tabler:Tooltip>'),
        );
    }

    public function testTooltipOnAVoidElement(): void
    {
        self::assertHtmlSame(
            '<input data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Select all" type="checkbox" class="form-check-input">',
            $this->renderComponent('<twig:Tabler:Tooltip tag="input" type="checkbox" class="form-check-input" title="Select all" />'),
        );
        self::assertHtmlSame(
            '<img data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="Logo" src="/logo.svg" alt="">',
            $this->renderComponent('<twig:Tabler:Tooltip tag="img" src="/logo.svg" alt="" title="Logo">ignored</twig:Tabler:Tooltip>'),
        );
    }

    public function testPopover(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Popover title="Heads up" content="Details here." placement="bottom">Click</twig:Tabler:Popover>');

        self::assertHtmlSame('<span data-bs-toggle="popover" data-bs-placement="bottom" data-bs-title="Heads up" data-bs-content="Details here.">Click</span>', $html);
    }

    public function testPopoverOnTheTargetItself(): void
    {
        self::assertHtmlSame(
            '<button data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Retried 3 times." type="button" class="btn">Retry policy</button>',
            $this->renderComponent('<twig:Tabler:Popover tag="button" type="button" class="btn" content="Retried 3 times.">Retry policy</twig:Tabler:Popover>'),
        );
    }

    public function testTableResponsiveWrapper(): void
    {
        $html = $this->renderComponent(<<<TWIG
            <twig:Tabler:Table hover striped>
                <thead><tr><th>Name</th></tr></thead>
                <tbody><tr><td>Jane</td></tr></tbody>
            </twig:Tabler:Table>
            TWIG);

        self::assertHtmlSame(
            '<div class="table-responsive"><table class="table table-striped table-hover">'
            . '<thead><tr><th>Name</th></tr></thead><tbody><tr><td>Jane</td></tr></tbody>'
            . '</table></div>',
            $html,
        );
    }

    public function testTableNonResponsive(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            {% component 'Tabler:Table' with {responsive: false, vcenter: true} %}{% block content %}<tbody><tr><td>x</td></tr></tbody>{% endblock %}{% endcomponent %}
            TWIG);

        self::assertHtmlSame('<table class="table table-vcenter"><tbody><tr><td>x</td></tr></tbody></table>', $html);
    }

    public function testTableModifiers(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Table responsive="{{ false }}" center borderless transparent nowrap selectable size="sm" mobile="md" />');

        self::assertHtmlSame(
            '<table class="table table-center table-borderless table-transparent table-nowrap table-selectable table-sm table-mobile-md"></table>',
            $html,
        );
    }

    public function testTableSortAndCheck(): void
    {
        self::assertHtmlSame(
            '<button type="button" class="table-sort asc" data-sort="name">Name</button>',
            $this->renderComponent('<twig:Tabler:Table:Sort field="name" direction="asc">Name</twig:Tabler:Table:Sort>'),
        );
        self::assertHtmlSame(
            '<a href="?sort=name&amp;direction=desc" class="table-sort asc" data-turbo-action="replace">Name</a>',
            $this->renderComponent('<twig:Tabler:Table:Sort href="?sort=name&direction=desc" direction="asc" data-turbo-action="replace">Name</twig:Tabler:Table:Sort>'),
        );
        self::assertHtmlSame(
            '<input type="checkbox" class="form-check-input table-selectable-check" aria-label="Select all rows">',
            $this->renderComponent('<twig:Tabler:Table:Check aria-label="Select all rows" />'),
        );
    }
}
