<?php

namespace craftcms\htmlfieldtests\unit;

use Codeception\Attribute\DataProvider;
use Codeception\Test\Unit;
use Craft;
use craft\elements\Asset;
use craft\fs\Local;
use craft\helpers\FileHelper;
use craft\htmlfield\HtmlField;
use craft\models\Volume;

class HtmlFieldTest extends Unit
{
    private string $baseUrl;
    private string $fsPath;

    /**
     * @var array<string, int> Asset IDs by the URL path that points to them
     */
    private array $assetIds = [];

    protected function _before(): void
    {
        $this->baseUrl = Craft::$app->getSites()->getPrimarySite()->getBaseUrl();
        $this->fsPath = sys_get_temp_dir() . '/html-field-test-fs';

        // One filesystem shares the site's URL, with a subpath volume. Another shares it
        // with a volume that has no subpath, since a volume can't share a filesystem without one.
        $this->createVolume('shared', 'assets', 'assets/notes.txt');
        $this->createVolume('root', '', 'upload.txt');
    }

    protected function _after(): void
    {
        FileHelper::removeDirectory($this->fsPath);
    }

    #[DataProvider('urlProvider')]
    public function testSerializeValueConvertsVolumeUrls(string $path, ?string $assetPath): void
    {
        $url = $this->baseUrl . $path;
        $field = new class() extends HtmlField {
        };

        $expected = $assetPath ? sprintf('{asset:%s:url||%s}', $this->assetIds[$assetPath], $url) : $url;
        $html = $field->serializeValue(sprintf('<p><a href="%s">link</a></p>', $url), null);

        self::assertSame(sprintf('<p><a href="%s">link</a></p>', $expected), $html);
    }

    public static function urlProvider(): array
    {
        return [
            // A volume whose URL is the site URL must not turn homepage links into any of its assets
            'site homepage' => ['', null],
            'asset in a subpath volume' => ['assets/notes.txt', 'assets/notes.txt'],
            'asset in a volume without a subpath' => ['upload.txt', 'upload.txt'],
            'subpath volume root' => ['assets/', null],
        ];
    }

    private function createVolume(string $handle, string $subpath, string $assetPath): void
    {
        $fsService = Craft::$app->getFs();
        $fs = $fsService->createFilesystem([
            'type' => Local::class,
            'name' => ucfirst($handle),
            'handle' => $handle,
            'settings' => [
                'path' => "$this->fsPath/$handle",
                'hasUrls' => true,
                'url' => $this->baseUrl,
            ],
        ]);
        self::assertTrue($fsService->saveFilesystem($fs));

        $volume = new Volume([
            'name' => ucfirst($handle),
            'handle' => $handle,
            'fsHandle' => $handle,
            'subpath' => $subpath,
            'transformFsHandle' => $handle,
            'transformSubpath' => '_transforms',
        ]);
        self::assertTrue(Craft::$app->getVolumes()->saveVolume($volume));

        $tempFile = "$this->fsPath/" . basename($assetPath);
        FileHelper::writeToFile($tempFile, 'test');

        $asset = new Asset();
        $asset->tempFilePath = $tempFile;
        $asset->setFilename(basename($assetPath));
        $asset->newFolderId = Craft::$app->getAssets()->getRootFolderByVolumeId($volume->id)->id;
        $asset->setVolumeId($volume->id);
        $asset->setScenario(Asset::SCENARIO_CREATE);
        self::assertTrue(Craft::$app->getElements()->saveElement($asset));

        $this->assetIds[$assetPath] = $asset->id;
    }
}
