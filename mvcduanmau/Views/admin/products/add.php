<?php include_once __DIR__ . '/../header.php'; ?>

<div class="card-panel">
    <h1>Thêm sản phẩm</h1>
    <form action="<?= BASE_URL . '?c=admin-product-store' ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="" class="form-label">Tên</label>
            <input type="text" class="form-control" name="name" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Ảnh</label>
            <input type="file" class="form-control" name="image" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Album ảnh (chọn nhiều)</label>
            <input type="file" class="form-control" name="album[]" id="" multiple>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Thể loại</label>
            <select name="category_id" class="form-control" id="">
                <?php foreach ($categories as $cate): ?>
                    <option value="<?= $cate['id'] ?>">
                        <?= $cate['name'] ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Giá</label>
            <input type="number" class="form-control" name="price" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Giá khuyến mãi</label>
            <input type="number" step="0.01" class="form-control" name="price_sale" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Màu</label>
            <input type="text" class="form-control" name="color" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Dung lượng</label>
            <input type="text" class="form-control" name="storage" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Ngày nhập</label>
            <input type="datetime-local" class="form-control" name="ngay_nhap" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Số lượng</label>
            <input type="text" class="form-control" name="quantily" id="">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Mô tả</label>
            <textarea name="descreption" class="form-control" row=5 id=""></textarea>
        </div>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Thêm</button>
            <a href="<?= BASE_URL . '?c=admin-product' ?>" class="btn btn-primary">Quay lại</a>
        </div>
    </form>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>