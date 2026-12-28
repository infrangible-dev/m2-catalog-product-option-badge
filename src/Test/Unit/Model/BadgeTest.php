<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Test\Unit\Model;

use FeWeDev\Base\Arrays;
use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Infrangible\Core\Helper\MediaImage;
use Infrangible\Core\Helper\Stores;
use Magento\Framework\DataObject;
use PHPUnit\Framework\TestCase;

/**
 * Tests the conversion of badges between the database and the form.
 */
class BadgeTest extends TestCase
{
    /**
     * The address is created from the path, also if the badge contains the address of an old domain.
     *
     * @return void
     */
    public function testAfterLoad(): void
    {
        $this->assertSame(
            'https://shop.example/media/wysiwyg/custom_options/a.png',
            $this->load('{"full_path":"wysiwyg/custom_options/a.png","url":"https://old.example/media/x.png"}')
        );
        $this->assertSame(
            'https://shop.example/media/wysiwyg/a.png',
            $this->load('{"url":"https://old.example/media/wysiwyg/a.png"}')
        );
    }

    /**
     * Badges without an image are ignored.
     *
     * @return void
     */
    public function testAfterLoadWithoutImage(): void
    {
        $this->assertNull($this->load(null));
        $this->assertNull($this->load(''));
        $this->assertNull($this->load('{"name":"a.png"}'));
        $this->assertNull($this->load('no json'));
    }

    /**
     * The path of the image is saved, but not its address.
     *
     * @return void
     */
    public function testBeforeSave(): void
    {
        $this->assertSame(
            '{"full_path":"wysiwyg\/a.png","name":"a.png"}',
            $this->save([['full_path' => 'wysiwyg/a.png', 'name' => 'a.png', 'url' => 'https://shop.example/a.png']])
        );
        $this->assertSame('{"full_path":"wysiwyg\/a.png"}', $this->save([['url' => '/media/wysiwyg/a.png']]));
        $this->assertSame('{"full_path":"catalog\/category\/a.png"}', $this->save(
            ['url' => 'https://shop.example/media/catalog/category/a.png']
        ));
        $this->assertSame('{"full_path":"wysiwyg\/a.png"}', $this->save('{"full_path":"wysiwyg\/a.png"}'));
    }

    /**
     * Removed badges are deleted.
     *
     * @return void
     */
    public function testBeforeSaveWithoutImage(): void
    {
        $this->assertNull($this->save(null));
        $this->assertNull($this->save([]));
        $this->assertNull($this->save(''));
    }

    /**
     * Returns the address of the badge after loading it.
     *
     * @param string|null $value
     *
     * @return string|null
     */
    private function load(?string $value): ?string
    {
        $object = new DataObject(['badge' => $value]);
        $badge = $this->createBadge();
        $badge->afterLoad($object);

        return $badge->getUrl($object);
    }

    /**
     * Returns the value for the database.
     *
     * @param mixed $value
     *
     * @return mixed
     */
    private function save(mixed $value): mixed
    {
        $object = new DataObject(['badge' => $value]);
        $this->createBadge()->beforeSave($object);

        return $object->getData('badge');
    }

    /**
     * Creates the tested object.
     *
     * @return Badge
     */
    private function createBadge(): Badge
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getMediaUrl')->willReturn('https://shop.example/media/');

        $variables = new Variables();

        return new Badge(
            new MediaImage(new Arrays($variables), new Json($variables), $variables, $storeHelper),
            $variables
        );
    }
}
