<?php
include 'db.php';
$page_title = "Recipe Mapping";
include 'header.php';

// Xử lý thêm công thức mới
if(isset($_POST['add_recipe'])) {
    $menu_item_id = $_POST['menu_item_id'];
    $ingredient_id = $_POST['ingredient_id'];
    $qty = $_POST['qty'];

    $conn->query("INSERT INTO recipes (menu_item_id, ingredient_id, quantity_needed) VALUES ($menu_item_id, $ingredient_id, $qty)");
    echo "<script>alert('Recipe added!');</script>";
}

$menu_items = $conn->query("SELECT id, item_name FROM menu_items");
$ingredients = $conn->query("SELECT id, ingredient_name, unit FROM ingredients");
?>

<div class="inventory-wrapper" style="padding: 30px; background: white; border-radius: 15px;">
    <h3><i class="fas fa-mortar-pestle"></i> Set Recipe for Dishes</h3>
    <form method="POST" style="display: flex; gap: 15px; margin-bottom: 30px; align-items: flex-end;">
        <div style="flex: 1;">
            <label>Select Dish:</label>
            <select name="menu_item_id" class="form-control" required>
                <?php while($m = $menu_items->fetch_assoc()) echo "<option value='{$m['id']}'>{$m['item_name']}</option>"; ?>
            </select>
        </div>
        <div style="flex: 1;">
            <label>Needs Ingredient:</label>
            <select name="ingredient_id" class="form-control" required>
                <?php while($i = $ingredients->fetch_assoc()) echo "<option value='{$i['id']}'>{$i['ingredient_name']} ({$i['unit']})</option>"; ?>
            </select>
        </div>
        <div style="width: 120px;">
            <label>Amount:</label>
            <input type="number" name="qty" class="form-control" step="0.01" required>
        </div>
        <button type="submit" name="add_recipe" class="btn-add-premium">Link Ingredient</button>
    </form>

    <hr>

    <h3>Current Recipes</h3>
    <table class="custom-table">
        <thead>
            <tr>
                <th>Dish Name</th>
                <th>Ingredient</th>
                <th>Quantity Needed</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $list = $conn->query("SELECT m.item_name, i.ingredient_name, r.quantity_needed, i.unit 
                                  FROM recipes r 
                                  JOIN menu_items m ON r.menu_item_id = m.id 
                                  JOIN ingredients i ON r.ingredient_id = i.id");
            while($r = $list->fetch_assoc()): ?>
                <tr>
                    <td><strong><?= $r['item_name'] ?></strong></td>
                    <td><?= $r['ingredient_name'] ?></td>
                    <td><?= $r['quantity_needed'] ?> <?= $r['unit'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'footer.php'; ?>