<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Glue\CatalogSearchRestApi\StorefrontApi;

use ArrayObject;
use Codeception\Test\Unit;
use Generated\Shared\Transfer\CategoryNodeSearchResultTransfer;
use Generated\Shared\Transfer\CurrencyTransfer;
use Generated\Shared\Transfer\PriceModeConfigurationTransfer;
use Spryker\Glue\CatalogSearchRestApi\Api\Storefront\Mapper\CatalogSearchResourceMapper;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group CatalogSearchRestApi
 * @group StorefrontApi
 * @group CatalogSearchResourceMapperTest
 * Add your own group annotations below this line
 */
class CatalogSearchResourceMapperTest extends Unit
{
    protected const string GROSS_MODE = 'GROSS_MODE';

    protected const string NET_MODE = 'NET_MODE';

    protected const string PRICE_TYPE_DEFAULT = 'DEFAULT';

    protected const string PRICE_TYPE_ORIGINAL = 'ORIGINAL';

    protected const string ABSTRACT_SKU = '209';

    protected const string ABSTRACT_NAME = 'Toshiba CAMILEO S20';

    protected const int PRICE = 19568;

    protected const int ORIGINAL_PRICE = 21000;

    protected const string IMAGE_URL_SMALL = '//images.example.com/medium/209.jpg';

    protected const string IMAGE_URL_LARGE = '//images.example.com/high/209.jpg';

    protected const string CURRENCY_CODE = 'EUR';

    protected const string CURRENCY_NAME = 'Euro';

    protected const string CURRENCY_SYMBOL = '€';

    /**
     * @var array<string>
     */
    protected const array EXPECTED_PRODUCT_KEYS = ['abstractSku', 'abstractName', 'price', 'prices', 'images'];

    /**
     * @var array<string>
     */
    protected const array EXPECTED_IMAGE_KEYS = ['externalUrlSmall', 'externalUrlLarge'];

    /**
     * @var array<string>
     */
    protected const array EXPECTED_CURRENCY_KEYS = ['code', 'name', 'symbol'];

    /**
     * @var array<string>
     */
    protected const array EXPECTED_CATEGORY_NODE_KEYS = ['nodeId', 'name', 'docCount', 'children'];

    public function testGivenRawSearchProductWhenMappingThenOnlyTheDocumentedProductFieldsAreExposed(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            ['products' => [$this->createRawProduct()]],
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $product = $resourceData['abstractProducts'][0];
        $this->assertEqualsCanonicalizing(static::EXPECTED_PRODUCT_KEYS, array_keys($product));
        $this->assertSame(static::ABSTRACT_SKU, $product['abstractSku']);
        $this->assertSame(static::ABSTRACT_NAME, $product['abstractName']);
        $this->assertSame(static::PRICE, $product['price']);
    }

    public function testGivenRawSearchProductWhenMappingThenOnlyTheImageUrlsAreExposed(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            ['products' => [$this->createRawProduct()]],
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $this->assertSame(
            [['externalUrlSmall' => static::IMAGE_URL_SMALL, 'externalUrlLarge' => static::IMAGE_URL_LARGE]],
            $resourceData['abstractProducts'][0]['images'],
        );
        $this->assertEqualsCanonicalizing(static::EXPECTED_IMAGE_KEYS, array_keys($resourceData['abstractProducts'][0]['images'][0]));
    }

    public function testGivenGrossPriceModeWhenMappingThenPricesCarryGrossAmountAndOnlyThePublicCurrencyFields(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            ['products' => [$this->createRawProduct()]],
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $prices = $resourceData['abstractProducts'][0]['prices'];
        $this->assertCount(2, $prices);
        $this->assertSame(
            [
                'priceTypeName' => static::PRICE_TYPE_DEFAULT,
                'currency' => [
                    'code' => static::CURRENCY_CODE,
                    'name' => static::CURRENCY_NAME,
                    'symbol' => static::CURRENCY_SYMBOL,
                ],
                static::PRICE_TYPE_DEFAULT => static::PRICE,
                'grossAmount' => static::PRICE,
            ],
            $prices[0],
        );
        $this->assertSame(static::PRICE_TYPE_ORIGINAL, $prices[1]['priceTypeName']);
        $this->assertSame(static::ORIGINAL_PRICE, $prices[1][static::PRICE_TYPE_ORIGINAL]);
        $this->assertEqualsCanonicalizing(static::EXPECTED_CURRENCY_KEYS, array_keys($prices[1]['currency']));
    }

