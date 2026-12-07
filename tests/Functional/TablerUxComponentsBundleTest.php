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

namespace Silarhi\TablerUxComponents\Tests\Functional;

use function dirname;

use Silarhi\TablerUxComponents\DependencyInjection\HtmlExtensionPass;
use Silarhi\TablerUxComponents\Tests\ComponentTestCase;
use Silarhi\TablerUxComponents\Tests\Fixtures\TestKernel;
use Twig\Environment;
use Twig\Extra\Html\HtmlExtension;
use Twig\Loader\FilesystemLoader;

/**
 * The kernel wiring of the bundle: its templates, which the application's override, and `html_cva()`, with or without
 * TwigExtraBundle.
 */
final class TablerUxComponentsBundleTest extends ComponentTestCase
{
    public function testRegistersHtmlCvaWithoutTwigExtraBundle(): void
    {
        self::bootKernel(['environment' => TestKernel::WITHOUT_TWIG_EXTRA_BUNDLE]);

        self::assertTrue(self::getContainer()->has(HtmlExtensionPass::SERVICE_ID));
        self::assertTrue($this->getTwig()->hasExtension(HtmlExtension::class));
        self::assertHtmlSame(
            '<div class="alert alert-success alert-important text-white" role="alert"></div>',
            $this->renderComponent('<twig:Tabler:Alert variant="success" important />'),
        );
    }

    public function testLeavesHtmlCvaToTwigExtraBundle(): void
    {
        self::bootKernel();

        self::assertFalse(self::getContainer()->has(HtmlExtensionPass::SERVICE_ID));
        self::assertTrue($this->getTwig()->hasExtension(HtmlExtension::class));
        self::assertHtmlSame(
            '<div class="alert alert-success alert-important text-white" role="alert"></div>',
            $this->renderComponent('<twig:Tabler:Alert variant="success" important />'),
        );
    }

    public function testRegistersTheTemplatesAndTheirNamespace(): void
    {
        self::bootKernel(['environment' => TestKernel::WITHOUT_TWIG_EXTRA_BUNDLE]);

        $loader = $this->getTwig()->getLoader();
        self::assertTrue($loader->exists('components/Tabler/Alert.html.twig'));
        self::assertTrue($loader->exists('@TablerUxComponents/form/tabler_layout.html.twig'));
    }

    public function testSearchesTheApplicationTemplatesFirst(): void
    {
        self::bootKernel(['environment' => TestKernel::WITH_APP_TEMPLATES]);

        $loader = $this->getTwig()->getLoader();
        self::assertInstanceOf(FilesystemLoader::class, $loader);
        $paths = array_map(realpath(...), $loader->getPaths());
        self::assertSame(realpath(__DIR__ . '/../Fixtures/app/templates'), $paths[0]);
        self::assertSame(realpath(dirname(__DIR__, 2) . '/templates'), end($paths));
    }

    public function testRendersAComponentOfTheApplicationInsteadOfTheBundleOne(): void
    {
        self::bootKernel(['environment' => TestKernel::WITH_APP_TEMPLATES]);

        self::assertHtmlSame(
            '<span class="app-badge app-badge-success">New</span>',
            $this->renderComponent('<twig:Tabler:Badge variant="success">New</twig:Tabler:Badge>'),
        );
    }

    public function testRendersAnApplicationTemplateThatExtendsTheBundleOne(): void
    {
        self::bootKernel(['environment' => TestKernel::WITH_APP_TEMPLATES]);

        // The app's Alert replaces the icon block of the bundle's, whose title block renders the app's Alert:Title
        self::assertHtmlSame(
            '<div class="alert alert-success" role="alert">'
            . '<div class="alert-icon"><i class="ti ti-check"></i></div>'
            . '<div><strong class="app-alert-title">Saved</strong></div>'
            . '</div>',
            $this->renderComponent('<twig:Tabler:Alert variant="success" title="Saved" />'),
        );
        self::assertHtmlSame(
            '<div class="alert alert-info alert-dismissible" role="alert">'
            . '<div class="alert-icon"><i class="ti ti-bell"></i></div>'
            . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>'
            . '</div>',
            $this->renderComponent('<twig:Tabler:Alert variant="info" icon="bell" dismissible />'),
        );
    }

    public function testRendersTheBundleComponentsTheApplicationDoesNotOverride(): void
    {
        self::bootKernel(['environment' => TestKernel::WITH_APP_TEMPLATES]);

        self::assertHtmlSame(
            '<h3 class="card-title">Title</h3>',
            $this->renderComponent('<twig:Tabler:Card:Title>Title</twig:Tabler:Card:Title>'),
        );
    }

    private function getTwig(): Environment
    {
        /** @var Environment $twig */
        $twig = self::getContainer()->get('twig');

        return $twig;
    }
}
