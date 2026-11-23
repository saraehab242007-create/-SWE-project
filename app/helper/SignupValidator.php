<?php

class SignupValidator
{
    public static function isInputEmpty(
        string $full_name,
        string $age,
        string $tier,
        string $email,
        string $phone_number,
        string $password
    ): bool {

        foreach (
            [$full_name, $age, $tier, $email, $phone_number, $password]
            as $value
        ) {
            if (trim($value) === '') {
                return true;
            }
        }

        return false;
    }

    public static function isEmailInvalid(string $email): bool
    {
        return !filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function isPhoneInvalid(string $phone): bool
    {
        return !preg_match('/^\+20[0-9]{10}$/', $phone);
    }

    public static function isAgeInvalid(string $age): bool
    {
        return filter_var(
            $age,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 15,
                    'max_range' => 150
                ]
            ]
        ) === false;
    }

    public static function isTierInvalid(string $tier): bool
    {
        return filter_var(
            $tier,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                    'max_range' => 4
                ]
            ]
        ) === false;
    }

    public static function isPasswordWeak(string $password): bool
    {
        return strlen($password) < 8;
    }
}