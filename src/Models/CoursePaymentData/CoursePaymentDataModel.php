<?php
namespace app\src\Models\CoursePaymentData;

trait CoursePaymentDataTrait {
    private ?int $ID = NULL;
    private ?string $orderId = NULL;
    private ?int $userId = NULL;
    private ?int $courseId = NULL;

    public function getId (): ?int {
        return $this->ID;
    }

    public function getOrderId (): ?string {
        return $this->orderId;
    }

    public function getUserId (): ?int {
        return $this->userId;
    }

    public function getCourseId (): ?int {
        return $this->courseId;
    }
}

class CoursePaymentDataModel {
    use CoursePaymentDataTrait;

    public function __construct (CoursePaymentDataBuilder $builder) {
        $this->ID = $builder->getId();
        $this->orderId = $builder->getOrderId();
        $this->userId = $builder->getUserId();
        $this->courseId = $builder->getCourseId();
    }

    public static function builder (): CoursePaymentDataBuilder {
        return new CoursePaymentDataBuilder();
    }
}

class CoursePaymentDataBuilder {
    use CoursePaymentDataTrait;

    public function setId (?int $ID): self {
        $this->ID = $ID;
        return $this;
    }

    public function setOrderId (?string $orderId): self {
        $this->orderId = $orderId;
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

    public function build (): CoursePaymentDataModel {
        return new CoursePaymentDataModel($this);
    }
}
?>