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

use function sprintf;

final class FileIconTest extends ComponentTestCase
{
    public function testDecorativeIconIsHidden(): void
    {
        self::assertHtmlSame(
            '<span class="file-icon" data-type="pdf" aria-hidden="true"></span>',
            $this->renderComponent('<twig:Tabler:FileIcon type="pdf" />'),
        );
    }

    public function testLabelNamesTheIcon(): void
    {
        self::assertHtmlSame(
            '<span class="file-icon" data-type="docx" role="img" aria-label="Word document"></span>',
            $this->renderComponent('<twig:Tabler:FileIcon type="docx" label="Word document" />'),
        );
    }

    public function testBlankSheet(): void
    {
        self::assertHtmlSame(
            '<span class="file-icon" aria-hidden="true"></span>',
            $this->renderComponent('<twig:Tabler:FileIcon />'),
        );
    }

    #[DataProvider('provideVariants')]
    public function testVariants(string $variant): void
    {
        self::assertHtmlSame(
            sprintf('<span class="file-icon file-icon-%s" data-type="md" aria-hidden="true"></span>', $variant),
            $this->renderComponent(sprintf('<twig:Tabler:FileIcon type="md" variant="%s" />', $variant)),
        );
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideVariants(): iterable
    {
        foreach (['primary', 'danger', 'muted', 'azure', 'teal'] as $variant) {
            yield $variant => [$variant];
        }
    }

    #[DataProvider('provideSizes')]
    public function testSizes(string $size): void
    {
        self::assertHtmlSame(
            sprintf('<span class="file-icon file-icon-%s" data-type="zip" aria-hidden="true"></span>', $size),
            $this->renderComponent(sprintf('<twig:Tabler:FileIcon type="zip" size="%s" />', $size)),
        );
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideSizes(): iterable
    {
        yield 'sm' => ['sm'];
        yield 'lg' => ['lg'];
    }

    public function testMergesAttributes(): void
    {
        self::assertHtmlSame(
            '<span class="file-icon file-icon-teal me-2" data-type="json" aria-hidden="true" style="--tblr-file-icon-size: 4rem"></span>',
            $this->renderComponent('<twig:Tabler:FileIcon type="json" variant="teal" class="me-2" style="--tblr-file-icon-size: 4rem" />'),
        );
    }
}
