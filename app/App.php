<?php

declare(strict_types = 1);

// Your Code

$path_to_csv = "../transaction_files/sample_1.csv";
$csv_arr = [];
$total = 0;

$file = fopen($path_to_csv, "r");
while (($line = fgetcsv($file)) !== false) {
    $csv_arr[] = $line;
}
fclose($file);

function reduceNet($num1, $income) {
    $amount = str_replace(["$", ","], "", $income[3]);
    return $num1 + (float) $amount;
}

function reduceIncome($total, $transaction){
    $amount = str_replace(["$", ","], "", $transaction[3]);
    if ($amount > 0) {
        $total += (float) $amount;
    }
    return $total;

}

function reduceExpense($total, $transaction){
    $amount = str_replace(["$", ","], "", $transaction[3]);
    if ($amount < 0) {
        $total += (float) $amount;
    }
    return $total;

}



$total_income = array_reduce($csv_arr,"reduceIncome", 0);
$total_expense = array_reduce($csv_arr,"reduceExpense", 0);
$total_net = array_reduce($csv_arr, "reduceNet", 0);





require("../views/transactions.php");

