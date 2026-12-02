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

final class CodeBlockTest extends ComponentTestCase
{
    private const COPY_ICONS = '<i class="ti ti-copy icon clipboard-label"></i><i class="ti ti-check icon clipboard-feedback"></i>';

    public function testFloatingCopyButton(): void
    {
        self::assertHtmlSame(
            '<div class="code-block">'
            . '<button type="button" class="code-block-copy" aria-label="Copy code" data-bs-toggle="clipboard" data-bs-target="#install">' . self::COPY_ICONS . '</button>'
            . '<pre id="install"><code>npm install &lt;pkg&gt;</code></pre>'
            . '</div>',
            $this->renderComponent('<twig:Tabler:CodeBlock id="install" code="npm install <pkg>" />'),
        );
    }

    public function testHeaderHoldsTheCopyButton(): void
    {
        self::assertHtmlSame(
            '<div class="code-block">'
            . '<div class="code-block-header">'
            . '<span class="code-block-title">tabler.config.js</span>'
            . '<span class="code-block-lang">JavaScript</span>'
            . '<button type="button" class="code-block-copy" aria-label="Copy the config" data-bs-toggle="clipboard" data-bs-target="#config">' . self::COPY_ICONS . '</button>'
            . '</div>'
            . '<pre id="config"><code>export default {}</code></pre>'
            . '</div>',
            $this->renderComponent('<twig:Tabler:CodeBlock id="config" code="export default {}" title="tabler.config.js" language="JavaScript" copyLabel="Copy the config" />'),
        );
    }

    public function testWithoutCopyButton(): void
    {
        self::assertHtmlSame(
            '<div class="code-block"><div class="code-block-header"><span class="code-block-lang">Shell</span></div><pre id="cmd"><code>ls</code></pre></div>',
            $this->renderComponent('<twig:Tabler:CodeBlock id="cmd" code="ls" language="Shell" copy="{{ false }}" />'),
        );
    }

    public function testGeneratedId(): void
    {
        $html = $this->renderComponent('<twig:Tabler:CodeBlock code="ls" />');

        self::assertMatchesRegularExpression('/data-bs-target="#(code-block-\d{6})".*<pre\s+id="\1"/s', $html);
    }

    public function testNumberedLinesWithHighlight(): void
    {
        $html = $this->renderComponent(
            '<twig:Tabler:CodeBlock id="share" code="{{ code }}" numbered highlight="{{ [3] }}" scroll copy="{{ false }}" />',
            ['code' => "  const a = 1\r\n\nshare(a)\n"],
        );

        self::assertStringStartsWith('<div class="code-block code-block-numbered code-block-scroll"', $html);
        // Lines separated by exactly one line break, indentation kept, no trailing empty line
        self::assertStringContainsString(
            '<pre  id="share"><code><span class="code-line">  const a = 1</span>' . "\n"
            . '<span class="code-line"></span>' . "\n"
            . '<span class="code-line code-line-highlight">share(a)</span></code></pre>',
            $html,
        );
    }

    public function testHighlightWithoutNumbers(): void
    {
        $html = $this->renderComponent('<twig:Tabler:CodeBlock id="a" code="{{ code }}" highlight="{{ [1] }}" copy="{{ false }}" />', ['code' => "a\nb"]);

        self::assertStringStartsWith('<div class="code-block"', $html);
        self::assertStringContainsString('<code><span class="code-line code-line-highlight">a</span>' . "\n" . '<span class="code-line">b</span></code>', $html);
    }

    public function testPlainCodeKeepsLineBreaks(): void
    {
        $html = $this->renderComponent('<twig:Tabler:CodeBlock id="a" code="{{ code }}" copy="{{ false }}" />', ['code' => "a\n  b\n\n"]);

        self::assertStringContainsString('<code>a' . "\n" . '  b</code>', $html);
    }

    public function testComposed(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:CodeBlock numbered class="mb-3">
                <twig:Tabler:CodeBlock:Header>
                    <twig:Tabler:CodeBlock:Title>share.js</twig:Tabler:CodeBlock:Title>
                    <twig:Tabler:CodeBlock:Copy target="#share" class="ms-auto" />
                </twig:Tabler:CodeBlock:Header>
                <twig:Tabler:CodeBlock:Code id="share">
                    <twig:Tabler:CodeBlock:Line>const a = 1</twig:Tabler:CodeBlock:Line>
                    <twig:Tabler:CodeBlock:Line highlight>share(a)</twig:Tabler:CodeBlock:Line>
                </twig:Tabler:CodeBlock:Code>
            </twig:Tabler:CodeBlock>
            TWIG);

        self::assertHtmlSame(
            '<div class="code-block code-block-numbered mb-3">'
            . '<div class="code-block-header"><span class="code-block-title">share.js</span>'
            . '<button type="button" class="code-block-copy ms-auto" aria-label="Copy code" data-bs-toggle="clipboard" data-bs-target="#share">' . self::COPY_ICONS . '</button></div>'
            . '<pre id="share"><code><span class="code-line">const a = 1</span><span class="code-line code-line-highlight">share(a)</span></code></pre>'
            . '</div>',
            $html,
        );
        // The line break after the last line would show as an empty line
        self::assertStringContainsString('share(a)</span></code></pre>', $html);
    }

    public function testCodeBlockKeepsHighlighterMarkup(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:CodeBlock copy="{{ false }}">
                <twig:block name="code">
                    <twig:Tabler:CodeBlock:Code id="hl"><span class="token keyword">const</span> a</twig:Tabler:CodeBlock:Code>
                </twig:block>
            </twig:Tabler:CodeBlock>
            TWIG);

        self::assertHtmlSame('<div class="code-block"><pre id="hl"><code><span class="token keyword">const</span> a</code></pre></div>', $html);
    }

    public function testCopyWithText(): void
    {
        self::assertHtmlSame(
            '<button type="button" class="code-block-copy" aria-label="Copy the command" data-bs-toggle="clipboard" data-bs-text="pnpm add @tabler/core">' . self::COPY_ICONS . '</button>',
            $this->renderComponent('<twig:Tabler:CodeBlock:Copy text="pnpm add @tabler/core" label="Copy the command" />'),
        );
    }

    public function testTitleBlock(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:CodeBlock id="t" code="x" copy="{{ false }}">
                <twig:block name="title"><twig:Tabler:CodeBlock:Title>src/<strong>app.js</strong></twig:Tabler:CodeBlock:Title></twig:block>
            </twig:Tabler:CodeBlock>
            TWIG);

        self::assertHtmlSame(
            '<div class="code-block"><div class="code-block-header"><span class="code-block-title">src/<strong>app.js</strong></span></div><pre id="t"><code>x</code></pre></div>',
            $html,
        );
    }
}
