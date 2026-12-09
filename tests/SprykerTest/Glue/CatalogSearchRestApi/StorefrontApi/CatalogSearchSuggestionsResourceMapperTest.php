<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Glue\CatalogSearchRestApi\StorefrontApi;

use Codeception\Test\Unit;
use Spryker\Glue\CatalogSearchRestApi\Api\Storefront\Mapper\CatalogSearchSuggestionsResourceMapper;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group CatalogSearchRestApi
 * @group StorefrontApi
 * @group CatalogSearchSuggestionsResourceMapperTest
 * Add your own group annotations below this line
 */
class CatalogSearchSuggestionsResourceMapperTest extends Unit
{
    protected const string ITEM_NUMBER = 'ACME-1001';

    public function testMapSuggestionsResultToResourceDataAddsTheCustomerItemNumberToTheProductsThatHaveOne(): void
    {
        // Arrange
        $suggestionsResult = [
        'suggestionByType' => [
        'product_abstract' => [
            $this->createProductSuggestion('001', ['item_number' => static::ITEM_NUMBER, 'sku' => '001_1', 'matched_length' => 9]),
            $this->createProductSuggestion('002'),
        ]]];

        // Act
        $resourceData = (new CatalogSearchSuggestionsResourceMapper())->mapSuggestionsResultToResourceData($suggestionsResult);

        // Assert
        $this->assertSame(static::ITEM_NUMBER, $resourceData['abstractProducts'][0]['customerItemNumber']);
        $this->assertArrayNotHasKey('customerItemNumber', $resourceData['abstractProducts'][1]);
    }

    /**
     * @param array<string, mixed>|null $customerItemNumber
     *
     * @return array<string, mixed>
     */
    protected function createProductSuggestion(string $abstractSku, ?array $customerItemNumber = null): array
    {
        $productSuggestion = [
            'abstract_sku' => $abstractSku,
            'abstract_name' => 'Product ' . $abstractSku,
            'url' => '/en/product-' . $abstractSku,
            'price' => 1000,
            'images' => [],
        ];

        return $customerItemNumber === null ? $productSuggestion : $productSuggestion + ['customer_item_number' => $customerItemNumber];
    }
}
