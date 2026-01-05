<?php

Class InsufficientFundsException extends Exception {
    public function __construct($message) {


        parent::__construct(
            "[BALANCE ERROR] - $message \n",
            422
        );
    }
}