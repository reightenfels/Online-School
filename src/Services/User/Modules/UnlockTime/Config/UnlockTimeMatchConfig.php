<?php
namespace app\src\Services\Modules\UnlockTime\Config;

class UnlockTimeMatchConfig {
    public static function getDayWord($number) {
        $number = abs($number);
        $mod10 = $number % 10;
        $mod100 = $number % 100;

        if ($mod10 === 1 && $mod100 !== 11) {
            return 'день';
        } elseif (in_array($mod10, [2, 3, 4]) && !in_array($mod100, [12, 13, 14])) {
            return 'дня';
        } else {
            return 'дней';
        }
    }

    public static function getMatchDefault (string $unlockType, int $days): string {
        $daysString = $days . ' ' . self::getDayWord($days);

        return match ($unlockType) {
            'n_days_after_prev_opened' => 'Через ' . $daysString . ' после открытия предыдущего модуля',
            'n_days_after_prev_homework_accepted' => 'Через ' . $daysString . ' после выполнения ДЗ предыдущего модуля',
            'n_days_after_start_course' => 'Через ' . $daysString . ' после старта курса',
        };
    }

    public static function getDaysToUnlockString (int $days): string {
        $daysString = $days . ' ' . self::getDayWord($days);

        return 'Откроется через ' . $daysString;
    }
}
?>