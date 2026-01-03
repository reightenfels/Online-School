<?php
namespace app\src\Models\Homework;

trait HomeworkTrait {
    private ?int $ID = NULL;
    private ?int $fileId = NULL;
    private ?int $studentProgressId = NULL;
    private ?string $status = NULL;
    private ?string $teacherComment = NULL;
    private ?string $createdAt = NULL;

    public function getId (): ?int {
        return $this->ID ? $this->ID : NULL;
    }

    public function getFileId (): ?int {
        return $this->fileId ? $this->fileId : NULL;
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

    public function getStatusIconUrl(): ?string {
        if (!isset($this->status)) {
            return NULL;
        }

        $homeworkStatusConfig = new \app\src\Config\Homework\HomeworkStatusConfig();

        return $homeworkStatusConfig->getIconUrlByStatus($this->status);
    }

    public function getStudentProgressId (): ?int {
        return $this->studentProgressId ? $this->studentProgressId : NULL;
    }

    public function getStatus (): ?string {
        return $this->status ? $this->status : NULL;
    }

    public function getTeacherComment (): ?string {
        return $this->teacherComment ? $this->teacherComment : NULL;
    }

    public function getCreatedAt (): ?string {
        return $this->createdAt ? $this->createdAt : NULL;
    }
}

class HomeworkModel {
    use HomeworkTrait;

    public function __construct(HomeworkBuilder $builder) {
        $this->ID = $builder->getID();
        $this->fileId = $builder->getFileId();
        $this->studentProgressId = $builder->getstudentProgressId();
        $this->status = $builder->getStatus();
        $this->teacherComment = $builder->getTeacherComment();
        $this->createdAt = $builder->getCreatedAt();
    }

    public static function builder (): HomeworkBuilder {
        return new HomeworkBuilder();
    }
}

class HomeworkBuilder {
    use HomeworkTrait;

    /* Setters */
    public function setId (?int $ID): self {
        $this->ID = $ID;
        return $this;
    }

    public function setFileId (?int $fileId): self {
        $this->fileId = $fileId;
        return $this;
    }

    public function setStudentProgressId (?int $studentProgressId): self {
        $this->studentProgressId = $studentProgressId;
        return $this;
    }

    public function setStatus (?string $status): self {
        $this->status = $status;
        return $this;
    }

    public function setTeacherComment (?string $teacherComment): self {
        $this->teacherComment = $teacherComment;
        return $this;
    }

    public function setCreatedAt (?string $createdAt): self {
        $this->createdAt = $createdAt;
        return $this;
    }

    /**
     * Возвращает экзмепляр заполненной модели
     */
    public function build (): HomeworkModel {
        return new HomeworkModel($this);
    }
}
?>