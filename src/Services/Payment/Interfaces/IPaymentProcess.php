<?php
namespace app\src\Services\Payment\Interfaces;

interface IPaymentProcess {
    public function initPaymentProcess(array $params): array;
}
?>