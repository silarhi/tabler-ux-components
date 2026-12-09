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

namespace Silarhi\TablerUxComponents\Tests\Standalone;

use function dirname;

use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use ReflectionNamedType;
use ReflectionParameter;
use Silarhi\TablerUxComponents\Tests\AssertsHtmlTrait;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\Translation\Loader\ArrayLoader;
use Symfony\Component\Translation\Translator;
use Symfony\Contracts\Service\ServiceLocatorTrait;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\TwigComponent\ComponentAttributes;
use Symfony\UX\TwigComponent\ComponentFactory;
use Symfony\UX\TwigComponent\ComponentProperties;
use Symfony\UX\TwigComponent\ComponentRenderer;
use Symfony\UX\TwigComponent\ComponentStack;
use Symfony\UX\TwigComponent\ComponentTemplateFinder;
use Symfony\UX\TwigComponent\Twig\ComponentExtension;
use Symfony\UX\TwigComponent\Twig\ComponentLexer;
use Symfony\UX\TwigComponent\Twig\ComponentRuntime;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\Extra\Html\HtmlExtension;
use Twig\Loader\FilesystemLoader;
use Twig\Runtime\EscaperRuntime;
use Twig\RuntimeLoader\FactoryRuntimeLoader;
use Twig\TwigFilter;

/**
 * Renders the components in a plain Twig environment, wired as the README's "Without the bundle" section says: no
 * kernel, no symfony/dependency-injection. ux-twig-component 3.2+ only: before, its runtime needs a Symfony
 * ServiceLocator.
 */
final class PlainTwigTest extends TestCase
{
    use AssertsHtmlTrait;

    private Environment $twig;

    protected function setUp(): void
    {
        $container = (new ReflectionParameter([ComponentFactory::class, '__construct'], 1))->getType();
        if (!$container instanceof ReflectionNamedType || ContainerInterface::class !== $container->getName()) {
            self::markTestSkipped('symfony/ux-twig-component 3.2+ runs with any PSR-11 container.');
        }

        $this->twig = $this->createTwig();
    }

    public function testRendersTheVariantsOfAComponent(): void
    {
        self::assertHtmlSame(<<<HTML
            <div class="alert alert-success alert-important text-white shadow-sm" role="alert">
                <div>
                    <h4 class="alert-heading">Saved!</h4>
                    <div class="alert-description">Your changes are live.</div>
                </div>
            </div>
            HTML, $this->render('<twig:Tabler:Alert variant="success" important title="Saved!" description="Your changes are live." class="shadow-sm" />'));
    }

    public function testRendersSubComponents(): void
    {
        self::assertHtmlSame(<<<HTML
            <div class="alert alert-success" role="alert">
                <div class="alert-icon"><i class="ti ti-check"></i></div>
                <h4 class="alert-heading">Saved!</h4>
                <div class="alert-description">Your changes are <strong>live</strong>.</div>
            </div>
            HTML, $this->render(<<<TWIG
            <twig:Tabler:Alert variant="success">
                <twig:Tabler:Alert:Icon><i class="ti ti-check"></i></twig:Tabler:Alert:Icon>
                <twig:Tabler:Alert:Title>Saved!</twig:Tabler:Alert:Title>
                <twig:Tabler:Alert:Description>Your changes are <strong>live</strong>.</twig:Tabler:Alert:Description>
            </twig:Tabler:Alert>
            TWIG));
    }

    public function testRendersComponentsRenderingOthers(): void
    {
        self::assertHtmlSame(<<<HTML
            <div class="card">
                <div class="card-header"><h3 class="card-title">Stats</h3></div>
                <div class="card-body">42 users</div>
                <div class="card-footer">Updated today</div>
            </div>
            HTML, $this->render('<twig:Tabler:Card title="Stats" text="42 users" footer="Updated today" />'));

        self::assertHtmlSame(
            '<button type="button" class="btn btn-lg btn-pill btn-success">Go</button>',
            $this->render('<twig:Tabler:Button variant="success" size="lg" pill>Go</twig:Tabler:Button>'),
        );
    }

    public function testRendersTheBuiltInTextsInEnglishWithoutTranslator(): void
    {
        self::assertSame(
            '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' . "\n",
            $this->render('<twig:Tabler:Modal:Close />'),
        );
        self::assertStringContainsString('aria-label="Remove Alpha"', $this->render('<twig:Tabler:Tag label="Alpha" dismissible />'));
    }

    public function testTranslatesTheBuiltInTextsWithTheShippedCatalogue(): void
    {
        $translator = new Translator('fr');
        $translator->addLoader('array', new ArrayLoader());
        $translator->addResource('array', require dirname(__DIR__, 2) . '/translations/TablerUxComponents.fr.php', 'fr', 'TablerUxComponents');
        $twig = $this->createTwig($translator);

        self::assertSame(
            '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>' . "\n",
            $twig->createTemplate('<twig:Tabler:Modal:Close />')->render(),
        );
        self::assertStringContainsString('aria-label="Retirer Alpha"', $twig->createTemplate('<twig:Tabler:Tag label="Alpha" dismissible />')->render());
    }

    public function testEscapesProps(): void
    {
        self::assertStringNotContainsString('<script>', $this->render("{% component 'Tabler:Alert' with {title: title} %}{% endcomponent %}", ['title' => '<script>alert(1)</script>']));
    }

    /**
     * The wiring of the README, plus a `trans` filter when a translator is given.
     */
    private function createTwig(?TranslatorInterface $translator = null): Environment
    {
        $loader = new FilesystemLoader();
        $loader->addPath(dirname(__DIR__, 2) . '/templates');

        $twig = new Environment($loader, ['strict_variables' => true]);
        $twig->setLexer(new ComponentLexer($twig));
        $twig->addExtension(new ComponentExtension());
        $twig->addExtension(new HtmlExtension());
        $twig->getRuntime(EscaperRuntime::class)->addSafeClass(ComponentAttributes::class, ['html']);

        $services = new class([]) implements ContainerInterface {
            use ServiceLocatorTrait;
        };
        $propertyAccessor = PropertyAccess::createPropertyAccessor();
        $dispatcher = new EventDispatcher();
        $stack = new ComponentStack();
        $factory = new ComponentFactory(new ComponentTemplateFinder($loader, 'components'), $services, $propertyAccessor, $dispatcher, [], [], $twig);
        $renderer = new ComponentRenderer($twig, $dispatcher, $factory, new ComponentProperties($propertyAccessor), $stack);

        $twig->addRuntimeLoader(new FactoryRuntimeLoader([
            ComponentRuntime::class => static fn (): ComponentRuntime => new ComponentRuntime($renderer, $services, $stack),
        ]));

        if ($translator instanceof TranslatorInterface) {
            // An extension, as an application registers it: it changes the signature of the compiled templates
            $twig->addExtension(new class($translator) extends AbstractExtension {
                public function __construct(private readonly TranslatorInterface $translator)
                {
                }

                public function getFilters(): array
                {
                    return [new TwigFilter('trans', $this->translator->trans(...))];
                }
            });
        }

        return $twig;
    }

    /**
     * @param array<string, mixed> $context
     */
    private function render(string $template, array $context = []): string
    {
        return $this->twig->createTemplate($template)->render($context);
    }
}
