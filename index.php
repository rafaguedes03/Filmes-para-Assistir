<?php
require_once 'db.php';

// Handle Create
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $titulo = htmlspecialchars($_POST['titulo'] ?? '');
    $diretor = htmlspecialchars($_POST['diretor'] ?? '');
    $nota = htmlspecialchars($_POST['nota'] ?? '');

    $stmt = $pdo->prepare("INSERT INTO movies (titulo, diretor, nota) VALUES (?, ?, ?)");
    $stmt->execute([$titulo, $diretor, $nota]);
    header('Location: index.php');
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}

// Fetch Items
$stmt = $pdo->query("SELECT * FROM movies ORDER BY created_at DESC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle Edit
$editItem = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE id = ?");
    $stmt->execute([$editId]);
    $editItem = $stmt->fetch();
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $titulo = htmlspecialchars($_POST['titulo'] ?? '');
    $diretor = htmlspecialchars($_POST['diretor'] ?? '');
    $nota = htmlspecialchars($_POST['nota'] ?? '');

    $stmt = $pdo->prepare("UPDATE movies SET titulo = ?, diretor = ?, nota = ? WHERE id = ?");
    $stmt->execute([$titulo, $diretor, $nota, $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filmes para Assistir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body>
    <div class="background">
        <div class="blob1"></div>
        <div class="blob2"></div>
    </div>

    <div class="container">
        <header>
            <h1><i class="ph-fill ph-film-strip"></i> Filmes para Assistir</h1>
            <p>Sua lista de filmes</p>
        </header>

        <section class="form-section glass">
            <?php if ($editItem): ?>
                <h2>Editar Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
                    <div class="input-group">
                        <label for="titulo">Título do Filme</label>
                        <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($editItem['titulo']) ?>"  required>
                    </div>
                    <div class="input-group">
                        <label for="diretor">Diretor</label>
                        <input type="text" id="diretor" name="diretor" value="<?= htmlspecialchars($editItem['diretor']) ?>"  >
                    </div>
                    <div class="input-group">
                        <label for="nota">Nota (0-10)</label>
                        <input type="number" id="nota" name="nota" value="<?= htmlspecialchars($editItem['nota']) ?>" step="0.1" >
                    </div>
                    <div class="form-actions">
                        <a href="index.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                    </div>
                </form>
            <?php else: ?>
                <h2>Novo Registro</h2>
                <form action="index.php" method="POST">
                    <input type="hidden" name="action" value="create">
                    <div class="input-group">
                        <label for="titulo">Título do Filme</label>
                        <input type="text" id="titulo" name="titulo" placeholder="O Poderoso Chefão"  required>
                    </div>
                    <div class="input-group">
                        <label for="diretor">Diretor</label>
                        <input type="text" id="diretor" name="diretor" placeholder="Francis Ford Coppola"  >
                    </div>
                    <div class="input-group">
                        <label for="nota">Nota (0-10)</label>
                        <input type="number" id="nota" name="nota" placeholder="10" step="0.1" >
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="ph ph-plus"></i> Adicionar</button>
                </form>
            <?php endif; ?>
        </section>

        <section class="items-section">
            <?php if (empty($items)): ?>
                <div class="empty-state glass">
                    <i class="ph ph-film-strip"></i>
                    <p>Nenhum registro encontrado.</p>
                </div>
            <?php else: ?>
                <div class="item-list">
                    <?php foreach ($items as $item): ?>
                        <div class="item-card glass">
                            <div class="item-content">
                                <h3><?= htmlspecialchars($item['titulo']) ?></h3>
                                <p class="item-details">
                                    <span><strong>Diretor:</strong> <?= htmlspecialchars($item['diretor']) ?></span><br>
                                    <span><strong>Nota (0-10):</strong> <?= htmlspecialchars($item['nota']) ?></span><br>
                                </p>
                            </div>
                            <div class="item-actions">
                                <a href="index.php?edit=<?= $item['id'] ?>" class="btn-icon" title="Editar">
                                    <i class="ph ph-pencil-simple"></i>
                                </a>
                                <a href="index.php?delete=<?= $item['id'] ?>" class="btn-icon delete" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir?');">
                                    <i class="ph ph-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>