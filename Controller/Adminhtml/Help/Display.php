<?php

/**
 * Copyright © Owebia. All rights reserved.
 * See COPYING.txt for license details.
 */

namespace Owebia\AdvancedShipping\Controller\Adminhtml\Help;

use Magento\Framework\Filesystem;

class Display extends \Magento\Backend\App\Action
{
    /**
     * @var \Magento\Framework\Controller\Result\RawFactory
     */
    protected $resultRawFactory;

    /**
     * @var \Magento\Framework\Module\Dir\Reader
     */
    private \Magento\Framework\Module\Dir\Reader $moduleDirReader;

    /**
     * @var Filesystem
     */
    private Filesystem $filesystem;

    /**
     * @param \Magento\Backend\App\Action\Context $context
     * @param \Magento\Framework\Controller\Result\RawFactory $resultRawFactory
     * @param \Magento\Framework\Module\Dir\Reader $moduleDirReader
     * @param Filesystem $filesystem
     */
    public function __construct(
        \Magento\Backend\App\Action\Context $context,
        \Magento\Framework\Controller\Result\RawFactory $resultRawFactory,
        \Magento\Framework\Module\Dir\Reader $moduleDirReader,
        Filesystem $filesystem
    ) {
        parent::__construct($context);
        $this->resultRawFactory = $resultRawFactory;
        $this->moduleDirReader = $moduleDirReader;
        $this->filesystem = $filesystem;
    }

    /**
     * @return \Magento\Framework\Controller\Result\Raw
     */
    public function execute()
    {
        $viewDir = $this->moduleDirReader->getModuleDir(
            \Magento\Framework\Module\Dir::MODULE_VIEW_DIR,
            'Owebia_AdvancedShipping'
        );

        $readInterface = $this->filesystem->getDirectoryReadByPath($viewDir);
        $docRelativePath = $readInterface->getRelativePath($viewDir . '/doc_en_US.html');

        return $this->resultRawFactory->create()
            ->setHttpResponseCode(200)
            ->setHeader('Pragma', 'public', true)
            ->setHeader('Content-type', 'text/html; charset=UTF-8', true)
            ->setContents($readInterface->readFile($docRelativePath));
    }
}
