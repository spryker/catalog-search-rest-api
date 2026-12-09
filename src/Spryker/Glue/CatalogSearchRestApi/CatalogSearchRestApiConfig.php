<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\CatalogSearchRestApi;

use Spryker\Glue\Kernel\AbstractBundleConfig;

class CatalogSearchRestApiConfig extends AbstractBundleConfig
{
    /**
     * @api
     *
     * @var string
     */
    public const RESOURCE_CATALOG_SEARCH = 'catalog-search';

    /**
     * @api
     *
     * @var string
     */
    public const RESOURCE_CATALOG_SEARCH_SUGGESTIONS = 'catalog-search-suggestions';

    /**
     * @api
     *
     * @var string
     */
    public const QUERY_STRING_PARAMETER = 'q';

    /**
     * Specification:
     * - Request parameter with the `CustomerTransfer` of the access token, for the search and the search suggestions.
     * - Is not set for a guest.
     * - A search plugin that depends on the buyer, for example for customer-specific data, reads the customer from it.
     *
     * @api
     */
    public const string REQUEST_PARAMETER_CUSTOMER = 'customer';

    /**
     * @api
     *
     * @var string
     */
    public const RESPONSE_CODE_PARAMETER_MUST_BE_INTEGER = '503';

    /**
     * @api
     *
     * @var string
     */
    public const ERROR_MESSAGE_PARAMETER_MUST_BE_INTEGER = 'Value of %s must be of type integer.';

    /**
     * @api
     *
     * @return array<string>
     */
    public function getIntegerRequestParameterNames(): array
    {
        return [
            'rating.min',
            'rating.max',
            'page.limit',
            'page.offset',
            'category',
        ];
    }
}
