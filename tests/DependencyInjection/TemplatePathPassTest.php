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

namespace Silarhi\TablerUxComponents\Tests\DependencyInjection;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Silarhi\TablerUxComponents\DependencyInjection\TemplatePathPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Twig\Loader\FilesystemLoader;

/**
 * Needs symfony/dependency-injection: the "PHPUnit without the bundle dependencies" CI job removes it and excludes
 * this group.
 */
#[Group('bundle')]
final class TemplatePathPassTest extends TestCase
{
    public function testAddsThePathAfterTheApplicationOnes(): void
    {
        $container = new ContainerBuilder();
        $container->register('twig.loader.native_filesystem', FilesystemLoader::class)
            ->addMethodCall('addPath', ['/app/templates', FilesystemLoader::MAIN_NAMESPACE, false]);
        $container->register('twig.template_iterator', 'stdClass')
            ->setArguments([null, ['/app/other' => null], '/app/templates']);

        (new TemplatePathPass('/bundle/templates'))->process($container);

        self::assertSame(
            [
                ['addPath', ['/app/templates', FilesystemLoader::MAIN_NAMESPACE, false]],
                ['addPath', ['/bundle/templates']],
            ],
            $container->getDefinition('twig.loader.native_filesystem')->getMethodCalls(),
        );
        self::assertSame(
            ['/app/other' => null, '/bundle/templates' => null],
            $container->getDefinition('twig.template_iterator')->getArgument(1),
        );
    }

    public function testDoesNothingWithoutTwig(): void
    {
        $container = new ContainerBuilder();
        $definitions = array_keys($container->getDefinitions());

        (new TemplatePathPass('/bundle/templates'))->process($container);

        self::assertSame($definitions, array_keys($container->getDefinitions()));
    }
}
