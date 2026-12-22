<?php
class IssueUpdateValidation
{
    public function check($input)
    {
        $errors = [];
        $status = $input["status"] ?? "";
        $progress = $input["progress"] ?? "";

        if ($status === "") {
            $errors["status"] = "This field is required.";
        } elseif (!in_array($status, ["Open", "In progress", "Resolved"], true)) {
            $errors["status"] = "Please select a valid option.";
        }
        if ($progress === "") {
            $errors["progress"] = "This field is required.";
        } elseif (!preg_match('/^.{5,}$/us', $progress)) {
            $errors["progress"] = "Enter at least 5 characters.";
        }

        return $errors;
    }
}
