<?php
namespace app\src\Controllers;

use \app\src\Services\User\UserDocument\UserDocumentService;
use \app\src\Repositories\UserDocuments\UserDocumentsRepository;
use \app\src\Views\Documents\Service\RenderDocumentsService;

class UploadDocumentsController extends MainController {
    public function index (): void {
        $this->validate();

        $userId = sanitize_text_field( $_POST['userId'] );

        $documentId = $this->uploadDocument();

        $userDocumentService = new UserDocumentService(
            new UserDocumentsRepository()
        );

        $userDocumentService->append($documentId, $userId);

        $renderDocumentsService = new RenderDocumentsService(
            new UserDocumentsRepository()
        );

        ob_start();
        $renderDocumentsService->displayAllDocuments($userId);
        $documentsHtml = ob_get_clean();

        wp_send_json_success([
            'message' => 'Файл загружен успешно',
            'html' => $documentsHtml
        ], 200);
    }

    public function validate (): void {
        if (check_ajax_referer( 'upload_user_documents_nonce', 'nonce', false ) == false ) {
            $this->error('Доступ запрещен', 403);
        }        

        $this->checkParam('userId');

        $this->checkParam('document');
    }

    public function uploadDocument (): int {
        $documentId = media_handle_sideload($_FILES['document']);

        return $documentId;
    }
}
?>