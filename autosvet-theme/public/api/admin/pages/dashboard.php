<?php
// Статистика уже получена в dashboard.php
?>
<div class="dashboard">
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon products">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3>Всего товаров</h3>
                <div class="count"><?= $stats['products_count'] ?></div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon categories">
                <i class="fas fa-folder"></i>
            </div>
            <div class="stat-info">
                <h3>Категории</h3>
                <div class="count"><?= $stats['categories_count'] ?></div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon orders">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>Всего заказов</h3>
                <div class="count"><?= $stats['orders_count'] ?></div>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>Ожидают обработки</h3>
                <div class="count"><?= $stats['orders_pending'] ?></div>
            </div>
        </div>
    </div>
    
    <div class="table-container">
        <div class="table-header">
            <h2>Последние заказы</h2>
            <a href="?page=orders" class="add-btn">Все заказы</a>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Сумма</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $recentOrders = array_slice($orders, -5, 5, true);
                foreach($recentOrders as $order): 
                ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                    <td><?= htmlspecialchars($order['customer_phone']) ?></td>
                    <td><?= number_format($order['total_amount'], 0, '.', ' ') ?> ₽</td>
                    <td>
                        <span class="status-badge status-<?= $order['status'] ?>">
                            <?= $order['status'] === 'pending' ? 'Ожидает' : 'Завершен' ?>
                        </span>
                    </td>
                    <td><?= date('d.m.Y', strtotime($order['created_at'])) ?></td>
                    <td class="actions">
                        <a href="?page=orders&action=edit&id=<?= $order['id'] ?>" 
                           class="action-btn edit-btn" title="Редактировать">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="?page=orders&action=delete&id=<?= $order['id'] ?>" 
                           class="action-btn delete-btn" title="Удалить"
                           onclick="return confirm('Удалить заказ?')">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>