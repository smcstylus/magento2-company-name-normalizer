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

namespace SMCstylus\CompanyNameNormalizer\Block\Adminhtml\About;

use SMCstylus\MainCore\Block\Adminhtml\AbstractAbout;

class Index extends AbstractAbout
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

    public function getHelpUrl(): ?string
    {
        return $this->getUrl('smccompanynamenormalizer/help/index');
    }

    public function getCapabilityGroups(): array
    {
        return [[
            'label' => (string)__('Checkout persistence'),
            'items' => [
                ['icon' => 'ri-text-direction-l', 'title' => (string)__('Leading-prefix removal'), 'text' => (string)__('Removes a configured literal prefix only at the beginning of a checkout company name, including the final quote-to-order conversion. The built-in SC rule accepts a following space or dot.')],
                ['icon' => 'ri-store-2-line', 'title' => (string)__('Store View overrides'), 'text' => (string)__('Set a default rule once, then override the enabled state or prefixes only for the Store Views that need different handling.')],
            ],
        ]];
    }

    public function getSetupSteps(): array
    {
        return [
            [
                'title' => (string)__('Set the default, then override exceptions'),
                'text' => (string)__('Use Magento’s Store View selector to set a default rule or uncheck Use Default Config for a Store View that needs different prefixes.'),
                'url' => $this->getConfigUrl(),
                'link' => (string)__('Open settings'),
            ],
            [
                'title' => (string)__('Use literal prefixes'),
                'text' => (string)__('Enter one simple prefix per line or comma-separated. Regex is intentionally not supported, so a configuration typo cannot alter unrelated names.'),
            ],
        ];
    }
}
