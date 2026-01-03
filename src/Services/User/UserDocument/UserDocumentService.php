<?php
namespace app\src\Services\User\UserDocument;

use \app\src\Repositories\UserDocuments\Interfaces\IUserDocumentsRepository;
use \app\src\Models\UserDocument\UserDocument;

class UserDocumentService {
    public function __construct (
        private IUserDocumentsRepository $documentRepository
    ) {}

    public function append (int $documentId, int $userId): void {
        $document = UserDocument::builder()
                    ->setFileId($documentId)
                    ->build();

        $this->documentRepository->append($document, $userId);
    }

    public function hasDocuments (int $userId): bool {
        $documents = $this->documentRepository->getAllDocuments($userId);

        if (!isset($documents) || empty($documents)) {
            return false;
        }

        return true;
    }

    public function documentsNotAccepted (int $userId): bool {
        $documents = $this->documentRepository->getAllDocuments($userId);

        if (!isset($documents) || empty($documents)) {
            return true;
        }

        foreach ($documents as $document) {
            if ($document->getStatus() == 'accepted') {
                return false;
            }
        }

        return true;
    }

    public function getAllDocumentsTypesIds (int $userId): array {
        return $this->documentRepository->getAllDocumentsTypesIds($userId);
    }

    public function getAllDocumentsAcceptedTypesIds (int $userId): array {
        return $this->documentRepository->getAllDocumentsAcceptedTypesIds($userId);
    }
}
?>