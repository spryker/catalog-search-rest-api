<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Glue\CatalogSearchRestApi\StorefrontApi\Expander;

use Codeception\Test\Unit;
use Generated\Shared\Transfer\CustomerTransfer;
use Spryker\Glue\CatalogSearchRestApi\Api\Storefront\Expander\CatalogSearchRequestParametersExpander;
use Spryker\Glue\CatalogSearchRestApi\CatalogSearchRestApiConfig;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Glue
 * @group CatalogSearchRestApi
 * @group StorefrontApi
 * @group Expander
 * @group CatalogSearchRequestParametersExpanderTest
 * Add your own group annotations below this line
 */
class CatalogSearchRequestParametersExpanderTest extends Unit
{
    protected const string CUSTOMER_REFERENCE = 'DE--15';

    public function testExpandWithCustomerGivesTheCustomerToTheSearch(): void
    {
        // Arrange
        $customerTransfer = (new CustomerTransfer())->setCustomerReference(static::CUSTOMER_REFERENCE);

        // Act
        $requestParameters = (new CatalogSearchRequestParametersExpander())->expandWithCustomer(['q' => 'acme'], $customerTransfer);

        // Assert
        $this->assertSame('acme', $requestParameters['q']);
        $this->assertSame(static::CUSTOMER_REFERENCE, $requestParameters[CatalogSearchRestApiConfig::REQUEST_PARAMETER_CUSTOMER]->getCustomerReference());
    }

    public function testExpandWithCustomerLeavesTheParametersUnchangedForAGuest(): void
    {
        // Act
        $requestParameters = (new CatalogSearchRequestParametersExpander())->expandWithCustomer(['q' => 'acme', 'page' => 2], null);

        // Assert
        $this->assertSame(['q' => 'acme', 'page' => 2], $requestParameters);
    }
}
