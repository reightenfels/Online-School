<?php
namespace app\src\Models\HomeworkNotification;

trait HomeworkNotificationTrait {
    private ?int $ID = NULL;
    private ?int $homeworkId = NULL;

    public function getId (): ?int {
        return $this->ID;
    }

    public function getHomeworkId (): ?int {
        return $this->homeworkId;
    }
}

class HomeworkNotificationModel {
    use HomeworkNotificationTrait;

    public function __construct (HomeworkNotificationBuilder $builder) {
        $this->ID = $builder->getId();
        $this->homeworkId = $builer->getHomeworkId();
    }

    public static function builder (): HomeworkNotificationBuilder {
        return new HomeworkNotificationBuilder();
    }
}

class HomeworkNotificationBuilder {
    use HomeworkNotificationTrait;

    public function setId (?int $ID): self {
        $this->ID = $ID;
        return $this;
    }

    public function setHomeworkId (?int $homeworkId): self {
        $this->homeworkId = $homeworkId;
        return $this;
    }

    public function build (): HomeworkNotificationModel {
        return new HomeworkNotificationModel($this);
    }
}
?>