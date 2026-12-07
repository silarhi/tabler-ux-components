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

namespace Silarhi\TablerUxComponents\DependencyInjection;

use function is_array;

use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;

/**
 * Adds the bundle's templates/ directory to Twig's main namespace after the application's paths, so that
 * ux-twig-component's anonymous component finder resolves `<twig:Tabler:Alert>` to the application's
 * templates/components/Tabler/Alert.html.twig when there is one, and to the bundle's otherwise.
 *
 * A `twig.paths` entry would come before the application's `default_path`: TwigBundle registers the configured paths
 * first, then the bundles' namespaces, then `default_path`, so this runs after its extension has loaded.
 *
 * @internal
 */
final readonly class TemplatePathPass implements CompilerPassInterface
{
    public function __construct(
        private string $path,
    ) {
    }

    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition('twig.loader.native_filesystem')) {
            return;
        }

        $container->getDefinition('twig.loader.native_filesystem')->addMethodCall('addPath', [$this->path]);

        // The template iterator behind `lint:twig`, `debug:twig` and the cache warmer
        if ($container->hasDefinition('twig.template_iterator')) {
            $iterator = $container->getDefinition('twig.template_iterator');
            $paths = $iterator->getArgument(1);
            $iterator->replaceArgument(1, [...(is_array($paths) ? $paths : []), $this->path => null]);
        }
    }
}
