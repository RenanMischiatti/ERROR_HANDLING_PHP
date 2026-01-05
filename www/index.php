<?php 

require __DIR__ . '/Throwable/Exception/UnsupportedMethodException.php';
require __DIR__ . '/Throwable/Exception/InsufficientFundsException.php';
require __DIR__ . '/Payment.php';
require __DIR__ . '/User.php';

$user1 = new User('Renan', 1500);
$user2 = new User('Ana', 500);

try {
    $payment = new Payment('pix');
    $payment->processPayment(fromUser: $user1, toUser: $user2, amount: 1600);

    echo "Payment successful! \n";
    echo "{$user1->name} balance: {$user1->balance} \n";
    echo "{$user2->name} balance: {$user2->balance} \n";


} catch (InsufficientFundsException $th) {
    echo "[Sorry, payment could not be processed. \n";
    echo $th->getMessage();
} catch (UnsupportedMethodException $th) {
    echo "[Sorry, payment method is not supported. \n";
    echo $th->getMessage();
} catch (Exception $th) {
    // Some logs here
    echo "[GENERAL ERROR] - " . $th->getMessage();

    
} finally {
    echo "Thank you for using our payment system. \n";
}