<?php
namespace app\src\Repositories\UserDocuments\Interfaces;

use \app\src\Models\UserDocument\UserDocument;

interface IUserDocumentsRepository {
    function getAllDocuments (int $userId): ?array;
    function getAllDocumentsTypesIds (int $userId): array;
    function getAllDocumentsAcceptedTypesIds (int $userId): array;
    function delete (int $fileId, int $userId): void;
    public function append (UserDocument $document, int $userId): void;
}
?>