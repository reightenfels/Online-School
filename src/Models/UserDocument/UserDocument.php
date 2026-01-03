<?php
namespace app\src\Models\UserDocument;

trait UserDocumentTrait {
    private ?int $fileId = NULL;
    private ?string $status = NULL;
    private ?string $moderatorComment = NULL;

    public function getFileId (): ?int {
        return $this->fileId;
    }

    public function getFileName(): ?string {
        if (!isset($this->fileId)) {
            return NULL;
        }

        $attachedFile = \get_attached_file($this->fileId);

        $pathInfo = pathinfo($attachedFile);
        
        return $pathInfo['filename'];
    }

    public function getFileUrl(): ?string {
        if (!isset($this->fileId)) {
            return NULL;
        }

        return \wp_get_attachment_url($this->fileId);
    }

    public function getFileType(): ?string {
        if (!isset($this->fileId)) {
            return NULL;
        }

        $attachedFile = \get_attached_file($this->fileId);

        $pathInfo = pathinfo($attachedFile);
        
        return $pathInfo['extension'];
    }


    public function getStatus (): ?string {
        return $this->status;
    }

    public function getModeratorComment (): ?string {
        return $this->moderatorComment;
    }
}

class UserDocument {
    use UserDocumentTrait;

    public function __construct (UserDocumentBuilder $builder) {
        $this->fileId = $builder->getFileId();
        $this->status = $builder->getStatus();
        $this->moderatorComment = $builder->getModeratorComment();
    }

    public static function builder (): UserDocumentBuilder {
        return new UserDocumentBuilder();
    }
}

class UserDocumentBuilder {
    use UserDocumentTrait;

    public function setFileId (?int $fileId): self {
        $this->fileId = $fileId;
        return $this;
    }

    public function setStatus (?string $status): self {
        $this->status = $status;
        return $this;
    }

    public function setModeratorComment (?string $moderatorComment): self {
        $this->moderatorComment = $moderatorComment;
        return $this;
    }

    public function build (): UserDocument {
        return new UserDocument($this);
    }
}
?>