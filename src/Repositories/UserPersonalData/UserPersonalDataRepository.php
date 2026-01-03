<?php
namespace app\src\Repositories\UserPersonalData;

use \app\src\Repositories\UserPersonalData\Interfaces\IUserPersonalDataRepository;
use \app\src\Models\UserPersonalData\UserPersonalData;

class UserPersonalDataRepository implements IUserPersonalDataRepository {
    public function get (int $userId): UserPersonalData {
        $userPersonalDataBuilder = UserPersonalData::builder();

        $userPersonalDataBuilder->setUserId($userId);

        if (get_field('imya', 'user_' . $userId)) {
            $userPersonalDataBuilder->setFirstName(get_field('imya', 'user_' . $userId));
        }

        if (get_field('familiya', 'user_' . $userId)) {
            $userPersonalDataBuilder->setLastName(get_field('familiya', 'user_' . $userId));
        }

        if (get_field('otchestvo', 'user_' . $userId)) {
            $userPersonalDataBuilder->setSurname(get_field('otchestvo', 'user_' . $userId));
        }

        if (get_field('pol', 'user_' . $userId)) {
            $userPersonalDataBuilder->setSex(get_field('pol', 'user_' . $userId));
        }

        if (get_field('data_rozhdeniya', 'user_' . $userId)) {
            $userPersonalDataBuilder->setBirthday(get_field('data_rozhdeniya', 'user_' . $userId));
        }

        if (get_field('telefon', 'user_' . $userId)) {
            $userPersonalDataBuilder->setPhone(get_field('telefon', 'user_' . $userId));
        }

        $userPersonalDataBuilder->setEmail(get_user_by('id', get_current_user_id(  ))->user_email);

        return $userPersonalDataBuilder->build();
    }

    public function update (UserPersonalData $userPersonalData): void {
        $userId = $userPersonalData->getUserId();

        if ($userPersonalData->getFirstName()) {
            update_field('imya', $userPersonalData->getFirstName(), 'user_' . $userId);
        }

        if ($userPersonalData->getLastName()) {
            update_field('familiya', $userPersonalData->getLastName(), 'user_' . $userId);
        }

        if ($userPersonalData->getSurname()) {
            update_field('otchestvo', $userPersonalData->getSurname(), 'user_' . $userId);
        }

        if ($userPersonalData->getSex()) {
            update_field('pol', $userPersonalData->getSex(), 'user_' . $userId);
        }

        if ($userPersonalData->getBirthday()) {
            update_field('data_rozhdeniya', $userPersonalData->getBirthday(), 'user_' . $userId);
        }

        if ($userPersonalData->getPhone()) {
            update_field('telefon', $userPersonalData->getPhone(), 'user_' . $userId);
        }

        if ($userPersonalData->getEmail()) {
            wp_update_user([
                'user_email' => $userPersonalData->getEmail()
            ]);
        }
    }
}
?>