<?php

namespace App\Helpers;

class QrTokenHelper
{
    private static function getSecret(): string
    {
        return 'BKPSDM_BANJARNEGARA_QR_SECRET_KEY_2026';
    }

    public static function generateToken(?int $timeWindow = null, int $interval = 300): string
    {
        if ($interval <= 0) {
            $interval = 300;
        }

        if ($timeWindow === null) {
            $timeWindow = (int) floor(time() / $interval);
        }

        return substr(hash_hmac('sha256', "QR_TAMU_{$interval}_{$timeWindow}", self::getSecret()), 0, 16);
    }

    public static function isValidToken(?string $token, int $interval = 300, bool $isSubmission = false): bool
    {
        if (empty($token)) {
            return false;
        }

        if ($interval <= 0) {
            $interval = 300;
        }

        // Limit grace period to exactly 15 minutes (900 seconds) for submissions, 5 minutes (300 seconds) for page load
        $maxSeconds = $isSubmission ? 900 : 300;

        $intervalsToTry = array_unique([$interval, 300, 180, 60, 600, 900, 1800]);

        foreach ($intervalsToTry as $int) {
            $currentWindow = (int) floor(time() / $int);
            $maxWindowsBack = (int) ceil($maxSeconds / $int);

            for ($i = 0; $i <= $maxWindowsBack; $i++) {
                $validToken = self::generateToken($currentWindow - $i, $int);
                if (hash_equals($validToken, $token)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function getSecondsRemaining(int $interval = 300): int
    {
        if ($interval <= 0) {
            $interval = 300;
        }
        return $interval - (time() % $interval);
    }
}
