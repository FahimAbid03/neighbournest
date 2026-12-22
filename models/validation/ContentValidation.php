<?php
class ContentValidation
{
    public function check($input)
    {
        $errors = [];
        $title = $input["title"] ?? "";
        $details = $input["details"] ?? "";
        $location = $input["location"] ?? "";
        $description = $input["description"] ?? "";

        if ($title === "") {
            $errors["title"] = "This field is required.";
        } elseif (!preg_match('/^.{3,}$/us', $title)) {
            $errors["title"] = "Enter at least 3 characters.";
        }
        if ($details === "") {
            $errors["details"] = "This field is required.";
        } elseif (!preg_match('/^.{3,}$/us', $details)) {
            $errors["details"] = "Enter at least 3 characters.";
        }
        if ($location === "") {
            $errors["location"] = "This field is required.";
        } elseif (!preg_match('/^.{3,}$/us', $location)) {
            $errors["location"] = "Enter at least 3 characters.";
        }
        if ($description === "") {
            $errors["description"] = "This field is required.";
        } elseif (!preg_match('/^.{5,}$/us', $description)) {
            $errors["description"] = "Enter at least 5 characters.";
        }

        return $errors;
    }
}
