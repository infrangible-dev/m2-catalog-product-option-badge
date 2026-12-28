<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionBadge\Test\Unit\Helper;

use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionBadge\Helper\Data;
use Infrangible\CatalogProductOptionBadge\Model\Badge;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\DataObject;
use PHPUnit\Framework\TestCase;

/**
 * Tests the badges for the product page.
 */
class DataTest extends TestCase
{
    /**
     * An option and its values can have badges at the same time.
     *
     * @return void
     */
    public function testGetOptionsConfigData(): void
    {
        $values = [7 => $this->createValue('red.png'), 8 => $this->createValue(null)];

        $this->assertSame(
            [
                1 => ['badge' => 'gift.png', 'values' => [7 => 'red.png']],
                2 => ['badge' => 'text.png']
            ],
            $this->createHelper()->getOptionsConfigData([
                $this->createOption(1, 'gift.png', $values),
                $this->createOption(2, 'text.png', null),
                $this->createOption(3, null, null)
            ])
        );
    }

    /**
     * The script always gets an object.
     *
     * @return void
     */
    public function testGetOptionsConfigWithoutBadges(): void
    {
        $this->assertSame('{}', $this->createHelper()->getOptionsConfig([]));
    }

    /**
     * Creates the tested object.
     *
     * @return Data
     */
    private function createHelper(): Data
    {
        $badge = $this->createStub(Badge::class);
        $badge->method('getUrl')->willReturnCallback(
            static fn(DataObject $object): mixed => $object->getData('badge')
        );

        return new Data(new Json(new Variables()), $badge);
    }

    /**
     * Creates an option.
     *
     * @param int $id
     * @param string|null $badge
     * @param Value[]|null $values
     *
     * @return Option
     */
    private function createOption(int $id, ?string $badge, ?array $values): Option
    {
        $option = $this->createStub(Option::class);
        $option->method('getOptionId')->willReturn($id);
        $option->method('getData')->willReturn($badge);
        $option->method('getValues')->willReturn($values);

        return $option;
    }

    /**
     * Creates an option value.
     *
     * @param string|null $badge
     *
     * @return Value
     */
    private function createValue(?string $badge): Value
    {
        $value = $this->createStub(Value::class);
        $value->method('getData')->willReturn($badge);

        return $value;
    }
}
