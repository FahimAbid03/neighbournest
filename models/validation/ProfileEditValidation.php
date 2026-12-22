<?php
class ProfileEditValidation
{
    public function check($input)
    {
        $errors = [];
        $name = $input["name"] ?? "";
        $email = $input["email"] ?? "";
        $building = $input["building"] ?? "";
        $currentPassword = $input["currentPassword"] ?? "";
        if (!is_string($currentPassword)) {
            $errors["currentPassword"] = "Invalid input.";
            $currentPassword = "";
        }
        $newPassword = $input["newPassword"] ?? "";
        if (!is_string($newPassword)) {
            $errors["newPassword"] = "Invalid input.";
            $newPassword = "";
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
        if ($currentPassword !== "" || $newPassword !== "" || $confirm !== "") {
            if (trim($currentPassword) === "") {
                $errors["currentPassword"] = "Enter your current password.";
            }
            if (trim($newPassword) === "") {
                $errors["newPassword"] = "Enter your new password.";
            } elseif (!preg_match('/^.{8,}$/us', $newPassword)) {
                $errors["newPassword"] = "Enter at least 8 characters.";
            }
            if ($confirm === "" || $confirm !== $newPassword) {
                $errors["confirm"] = "Enter the same new password again.";
            }
        }

        return $errors;
    }
}
