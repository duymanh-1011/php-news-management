<?php include_once __DIR__ . '/../header.php'; ?>
<div class="table-responsive">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <h3 style="margin:0">Danh sách sản phẩm</h3>
        <a href="<?= BASE_URL . '?c=admin-product-add' ?>" class="btn btn-success btn-add">Thêm sản phẩm</a>
    </div>
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Ảnh</th>
                <th>Thể loại</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Mầu</th>
                <th>Dung lượng</th>
                <th>Giá khuyến mãi</th>
                <th>Ngày nhập</th>
                <th>
                    <a href="<?= BASE_URL . '?c=admin-product-add' ?>" class="btn btn-primary">Thêm</a>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $pro): ?>
                <tr>
                    <td><?= $pro['id'] ?></td>
                    <td><?= $pro['name'] ?></td>
                    <td>
                        <img src="<?= BASE_URL . $pro['image'] ?>" width="99" alt="">
                    </td>
                    <td><?= $categoriesMap[$pro['category_id'] ?? $pro['category'] ?? ''] ?? '' ?></td>
                    <td>
                        <?php if (!empty($pro['price_sale']) && $pro['price_sale'] > 0 && $pro['price_sale'] < $pro['price']): ?>
                            <div><?= number_format($pro['price_sale'], 0, ',', '.') ?> vnđ</div>
                            <div style="text-decoration:line-through; color:#888; font-size:0.9rem"><?= number_format($pro['price'], 0, ',', '.') ?> vnđ</div>
                        <?php else: ?>
                            <?= number_format($pro['price'], 0, ',', '.') ?> vnđ
                        <?php endif; ?>
                    </td>
                    <td><?= $pro['quantily'] ?></td>
                    <td><?= $pro['color'] ?></td>
                    <td><?= $pro['storage'] ?></td>
                    <td><?= $pro['price_sale'] ?></td>
                    <td><?= $pro['ngay_nhap'] ?></td>
                    <td>
                        <a href="<?= BASE_URL . '?c=admin-product-edit&id=' . $pro['id'] ?>" class="btn btn-primary">Sửa</a>
                        <a href="<?= BASE_URL . '?c=admin-product-delete&id=' . $pro['id'] ?>" onclick="return confirm('bạn có muốn xóa không')" class="btn btn-danger">Xóa</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
</div>
<?php include_once __DIR__ . '/../footer.php'; ?>