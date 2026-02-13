<?php
//detail
include '../base.php';

if (is_post()){
    $id =req('id');
    $unit =req('unit');

    if($_user->role == 'Admin'){
        $stm = $_db->prepare('UPDATE item SET status = ? WHERE item_id = ?');
        $stm->execute([$unit, $id]);
        temp('info', 'Status updated successfully');
    }else{
        update_cart($id, $unit);
        temp('info', 'Cart updated successfully');
    }
    redirect();
}

$id = req('id');
$stm = $_db->prepare('SELECT * FROM item WHERE item_id = ?');
$stm->execute([$id]);
$p = $stm->fetch();
if(!$p) redirect('/product/list.php');

$_title = 'Product | Detail';
include '../head.php';
?>

<p> <img id="photo" src="/image/ <?=  $p->photo ?> "> </p>

<table class="table detail">
    <table class="table detail">
    <tr>
        <th>Id</th>
        <td><?= $p->item_id ?></td>
    </tr>
    <tr>
        <th>Name</th>
        <td><?= $p->item_name ?></td>
    </tr>
    <tr>
        <th>Price</th>
        <td>RM <?= $p->item_price ?></td>
    </tr>
    <tr>
        <th><?= $_user->role == 'Admin' ? 'Status' : 'Unit' ?></th>
        <td>
            <?php
            $cart = get_cart();
            $unit = $cart[$p->item_id] ?? 0;
            ?>
            <?php if ($_user->role == 'Admin' || ($p->status == 'Available' && $can_access)): ?>
                <form method="post">
                    <?= html_hidden('id', $p->item_id) ?>
                    <?php if ($_user->role == 'Admin'): ?>
                        <select name="unit" onchange="this.form.submit()">
                            <option value="Available" <?= $p->status == 'Available' ? 'selected' : '' ?>>Available</option>
                            <option value="Unavailable" <?= $p->status == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                        </select>
                    <?php else: ?>
                        <select name="unit" onchange="this.form.submit()">
                            <?php foreach ($_units as $k => $v): ?>
                                <option value="<?= $k ?>" <?= $unit == $k ? 'selected' : '' ?>><?= $v ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= $unit ? '✅' : '' ?>
                    <?php endif ?>
                </form>
            <?php else: ?>
                <div style="color: red;">
                    <?= !$can_access ? 'Requires ' . $item_rank . ' Rank' : 'Unavailable' ?>
                </div>
            <?php endif ?>
        </td>
    </tr>
</table>

<p> <button data-get="list.php">List</button> </p>

<script src="/js/cart.js"></script>
<?php include '../foot.php'; ?>