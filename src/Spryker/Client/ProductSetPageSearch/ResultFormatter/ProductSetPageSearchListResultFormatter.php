<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Client\ProductSetPageSearch\ResultFormatter;

use Generated\Shared\Search\PageIndexMap;
use Spryker\Client\ProductSetPageSearch\Dependency\Client\ProductSetPageSearchToProductSetStorageClientInterface;

class ProductSetPageSearchListResultFormatter implements ProductSetPageSearchListResultFormatterInterface
{
    protected const string KEY_IMAGE_SETS = 'image_sets';

    protected const string KEY_IMAGE_SET_NAME = 'name';

    protected const string KEY_IMAGE_SET_IMAGES = 'images';

    public function __construct(protected ProductSetPageSearchToProductSetStorageClientInterface $productSetStorageClient)
    {
    }

    /**
     * @param array<array<string, mixed>> $documentSources
     *
     * @return array<\Generated\Shared\Transfer\ProductSetDataStorageTransfer>
     */
    public function formatProductSetPageSearchList(array $documentSources): array
    {
        $productSetDataStorageTransfers = [];

        foreach ($documentSources as $documentSource) {
            $productSetData = $documentSource[PageIndexMap::SEARCH_RESULT_DATA];
            $productSetData[static::KEY_IMAGE_SETS] = $this->formatImageSets($productSetData[static::KEY_IMAGE_SETS]);

            $productSetDataStorageTransfers[] = $this->productSetStorageClient->mapProductSetStorageDataToTransfer($productSetData);
        }

        return $productSetDataStorageTransfers;
    }

    /**
     * @param array<string, array<mixed>> $imagesByImageSetName
     *
     * @return array<array<string, mixed>>
     */
    protected function formatImageSets(array $imagesByImageSetName): array
    {
        $imageSets = [];

        foreach ($imagesByImageSetName as $imageSetName => $images) {
            $imageSets[] = [
                static::KEY_IMAGE_SET_NAME => $imageSetName,
                static::KEY_IMAGE_SET_IMAGES => $images,
            ];
        }

        return $imageSets;
    }
}
