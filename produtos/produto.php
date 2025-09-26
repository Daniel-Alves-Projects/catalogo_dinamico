<?php
// 1. Incluir o arquivo de conexão
require_once 'conexao.php'; // Use o seu arquivo de conexão com o banco

// --- LÓGICA PARA BUSCAR O PRODUTO PRINCIPAL ---

// 2. Pegar o código do produto da URL (Ex: produto.php?codigo=ABC-123)
// É crucial verificar se o código foi passado e não está vazio
if (!isset($_GET['codigo']) || empty($_GET['codigo'])) {
    die("Produto não encontrado."); // Ou redirecionar para uma página de erro 404
}
$codigo_produto = $_GET['codigo'];

// 3. Preparar e executar a consulta para o produto principal (USANDO PREPARED STATEMENTS PARA SEGURANÇA)
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE codigo = ?");
$stmt->execute([$codigo_produto]);
$produto = $stmt->fetch(PDO::FETCH_ASSOC);

// 4. Verificar se o produto foi encontrado no banco de dados
if (!$produto) {
    die("Produto não encontrado.");
}

// 5. Buscar as imagens do produto (assumindo que você tem uma função ou tabela para isso)
// Esta é uma função hipotética, adapte para a sua estrutura.
function buscarImagensDoProduto($pdo, $codigo) {
    // Exemplo: SELECT caminho_imagem FROM imagens_produtos WHERE codigo_produto = ?
    // Por enquanto, vamos simular com imagens de exemplo:
    return [
        'imagens/produto-a-1.jpg', 
        'imagens/produto-a-2.jpg', 
        'imagens/produto-a-3.jpg'
    ];
}
$imagens = buscarImagensDoProduto($pdo, $produto['codigo']);


// --- LÓGICA PARA BUSCAR OS PRODUTOS RELACIONADOS ---

// 6. Preparar e executar a consulta para os produtos relacionados
// Lógica: Mesma categoria, código diferente, ordem aleatória, limitar a 4 resultados
$stmt_relacionados = $pdo->prepare(
    "SELECT * FROM produtos 
     WHERE categoria = ? AND codigo != ? 
     ORDER BY RAND() 
     LIMIT 4"
);
$stmt_relacionados->execute([$produto['categoria'], $produto['codigo']]);
$produtos_relacionados = $stmt_relacionados->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produto['nome']); ?> - NestSafe</title>
    <link rel="stylesheet" href="style.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

    <main class="product-page-container">
        <section class="main-product-section">
            <div class="product-gallery">
                <div class="main-image-container">
                    <img id="main-product-image" src="<?php echo $imagens[0]; ?>" alt="Imagem principal do produto">
                </div>
                <?php if (count($imagens) > 1): ?>
                    <div class="thumbnail-container">
                        <?php foreach ($imagens as $img): ?>
                            <img src="<?php echo $img; ?>" alt="Miniatura do produto" class="thumbnail">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="product-details">
                <span class="product-category"><?php echo htmlspecialchars($produto['categoria']); ?></span>
                <h1 class="product-title"><?php echo htmlspecialchars($produto['nome']); ?></h1>
                <div class="product-code">Código: <?php echo htmlspecialchars($produto['codigo']); ?></div>
                
                <div class="product-price">R$ 99,90</div>

                <div class="product-description">
                    <h3>Descrição</h3>
                    <p><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
                </div>

                <button class="cta-button">
                    <i class="fas fa-shopping-cart"></i> Adicionar ao Carrinho
                </button>
            </div>
        </section>

        <?php if (count($produtos_relacionados) > 0): ?>
            <section class="related-products-section">
                <h2>Produtos Relacionados</h2>
                <div class="products-grid">
                    <?php foreach ($produtos_relacionados as $relacionado): ?>
                        <a href="produto.php?codigo=<?php echo $relacionado['codigo']; ?>" class="product-card">
                            <div class="product-image-container">
                                <img src="caminho/para/imagem/principal/<?php echo $relacionado['codigo']; ?>.jpg" alt="<?php echo htmlspecialchars($relacionado['nome']); ?>" class="product-image">
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($relacionado['nome']); ?></h3>
                                <span class="product-category"><?php echo htmlspecialchars($relacionado['categoria']); ?></span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </main>

    <script src="script.js"></script> </body>
</html>