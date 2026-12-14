<?php

declare(strict_types=1);

use CraftCms\Cms\Asset\Data\Volume;
use CraftCms\Cms\Asset\Elements\Asset;
use CraftCms\Cms\Support\Facades\Volumes;
use CraftCms\HtmlField\HtmlField;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->root = sys_get_temp_dir().'/html-field-tests-'.uniqid();

    // The site URL is https://localhost/, so a volume on the `site` disk shares the site's base URL
    foreach (['site' => 'https://localhost', 'uploads' => 'https://localhost/uploads'] as $handle => $url) {
        config()->set("filesystems.disks.$handle", [
            'driver' => 'local',
            'root' => "$this->root/$handle",
            'url' => $url,
            'visibility' => 'public',
        ]);
        Storage::disk($handle)->put('logo.png', 'png');

        $volume = new Volume(['name' => $handle, 'handle' => $handle, 'fs' => $handle, 'hasUrls' => true]);
        expect(Volumes::saveVolume($volume))->toBeTrue();
    }

    $this->artisan('craft:index-assets:all', ['--no-interaction' => true]);

    $this->field = new class extends HtmlField {};
});

afterEach(function () {
    File::deleteDirectory($this->root);
});

it('converts asset URLs to refs, but not volume root URLs', function (string $url, ?string $volume) {
    $serialized = $this->field->serializeValue("<a href=\"$url\">x</a>", null);

    if ($volume === null) {
        expect($serialized)->toBe("<a href=\"$url\">x</a>");
    } else {
        $assetId = Asset::find()->volume($volume)->filename('logo.png')->ids()[0];
        expect($serialized)->toBe("<a href=\"{asset:$assetId:url||$url}\">x</a>");
    }
})->with([
    'site homepage, which is also a volume root' => ['https://localhost/', null],
    'volume root' => ['https://localhost/uploads/', null],
    'asset' => ['https://localhost/logo.png', 'site'],
]);
