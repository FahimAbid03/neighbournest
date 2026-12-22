<?php
class RegisterValidation
{
    public function check($input)
    {
        $errors = [];
        $name = $input["name"] ?? "";
        $email = $input["email"] ?? "";
        $building = $input["building"] ?? "";
        $password = $input["password"] ?? "";
        if (!is_string($password)) {
            $errors["password"] = "Invalid input.";
            $password = "";
        }
        $confirm = $input["confirm"] ?? "";
        if (!is_string($confirm)) {
            $errors["confirm"] = "Invalid input.";
            $confirm = "";
        }

        if ($name === "") {
            $errors["name"] = "This field is required.";
        } elseif (!preg_match('/^.{3,}$/us', $name)) {
            $errors["name"] = "Enter at least 3 characters.";
        }
        if ($email === "") {
            $errors["email"] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Enter a valid email address.";
        }
        if ($building === "") {
            $errors["building"] = "This field is required.";
        } elseif (!preg_match('/^.{2,}$/us', $building)) {
            $errors["building"] = "Enter at least 2 characters.";
        }
        if (trim($password) === "") {
            $errors["password"] = "Password is required.";
        } elseif (!preg_match('/^.{8,}$/us', $password)) {
            $errors["password"] = "Password must be at least 8 characters.";
        }
        if ($confirm === "" || $confirm !== $password) {
            $errors["confirm"] = "Enter the same password again.";
        }

        return $errors;
    }
}
