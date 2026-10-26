<?php
/**
 * SMCstylus_CompanyNameNormalizer
 *
 * @author    Mihai Calin Simion <simion.mihai.calin@gmail.com> | https://smcstylus.com
 * @copyright Copyright (c) 2026 Mihai Calin Simion
 * @license   MIT, see the LICENSE file
 * @link      https://github.com/smcstylus/magento2-company-name-normalizer
 */

declare(strict_types=1);

namespace SMCstylus\CompanyNameNormalizer\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_ENABLED = 'smc_company_name_normalizer/general/enabled';
    private const XML_PATH_PREFIXES = 'smc_company_name_normalizer/general/prefixes';

    public function __construct(private readonly ScopeConfigInterface $scopeConfig)
    {
    }

    public function shouldNormalize(int $storeId): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE, $storeId);
    }

    /** @return string[] */
    public function getPrefixes(int $storeId): array
    {
        return $this->getList(self::XML_PATH_PREFIXES, $storeId);
    }

    /** @return string[] */
    private function getList(string $path, int $storeId): array
    {
        $value = $this->getString($path, $storeId);
        $items = preg_split('/[\r\n,]+/', $value) ?: [];

        return array_values(array_filter(array_map('trim', $items), static fn (string $item): bool => $item !== ''));
    }

    private function getString(string $path, int $storeId): string
    {
        return (string)$this->scopeConfig->getValue($path, ScopeInterface::SCOPE_STORE, $storeId);
    }
}
