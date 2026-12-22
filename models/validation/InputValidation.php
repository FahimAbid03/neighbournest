<?php
class InputValidation
{
    public function check($input)
    {
        $limits = ['name'=>100,'email'=>254,'building'=>120,'title'=>200,'details'=>200,'location'=>200];
        $errors = [];
        foreach ($input as $key => $value) {
            if (in_array($key,['password','currentPassword','newPassword','confirm'],true)) {
                if (strlen($value) > 72) $errors[$key] = 'Maximum 72 bytes for passwords.';
            } else {
                $limit = $limits[$key] ?? 10000;
                if (mb_strlen((string)$value,'UTF-8') > $limit) $errors[$key] = "Maximum $limit characters.";
            }
        }
        return $errors;
    }
}
