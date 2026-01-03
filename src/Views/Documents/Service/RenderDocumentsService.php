<?php
namespace app\src\Views\Documents\Service;

use \app\src\Repositories\UserDocuments\Interfaces\IUserDocumentsRepository;
use \app\src\Config\UserDocument\UserDocumentConfig;

class RenderDocumentsService {
    public function __construct (
        private IUserDocumentsRepository $userDocumentsRepository
    ) {}

    public function includeDocumentCard (array $params): void {
        include (get_template_directory(  ) . '/app/src/Views/Documents/Templates/documentCardTemplate.php');
    }

    public function displayAllDocuments (int $userId): void {
        $documents = $this->userDocumentsRepository->getAllDocuments($userId);

        if ($documents) {
            $userDocumentConfig = new UserDocumentConfig();

            foreach ($documents as $document) {
                $status = $document->getStatus();

                $statusName = $userDocumentConfig->config[$status]['title'];
                $iconUrl = $userDocumentConfig->config[$status]['iconUrl'];

                $params = [
                    'documentId' => $document->getFileId(),
                    'documentUrl' => $document->getFileUrl(),
                    'statusIconUrl' => $iconUrl,
                    'status' => $statusName,
                    'comment' => $document->getModeratorComment()
                ];

                $this->includeDocumentCard($params);
            }
        }
    }
}
?>