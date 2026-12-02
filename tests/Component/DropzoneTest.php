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

use Silarhi\TablerUxComponents\Tests\ComponentTestCase;

final class DropzoneTest extends ComponentTestCase
{
    public function testDefault(): void
    {
        self::assertHtmlSame(
            '<div class="dropzone" data-bs-toggle="dropzone">'
            . '<label class="dropzone-area"><input type="file" class="dropzone-input" name="attachment">'
            . '<span class="dropzone-title">Drop files here or click to upload</span></label>'
            . '</div>',
            $this->renderComponent('<twig:Tabler:Dropzone name="attachment" />'),
        );
    }

    public function testAllInOne(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Dropzone name="images[]" id="images" multiple accept="image/*" required maxSize="2097152" maxFiles="3"
                url="/api/upload" paramName="image" autoUpload="{{ false }}" icon="cloud-upload" title="Drop images here" hint="Up to 3 images, 2 MB each" />
            TWIG);

        self::assertHtmlSame(
            '<div class="dropzone" data-bs-toggle="dropzone" data-bs-max-size="2097152" data-bs-max-files="3" data-bs-url="/api/upload" data-bs-param-name="image" data-bs-auto-upload="false">'
            . '<label class="dropzone-area"><input type="file" class="dropzone-input" name="images[]" id="images" accept="image/*" multiple required>'
            . '<i class="ti ti-cloud-upload icon"></i>'
            . '<span class="dropzone-title">Drop images here</span>'
            . '<span class="dropzone-hint">Up to 3 images, 2 MB each</span></label>'
            . '</div>',
            $html,
        );
    }

    public function testDisabled(): void
    {
        self::assertStringContainsString(
            '<input type="file" class="dropzone-input" name="file" disabled >',
            $this->renderComponent('<twig:Tabler:Dropzone name="file" disabled />'),
        );
    }

    public function testFiles(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Dropzone name="files" files="{{ [
                {name: 'Report.PDF', meta: '3.4 MB', state: 'uploading', progress: 62},
                {name: 'photo.jpg', state: 'success'},
                {name: 'demo', type: 'mp4', meta: 'Upload failed', state: 'error'},
            ] }}" />
            TWIG);

        self::assertHtmlSame(
            '<div class="dropzone" data-bs-toggle="dropzone">'
            . '<label class="dropzone-area"><input type="file" class="dropzone-input" name="files"><span class="dropzone-title">Drop files here or click to upload</span></label>'
            . '<div class="dropzone-list" aria-live="polite">'
            . '<div class="dropzone-item dropzone-item-uploading"><span class="file-icon file-icon-sm" data-type="pdf" aria-hidden="true"></span>'
            . '<div class="dropzone-item-body"><div class="dropzone-item-name">Report.PDF</div><div class="dropzone-item-meta">3.4 MB</div>'
            . '<div class="progress progress-sm"><div class="progress-bar bg-primary" role="progressbar" style="width: 62%" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"><span class="visually-hidden">Report.PDF</span></div></div>'
            . '</div></div>'
            . '<div class="dropzone-item dropzone-item-success"><span class="file-icon file-icon-sm" data-type="jpg" aria-hidden="true"></span>'
            . '<div class="dropzone-item-body"><div class="dropzone-item-name">photo.jpg</div></div></div>'
            . '<div class="dropzone-item dropzone-item-error"><span class="file-icon file-icon-sm" data-type="mp4" aria-hidden="true"></span>'
            . '<div class="dropzone-item-body"><div class="dropzone-item-name">demo</div><div class="dropzone-item-meta">Upload failed</div></div></div>'
            . '</div></div>',
            $html,
        );
    }

    public function testRemovableItem(): void
    {
        self::assertHtmlSame(
            '<div class="dropzone-item" data-id="12"><span class="file-icon file-icon-sm" aria-hidden="true"></span>'
            . '<div class="dropzone-item-body"><div class="dropzone-item-name">LICENSE</div></div>'
            . '<button type="button" class="btn-close dropzone-item-remove" aria-label="Delete"></button></div>',
            $this->renderComponent('<twig:Tabler:Dropzone:Item name="LICENSE" removable removeLabel="Delete" data-id="12" />'),
        );
    }

    public function testComposed(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Dropzone url="/upload" class="mb-3">
                <twig:Tabler:Dropzone:Area class="py-6">
                    <twig:Tabler:Dropzone:Input name="files[]" multiple form="upload" />
                    <twig:Tabler:Dropzone:Title>Drop files</twig:Tabler:Dropzone:Title>
                    <twig:Tabler:Dropzone:Hint>Any file</twig:Tabler:Dropzone:Hint>
                </twig:Tabler:Dropzone:Area>
                <twig:Tabler:Dropzone:List class="mt-2" />
            </twig:Tabler:Dropzone>
            TWIG);

        self::assertHtmlSame(
            '<div class="dropzone mb-3" data-bs-toggle="dropzone" data-bs-url="/upload">'
            . '<label class="dropzone-area py-6"><input type="file" class="dropzone-input" name="files[]" multiple form="upload">'
            . '<span class="dropzone-title">Drop files</span><span class="dropzone-hint">Any file</span></label>'
            . '<div class="dropzone-list mt-2" aria-live="polite"></div>'
            . '</div>',
            $html,
        );
    }

    public function testTitleBlock(): void
    {
        $html = $this->renderComponent(<<<'TWIG'
            <twig:Tabler:Dropzone name="cv">
                <twig:block name="title"><twig:Tabler:Dropzone:Title>Drop your <strong>CV</strong></twig:Tabler:Dropzone:Title></twig:block>
            </twig:Tabler:Dropzone>
            TWIG);

        self::assertStringContainsString('<span  class="dropzone-title">Drop your <strong>CV</strong></span>', $html);
    }
}
