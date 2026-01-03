<?php
namespace app\src\Repositories\UserDocuments;

use app\src\Repositories\UserDocuments\Interfaces\IUserDocumentsRepository;
use \app\src\Models\UserDocument\UserDocument;

class UserDocumentsRepository implements IUserDocumentsRepository {
    public function getAllDocsAcf (int $userId): ?array {
        return get_field('dokumenty', 'user_' . $userId);
    }

    public function getAllDocuments (int $userId): ?array {
        $documentsAcf = $this->getAllDocsAcf($userId);

        if (!$documentsAcf) {
            return NULL;
        }

        $documents = array();

        foreach ($documentsAcf as $doc) {
            $document = UserDocument::builder()
                        ->setFileId($doc['fajl'])
                        ->setStatus($doc['status'])
                        ->setModeratorComment($doc['kommentarij_moderatora'])
                        ->build();
                    
            $documents[] = $document;
        }

        return $documents;
    }

    public function getAllDocumentsTypesIds (int $userId): array {
        $acfList = $this->getAllDocsAcf($userId);

        $typesIds = array();

        foreach ($acfList as $docAcf) {
            $typesIds[] = $docAcf['tip_dokumenta'];
        }

        return $typesIds;
    }

    public function getAllDocumentsAcceptedTypesIds (int $userId): array {
        $acfList = $this->getAllDocsAcf($userId);

        $typesIds = array();

        foreach ($acfList as $docAcf) {
            if ($docAcf['status'] == 'accepted') {
                $typesIds[] = $docAcf['tip_dokumenta'];
            }
        }

        return $typesIds;
    }

    public function delete (int $fileId, int $userId): void {
        $docsAcf = $this->getAllDocsAcf($userId);

        $newDocsAcf = array();

        foreach ($docsAcf as $key => $doc) {
            if ($doc['fajl'] != $fileId) {
                $newDocsAcf[] = $doc;
            }
        }

        update_field('dokumenty', $newDocsAcf, 'user_' . $userId);
    }

    public function append (UserDocument $document, int $userId): void {
        $docsAcf = $this->getAllDocsAcf($userId);

        $docsAcf[] = [
            'fajl' => $document->getFileId(),
            'status' => 'waiting_check',
            'kommentarij_moderatora' => $document->getModeratorComment()
        ];

        update_field('dokumenty', $docsAcf, 'user_' . $userId);
    }


}
?>