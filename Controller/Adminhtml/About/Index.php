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

namespace SMCstylus\CompanyNameNormalizer\Controller\Adminhtml\About;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'SMCstylus_CompanyNameNormalizer::about';

    public function __construct(Context $context, private readonly PageFactory $resultPageFactory)
    {
        parent::__construct($context);
    }

    public function execute(): Page
    {
        $page = $this->resultPageFactory->create();
        $page->setActiveMenu('SMCstylus_CompanyNameNormalizer::about');
        $page->getConfig()->getTitle()->prepend(__('SMCstylus Company Name Normalizer - About'));

        return $page;
    }
}
