<?php
namespace app\src\Repositories\UserPersonalData\Interfaces;

use \app\src\Models\UserPersonalData\UserPersonalData;

interface IUserPersonalDataRepository {
    function get (int $userId): UserPersonalData;
    function update (UserPersonalData $userPersonalData): void;
}
?>