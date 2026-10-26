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

namespace SMCstylus\CompanyNameNormalizer\Block\Adminhtml\Help;

use SMCstylus\MainCore\Block\Adminhtml\AbstractHelp;

class Index extends AbstractHelp
{
    public function getModuleSystemName(): string
    {
        return 'SMCstylus_CompanyNameNormalizer';
    }

    public function getIconClass(): string
    {
        return 'ri-text-direction-l';
    }

    public function getConfigUrl(): ?string
    {
        return $this->getUrl('adminhtml/system_config/edit', ['section' => 'smc_company_name_normalizer']);
    }

    public function getAboutUrl(): ?string
    {
        return $this->getUrl('smccompanynamenormalizer/about/index');
    }

    public function getDocSections(): array
    {
        return [
            [
                'id' => 'behaviour',
                'title' => (string)__('What it changes'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('The module adjusts only the `company` value in checkout billing and shipping addresses. It runs before quote persistence and again when Magento converts a quote address into an order address, covering checkout flows that save addresses differently.')],
                    ['type' => 'note', 'text' => (string)__('It does not edit an existing customer address-book record, a customer profile, product data, or company names that do not start with a configured prefix.')],
                ],
            ],
            [
                'id' => 'prefixes',
                'title' => (string)__('Prefixes'),
                'blocks' => [
                    ['type' => 'p', 'text' => (string)__('Enter literal text, one item per line or separated by commas: `SC, Ltd` is equivalent to two lines. Matching is case-insensitive, so write `Ltd` once rather than `Ltd`, `LTD` and `ltd`. Regex is deliberately unavailable: it is harder to audit and an unsafe pattern could change names that were never intended to match.')],
                    ['type' => 'table', 'head' => [(string)__('Input'), (string)__('With prefix SC')], 'rows' => [
                        ['SC Company SRL', 'Company SRL'],
                        ['sc. Company SRL', 'Company SRL'],
                        ['sc.Company SRL', 'Company SRL'],
                        ['SCA Company SRL', (string)__('Unchanged')],
                    ]],
                    ['type' => 'note', 'text' => (string)__('The dotted form is a different prefix: `SC` leaves `S.C. Company SRL` unchanged. To clean it too, add `S.C.` as its own entry, for example `SC, S.C.`.')],
                ],
            ],
            [
                'id' => 'stores',
                'title' => (string)__('Store View rules'),
                'blocks' => [
                    ['type' => 'ol', 'items' => [
                        (string)__('At Default Config, set the shared enabled state and prefix list.'),
                        (string)__('Choose a Store View in Magento’s scope selector.'),
                        (string)__('For a different rule, uncheck Use Default Config beside the field and save that Store View’s value.'),
                    ]],
                    ['type' => 'note', 'text' => (string)__('A Store View inherits the default values until it explicitly overrides them. The actual quote store view controls the decision, including REST guest checkout requests.')],
                ],
            ],
        ];
    }
}
