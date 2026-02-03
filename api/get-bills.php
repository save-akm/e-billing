<?php
require_once '../includes/config.php';

header('Content-Type: application/json');

$bills = [];

if (file_exists('../mock/bills.json')) {
    $json = file_get_contents('../mock/bills.json');
    $bills = json_decode($json, true) ?? [];
}

$search_billing = $_GET['search_billing'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$parseTimestamp = function ($dateStr) {

    if (!$dateStr)
        return false;

    $d = DateTime::createFromFormat('Y-m-d', $dateStr);
    if ($d)
        return $d->setTime(0, 0, 0)->getTimestamp();

    $d = DateTime::createFromFormat('d/m/Y', $dateStr);
    if ($d)
        return $d->setTime(0, 0, 0)->getTimestamp();

    return false;
};

$bills = array_filter($bills, function ($bill) use ($search_billing, $start_date, $end_date, $parseTimestamp) {

    $match_billing = true;
    $match_date = true;

    if ($search_billing) {
        $match_billing = stripos($bill['billing_no'], $search_billing) !== false;
    }

    if ($start_date || $end_date) {

        $billTs = $parseTimestamp($bill['billing_date']);
        $startTs = $start_date ? $parseTimestamp($start_date) : false;
        $endTs = $end_date ? $parseTimestamp($end_date) : false;

        if ($endTs)
            $endTs += 86399;

        if ($billTs !== false) {

            if ($startTs && $endTs) {
                $match_date = ($billTs >= $startTs && $billTs <= $endTs);
            } elseif ($startTs) {
                $match_date = ($billTs >= $startTs);
            } elseif ($endTs) {
                $match_date = ($billTs <= $endTs);
            }

        } else {
            $match_date = false;
        }
    }

    return $match_billing && $match_date;
});

echo json_encode(array_values($bills));
