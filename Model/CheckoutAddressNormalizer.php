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

use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Quote\Model\Quote\Address as QuoteAddress;
use Psr\Log\LoggerInterface;
use SMCstylus\MainCore\Logger\LoggerManager;

class CheckoutAddressNormalizer
{
    private LoggerInterface $logger;

    public function __construct(
        private readonly CartRepositoryInterface $quoteRepository,
        private readonly Config $config,
        private readonly CompanyNameNormalizer $companyNameNormalizer,
        LoggerManager $loggerManager
    ) {
        // var/log/smcstylus_companynamenormalizer.log
        $this->logger = $loggerManager->getForModule('SMCstylus_CompanyNameNormalizer');
    }

    public function normalize(int $cartId, ?AddressInterface ...$addresses): void
    {
        $quote = $this->quoteRepository->getActive($cartId);
        $this->normalizeForStore((int)$quote->getStoreId(), ...$addresses);
    }

    /**
     * Runs while the order is being placed: a cosmetic clean-up must never
     * be the reason an order fails, so any problem is logged and skipped.
     */
    public function normalizeQuoteAddress(QuoteAddress $address): void
    {
        try {
            $quote = $address->getQuote();
            if ($quote === null) {
                return;
            }

            $this->normalizeForStore((int)$quote->getStoreId(), $address);
        } catch (\Throwable $e) {
            $this->logger->warning('Order address left unchanged', [
                'quote_id' => $address->getQuoteId(),
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function normalizeForStore(int $storeId, ?AddressInterface ...$addresses): void
    {
        if (!$this->config->shouldNormalize($storeId)) {
            return;
        }

        $prefixes = $this->config->getPrefixes($storeId);
        foreach ($addresses as $address) {
            if ($address === null || $address->getCompany() === null || $address->getCompany() === '') {
                continue;
            }

            $address->setCompany($this->companyNameNormalizer->normalize((string)$address->getCompany(), $prefixes));
        }
    }
}
