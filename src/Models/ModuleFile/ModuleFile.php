<?php
namespace app\src\Models\ModuleFile;

trait ModuleFileTrait {
    private ?int $fileId = NULL;
    private ?string $fileTitle = NULL;

    public function getFileId (): ?int {
        return $this->fileId;
    }

    public function getFileTitle (): ?string {
        return $this->fileTitle;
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

    public function getFileSizeKb(): ?int {
        if (!isset($this->fileId)) {
            return NULL;
        }

        $attachedFile = \get_attached_file($this->fileId);

        return floor(\wp_filesize($attachedFile) / 1024);
    }
}

class ModuleFile {
    use ModuleFileTrait;

    public function __construct (ModuleFileBuilder $builder) {
        $this->fileId = $builder->getFileId();
        $this->fileTitle = $builder->getFileTitle();
    }

    public static function builder (): ModuleFileBuilder {
        return new ModuleFileBuilder();
    }
}

class ModuleFileBuilder {
    use ModuleFileTrait;

    public function setFileId (?int $fileId): self {
        $this->fileId = $fileId;
        return $this;
    }

    public function setFileTitle (?string $fileTitle): self {
        $this->fileTitle = $fileTitle;
        return $this;
    }

    public function build (): ModuleFile {
        return new ModuleFile($this);
    }
}
?>