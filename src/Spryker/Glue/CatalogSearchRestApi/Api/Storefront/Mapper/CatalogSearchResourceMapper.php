<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\CatalogSearchRestApi\Api\Storefront\Mapper;

use ArrayObject;
use Generated\Shared\Transfer\CurrencyTransfer;
use Generated\Shared\Transfer\FacetConfigTransfer;
use Generated\Shared\Transfer\FacetSearchResultTransfer;
use Generated\Shared\Transfer\PriceModeConfigurationTransfer;
use Generated\Shared\Transfer\RangeSearchResultTransfer;
use Spryker\Shared\Kernel\Transfer\TransferInterface;

class CatalogSearchResourceMapper extends AbstractCatalogSearchResourceMapper implements CatalogSearchResourceMapperInterface
{
    protected const string SEARCH_KEY_PRODUCTS = 'products';

    protected const string SEARCH_KEY_FACETS = 'facets';

    protected const string PRICE_AMOUNT_KEY_GROSS = 'grossAmount';

    protected const string PRICE_AMOUNT_KEY_NET = 'netAmount';

    protected const string SEARCH_KEY_CATEGORY_TREE_FILTER = 'categoryTreeFilter';

    protected const string PRODUCT_KEY_IMAGES = 'images';

    protected const string PRODUCT_KEY_PRICES = 'prices';

    protected const string PRICE_KEY_PRICE_TYPE_NAME = 'priceTypeName';

    protected const string PRICE_KEY_CURRENCY = 'currency';

    protected const string CURRENCY_KEY_CODE = 'code';

    protected const string CURRENCY_KEY_NAME = 'name';

    protected const string CURRENCY_KEY_SYMBOL = 'symbol';

    protected const string CATEGORY_NODE_KEY_CHILDREN = 'children';

    /**
     * @var array<string, bool>
     */
    protected const array PRODUCT_KEYS = ['abstract_sku' => true, 'abstract_name' => true, 'price' => true, self::PRODUCT_KEY_IMAGES => true, self::PRODUCT_KEY_PRICES => true];

    /**
     * @var array<string, bool>
     */
    protected const array IMAGE_KEYS = ['external_url_small' => true, 'external_url_large' => true];

    /**
     * @var array<string, bool>
     */
    protected const array CATEGORY_NODE_KEYS = ['nodeId' => true, 'name' => true, 'docCount' => true, self::CATEGORY_NODE_KEY_CHILDREN => true];

    /**
     * {@inheritDoc}
     *
     * @param array<string, mixed> $searchResult
     *
     * @return array<string, mixed>
     */
    public function mapSearchResultToResourceData(
        array $searchResult,
        CurrencyTransfer $currencyTransfer,
        PriceModeConfigurationTransfer $priceModeConfigurationTransfer,
    ): array {
        $convertedSearchResult = $this->convertSearchResultKeysToArray($searchResult);
        $products = $this->mapProducts($searchResult, $currencyTransfer, $priceModeConfigurationTransfer);
        $facets = $this->mapFacets($searchResult);

        return [
            'catalogSearchId' => 'catalog-search',
            'sort' => $convertedSearchResult['sort'] ?? [],
            'pagination' => $convertedSearchResult['pagination'] ?? [],
            'abstractProducts' => $products,
            'valueFacets' => $facets['valueFacets'],
            'rangeFacets' => $facets['rangeFacets'],
            'spellingSuggestion' => $convertedSearchResult['spellingSuggestion'] ?? null,
            'categoryTreeFilter' => $this->filterCategoryTreeNodes($convertedSearchResult[static::SEARCH_KEY_CATEGORY_TREE_FILTER] ?? []),
        ];
    }

    /**
     * @param array<int, mixed> $categoryNodes
     *
     * @return array<int, array<string, mixed>>
     */
    protected function filterCategoryTreeNodes(array $categoryNodes): array
    {
        $filteredCategoryNodes = [];

        foreach ($categoryNodes as $categoryNode) {
            if (!is_array($categoryNode)) {
                continue;
            }

            $filteredCategoryNode = array_intersect_key($categoryNode, static::CATEGORY_NODE_KEYS);
            $children = $filteredCategoryNode[static::CATEGORY_NODE_KEY_CHILDREN] ?? [];
            $filteredCategoryNode[static::CATEGORY_NODE_KEY_CHILDREN] = $this->filterCategoryTreeNodes(is_array($children) ? $children : []);
            $filteredCategoryNodes[] = $filteredCategoryNode;
        }

        return $filteredCategoryNodes;
    }

    /**
     * @param array<string, mixed> $searchResult
     *
     * @return array<string, mixed>
     */
    protected function convertSearchResultKeysToArray(array $searchResult): array
    {
        $convertedSearchResult = [];

        foreach ($searchResult as $key => $item) {
            $convertedSearchResult[$key] = $this->convertSearchResultItem($item);
        }

        return $convertedSearchResult;
    }

    protected function convertSearchResultItem(mixed $item): mixed
    {
        if ($item instanceof ArrayObject) {
            return $this->convertTransferCollectionToArray($item);
        }

        if ($item instanceof TransferInterface) {
            return $this->convertKeysToCamelCase($item->toArray());
        }

        return $item;
    }

