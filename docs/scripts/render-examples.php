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

use Silarhi\TablerUxComponents\Tests\Fixtures\TestKernel;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Form\FormFactoryInterface;
use Twig\Environment;

// Renders the examples of the documentation with the components themselves, so the previews and the HTML the pages
// show are what the components really output.
//
//     php docs/scripts/render-examples.php            # every example
//     php docs/scripts/render-examples.php card       # the examples of docs/examples/card/ only
//     php docs/scripts/render-examples.php --check    # fails when a committed render is missing or out of date (CI)
//
// Reads docs/examples/<component>/<example>.html.twig, writes docs/src/data/examples/<component>/<example>.html.
// A docs/examples/<group>/<Type>.php file is a form example instead: the file of a form type, named after its class as
// in an application (`// src/Form/ContactType.php`, then `namespace App\Form;` and `ContactType`), rendered as a form
// named `form` with `form_widget()` through the Tabler form theme. Its initial data, if any, is in
// docs/examples/<group>/preview-data.json under the example's name.

require \dirname(__DIR__, 2) . '/vendor/autoload.php';

$examples = \dirname(__DIR__) . '/examples';
$output = \dirname(__DIR__) . '/src/data/examples';
$arguments = \array_slice($argv, 1);
$check = \in_array('--check', $arguments, true);
$only = array_values(array_diff($arguments, ['--check']))[0] ?? null;

$kernel = new TestKernel('test', false);
// Without debug, Twig never checks its compiled templates: start from an empty cache, or it renders the old ones
(new Filesystem())->remove($kernel->getCacheDir());
$kernel->boot();
$services = $kernel->getContainer()->get('test.service_container');
/** @var Environment $twig */
$twig = $services->get('twig');
/** @var FormFactoryInterface $formFactory */
$formFactory = $services->get('test.form.factory');
$formTheme = $twig->createTemplate("{% form_theme form '@TablerUxComponents/form/tabler_layout.html.twig' %}{{ form_widget(form) }}", 'form-theme');

/** @var array<string, string> $renders render name => HTML */
$renders = [];
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($examples, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    $path = $file->getPathname();
    if (str_ends_with($path, '.html.twig')) {
        $name = substr($path, \strlen($examples) + 1, -\strlen('.twig'));
    } elseif (str_ends_with($path, '.php')) {
        $name = substr($path, \strlen($examples) + 1, -\strlen('.php')) . '.html';
    } else {
        continue;
    }
    if (null !== $only && !str_starts_with($name, "{$only}/")) {
        continue;
    }

    if (str_ends_with($path, '.php')) {
        $type = formType($path);
        require_once $path;
        $form = $formFactory->createNamed('form', $type, previewData($path)[substr($name, 0, -\strlen('.html'))] ?? null);
        $html = $formTheme->render(['form' => $form->createView()]);
    } else {
        $html = $twig->createTemplate((string) file_get_contents($path), $name)->render();
    }
    // Blank lines left by Twig tags; the page formats the rest
    $renders[$name] = trim((string) preg_replace('/\n\s*\n/', "\n", $html)) . "\n";
}
ksort($renders);

// Renders without an example any more, only known when every example was rendered
$stale = [];
if (null === $only && is_dir($output)) {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($output, FilesystemIterator::SKIP_DOTS)) as $file) {
        $name = substr($file->getPathname(), \strlen($output) + 1);
        if (!isset($renders[$name])) {
            $stale[] = $name;
        }
    }
}

if ($check) {
    $errors = [];
    foreach ($renders as $name => $html) {
        $committed = @file_get_contents("{$output}/{$name}");
        if (false === $committed) {
            $errors[] = "missing   {$name}";
        } elseif ($committed !== $html) {
            $errors[] = "outdated  {$name}";
        }
    }
    foreach ($stale as $name) {
        $errors[] = "stale     {$name}";
    }

    if ([] !== $errors) {
        fwrite(\STDERR, implode("\n", $errors) . "\n\nThe documentation examples do not match the components: run php docs/scripts/render-examples.php and commit docs/src/data/examples/.\n");
        exit(1);
    }

    echo \count($renders) . " examples up to date\n";
    exit(0);
}

foreach ($renders as $name => $html) {
    @mkdir(\dirname("{$output}/{$name}"), 0o755, true);
    file_put_contents("{$output}/{$name}", $html);
}
foreach ($stale as $name) {
    unlink("{$output}/{$name}");
}

echo implode("\n", array_keys($renders)) . "\n";

/**
 * The form type of a form example: the class its file is named after, in the namespace of the file name comment the
 * page shows above it (`// src/Form/ContactType.php`, then `namespace App\Form;`).
 *
 * @return class-string
 */
function formType(string $path): string
{
    $class = basename($path, '.php');
    if (!preg_match('{^// src/((?:\w+/)*)' . $class . '\.php\n\nnamespace App\\\\(\S+);$}m', (string) file_get_contents($path), $match)
        || str_replace('/', '\\', rtrim($match[1], '/')) !== $match[2]) {
        throw new RuntimeException("{$path}: start with a `// src/Form/{$class}.php` comment, then `namespace App\\Form;`.");
    }

    /* @var class-string */
    return "App\\{$match[2]}\\{$class}";
}

/**
 * The initial data of the form examples of a group, by example name.
 *
 * @return array<string, array<string, mixed>>
 */
function previewData(string $path): array
{
    static $data = [];
    $file = \dirname($path) . '/preview-data.json';
    if (!is_file($file)) {
        return [];
    }

    return $data[$file] ??= json_decode((string) file_get_contents($file), true, flags: \JSON_THROW_ON_ERROR);
}
