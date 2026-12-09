<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Glue\CatalogSearchRestApi\Api\Storefront\Expander;

use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Glue\CatalogSearchRestApi\CatalogSearchRestApiConfig;

class CatalogSearchRequestParametersExpander implements CatalogSearchRequestParametersExpanderInterface
{
    /**
     * @param array<string, mixed> $requestParameters
     *
     * @return array<string, mixed>
     */
    public function expandWithCustomer(array $requestParameters, ?CustomerTransfer $customerTransfer): array
    {
        if ($customerTransfer === null) {
            return $requestParameters;
        }

        $requestParameters[CatalogSearchRestApiConfig::REQUEST_PARAMETER_CUSTOMER] = $customerTransfer;

        return $requestParameters;
    }
}
