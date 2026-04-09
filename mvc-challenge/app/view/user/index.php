<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <h1>👥 Usuários</h1>

        <?php if (!empty($_SESSION['error'])): ?>
            <p class="error"><?= htmlspecialchars($_SESSION['error']) ?></p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="/users/store" method="POST" class="form-card">
            <input type="text"  name="name"  placeholder="Nome"   required>
            <input type="email" name="email" placeholder="E-mail" required>
            <button type="submit">Adicionar</button>
        </form>

        <ul class="user-list">
            <?php foreach ($users as $user): ?>
                <li>
                    <span><?= htmlspecialchars($user['name']) ?> — <?= htmlspecialchars($user['email']) ?></span>
                    <a href="/users/delete?id=<?= $user['id'] ?>" class="btn-delete">Remover</a>
                </li>
            <?php endforeach; ?>

            <?php if (empty($users)): ?>
                <li class="empty">Nenhum usuário cadastrado ainda.</li>
            <?php endif; ?>
        </ul>
    </div>
    <script src="/js/main.js"></script>
</body>
</html>