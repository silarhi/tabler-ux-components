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

final class ComboboxTest extends ComponentTestCase
{
    private const TOGGLE = '<button type="button" class="form-select combobox-toggle" data-bs-toggle="combobox"><span class="combobox-value"></span></button>';

    public function testBare(): void
    {
        self::assertHtmlSame(
            '<div>' . self::TOGGLE . '<div class="dropdown-menu"></div></div>',
            $this->renderComponent('<twig:Tabler:Combobox />'),
        );
    }

    public function testAllInOne(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Combobox name="role" id="role" placeholder="Choose a role…" class="w-100" items="{{ [
                {value: 'admin', label: 'Admin', description: 'Full access', icon: 'shield'},
                {value: 'editor', label: 'Editor', selected: true},
                {value: 'viewer', disabled: true},
            ] }}" />
            TWIG);

        self::assertHtmlSame(
            '<div class="w-100">'
            . '<button type="button" class="form-select combobox-toggle" data-bs-toggle="combobox" id="role" data-bs-placeholder="Choose a role…" data-bs-name="role"><span class="combobox-value"></span></button>'
            . '<div class="dropdown-menu">'
            . '<button type="button" class="dropdown-item" data-bs-value="admin"><span class="dropdown-item-indicator"><i class="ti ti-shield"></i></span>'
            . '<span class="dropdown-item-content"><span>Admin</span><small class="dropdown-item-description">Full access</small></span></button>'
            . '<button type="button" class="dropdown-item selected" data-bs-value="editor" aria-selected="true"><span class="dropdown-item-label">Editor</span></button>'
            . '<button type="button" class="dropdown-item" data-bs-value="viewer" disabled><span class="dropdown-item-label">viewer</span></button>'
            . '</div></div>',
            $html,
        );
    }

    public function testMultipleSearchAndCheck(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Combobox name="skills" label="Skills" multiple search searchNormalize check searchPlaceholder="Find…" noResults="Nothing" size="sm" container="body" disabled items="{{ [{value: 'php', label: 'PHP'}] }}" />
            TWIG);

        self::assertHtmlSame(
            '<div>'
            . '<button type="button" class="form-select combobox-toggle form-select-sm" data-bs-toggle="combobox" aria-label="Skills" data-bs-name="skills" data-bs-multiple="true" data-bs-search-normalize="true" data-bs-container="body" disabled><span class="combobox-value"></span></button>'
            . '<div class="dropdown-menu">'
            . '<div class="combobox-search"><input type="text" class="form-control form-control-sm combobox-search-input" placeholder="Find…" autocomplete="off" aria-label="Search"></div>'
            . '<button type="button" class="dropdown-item" data-bs-value="php"><span class="dropdown-item-label">PHP</span><i class="ti ti-check icon dropdown-item-check"></i></button>'
            . '<div class="combobox-no-results d-none">Nothing</div>'
            . '</div></div>',
            $html,
        );
    }

    public function testComposed(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Combobox name="status">
                <twig:Tabler:Combobox:Search placeholder="Filter…" label="Filter statuses" />
                <twig:Tabler:Dropdown:Header>Available</twig:Tabler:Dropdown:Header>
                <twig:Tabler:Combobox:Item value="online">
                    <twig:Tabler:Dropdown:Indicator><span class="badge bg-green"></span></twig:Tabler:Dropdown:Indicator>
                    <span class="dropdown-item-label">Online</span>
                </twig:Tabler:Combobox:Item>
                <twig:Tabler:Dropdown:Divider />
                <twig:Tabler:Combobox:Item value="offline" label="Offline" class="text-secondary" />
                <twig:Tabler:Combobox:NoResults>No status</twig:Tabler:Combobox:NoResults>
            </twig:Tabler:Combobox>
            TWIG);

        self::assertHtmlSame(
            '<div>'
            . '<button type="button" class="form-select combobox-toggle" data-bs-toggle="combobox" data-bs-name="status"><span class="combobox-value"></span></button>'
            . '<div class="dropdown-menu">'
            . '<div class="combobox-search"><input type="text" class="form-control form-control-sm combobox-search-input" placeholder="Filter…" autocomplete="off" aria-label="Filter statuses"></div>'
            . '<div class="dropdown-header">Available</div>'
            . '<button type="button" class="dropdown-item" data-bs-value="online"><span class="dropdown-item-indicator"><span class="badge bg-green"></span></span><span class="dropdown-item-label">Online</span></button>'
            . '<div class="dropdown-divider"></div>'
            . '<button type="button" class="dropdown-item text-secondary" data-bs-value="offline"><span class="dropdown-item-label">Offline</span></button>'
            . '<div class="combobox-no-results d-none">No status</div>'
            . '</div></div>',
            $html,
        );
    }

    public function testToggleBlock(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Combobox name="country" items="{{ [{value: 'fr', label: 'France'}] }}">
                <twig:block name="toggle"><twig:Tabler:Combobox:Toggle name="country" class="is-invalid" aria-describedby="country-error" /></twig:block>
            </twig:Tabler:Combobox>
            TWIG);

        self::assertMatchesRegularExpression(
            '#<button type="button" class="form-select combobox-toggle is-invalid" data-bs-toggle="combobox" data-bs-name="country"\s+aria-describedby="country-error">#',
            $html,
        );
    }

    public function testLabelsAreEscaped(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Combobox items="{{ [{value: \'a"b\', label: \'<b>\'}] }}" />');

        self::assertStringContainsString('data-bs-value="a&quot;b"', $html);
        self::assertStringContainsString('<span class="dropdown-item-label">&lt;b&gt;</span>', $html);
    }
}
