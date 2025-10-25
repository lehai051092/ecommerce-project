<?php

namespace Sway\TicketForm\Model;

use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\File\Uploader;
use Magento\Framework\Webapi\Exception;
use Sway\TicketForm\Model\TicketForm;
use Sway\TicketForm\Model\TicketFormFactory;
use Sway\TicketForm\Model\ResourceModel\TicketForm\CollectionFactory;
use Sway\TicketForm\Model\ResourceModel\Topic\CollectionFactory as TopicFactory;
use Magento\Framework\Webapi\Rest\Response;
use Magento\Framework\Webapi\Response as ResponseConstraint;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\Api\ImageContentValidator;
use Magento\Framework\Filesystem;
use Magento\Store\Model\StoreManagerInterface;

class TicketManagement
{
    protected $ticketFormFactory;

    protected $ticketFormCollectionFactory;

    protected $ticketFormModel;

    protected $request;

    protected $response;

    protected $topicCollectionFactory;

    protected $customerRepository;

    protected $imageContentValidator;

    protected $filesystem;

    protected $storeManager;

    public function __construct(
        TicketFormFactory $ticketFormFactory,
        CollectionFactory $ticketFormCollectionFactory,
        TicketForm $ticketForm,
        Request $request,
        Response $response,
        TopicFactory $topicCollectionFactory,
        CustomerRepositoryInterface $customerRepository,
        ImageContentValidator $imageContentValidator,
        Filesystem $filesystem,
        StoreManagerInterface $storeManager
    ) {
        $this->ticketFormFactory = $ticketFormFactory;
        $this->ticketFormCollectionFactory = $ticketFormCollectionFactory;
        $this->ticketFormModel = $ticketForm;
        $this->request = $request;
        $this->response = $response;
        $this->topicCollectionFactory = $topicCollectionFactory;
        $this->customerRepository = $customerRepository;
        $this->imageContentValidator = $imageContentValidator;
        $this->filesystem = $filesystem;
        $this->storeManager = $storeManager;
    }

