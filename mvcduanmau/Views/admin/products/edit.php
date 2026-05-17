<?php include_once __DIR__ . '/../header.php'; ?>
<div class="card-panel">
    <header>Sửa sản phẩm</header>
    <form action="<?= BASE_URL . '?c=admin-product-update&id=' . ($product['id'] ?? '') ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="" class="form-label">Tên</label>
            <input type="text" class="form-control" name="name" id="" <?= htmlspecialchars($product['name'] ?? '') ?>>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">ẢNh</label>
            <?php if (!empty($product['image'])): ?>
                <img src="<?= BASE_URL . ($product['image']) ?>" width="99" alt=""> <br>
            <?php endif ?>
            <input type="file" class="form-control" name="image" id="">
        </div>
        <div class="mb-3">
            <label class="form-label">Album ảnh hiện có</label><br>
            <?php if (!empty($product['album'])): ?>
                <?php foreach (explode(',', $product['album']) as $a): if (trim($a) == '') continue; ?>
                    <img src="<?= BASE_URL . trim($a) ?>" width="80" style="margin-right:6px;" alt="">
                <?php endforeach ?>
            <?php else: ?>
                <div>Chưa có ảnh album</div>
            <?php endif ?>
            <label class="form-label">Thay album (chọn nhiều)</label>
            <input type="file" class="form-control" name="album[]" multiple>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Thể loại</label>
            <select name="category_id" class="form-control" id="">
                <?php foreach ($categories as $cate): ?>
                    <option value="<?= $cate['id'] ?>"
                        <?= ($cate['id'] == ($product['category'] ?? $product['category_id'] ?? '')) ? 'selected' : '' ?>>
                        <?= $cate['name'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Giá</label>
            <input type="number" class="form-control" name="price" id="" <?= htmlspecialchars($product['price'] ?? '') ?>>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Giá khuyến mãi</label>
            <input type="number" step="0.01" class="form-control" name="price_sale" id="" value="<?= htmlspecialchars($product['price_sale'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Ngày nhập</label>
            <input type="datetime-local" class="form-control" name="ngay_nhap" id="" value="<?= !empty($product['ngay_nhap']) ? str_replace(' ', 'T', substr($product['ngay_nhap'], 0, 16)) : '' ?>">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Số lượng</label>
            <input type="text" class="form-control" name="quantily" id="" <?= htmlspecialchars($product['quantily'] ?? '') ?>>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Màu</label>
            <input type="text" class="form-control" name="color" id="" value="<?= htmlspecialchars($product['color'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Dung lượng</label>
            <input type="text" class="form-control" name="storage" id="" value="<?= htmlspecialchars($product['storage'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Mô tả</label>
            <textarea name="descreption" class="form-control" row=5 id="" <?= htmlspecialchars($product['descreption'] ?? '') ?>></textarea>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Nội dung</label>
            <textarea name="content" class="form-control" row=10 id="" <?= htmlspecialchars($product['content'] ?? '') ?>></textarea>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Sửa</button>
            <a href="<?= BASE_URL . '?c=admin-product' ?>" class="btn btn-primary">Quay lại</a>
        </div>
    </form>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>