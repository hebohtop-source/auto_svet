<?php
$products = getData('products.json');
?>
<div class="table-container">
    <div class="table-header">
        <h2>Товары</h2>
        <button onclick="location.href='?page=products&action=add'" class="add-btn">
            <i class="fas fa-plus"></i> Добавить товар
        </button>
    </div>
    
    <?php if ($action === 'add' || $action === 'edit'): 
        $product = [];
        if ($action === 'edit' && $id) {
            foreach ($products as $p) {
                if ($p['id'] == $id) {
                    $product = $p;
                    break;
                }
            }
        }
    ?>
    <div class="form-container">
        <form method="POST" action="handlers/product_handler.php" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $action ?>">
            <input type="hidden" name="id" value="<?= $product['id'] ?? '' ?>">
            
            <div class="form-row">
                <div class="form-group">
                    <label>Название товара *</label>
                    <input type="text" name="name" class="form-control" 
                           value="<?= $product['name'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Категория</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Выберите категорию</option>
                        <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" 
                                <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Цена (₽) *</label>
                    <input type="number" name="price" class="form-control" 
                           value="<?= $product['price'] ?? '' ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Старая цена (₽)</label>
                    <input type="number" name="old_price" class="form-control" 
                           value="<?= $product['old_price'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Количество *</label>
                    <input type="number" name="quantity" class="form-control" 
                           value="<?= $product['quantity'] ?? 0 ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Изображение</label>
                    <input type="text" name="image_url" class="form-control" 
                           placeholder="URL изображения"
                           value="<?= $product['image_url'] ?? '' ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>Описание</label>
                <textarea name="description" class="form-control" rows="4"><?= $product['description'] ?? '' ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-save">Сохранить</button>
                <button type="button" class="btn-cancel" 
                        onclick="location.href='?page=products'">Отмена</button>
            </div>
        </form>
    </div>
    
    <?php else: ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Изображение</th>
                <th>Название</th>
                <th>Категория</th>
                <th>Цена</th>
                <th>Наличие</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $product): 
                $categoryName = '';
                foreach($categories as $cat) {
                    if ($cat['id'] == $product['category_id']) {
                        $categoryName = $cat['name'];
                        break;
                    }
                }
            ?>
            <tr>
                <td>#<?= $product['id'] ?></td>
                <td>
                    <?php if (!empty($product['image_url'])): ?>
                    <img src="<?= $product['image_url'] ?>" alt="" 
                         style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars(mb_substr($product['name'], 0, 50)) ?></td>
                <td><?= htmlspecialchars($categoryName) ?></td>
                <td><?= number_format($product['price'], 0, '.', ' ') ?> ₽</td>
                <td><?= $product['quantity'] > 0 ? $product['quantity'] . ' шт' : 'Нет' ?></td>
                <td class="actions">
                    <a href="?page=products&action=edit&id=<?= $product['id'] ?>" 
                       class="action-btn edit-btn" title="Редактировать">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="?page=products&action=delete&id=<?= $product['id'] ?>" 
                       class="action-btn delete-btn" title="Удалить">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>