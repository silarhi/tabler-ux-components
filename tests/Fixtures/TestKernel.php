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

namespace Silarhi\TablerUxComponents\Tests\Fixtures;

use function dirname;

use ReflectionClass;
use Silarhi\TablerUxComponents\TablerUxComponentsBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpKernel\Bundle\BundleInterface;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\UX\Icons\UXIconsBundle;
use Symfony\UX\TwigComponent\TwigComponentBundle;
use Twig\Extra\TwigExtraBundle\TwigExtraBundle;

/**
 * Minimal kernel that boots Framework + Twig + UX TwigComponent + the bundle
 * under test. Used by KernelTestCase to render components and assert HTML.
 *
 * The WITHOUT_TWIG_EXTRA_BUNDLE environment leaves TwigExtraBundle out, so
 * the bundle registers `html_cva()` itself. The WITH_APP_TEMPLATES one uses
 * tests/Fixtures/app/templates as the application's templates, which override
 * some components. The FRENCH one renders in French, with the catalogues of
 * the bundle only (the application's translations/ directory is elsewhere).
 */
final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public const WITHOUT_TWIG_EXTRA_BUNDLE = 'test_without_twig_extra';
    public const WITH_APP_TEMPLATES = 'test_app_templates';
    public const FRENCH = 'test_french';

    /**
     * @return iterable<BundleInterface>
     */
    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        if (self::WITHOUT_TWIG_EXTRA_BUNDLE !== $this->environment) {
            yield new TwigExtraBundle();
        }

        yield new TwigComponentBundle();
        yield new UXIconsBundle();
        yield new TablerUxComponentsBundle();
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 2);
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'http_method_override' => false,
            'handle_all_throwables' => true,
            'php_errors' => ['log' => true],
            'router' => [
                'utf8' => true,
                'resource' => 'kernel::loadRoutes',
                'type' => 'service',
            ],
        ]);

        if (self::FRENCH === $this->environment) {
            $container->extension('framework', [
                'default_locale' => 'fr',
                // Not the project's translations/ directory, which holds the bundle's catalogues
                'translator' => ['default_path' => '%kernel.project_dir%/tests/Fixtures/translations', 'fallbacks' => ['en']],
            ]);
        }

        // The form type extensions and the form themes are tested with real forms (tests/Form/)
        if (interface_exists(FormFactoryInterface::class)) {
            $container->extension('framework', ['form' => ['enabled' => true, 'csrf_protection' => false]]);
            $container->services()->alias('test.form.factory', 'form.factory')->public();
            // TwigBundle only loads its form services when symfony/form is a non-dev dependency, as in an app
            $container->import(dirname((string) (new ReflectionClass(TwigBundle::class))->getFileName()) . '/Resources/config/form.php');
        }

        $container->extension('twig', [
            'default_path' => self::WITH_APP_TEMPLATES === $this->environment
                ? '%kernel.project_dir%/tests/Fixtures/app/templates'
                : '%kernel.project_dir%/tests/Fixtures/templates',
            'strict_variables' => true,
        ]);

        // ux-twig-component v3 requires both nodes to be explicitly configured.
        $container->extension('twig_component', [
            'anonymous_template_directory' => 'components',
            'defaults' => [],
        ]);

        // Local SVGs only (tests/Fixtures/icons/<set>/<name>.svg is "<set>:<name>"): the tests never call Iconify.
        $container->extension('ux_icons', [
            'icon_dir' => '%kernel.project_dir%/tests/Fixtures/icons',
        ]);
    }

    protected function configureRoutes(RoutingConfigurator $routes): void
    {
        // no routes
    }
}
