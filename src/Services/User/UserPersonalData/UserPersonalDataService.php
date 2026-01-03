<?php
namespace app\src\Services\User\UserPersonalData;

use \app\src\Repositories\UserPersonalData\Interfaces\IUserPersonalDataRepository;
use \app\src\Models\UserPersonalData\UserPersonalData;

class UserPersonalDataService {
    public function __construct (
        private IUserPersonalDataRepository $personalDataRepository
    ) {}

    public function get (int $userId): UserPersonalData {
        return $this->personalDataRepository->get($userId);
    }

    public function update (array $params): void {
        $userPersonalDataBuilder = UserPersonalData::builder();

        if (isset($params['userId']) && !empty($params['userId'])) {
            $userPersonalDataBuilder->setUserId($params['userId']);
        }

        if (isset($params['firstName']) && !empty($params['firstName'])) {
            $userPersonalDataBuilder->setFirstName($params['firstName']);
        }

        if (isset($params['lastName']) && !empty($params['lastName'])) {
            $userPersonalDataBuilder->setLastName($params['lastName']);
        }

        if (isset($params['surname']) && !empty($params['surname'])) {
            $userPersonalDataBuilder->setSurname($params['surname']);
        }

        if (isset($params['sex']) && !empty($params['sex'])) {
            $userPersonalDataBuilder->setSex($params['sex']);
        }

        if (isset($params['birthday']) && !empty($params['birthday'])) {
            $birthday = date('d.m.Y', strtotime($params['birthday']));
            $userPersonalDataBuilder->setBirthday($birthday);
        }

        if (isset($params['phone']) && !empty($params['phone'])) {
            $userPersonalDataBuilder->setPhone($params['phone']);
        }

        if (isset($params['email']) && !empty($params['email'])) {
            $userPersonalDataBuilder->setEmail($params['email']);
        }

        $userPersonalDataModel = $userPersonalDataBuilder->build();

        ob_start();
            var_dump($userPersonalDataModel);
            $res = ob_get_clean();
            error_log('MODEL: ' . $res);

        $this->personalDataRepository->update($userPersonalDataModel);
    }
}
?>