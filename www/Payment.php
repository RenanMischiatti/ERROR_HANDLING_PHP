<?php

Class Payment {

    public function __construct(
        public $type
    ) {}


    public function processPayment(User $fromUser, User $toUser, int $amount) 
    {
        $supportedMethods = ['pix', 'credit_card', 'boleto'];
        if (!in_array($this->type, $supportedMethods)) {
            throw new UnsupportedMethodException("Payment method '{$this->type}' is not supported.");
        }

        $fromUser->debit($amount);
        $toUser->credit($amount);

        return true;
    }
}