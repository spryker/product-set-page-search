<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace SprykerTest\Client\ProductSetPageSearch\Plugin\SearchElasticsearch\ResultFormatter;

use Codeception\Test\Unit;
use Elastica\Query;
use Elastica\Response;
use Elastica\Result;
use Elastica\ResultSet;
use Generated\Shared\Search\PageIndexMap;
use Generated\Shared\Transfer\ProductSetDataStorageTransfer;
use Spryker\Client\ProductSetPageSearch\Dependency\Client\ProductSetPageSearchToProductSetStorageClientInterface;
use Spryker\Client\ProductSetPageSearch\Plugin\SearchElasticsearch\ResultFormatter\ProductSetPageSearchListResultFormatterPlugin;
use Spryker\Client\ProductSetPageSearch\ProductSetPageSearchDependencyProvider;
use SprykerTest\Client\ProductSetPageSearch\ProductSetPageSearchClientTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Client
 * @group ProductSetPageSearch
 * @group Plugin
 * @group SearchElasticsearch
 * @group ResultFormatter
 * @group ProductSetPageSearchListResultFormatterPluginTest
 * Add your own group annotations below this line
 */
class ProductSetPageSearchListResultFormatterPluginTest extends Unit
{
    protected const string KEY_IMAGE_SETS = 'image_sets';

    protected const string KEY_WEIGHT = 'weight';

    protected const string IMAGE_SET_NAME_DEFAULT = 'default';

    protected const array IMAGES = [['external_url_small' => 'https://images.example.com/small.jpg']];

    protected ProductSetPageSearchClientTester $tester;

    public function testFormatResultPassesImageSetsAsNamedListToProductSetStorageClient(): void
    {
        // Arrange
        $productSetDataStorageTransfer = (new ProductSetDataStorageTransfer())->setWeight(10);
        $productSetStorageClientMock = $this->createMock(ProductSetPageSearchToProductSetStorageClientInterface::class);
        $productSetStorageClientMock->expects($this->once())
            ->method('mapProductSetStorageDataToTransfer')
            ->with([
                static::KEY_WEIGHT => 10,
                static::KEY_IMAGE_SETS => [['name' => static::IMAGE_SET_NAME_DEFAULT, 'images' => static::IMAGES]],
            ])
            ->willReturn($productSetDataStorageTransfer);
        $this->tester->setDependency(ProductSetPageSearchDependencyProvider::CLIENT_PRODUCT_SET_STORAGE, $productSetStorageClientMock);

        // Act
        $productSetDataStorageTransfers = (new ProductSetPageSearchListResultFormatterPlugin())->formatResult($this->createResultSet([[
            static::KEY_WEIGHT => 10,
            static::KEY_IMAGE_SETS => [static::IMAGE_SET_NAME_DEFAULT => static::IMAGES],
        ]]));

        // Assert
        $this->assertSame([$productSetDataStorageTransfer], $productSetDataStorageTransfers);
    }

    /**
     * @param array<array<string, mixed>> $searchResultData
     */
    protected function createResultSet(array $searchResultData): ResultSet
    {
        $results = array_map(
            fn (array $data): Result => new Result(['_source' => [PageIndexMap::SEARCH_RESULT_DATA => $data]]),
            $searchResultData,
        );

        return new ResultSet(new Response([]), new Query(), $results);
    }
}
