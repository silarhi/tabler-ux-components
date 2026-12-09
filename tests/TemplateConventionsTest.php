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

namespace Silarhi\TablerUxComponents\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

use function sprintf;
use function strlen;

/**
 * Guards the escaping rules every component template follows.
 *
 * Props are text and are always escaped; markup only comes in through blocks
 * and sub-components. A captured `{% set %}…{% endset %}` block is already
 * escaped and marked safe, so no template ever needs `|raw` — or a way around
 * autoescaping — and any occurrence is a bug waiting to become an XSS.
 *
 * Every template also trims its output, so a component used in running text
 * (`Click <twig:Tabler:Badge>New</twig:Tabler:Badge>.`) adds no space before
 * it, then ends with one line break (see testTemplateTrimsItsOutput()).
 *
 * A printed attributes bag starts with a space, so it is written right after
 * the tag name or the previous attribute: `<div{{ attributes }}>` renders
 * `<div class="…">`, not `<div  class="…">` nor `<span class="…" >`.
 *
 * The built-in texts go through the `trans` filter, in the TablerUxComponents
 * domain, only when the application has one: `{% guard filter trans %}`, with
 * the English text in its `{% else %}`, since a plain Twig environment without
 * that filter would not compile the template. The bundle's catalogues
 * (translations/) hold every one of these texts.
 */
final class TemplateConventionsTest extends TestCase
{
    private const FORBIDDEN = [
        '/\|\s*raw\b/' => 'the |raw filter',
        '/\{%-?\s*autoescape\s+false\b/' => 'an {% autoescape false %} section',
    ];

    /**
     * @return iterable<string, array{string}>
     */
    public static function templateProvider(): iterable
    {
        $root = __DIR__ . '/../templates/components';
        $templates = [];

        /** @var SplFileInfo $file */
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS)) as $file) {
            if (str_ends_with($file->getFilename(), '.twig')) {
                $templates[substr($file->getPathname(), strlen($root) + 1)] = $file->getPathname();
            }
        }

        ksort($templates);

        foreach ($templates as $name => $path) {
            yield $name => [$path];
        }
    }

    #[DataProvider('templateProvider')]
    public function testTemplateDoesNotBypassEscaping(string $path): void
    {
        // Doc comments may quote the forbidden syntax to explain it; only the code counts.
        $code = preg_replace('/\{#.*?#\}/s', '', (string) file_get_contents($path)) ?? '';

        foreach (self::FORBIDDEN as $pattern => $what) {
            self::assertDoesNotMatchRegularExpression($pattern, $code, sprintf('Use a block or a sub-component instead of %s.', $what));
        }
    }

    #[DataProvider('templateProvider')]
    public function testTemplateDoesNotSpaceOutItsAttributes(string $path): void
    {
        $code = preg_replace('/\{#.*?#\}/s', '', (string) file_get_contents($path)) ?? '';

        self::assertDoesNotMatchRegularExpression(
            '/(?:"|%\}|\}\}|<[\w-]+)\s+\{\{-?(?!\s*\.\.\.)[^}]*\b(?:attributes|\w+Attributes|\w+_attributes)\b(?![^}]*\.render\()/',
            $code,
            'Print the attributes right after the previous one, `<div{{ attributes }}>`: they start with a space.',
        );
    }

    #[DataProvider('templateProvider')]
    public function testTemplateGuardsItsTranslations(string $path): void
    {
        $code = $this->code($path);
        preg_match_all('/\{%-?\s*guard\s+filter\s+trans\s*-?%\}(.*?)\{%-?\s*else\s*-?%\}(.*?)\{%-?\s*endguard\s*-?%\}/s', $code, $guards, \PREG_SET_ORDER);

        foreach ($guards as [, $translated, $english]) {
            self::assertSame(
                preg_replace('/\s+/', ' ', trim($english)),
                preg_replace(['/\|trans\(\{\}, \'TablerUxComponents\'\)/', '/\|trans\((\{.*?\}), \'TablerUxComponents\'\)/', '/\s+/'], ['', '|replace($1)', ' '], trim($translated)),
                'Translate in the TablerUxComponents domain, |trans({…}, \'TablerUxComponents\'), and set the same English texts in the {% else %}, with |replace({…}) for the parameters.',
            );
        }

        $unguarded = preg_replace('/\{%-?\s*guard\s+filter\s+trans\s*-?%\}.*?\{%-?\s*else\s*-?%\}/s', '', $code) ?? '';
        self::assertDoesNotMatchRegularExpression('/\|\s*trans\b/', $unguarded, 'Use the trans filter in a {% guard filter trans %}…{% else %}…{% endguard %}: plain Twig has none.');
    }

    public function testCataloguesHoldTheMessagesOfTheTemplates(): void
    {
        $messages = [];
        foreach (self::templateProvider() as [$path]) {
            preg_match_all('/\'([^\']+)\'\|trans\(/', $this->code($path), $matches);
            $messages = [...$messages, ...$matches[1]];
        }

        $messages = array_values(array_unique($messages));
        sort($messages);

        foreach (['en', 'fr'] as $locale) {
            /** @var array<string, string> $catalogue */
            $catalogue = require __DIR__ . '/../translations/TablerUxComponents.' . $locale . '.php';
            $keys = array_map(strval(...), array_keys($catalogue));
            sort($keys);
            self::assertSame($messages, $keys, sprintf('translations/TablerUxComponents.%s.php holds the messages the templates translate, and only them.', $locale));

            foreach ($catalogue as $key => $message) {
                preg_match_all('/%\w+%/', $key, $expected);
                preg_match_all('/%\w+%/', $message, $actual);
                self::assertEqualsCanonicalizing($expected[0], $actual[0], sprintf('The %s message of "%s" keeps its placeholders.', $locale, $key));
                if ('en' === $locale) {
                    self::assertSame($key, $message, 'The keys are the English texts.');
                }
            }
        }
    }

    /**
     * The template without its comments.
     */
    private function code(string $path): string
    {
        return preg_replace('/\{#.*?#\}/s', '', (string) file_get_contents($path)) ?? '';
    }

    #[DataProvider('templateProvider')]
    public function testTemplateTrimsItsOutput(string $path): void
    {
        // The blank lines between the {% props %} and {% set %} tags would otherwise be output. The file's final
        // newline is: Twig drops the one after "%}" but not after "~%}". It stands in for the newline Twig drops
        // after the {% endcomponent %} a </twig:Tabler:…> closing tag compiles to, so components on consecutive
        // lines stay apart. ux-twig-component keeps Twig's rule on purpose (symfony/ux#4075), so this is here to stay.
        $code = (string) preg_replace('/^\{#.*?#\}\n/s', '', (string) file_get_contents($path));
        $message = 'Wrap the template, after its header comment, in {% apply trim %}…{% endapply ~%} and end the file with a newline.';

        self::assertStringStartsWith('{% apply trim %}', $code, $message);
        self::assertStringEndsWith("\n{% endapply ~%}\n", $code, $message);
    }
}
