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

final class BannerTest extends ComponentTestCase
{
    public function testDefault(): void
    {
        self::assertHtmlSame(
            '<div class="banner">Scheduled maintenance on Sunday.</div>',
            $this->renderComponent('<twig:Tabler:Banner message="Scheduled maintenance on Sunday." />'),
        );
    }

    public function testAllInOne(): void
    {
        $html = $this->renderComponent('<twig:Tabler:Banner variant="primary" icon="speakerphone" message="Tabler 1.8 is out." link="See what\'s new" href="/blog" dismissible rememberId="release-1-8" label="Announcement" />');

        self::assertHtmlSame(
            '<div class="banner banner-primary" role="region" aria-label="Announcement" data-bs-banner-id="release-1-8">'
            . '<i class="ti ti-speakerphone icon"></i>'
            . 'Tabler 1.8 is out.'
            . '<a href="/blog">See what&#039;s new</a>'
            . '<button type="button" class="btn-close" data-bs-dismiss="banner" aria-label="Close"></button>'
            . '</div>',
            $html,
        );
    }

    public function testLinkDefaultsToHash(): void
    {
        self::assertStringContainsString('<a href="#" >Upgrade</a>', $this->renderComponent('<twig:Tabler:Banner message="Trial" link="Upgrade" />'));
    }

    #[DataProvider('provideVariants')]
    public function testVariants(string $variant): void
    {
        self::assertStringStartsWith(
            sprintf('<div class="banner banner-%s"', $variant),
            $this->renderComponent(sprintf('<twig:Tabler:Banner variant="%s" message="Hi" />', $variant)),
        );
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideVariants(): iterable
    {
        foreach (['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'dark', 'light', 'muted', 'blue', 'azure', 'indigo', 'purple', 'pink', 'red', 'orange', 'yellow', 'lime', 'green', 'teal', 'cyan'] as $variant) {
            yield $variant => [$variant];
        }
    }

    public function testLightAndStart(): void
    {
        self::assertHtmlSame(
            '<div class="banner banner-warning banner-lt banner-start">Your trial ends in 3 days.</div>',
            $this->renderComponent('<twig:Tabler:Banner variant="warning" light start message="Your trial ends in 3 days." />'),
        );
    }

    public function testComposed(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Banner variant="danger">
                Your last payment failed. <twig:Tabler:Banner:Link href="/billing" class="fw-bold">Update the card</twig:Tabler:Banner:Link>
                <twig:Tabler:Banner:Dismiss aria-label="Hide" />
            </twig:Tabler:Banner>
            TWIG);

        self::assertHtmlSame(
            '<div class="banner banner-danger">Your last payment failed.<a href="/billing" class="fw-bold">Update the card</a>'
            . '<button type="button" class="btn-close" data-bs-dismiss="banner" aria-label="Hide"></button></div>',
            $html,
        );
    }

    public function testMessageBlock(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Banner message="Ignored" dismissible>
                <twig:block name="message">We have a <strong>new</strong> pricing page.</twig:block>
            </twig:Tabler:Banner>
            TWIG);

        self::assertHtmlSame(
            '<div class="banner">We have a <strong>new</strong> pricing page.<button type="button" class="btn-close" data-bs-dismiss="banner" aria-label="Close"></button></div>',
            $html,
        );
    }

    public function testMessageIsEscaped(): void
    {
        self::assertStringContainsString('&lt;b&gt;', $this->renderComponent('<twig:Tabler:Banner message="<b>" />'));
    }

    public function testMergesAttributes(): void
    {
        self::assertHtmlSame(
            '<div class="banner banner-primary mb-3" id="promo">Hi</div>',
            $this->renderComponent('<twig:Tabler:Banner variant="primary" class="mb-3" id="promo" message="Hi" />'),
        );
    }
}
