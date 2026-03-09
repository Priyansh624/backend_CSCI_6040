<?php

$email = "oneemail@aum.edu";

class CustomException extends Exception
{
    public function errorMessage()
    {
        return "Custom Error: " . $this->getMessage();
    }
}

try {
    throw new CustomException("Something went wrong!");
} catch (CustomException $e) {
    echo $e->errorMessage();
}
