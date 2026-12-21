<?php
ob_start();
require_once 'includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $cat = trim($_POST['category'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $img = trim($_POST['image_url'] ?? '');
        if ($name && $cat && $price > 0) {
            db()->prepare('INSERT INTO menu_items(name, category, description, price, image_url) VALUES(?, ?, ?, ?, ?)')
                ->execute([$name, $cat, $desc, $price, $img]);
            flash('success', 'Menu item added.');
        }
    } elseif ($action === 'update') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $cat = trim($_POST['category'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $desc = trim($_POST['description'] ?? '');
        $img = trim($_POST['image_url'] ?? '');
        if ($id > 0 && $name && $cat && $price > 0) {
            db()->prepare('UPDATE menu_items SET name = ?, category = ?, description = ?, price = ?, image_url = ? WHERE id = ?')
                ->execute([$name, $cat, $desc, $price, $img, $id]);
            flash('success', 'Menu item updated.');
        }
    } elseif ($action === 'toggle') {
        db()->prepare('UPDATE menu_items SET is_available = 1 - is_available WHERE id = ?')
            ->execute([(int)$_POST['id']]);
        flash('success', 'Menu item availability updated.');
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            db()->prepare('DELETE FROM menu_items WHERE id = ?')->execute([$id]);
            flash('success', 'Menu item deleted.');
        }
    }
    redirect('menu.php');
}

$pageTitle = 'Menu & Pricing';
$items = db()->query('SELECT * FROM menu_items ORDER BY category, name')->fetchAll();
require '_nav.php';
?>

<div class="adm-topbar">
    <div>
        <h1>Menu &amp; Pricing</h1>
        <p>Add new dishes, update prices, or hide/show items on the customer menu</p>
    </div>
</div>

<div class="adm-form-card">
    <h2 style="margin:0 0 16px;font:600 17px 'DM Sans',sans-serif;color:#fff;">Add Menu Item</h2>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="action" value="add">
        <div class="adm-form-grid">
            <div class="adm-field">
                <label>Item Name</label>
                <input name="name" placeholder="e.g. Classic Cappuccino" required>
            </div>
            <div class="adm-field">
                <label>Category</label>
                <input name="category" placeholder="Coffee / Beverages / Snacks" required>
            </div>
            <div class="adm-field">
                <label>Price (₹)</label>
                <input type="number" name="price" min="1" step="1" required>
            </div>
            <div class="adm-field">
                <label>Image URL (optional)</label>
                <input name="image_url" placeholder="https://...">
            </div>
        </div>
        <div class="adm-field">
            <label>Description</label>
            <textarea name="description" rows="2" placeholder="Short description for customers..."></textarea>
        </div>
        <button class="adm-btn-gold">+ Add Item</button>
    </form>
</div>

<div class="panel-card">
    <div class="panel-head">
        <h2>All Menu Items</h2>
        <span><?= count($items) ?> Total</span>
    </div>
    <div class="adm-table-wrap">
        <table class="adm-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($items as $i): ?>
                <tr>
                    <td><strong style="color:#fff"><?= e($i['name']) ?></strong></td>
                    <td><?= e($i['category']) ?></td>
                    <td><strong style="color:var(--gold)"><?= money($i['price']) ?></strong></td>
                    <td>
                        <span class="st-badge <?= $i['is_available'] ? 'confirmed' : 'cancelled' ?>">
                            <?= $i['is_available'] ? 'Available' : 'Hidden' ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                            <!-- Hide / Show -->
                            <form method="post" style="margin:0;">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                                <button class="adm-btn-outline" style="padding:5px 12px;">
                                    <?= $i['is_available'] ? 'Hide' : 'Show' ?>
                                </button>
                            </form>

                            <!-- Edit Button -->
                            <button type="button" class="adm-btn-outline" style="padding:5px 12px;border-color:var(--gold);color:var(--gold);"
                                onclick='openEditModal(<?= htmlspecialchars(json_encode([
                                    "id" => (int)$i["id"],
                                    "name" => $i["name"],
                                    "category" => $i["category"],
                                    "price" => (float)$i["price"],
                                    "image_url" => $i["image_url"] ?? "",
                                    "description" => $i["description"] ?? ""
                                ]), ENT_QUOTES, "UTF-8") ?>)'>
                                Edit
                            </button>

                            <!-- Delete Button -->
                            <form method="post" style="margin:0;" onsubmit="return confirm('Indha item-a permanent-a delete pannanuma?');">
                                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
                                <button type="submit" class="adm-btn-outline" style="padding:5px 12px;border-color:#ef4444;color:#ef4444;">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Menu Item Modal -->
<div id="editMenuModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.75);z-index:9999;align-items:center;justify-content:center;padding:16px;">
    <div class="adm-form-card" style="width:100%;max-width:520px;margin:0;">
        <h2 style="margin:0 0 16px;font:600 17px 'DM Sans',sans-serif;color:#fff;">Edit Menu Item</h2>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" id="edit-id">

            <div class="adm-form-grid">
                <div class="adm-field">
                    <label>Item Name</label>
                    <input name="name" id="edit-name" required>
                </div>
                <div class="adm-field">
                    <label>Category</label>
                    <input name="category" id="edit-category" required>
                </div>
                <div class="adm-field">
                    <label>Price (₹)</label>
                    <input type="number" name="price" id="edit-price" min="1" step="1" required>
                </div>
                <div class="adm-field">
                    <label>Image URL (optional)</label>
                    <input name="image_url" id="edit-image-url">
                </div>
            </div>
            <div class="adm-field">
                <label>Description</label>
                <textarea name="description" id="edit-description" rows="2"></textarea>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
                <button type="button" class="adm-btn-outline" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="adm-btn-gold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(item) {
    document.getElementById('edit-id').value = item.id;
    document.getElementById('edit-name').value = item.name;
    document.getElementById('edit-category').value = item.category;
    document.getElementById('edit-price').value = item.price;
    document.getElementById('edit-image-url').value = item.image_url || '';
    document.getElementById('edit-description').value = item.description || '';
    document.getElementById('editMenuModal').style.display = 'flex';
}

function closeEditModal() {
    document.getElementById('editMenuModal').style.display = 'none';
}

// Modal veliya click panna close aaga
document.getElementById('editMenuModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>

<?php require '_footer.php'; ?>