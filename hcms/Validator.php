
<?php
class Validator {

    public static function required($value) {
        return isset($value) && trim($value) !== '';

    }

    public static function minLength($value, $min) {
        return self::required($value) && mb_strlen(trim($value)) >= $min;
    }

    public static function isDate($value) {
        if (!self::required($value)) return false;
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d && $d->format('Y-m-d') === $value;
    }


    public static function isPhone($value) {
        if (!self::required($value)) return false;
        return preg_match('/^[0-9+\-\s]{6,20}$/', $value) === 1;
    }
}
?>