<?php
class InvalidEmailException extends Exception {
    public function errorMessage() {
        return "Error: " . $this->getMessage();
    }
}

?>
