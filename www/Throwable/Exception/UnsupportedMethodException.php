<?php 

Class UnsupportedMethodException extends Exception {
    public function __construct($message) {
        parent::__construct(
            "[UNSUPPORTED METHOD] - $message \n",
            405
        );
    }
}