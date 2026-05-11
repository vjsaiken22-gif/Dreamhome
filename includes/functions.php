<?php

function formatPeso($amount){
    return "₱" . number_format($amount, 2);
}