    public function testGivenNetPriceModeWhenMappingThenPricesCarryNetAmount(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            ['products' => [$this->createRawProduct()]],
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::NET_MODE),
        );

        // Assert
        $price = $resourceData['abstractProducts'][0]['prices'][0];
        $this->assertSame(static::PRICE, $price['netAmount']);
        $this->assertArrayNotHasKey('grossAmount', $price);
    }

    public function testGivenCategoryTreeWhenMappingThenOnlyTheDocumentedNodeFieldsAreExposedOnEveryLevel(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();
        $searchResult = [
            'products' => [],
            'categoryTreeFilter' => new ArrayObject([
                $this->createCategoryNode(5, 'Computer', 72, [
                    $this->createCategoryNode(6, 'Notebooks', 24, []),
                    $this->createCategoryNode(7, 'Workstations', 20, [
                        $this->createCategoryNode(8, 'Gaming', 4, []),
                    ]),
                ]),
            ]),
        ];

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            $searchResult,
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $rootNode = $resourceData['categoryTreeFilter'][0];
        $this->assertEqualsCanonicalizing(static::EXPECTED_CATEGORY_NODE_KEYS, array_keys($rootNode));
        $this->assertSame(5, $rootNode['nodeId']);
        $this->assertSame('Computer', $rootNode['name']);
        $this->assertSame(72, $rootNode['docCount']);
        $this->assertCount(2, $rootNode['children']);
        $this->assertEqualsCanonicalizing(static::EXPECTED_CATEGORY_NODE_KEYS, array_keys($rootNode['children'][1]));
        $this->assertSame([], $rootNode['children'][0]['children']);
        $this->assertEqualsCanonicalizing(static::EXPECTED_CATEGORY_NODE_KEYS, array_keys($rootNode['children'][1]['children'][0]));
        $this->assertSame(8, $rootNode['children'][1]['children'][0]['nodeId']);
    }

    public function testGivenSearchResultWithoutProductsOrCategoryTreeWhenMappingThenBothCollectionsAreEmpty(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            [],
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $this->assertSame([], $resourceData['abstractProducts']);
        $this->assertSame([], $resourceData['categoryTreeFilter']);
    }

    public function testGivenMalformedEntriesInTheSearchResultWhenMappingThenTheyAreSkippedAndTheValidOnesAreKept(): void
    {
        // Arrange
        $mapper = new CatalogSearchResourceMapper();
        $productWithBrokenNestedData = $this->createRawProduct();
        $productWithBrokenNestedData['images'] = [null, 'not-an-image', $productWithBrokenNestedData['images'][0]];
        $productWithBrokenNestedData['prices'] = 'not-a-price-map';
        $searchResult = [
            'products' => ['not-a-product', null, $productWithBrokenNestedData],
            'categoryTreeFilter' => new ArrayObject([
                'not-a-node',
                $this->createCategoryNode(5, 'Computer', 72, []),
                ['nodeId' => 9, 'name' => 'Raw node', 'docCount' => 1, 'children' => 'not-a-list', 'idCategory' => 109],
            ]),
        ];

        // Act
        $resourceData = $mapper->mapSearchResultToResourceData(
            $searchResult,
            $this->createCurrencyTransfer(),
            $this->createPriceModeConfigurationTransfer(static::GROSS_MODE),
        );

        // Assert
        $this->assertCount(1, $resourceData['abstractProducts']);
        $product = $resourceData['abstractProducts'][0];
        $this->assertSame(static::ABSTRACT_SKU, $product['abstractSku']);
        $this->assertSame([['externalUrlSmall' => static::IMAGE_URL_SMALL, 'externalUrlLarge' => static::IMAGE_URL_LARGE]], $product['images']);
        $this->assertSame([], $product['prices']);
        $this->assertCount(2, $resourceData['categoryTreeFilter']);
        $this->assertSame(5, $resourceData['categoryTreeFilter'][0]['nodeId']);
        $this->assertSame(['nodeId' => 9, 'name' => 'Raw node', 'docCount' => 1, 'children' => []], $resourceData['categoryTreeFilter'][1]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function createRawProduct(): array
    {
        return [
            'images' => [
                [
                    'fk_product_image_set' => 423,
                    'id_product_image' => 204,
                    'product_image_key' => 'product_image_204',
                    'external_url_small' => static::IMAGE_URL_SMALL,
                    'external_url_large' => static::IMAGE_URL_LARGE,
                    'id_product_image_set_to_product_image' => 423,
                    'fk_product_image' => 204,
                    'uuid' => '846b5d31-eacc-5cf5-b73a-e3c58ee22b05',
                    'sort_order' => 0,
                    'created_at' => '2026-04-28 15:33:56.000000',
                ],
            ],
            'id_product_labels' => [2],
            'price' => static::PRICE,
            'abstract_name' => static::ABSTRACT_NAME,
            'id_product_abstract' => 209,
            'type' => 'product_abstract',
            'add_to_cart_sku' => '209_1234',
            'prices' => [
                static::PRICE_TYPE_DEFAULT => static::PRICE,
                static::PRICE_TYPE_ORIGINAL => static::ORIGINAL_PRICE,
            ],
            'abstract_sku' => static::ABSTRACT_SKU,
            'url' => '/en/toshiba-camileo-s20-209',
        ];
    }

    /**
     * @param array<\Generated\Shared\Transfer\CategoryNodeSearchResultTransfer> $children
     */
    protected function createCategoryNode(int $nodeId, string $name, int $docCount, array $children): CategoryNodeSearchResultTransfer
    {
        return (new CategoryNodeSearchResultTransfer())
            ->setIdCategory($nodeId + 100)
            ->setNodeId($nodeId)
            ->setName($name)
            ->setUrl(sprintf('/en/%s', strtolower($name)))
            ->setIsActive(true)
            ->setTemplatePath('@CatalogPage/views/catalog/catalog.twig')
            ->setOrder(100)
            ->setMetaTitle($name)
            ->setMetaDescription($name)
            ->setMetaKeywords($name)
            ->setDocCount($docCount)
            ->setChildren(new ArrayObject($children));
    }

    protected function createCurrencyTransfer(): CurrencyTransfer
    {
        return (new CurrencyTransfer())
            ->setIdCurrency(93)
            ->setCode(static::CURRENCY_CODE)
            ->setName(static::CURRENCY_NAME)
            ->setSymbol(static::CURRENCY_SYMBOL)
            ->setIsDefault(true)
            ->setFractionDigits(2);
    }

    protected function createPriceModeConfigurationTransfer(string $currentPriceMode): PriceModeConfigurationTransfer
    {
        return (new PriceModeConfigurationTransfer())
            ->setCurrentPriceMode($currentPriceMode)
            ->setGrossModeIdentifier(static::GROSS_MODE)
            ->setNetModeIdentifier(static::NET_MODE);
    }
}
