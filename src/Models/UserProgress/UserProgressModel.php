<?php
namespace app\src\Models\UserProgress;

trait UserProgressTrait {
    private ?int $ID = NULL;
    private ?int $userId = NULL;
    private ?int $courseId = NULL;
    private ?int $moduleId = NULL;
    private ?string $moduleStatus = NULL;
    private ?string $dateOfHomerworkAccept = NULL;
    private ?string $dateOfStart = NULL;

    public function getId (): ?int {
        return $this->ID ? $this->ID : NULL;
    }

    public function getUserId (): ?int {
        return $this->userId ? $this->userId : NULL;
    }

    public function getCourseId (): ?int {
        return $this->courseId ? $this->courseId : NULL;
    }

    public function getModuleId (): ?int {
        return $this->moduleId ? $this->moduleId : NULL;
    }

    public function getModuleStatus (): ?string {
        return $this->moduleStatus ? $this->moduleStatus : NULL;
    }

    public function getDateOfHomeworkAccept (): ?string {
        return $this->dateOfHomerworkAccept ? $this->dateOfHomerworkAccept : NULL;
    }

    public function getDateOfStart (): ?string {
        return $this->dateOfStart ? $this->dateOfStart : NULL;
    }
}

class UserProgressModel {
    use UserProgressTrait;
    
    public function __construct(UserProgressBuilder $builder) {
        $this->ID = $builder->getId();
        $this->userId = $builder->getUserId();
        $this->courseId = $builder->getCourseId();
        $this->moduleId = $builder->getModuleId();
        $this->moduleStatus = $builder->getModuleStatus();
        $this->dateOfHomerworkAccept = $builder->getDateOfHomeworkAccept();
        $this->dateOfStart = $builder->getDateOfStart();
    }

    public static function builder (): UserProgressBuilder {
        return new UserProgressBuilder();
    }
}

class UserProgressBuilder {
    use UserProgressTrait;

    /* Setters */
    public function setId (?int $ID): self {
        $this->ID = $ID;
        return $this;
    }

    public function setUserId (?int $userId): self {
        $this->userId = $userId;
        return $this;
    }

    public function setCourseId (?int $courseId): self {
        $this->courseId = $courseId;
        return $this;
    }

    public function setModuleId (?int $moduleId): self {
        $this->moduleId = $moduleId;
        return $this;
    }

    public function setModuleStatus (?string $moduleStatus): self {
        $this->moduleStatus = $moduleStatus;
        return $this;
    }

    public function setDateOfHomeworkAccept (?string $dateOfHomerworkAccept): self {
        $this->dateOfHomerworkAccept = $dateOfHomerworkAccept;
        return $this;
    }

    public function setDateOfStart (?string $dateOfStart): self {
        $this->dateOfStart = $dateOfStart;
        return $this;
    }

    /**
     * Возвращает экзмепляр заполненной модели
     */
    public function build (): UserProgressModel {
        return new UserProgressModel($this);
    }
}
?>