    /**
     * @param \ArrayObject<int|string, mixed> $transferCollection
     *
     * @return array<int, mixed>
     */
    protected function convertTransferCollectionToArray(ArrayObject $transferCollection): array
    {
        $converted = [];

        foreach ($transferCollection as $item) {
            $converted[] = $item instanceof TransferInterface
                ? $this->convertKeysToCamelCase($item->toArray())
                : $item;
        }

        return $converted;
    }

    /**
     * @param array<string, mixed> $searchResult
     *
     * @return array<int, array<string, mixed>>
     */
    protected function mapProducts(
        array $searchResult,
        CurrencyTransfer $currencyTransfer,
        PriceModeConfigurationTransfer $priceModeConfigurationTransfer,
    ): array {
        if (!isset($searchResult[static::SEARCH_KEY_PRODUCTS]) || !is_array($searchResult[static::SEARCH_KEY_PRODUCTS])) {
            return [];
        }

        $products = [];

        foreach ($searchResult[static::SEARCH_KEY_PRODUCTS] as $product) {
            if (!is_array($product)) {
                continue;
            }

            $originalPrices = $product[static::PRODUCT_KEY_PRICES] ?? [];
            $product = $this->convertKeysToCamelCase($this->filterProductFields($product));
            $product[static::PRODUCT_KEY_PRICES] = $this->mapProductPrices(
                is_array($originalPrices) ? $originalPrices : [],
                $currencyTransfer,
                $priceModeConfigurationTransfer,
            );
            $products[] = $product;
        }

        return $products;
    }

    /**
     * @param array<string, mixed> $product
     *
     * @return array<string, mixed>
     */
    protected function filterProductFields(array $product): array
    {
        $filteredProduct = array_intersect_key($product, static::PRODUCT_KEYS);
        $images = $filteredProduct[static::PRODUCT_KEY_IMAGES] ?? null;

        if (is_array($images)) {
            $filteredProduct[static::PRODUCT_KEY_IMAGES] = $this->filterImageFields($images);
        }

        return $filteredProduct;
    }

    /**
     * @param array<int, mixed> $images
     *
     * @return array<int, array<string, mixed>>
     */
    protected function filterImageFields(array $images): array
    {
        $filteredImages = [];

        foreach ($images as $image) {
            if (!is_array($image)) {
                continue;
            }

            $filteredImages[] = array_intersect_key($image, static::IMAGE_KEYS);
        }

        return $filteredImages;
    }

    /**
     * @param array<string, int> $prices
     *
     * @return array<int, array<string, mixed>>
     */
    protected function mapProductPrices(
        array $prices,
        CurrencyTransfer $currencyTransfer,
        PriceModeConfigurationTransfer $priceModeConfigurationTransfer,
    ): array {
        $mappedPrices = [];
        $currencyData = [
            static::CURRENCY_KEY_CODE => $currencyTransfer->getCode(),
            static::CURRENCY_KEY_NAME => $currencyTransfer->getName(),
            static::CURRENCY_KEY_SYMBOL => $currencyTransfer->getSymbol(),
        ];
        $amountKey = $this->resolvePriceAmountKey($priceModeConfigurationTransfer);

        foreach ($prices as $priceType => $price) {
            $priceEntry = [
                static::PRICE_KEY_PRICE_TYPE_NAME => $priceType,
                static::PRICE_KEY_CURRENCY => $currencyData,
                $priceType => $price,
            ];

            if ($amountKey !== null) {
                $priceEntry[$amountKey] = $price;
            }

            $mappedPrices[] = $priceEntry;
        }

        return $mappedPrices;
    }

    protected function resolvePriceAmountKey(PriceModeConfigurationTransfer $priceModeConfigurationTransfer): ?string
    {
        return match ($priceModeConfigurationTransfer->getCurrentPriceMode()) {
            $priceModeConfigurationTransfer->getGrossModeIdentifier() => static::PRICE_AMOUNT_KEY_GROSS,
            $priceModeConfigurationTransfer->getNetModeIdentifier() => static::PRICE_AMOUNT_KEY_NET,
            default => null,
        };
    }

    /**
     * @param array<string, mixed> $searchResult
     *
     * @return array{valueFacets: array<int, array<string, mixed>>, rangeFacets: array<int, array<string, mixed>>}
     */
    protected function mapFacets(array $searchResult): array
    {
        $valueFacets = [];
        $rangeFacets = [];

        if (!isset($searchResult[static::SEARCH_KEY_FACETS])) {
            return ['valueFacets' => $valueFacets, 'rangeFacets' => $rangeFacets];
        }

        foreach ($searchResult[static::SEARCH_KEY_FACETS] as $facet) {
            if ($facet instanceof FacetSearchResultTransfer) {
                $facetData = $facet->toArray(true, true);
                $facetData['config'] = $this->mapFacetConfig($facet->getConfigOrFail());
                $valueFacets[] = $facetData;

                continue;
            }

            if ($facet instanceof RangeSearchResultTransfer) {
                $facetData = $facet->toArray(true, true);
                $facetData['config'] = $this->mapFacetConfig($facet->getConfigOrFail());
                $rangeFacets[] = $facetData;
            }
        }

        return ['valueFacets' => $valueFacets, 'rangeFacets' => $rangeFacets];
    }

    /**
     * @return array<string, mixed>
     */
    protected function mapFacetConfig(FacetConfigTransfer $facetConfigTransfer): array
    {
        $config = $facetConfigTransfer->toArray(true, true);
        $config['isMultiValued'] = (bool)($config['isMultiValued'] ?? false);

        return $config;
    }
}
