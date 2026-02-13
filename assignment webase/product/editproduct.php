<?php
include '../base.php';

if(is_post()){
    $name = req('name');
    $price = req('price');
    $type = req('type');
    $ranking = req('ranking');
    $photo = $_FILES['photo'] ?? null;
    $description = req('description');

    $_err = [];

    if ($name == '') {
        $_err['name'] = 'Name is required';
    }

    if ($price == '' || !is_numeric($price) || $price <= 0) {
        $_err['price'] = 'Price must be a positive number';
    }

    if (!in_array($type, ['BT', 'FT', 'IC'])) {
        $_err['type'] = 'Invalid type selected';
    }

if ($photo && $photo['error'] === UPLOAD_ERR_OK) {
        $validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($photo['tmp_name']);

    if (!in_array($fileType, $validTypes)) {
        $_err['photo'] = 'Invalid file type. Please upload a photo (JPEG, PNG, or GIF).';
    } else {
        $uploadDir = '../image/';
        $photoName = uniqid() . '-' . basename($photo['name']);
        $uploadPath = $uploadDir . $photoName;

        if (!move_uploaded_file($photo['tmp_name'], $uploadPath)) {
            $_err['photo'] = 'Failed to upload photo.';
        }
    }
    } else if ($photo && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
        $_err['photo'] = 'Invalid photo upload.';
    }

   if (!$_err) {
        $sql = 'UPDATE item SET item_name = ?, item_price = ?, item_type = ?, item_ranking = ?';
        $params = [$name, $price, $type, $ranking];

        if (isset($photoName)) {
            $sql .= ', photo = ?';
            $params[] = $photoName;
        }

        $sql .= ' WHERE item_id = ?';
        $params[] = $id;

        $_db->prepare($sql)->execute($params);

        temp('info', 'Product updated successfully');
        redirect('list.php');
    }
}
?>

<?php
$_title = 'Product | Edit';
include '../head.php';
?>
<h1>Edit Product</h1>
<p>Fill in the details below to edit the product.</p>
<form method="post" enctype="multipart/form-data">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($item_name ?? '') ?>" required>
    <div class="error"><?= $_err['name'] ?? '' ?></div>

    <label for="price">Price:</label>
    <input type="number" id="price" name="price" value="<?= htmlspecialchars($item_price ?? '') ?>" step="0.01" required>
    <div class="error"><?= $_err['price'] ?? '' ?></div>

    <label for="type">Type:</label>
    <select id="type" name="type">
        <option value="BT" <?= ($item_type ?? '') === 'BT' ? 'selected' : '' ?>>Bubble Tea</option>
        <option value="FT" <?= ($item_type ?? '') === 'FT' ? 'selected' : '' ?>>Fruit Tea</option>
        <option value="IC" <?= ($item_type ?? '') === 'IC' ? 'selected' : '' ?>>Ice Cream</option>
    </select>
    <div class="error"><?= $_err['type'] ?? '' ?></div>

    <label for="photo">Photo:</label>
    <div class="drop-area" id="drop-area">
        Drag & Drop Photo Here or Click to Upload
    </div>
    <input type="file" id="photo" name="photo" style="display: none;">
    <div class="error"><?= $_err['photo'] ?? '' ?></div>

    <img id="photo-preview" src="<?= isset($item_photo) ? '../image/' . htmlspecialchars($item_photo) : '' ?>" alt="Photo Preview" style="max-width: 100%; margin-top: 10px; display: <?= isset($item_photo) ? 'block' : 'none' ?>;">

    <button type="submit">Save Changes</button>
</form>

<script>
    const dropArea = document.getElementById('drop-area');
    const fileInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photo-preview');

    dropArea.addEventListener('click', () => fileInput.click());

    dropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropArea.classList.add('dragover');
    });

    dropArea.addEventListener('dragleave', () => {
        dropArea.classList.remove('dragover');
    });

    dropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        dropArea.classList.remove('dragover');
        const files = e.dataTransfer.files;
        if (files.length) {
            fileInput.files = files;
            showPreview(files[0]);
        }
    });

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length) {
            showPreview(e.target.files[0]);
        }
    });

    function showPreview(file) {
        const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Invalid file type. Please upload a photo (JPEG, PNG, or GIF).');
            fileInput.value = ''; // Clear the file input
            return;
        }

    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.src = e.target.result;
        photoPreview.style.display = 'block';
    };
    reader.readAsDataURL(file);
}
</script>