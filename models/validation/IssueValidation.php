<?php
class IssueValidation
{
    public function check($input)
    {
        $errors = [];
        $title = $input["title"] ?? "";
        $category = $input["category"] ?? "";
        $location = $input["location"] ?? "";
        $description = $input["description"] ?? "";

        if ($title === "") {
            $errors["title"] = "This field is required.";
        } elseif (!preg_match('/^.{4,}$/us', $title)) {
            $errors["title"] = "Enter at least 4 characters.";
        }
        if ($category === "") {
            $errors["category"] = "This field is required.";
        } elseif (!in_array($category, ["Lighting", "Water", "Waste", "Other"], true)) {
            $errors["category"] = "Please select a valid option.";
        }
        if ($location === "") {
            $errors["location"] = "This field is required.";
        } elseif (!preg_match('/^.{3,}$/us', $location)) {
            $errors["location"] = "Enter at least 3 characters.";
        }
        if ($description === "") {
            $errors["description"] = "This field is required.";
        } elseif (!preg_match('/^.{10,}$/us', $description)) {
            $errors["description"] = "Enter at least 10 characters.";
        }

        return $errors;
    }
}
