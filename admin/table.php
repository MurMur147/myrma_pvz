<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$table = $_GET['table'] ?? '';
$allowedTables = ['users', 'brands', 'products', 'product_variants', 'orders', 'order_items', 'reviews'];

if (!in_array($table, $allowedTables)) {
    die('Недоступная таблица');
}

try {
    $stmt = $pdo->query("DESCRIBE $table");
    $columns = $stmt->fetchAll();
    
    $stmt = $pdo->query("SELECT * FROM $table ORDER BY id DESC");
    $rows = $stmt->fetchAll();
} catch (PDOException $e) {
    die('Ошибка загрузки данных: ' . $e->getMessage());
}

$action = $_GET['action'] ?? '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'delete' && $id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['message'] = 'Запись успешно удалена';
        redirect("table.php?table=$table");
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Ошибка при удалении записи';
    }
}

require_once '../includes/header.php';
?>

<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 20px;">
        <h1 style="color: #D6A53C;">Управление: <?= ucfirst(str_replace('_', ' ', $table)) ?></h1>
        <button class="btn" onclick="showAddModal()">Добавить запись</button>
    </div>
    
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_SESSION['message']) ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    
    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= htmlspecialchars($col['Field']) ?></th>
                    <?php endforeach; ?>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($columns as $col): ?>
                            <td><?= htmlspecialchars($row[$col['Field']] ?? '') ?></td>
                        <?php endforeach; ?>
                        <td>
                            <button class="btn" style="padding: 5px 10px; font-size: 12px; background: #28a745;" onclick="showEditModal(<?= $row['id'] ?>)">Редактирование</button>
                            <button class="btn" style="padding: 5px 10px; font-size: 12px; background: #dc3545;" onclick="confirmDelete(<?= $row['id'] ?>)">Удалить</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="crudModal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <span class="close-modal" onclick="closeCrudModal()">&times;</span>
        <h2 id="modalTitle" style="color: #D6A53C;">Добавить запись</h2>
        <form id="crudForm" method="POST" action="save.php">
            <input type="hidden" name="table" value="<?= $table ?>">
            <input type="hidden" name="id" id="editId" value="0">
            <div id="formFields"></div>
            <button type="submit" class="btn" style="width: 100%;">Сохранить</button>
        </form>
    </div>
</div>

<script>
function showAddModal() {
    document.getElementById('modalTitle').textContent = 'Добавить запись в <?= ucfirst(str_replace('_', ' ', $table)) ?>';
    document.getElementById('editId').value = 0;
    loadFormFields(0);
    document.getElementById('crudModal').style.display = 'flex';
}

function showEditModal(id) {
    document.getElementById('modalTitle').textContent = 'Редактировать запись';
    document.getElementById('editId').value = id;
    loadFormFields(id);
    document.getElementById('crudModal').style.display = 'flex';
}

function loadFormFields(id) {
    const container = document.getElementById('formFields');
    container.innerHTML = '<p>Загрузка...</p>';
    
    fetch(`get_fields.php?table=<?= $table ?>&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                container.innerHTML = `<p style="color: #FF870E;">${data.error}</p>`;
                return;
            }
            
            let html = '';
            data.fields.forEach(field => {
                if (field.Field === 'id' || field.Field === 'created_at') return;
                
                const value = data.values && data.values[field.Field] !== undefined ? data.values[field.Field] : '';
                const required = field.Null === 'NO' ? 'required' : '';
                
                if (field.Type.includes('enum')) {
                    const enumValues = field.Type.match(/\(([^)]+)\)/)[1].replace(/'/g, '').split(',');
                    html += `<div class="form-group">
                        <label for="field_${field.Field}">${field.Field}</label>
                        <select id="field_${field.Field}" name="${field.Field}" ${required}>
                            <option value="">Выберите значение</option>
                            ${enumValues.map(val => `<option value="${val}" ${value === val ? 'selected' : ''}>${val}</option>`).join('')}
                        </select>
                    </div>`;
                } else if (field.Type.includes('text') || field.Type.includes('TEXT')) {
                    html += `<div class="form-group">
                        <label for="field_${field.Field}">${field.Field}</label>
                        <textarea id="field_${field.Field}" name="${field.Field}" ${required}>${value}</textarea>
                    </div>`;
                } else {
                    html += `<div class="form-group">
                        <label for="field_${field.Field}">${field.Field}</label>
                        <input type="text" id="field_${field.Field}" name="${field.Field}" value="${value}" ${required}>
                    </div>`;
                }
            });
            
            container.innerHTML = html;
        })
        .catch(error => {
            container.innerHTML = '<p style="color: #FF870E;">Ошибка загрузки полей</p>';
        });
}

function closeCrudModal() {
    document.getElementById('crudModal').style.display = 'none';
}

function confirmDelete(id) {
    if (confirm('Вы уверены, что хотите удалить эту запись?')) {
        window.location.href = `table.php?table=<?= $table ?>&action=delete&id=${id}`;
    }
}

window.onclick = function(event) {
    const modal = document.getElementById('crudModal');
    if (event.target === modal) {
        modal.style.display = 'none';
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>