    /**
     * {@inheritdoc}
     */
    public function list($customerId)
    {
        $tickets = $this->ticketFormCollectionFactory->create()->addFieldToFilter('customer_id', $customerId);

        $total = $tickets->count();
        $page = ($this->request->getParam('p'))? $this->request->getParam('p') : 1;
        $pageSize = ($this->request->getParam('limit'))? $this->request->getParam('limit') : 10;

        $tickets->setPageSize($pageSize);
        $tickets->setCurPage($page);
        $ticketResults = [];

        foreach($tickets as $item) {
            $itemData = $item->getData();
            if ($itemData['image_path']) {
                $itemData['image_path'] = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'customer' . $itemData['image_path'];
            }

            $ticketResults[] = [
                'ticket_form_id' => $itemData['ticket_form_id'],
                'topic_id' => $itemData['topic_id'],
                'name' => $itemData['name'],
                'description' => $itemData['description'],
                'answer' => $itemData['answer'],
                'status' => TicketForm::STATUS_LABEL[$itemData['status']],
                'created_at' => $itemData['created_at'],
                'updated_at' => $itemData['updated_at'],
                'image_path' => $itemData['image_path'],
            ];
        }

        $data = [
            'status' => ResponseConstraint::HTTP_OK,
            'data' => [
                'items' => $ticketResults,
                'total' => $total,
                'page' => $tickets->getCurPage(),
                'limit' =>$tickets->getPageSize()
            ]
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function listTopic($customerId)
    {
        $topics = $this->topicCollectionFactory->create();
        $total = $topics->count();
        $page = ($this->request->getParam('p'))? $this->request->getParam('p') : 1;
        $pageSize = ($this->request->getParam('limit'))? $this->request->getParam('limit') : 10;

        $topics->setPageSize($pageSize);
        $topics->setCurPage($page);
        $ticketResults = [];


        foreach($topics as $item) {
            $itemData = $item->getData();

            $ticketResults[] = [
                'topic_id' => $itemData['topic_id'],
                'name' => $itemData['name'],
                'description' => $itemData['description'],
            ];
        }

        $data = [
            'status' => ResponseConstraint::HTTP_OK,
            'data' => [
                'items' => $ticketResults,
                'total' => $total,
                'page' => $topics->getCurPage(),
                'limit' =>$topics->getPageSize()
            ]
        ];

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function create($customerId)
    {
        $params = $this->request->getBodyParams();
        $newTicket = $this->ticketFormModel->setData([
            'topic_id' => $params['topic_id'],
            'name' => $params['name'],
            'description' => $params['description'],
            'status' => TicketForm::OPEN_STATUS,
            'customer_id' => $customerId,
            'created_at' => date("Y-m-d H:i:s")
        ]);

        $newTicket->save();

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode([
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $newTicket->getData()
            ]))
            ->sendResponse();
    }
    /**
     * {@inheritdoc}
     */
    public function uploadImageTicket(\Magento\Framework\Api\Data\ImageContentInterface $image, $customerId, $ticketId)
    {
        $ticketForm = $this->ticketFormCollectionFactory->create()
            ->addFieldToFilter('customer_id', $customerId)
            ->addFieldToFilter('ticket_form_id', $ticketId)
            ->getFirstItem()->toArray();

        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'data' => []
        ];

        if (!count($ticketForm)) {
            throw new LocalizedException(__('Ticket Form Not Found !'));
        }

        $imgData = $image->getBase64EncodedData();
        $imgData = str_replace(' ', '+', $imgData);
        $imgData = substr($imgData, strpos($imgData, ",") + 1);
        $image->setBase64EncodedData($imgData);
        $decodedImage = base64_decode($imgData);
        $imageProperties = getimagesizefromstring($decodedImage);
        if (!$imageProperties) {
            throw new LocalizedException(__('Unable to get properties from image.'));
        }

        if ($this->imageContentValidator->isValid($image)) {
            $mediaDirWrite = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $directory = $mediaDirWrite->getAbsolutePath('customer/customer_sway/images');
            $fileName = $image->getName();
            $ext = pathinfo($fileName, PATHINFO_EXTENSION);
            if (!in_array(strtolower($ext), ['jpg', 'jpeg', 'svg', 'png'])) {
                throw new LocalizedException(__("Disallowed file type."));
            }
            $fileName = $customerId . '.' . $ext;
            $image->setName($fileName);
            $path = Uploader::getDispersionPath($image->getName());
            $mediaDirWrite->create($directory . $path);
            $imagePath = $path . '/' . $image->getName();
            $fileAbsolutePath = $directory . $imagePath;
            $mediaDirWrite->getDriver()->filePutContents($fileAbsolutePath, $decodedImage);
            $ticketForm = $this->ticketFormModel->setData([
                'ticket_form_id' => $ticketId,
                'image_path' => '/customer_sway/images' . $imagePath,
                'updated_at' => date("Y-m-d H:i:s")
            ]);

            $ticketForm->save();

            $ticketForm = $this->ticketFormCollectionFactory->create()
                ->addFieldToFilter('customer_id', $customerId)
                ->addFieldToFilter('ticket_form_id', $ticketId)
                ->getFirstItem()->toArray();

            $ticketResults = [
                'ticket_form_id' => $ticketForm['ticket_form_id'],
                'name' => $ticketForm['name'],
                'description' => $ticketForm['description'],
                'answer' => $ticketForm['answer'],
                'status' => TicketForm::STATUS_LABEL[$ticketForm['status']],
                'created_at' => $ticketForm['created_at'],
                'updated_at' => $ticketForm['updated_at'],
                'image_path' => $ticketForm['image_path'] ? $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'customer' . $ticketForm['image_path'] : null,
            ];

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $ticketResults
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function updateTicket($customerId, $ticketId)
    {
        $ticketForm = $this->ticketFormCollectionFactory->create()
            ->addFieldToFilter('customer_id', $customerId)
            ->addFieldToFilter('ticket_form_id', $ticketId)
            ->getFirstItem();
        $params = $this->request->getBodyParams();

        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'data' => []
        ];

        if($ticketForm) {
            $ticketFormFactory = $this->ticketFormModel->load($ticketId);
            $ticketFormFactory->setData('name', $params['name'])
                ->setData('description', $params['description'])
                ->setData('topic_id', $params['topic_id']);

            $ticketFormFactory->save();

            $ticketResults = [
                'ticket_form_id' => $ticketForm['ticket_form_id'],
                'name' => $ticketForm['name'],
                'description' => $ticketForm['description'],
                'answer' => $ticketForm['answer'],
                'status' => TicketForm::STATUS_LABEL[$ticketForm['status']],
                'created_at' => $ticketForm['created_at'],
                'updated_at' => $ticketForm['updated_at'],
                'image_path' => $ticketForm['image_path'] ? $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . 'customer' . $ticketForm['image_path'] : null,
            ];

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => $ticketResults
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function answer($ticketId)
    {
        $params = $this->request->getBodyParams();
        $updatedTicket = $this->ticketFormModel->load($ticketId);

        $updatedTicket->setAnswer($params['answer']);
        $updatedTicket->setStatus(TicketForm::PROCESSING_STATUS);
        $updatedTicket->setUpdatedAt(date("Y-m-d H:i:s"));
        $updatedTicket->save();

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode([
                'status' => ResponseConstraint::HTTP_OK,
                'success' => true
            ]))
            ->sendResponse();
    }

    /**
     * {@inheritdoc}
     */
    public function close($ticketId)
    {
        $updatedTicket = $this->ticketFormModel->load($ticketId);
        $data = [
            'status' => Exception::HTTP_NOT_FOUND,
            'data' => 'Ticket Id Not Found'
        ];

        if($updatedTicket) {
            $updatedTicket->delete();

            $data = [
                'status' => ResponseConstraint::HTTP_OK,
                'data' => 'Delete success'
            ];
        }

        return $this->response->setHeader('Content-Type', 'application/json', true)
            ->setBody(json_encode($data))
            ->sendResponse();
    }
}
