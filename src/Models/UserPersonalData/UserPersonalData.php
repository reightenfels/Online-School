<?php
namespace app\src\Models\UserPersonalData;

trait UserPersonalDataTrait {
    private ?int $userId = NULL;
    private ?string $firstName = NULL;
    private ?string $lastName = NULL;
    private ?string $surname = NULL;
    private ?string $sex = NULL;
    private ?string $birthday = NULL;
    private ?string $phone = NULL;
    private ?string $email = NULL;

    public function getUserId (): ?int {
        return $this->userId;
    }

    public function getFirstName (): ?string {
        return $this->firstName;
    }

    public function getLastName (): ?string {
        return $this->lastName;
    }

    public function getSurname (): ?string {
        return $this->surname;
    }

    public function getSex (): ?string {
        return $this->sex;
    }

    public function getBirthday (): ?string {
        return $this->birthday;
    }

    public function getPhone (): ?string {
        return $this->phone;
    }

    public function getEmail (): ?string {
        return $this->email;
    }

}

class UserPersonalData {
    use UserPersonalDataTrait;

    public function __construct (UserPersonalDataBuilder $builder) {
        $this->userId = $builder->getUserId();
        $this->firstName = $builder->getFirstName();
        $this->lastName = $builder->getLastName();
        $this->surname = $builder->getSurname();
        $this->sex = $builder->getSex();
        $this->birthday = $builder->getBirthday();
        $this->phone = $builder->getPhone();
        $this->email = $builder->getEmail();
    }

    public static function builder (): UserPersonalDataBuilder {
        return new UserPersonalDataBuilder();
    }
}

class UserPersonalDataBuilder {
    use UserPersonalDataTrait;

    public function setUserId (?int $userId): self {
        $this->userId = $userId;
        return $this;
    }

    public function setFirstName (?string $firstName): self {
        $this->firstName = $firstName;
        return $this;
    }

    public function setLastName (?string $lastName): self {
        $this->lastName = $lastName;
        return $this;
    }

    public function setSurname (?string $surname): self {
        $this->surname = $surname;
        return $this;
    }

    public function setSex (?string $sex): self {
        $this->sex = $sex;
        return $this;
    }

    public function setBirthday (?string $birthday): self {
        $this->birthday = $birthday;
        return $this;
    }

    public function setPhone (?string $phone): self {
        $this->phone = $phone;
        return $this;
    }

    public function setEmail (?string $email): self {
        $this->email = $email;
        return $this;
    }

    public function build (): UserPersonalData {
        return new UserPersonalData($this);
    }
}
?>