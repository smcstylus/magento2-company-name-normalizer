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

final class CompanyNameNormalizer
{
    /**
     * Removes one configured prefix only when it occurs at the start of a name
     * and is followed by a dot or whitespace. Configuration values are literals,
     * never administrator-supplied regular expressions.
     *
     * @param string[] $prefixes
     */
    public function normalize(string $company, array $prefixes): string
    {
        foreach ($prefixes as $prefix) {
            $prefix = trim($prefix, " .\t\n\r\0\x0B");
            if ($prefix === '') {
                continue;
            }

            $pattern = '/^\\s*' . preg_quote($prefix, '/') . '(?=[.\\s])[.\\s]+/iu';
            $normalized = preg_replace($pattern, '', $company, 1);
            if ($normalized !== null && $normalized !== $company && trim($normalized) !== '') {
                return trim($normalized);
            }
        }

        return $company;
    }
}
