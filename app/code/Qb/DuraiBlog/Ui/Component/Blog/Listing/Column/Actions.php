<?php
namespace Qb\DuraiBlog\Ui\Component\Blog\Listing\Column;

use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\UrlInterface;
use Magento\Ui\Component\Listing\Columns\Column;

class Actions extends Column
{
    /** Url path */
    const URL_PATH_EDIT = 'qb-durai/blog/edit';
    const URL_PATH_DELETE = 'qb-durai/blog/delete';
    const URL_PATH_VIEW = 'qb-durai/blog/view';

    /**
     * @var UrlInterface
     */
    protected $_urlBuilder;

    /**
     * @var string
     */
    protected $_viewUrl;

    /**
     * Constructor
     *
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param UrlInterface $urlBuilder
     * @param string $viewUrl
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        UrlInterface $urlBuilder,
        $viewUrl = '',
        array $components = [],
        array $data = []
    ) {
        $this->_urlBuilder = $urlBuilder;
        $this->_viewUrl    = $viewUrl;
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as & $item) {
                if (!empty($item['id'])) {
                    $name = $this->getData('name');
                    $item[$name]['edit'] = [
                        'href' => $this->_urlBuilder->getUrl(
                                self::URL_PATH_EDIT, [
                                    'id' => $item['id']
                                ]
                        ),
                        'label' => __('Edit')
                    ];
                    $item[$name]['delete'] = [
                        'href' => $this->_urlBuilder->getUrl(
                                self::URL_PATH_DELETE, [
                                    'id' => $item['id']
                                ]
                        ),
                        'label' => __('Delete'),
                        'confirm' => [
                            'title' => __("Delete " . $item['title']),
                            'message' => __('Are you sure you wan\'t to delete the ' . $item['title'] . ' record?')
                        ]
                    ];
                    $item[$name]['preview'] = [
                        'href' => $this->_urlBuilder->getUrl(
                                self::URL_PATH_VIEW, [
                                    'id' => $item['id']
                                ]
                        ),
                        'label' => __('View')
                    ];
                }
            }
        }

        return $dataSource;
    }
}
