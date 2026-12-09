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

use PHPUnit\Framework\Attributes\DataProvider;
use Silarhi\TablerUxComponents\Tests\ComponentTestCase;
use Silarhi\TablerUxComponents\Tests\Fixtures\TestKernel;

/**
 * The built-in texts of the components, translated with the catalogues the bundle registers (`TablerUxComponents`
 * domain) in an application rendering in French.
 */
final class TranslationTest extends ComponentTestCase
{
    /**
     * @return iterable<string, array{string, list<string>}>
     */
    public static function translatedProvider(): iterable
    {
        yield 'Alert:Dismiss' => ['<twig:Tabler:Alert dismissible />', ['aria-label="Fermer"']];
        yield 'Banner:Dismiss' => ['<twig:Tabler:Banner:Dismiss />', ['aria-label="Fermer"']];
        yield 'Modal:Close' => ['<twig:Tabler:Modal:Close />', ['aria-label="Fermer"']];
        yield 'Offcanvas:Close' => ['<twig:Tabler:Offcanvas:Close />', ['aria-label="Fermer"']];
        yield 'Toast:Close' => ['<twig:Tabler:Toast:Close />', ['aria-label="Fermer"']];
        yield 'Tag:Close' => ['<twig:Tabler:Tag:Close />', ['aria-label="Retirer"']];
        yield 'Tag' => ['<twig:Tabler:Tag label="Alpha" dismissible />', ['aria-label="Retirer Alpha"']];
        yield 'Clipboard' => ['<twig:Tabler:Clipboard text="x" />', ['>Copier</span>', '>Copié</span>']];
        yield 'CodeBlock' => ['<twig:Tabler:CodeBlock code="x" />', ['aria-label="Copier le code"']];
        yield 'Combobox' => ['<twig:Tabler:Combobox search />', ['placeholder="Rechercher…"', 'aria-label="Rechercher"', '>Aucun résultat</div>']];
        yield 'Dropzone' => ['<twig:Tabler:Dropzone />', ['>Déposez des fichiers ici ou cliquez pour les envoyer</span>']];
        yield 'Dropzone:Item' => ['<twig:Tabler:Dropzone:Item name="cv.pdf" removable />', ['aria-label="Retirer le fichier"']];
        yield 'NumberInput' => ['<twig:Tabler:NumberInput />', ['aria-label="Diminuer"', 'aria-label="Augmenter"']];
        yield 'Navbar:Toggler' => ['<twig:Tabler:Navbar:Toggler target="menu" />', ['aria-label="Afficher ou masquer la navigation"']];
        yield 'Chat:Typing' => ['<twig:Tabler:Chat:Typing />', ['>En train d’écrire <span class="animated-dots">']];
        yield 'Carousel:Control' => ['<twig:Tabler:Carousel:Control direction="prev" /><twig:Tabler:Carousel:Control />', ['>Précédent</span>', '>Suivant</span>']];
        yield 'Carousel:Indicator' => ['<twig:Tabler:Carousel:Indicator slideTo="1" />', ['aria-label="Diapositive 2"']];
        yield 'Trending' => ['<twig:Tabler:Trending value="5" /><twig:Tabler:Trending value="-5" /><twig:Tabler:Trending value="0" />', ['>En hausse de </span>', '>En baisse de </span>', '>Sans changement, </span>']];
        yield 'StarRating' => ['<twig:Tabler:StarRating value="4" />', ['aria-label="4 sur 5"']];
        yield 'ProgressSteps' => ['<twig:Tabler:ProgressSteps count="2" />', ['Étape 1', 'Étape 2']];
        yield 'Breadcrumb' => ['<twig:Tabler:Breadcrumb />', ['<nav aria-label="fil d’Ariane">']];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('translatedProvider')]
    public function testTranslatesTheBuiltInTexts(string $template, array $expected): void
    {
        self::bootKernel(['environment' => TestKernel::FRENCH]);

        $html = $this->renderComponent($template);
        foreach ($expected as $text) {
            self::assertStringContainsString($text, $html);
        }
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function explicitProvider(): iterable
    {
        yield 'attribute of a close button' => ['<twig:Tabler:Modal:Close aria-label="Fermer la fenêtre" />', 'aria-label="Fermer la fenêtre"'];
        yield 'attribute of Navbar:Toggler' => ['<twig:Tabler:Navbar:Toggler target="menu" aria-label="Menu" />', 'aria-label="Menu"'];
        yield 'attribute of Carousel:Indicator' => ['<twig:Tabler:Carousel:Indicator slideTo="0" aria-label="Photo 1" />', 'aria-label="Photo 1"'];
        yield 'prop' => ['<twig:Tabler:CodeBlock:Copy text="x" label="Copier la commande" />', 'aria-label="Copier la commande"'];
    }

    #[DataProvider('explicitProvider')]
    public function testAnExplicitLabelWins(string $template, string $expected): void
    {
        self::bootKernel(['environment' => TestKernel::FRENCH]);

        $html = $this->renderComponent($template);
        self::assertStringContainsString($expected, $html);
        self::assertSame(1, substr_count($html, 'aria-label='));
    }

    public function testRendersTheEnglishTextsInAnEnglishApplication(): void
    {
        self::bootKernel();

        self::assertSame(
            '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>' . "\n",
            $this->renderComponent('<twig:Tabler:Modal:Close />'),
        );
    }
}
