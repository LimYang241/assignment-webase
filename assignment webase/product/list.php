<?php
include '../base.php';

if (is_post() && req('id') !== null && req('unit') !== null){
    $id = req('id');
    $unit = req('unit');
    update_cart($id, $unit);
    redirect();
}

$user_id = $_user->user_id;
$stmt = $_db->prepare("SELECT preff_type, pref_price FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user_pref = $stmt->fetch(PDO::FETCH_ASSOC);
$preff_type = $user_pref['preff_type'] ?? '';
$pref_price = $user_pref['pref_price'] ?? '';

$params = [];
$recSQL = "SELECT * FROM item WHERE 1";
if ($pref_type){
    $recSQL .= " AND item_type = :type";
    $params[] = $preff_type;
}

$stmt = $_db-> prepare($recSQL);
$stmt->execute($params);
$recommended = $stmt->fetchAll(PDO::FETCH_OBJ);

$type = $_GET['type'] ?? [];
$price = $GET['price'] ?? [];

$sql = "SELECT * FROM item WHERE 1";
$args = [];

if (!empty($type)) {
    $placeholders = implode(',', array_fill(0, count($type), '?'));
    $sql .= " AND item_type IN ($placeholders)";
    $args = array_merge($args, $type);
}

if (!empty($price)) {
    $priceConditions = [];
    if (in_array('low', $price)) {
        $priceConditions[] = 'item_price < 5';
    }
    if (in_array('mid', $price)) {
        $priceConditions[] = 'item_price >= 5 AND item_price < 7';
    }
    if (in_array('high', $price)) {
        $priceConditions[] = 'item_price >= 7';
    }
    $sql .= ' AND (' . implode(' OR ', $priceConditions) . ')';
}

$stmt = $_db->prepare($sql);
$stmt->execute($args);
$arr = $stmt->fetchAll();

$_title = 'Product | List';
include'../head.php';
?>
<div class="page-container">
    <div id="filters">
        <form method="get" class="filter-form">
            <div class="filter-group">
            <h3>Filter by Type</h3>
            <label><input type="checkbox" name="type[]" value="coffee" <?php if (in_array('coffee', $type)) echo 'checked'; ?>> Coffee</label><br>
            <label><input type="checkbox" name="type[]" value="tea" <?php if (in_array('tea', $type)) echo 'checked'; ?>> Tea</label><br>
            <label><input type="checkbox" name="type[]" value="pastry" <?php if (in_array('pastry', $type)) echo 'checked'; ?>> Pastry</label><br>
            </div>

            <div class="filter-group">
            <h3>Filter by Price</h3>
            <label><input type="checkbox" name="price[]" value="low" <?php if (in_array('low', $price)) echo 'checked'; ?>> Below $5</label><br>
            <label><input type="checkbox" name="price[]" value="mid" <?php if (in_array('mid', $price)) echo 'checked'; ?>> $5 - $7</label><br>
            <label><input type="checkbox" name="price[]" value="high" <?php if (in_array('high', $price)) echo 'checked'; ?>> Above $7</label><br>
            </div>

            <button type="submit">Apply Filters</button>
        </form>
    </div>
</div>

    <div class="products">
        <?php if ($_user && $_user->role === 'Member' && ($pref_type || $pref_price)): ?>
            <h3>Recommendations based on your saved preferences</h3>
            <div class="product-sections">
                <?php foreach ($recommended as $p): ?>
                    <?php
                    $cart = get_cart();
                    $id   = $p->item_id;
                    $unit = $cart[$id] ?? 0;
                    ?>
                    <div class="product">
                        <?php if (($p->status == 'Available' && $can_access) || $_user->role == 'Admin'): ?>
                            <form method="post">
                                <?= $unit ? '✅' : '' ?>
                                <?= html_hidden('id', $id) ?>
                                <?= html_select('unit', $_units, $unit) ?>
                            </form>
                        <?php endif ?>
                        <img src="/image/<?= $p->photo ?>" data-get="/product/detail.php?id=<?= $id ?>">
                        <div class="bottom"><?= $p->item_name ?> | RM <?= $p->item_price ?></div>
                    </div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <h3>All Products</h3>
        <div class="products">
            <?php foreach ($arr as $p): ?>
                <?php
                $cart = get_cart();
                $id   = $p->item_id;
                $unit = $cart[$id] ?? 0;
                ?>
                <div class="product">
                    <?php if (($p->status == 'Available' && $can_access) || $_user->role == 'Admin'): ?>
                        <form method="post">
                            <?= $unit ? '✅' : '' ?>
                            <?= html_hidden('id', $id) ?>
                            <?= html_select('unit', $_units, $unit) ?>
                    </form>
                    <?php endif ?>
                    <img src="/image/<?= $p->photo ?>" data-get="/product/detail.php?id=<?= $id ?>">
                    <div class="bottom"><?= $p->item_name ?> | RM <?= $p->item_price ?></div>
                    <?php if ($_user->role == 'Admin'): ?>
                        <form method="post" action="updatestatus.php" class="status-form">
                            <?= html_hidden('item_id', $id) ?>
                            <select name="status">
                                <option value="Available" <?= $p->status == 'Available' ? 'selected' : '' ?>>Available</option>
                                <option value="Unavailable" <?= $p->status == 'Unavailable' ? 'selected' : '' ?>>Unavailable</option>
                            </select>
                        </form>
                        <a href="editproduct.php?id=<?= $id ?>" class="edit-button">Edit</a>
                    <?php endif ?>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<script>
    $('select[name="unit"]').on('change', e => e.target.form.submit());

    $('form.status-form select').on('change', function () {
        if (confirm('Change status?')) {
            this.form.submit();
        } else {
            this.selectedIndex = [...this.options].findIndex(opt => opt.defaultSelected);
        }
    });
</script>