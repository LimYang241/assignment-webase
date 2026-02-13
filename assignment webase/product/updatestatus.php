<?php
include '../base.php';
auth('Admin');

if (is_post()) {
    $item_id = req('item_id');
    $status  = req('status');
    $stm = $_db->prepare('UPDATE item SET status = ? WHERE item_id = ?');
    $stm->execute([$status, $item_id]);
}

redirect('list.php');
