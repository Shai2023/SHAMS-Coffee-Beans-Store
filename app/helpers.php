<?php
// Shared helper functions for the Orders / Payments / Shipments pages.
function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
function money($v) {
    return number_format((float)$v, 2) . ' SAR';
}
const PAYMENT_METHODS = ['Credit Card', 'Cash on Delivery', 'Bank Transfer'];
const PAYMENT_STATUSES = ['Pending', 'Paid'];
const SHIPMENT_STATUSES = ['Preparing', 'In Transit', 'Delivered'];
function options($list, $selected = '') {
    $out = '';
    foreach ($list as $item) {
        $sel = ($item === $selected) ? ' selected' : '';
        $out .= "<option value='" . e($item) . "'$sel>" . e($item) . "</option>";
    }
    return $out;
}
function order_total_sql($alias = 'o') {
    return "(SELECT COALESCE(SUM(oi.Quantity * oi.UnitPrice), 0) FROM OrderItems oi WHERE oi.OrderID = $alias.OrderID)";
}
