<?php include 'conexao.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ótica Alta Visão</title>
    <link rel="stylesheet" href="style.css">
    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <i class="fa-solid fa-glasses"></i> Ótica Alta Visão
            </div>
            <nav>
                <a href="#">Início</a>
                <a href="#produtos">Óculos de Sol</a>
                <a href="#produtos">Armações</a>
                <a href="#contato" class="btn-contato">Agendar Exame</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Enxergue o mundo com novos olhos</h1>
            <p>Tecnologia de ponta e as melhores marcas para o seu conforto visual.</p>
            <a href="#produtos" class="btn-cta">Ver Coleção 2025</a>
        </div>
    </section>

    <!-- Catálogo de Produtos -->
    <section id="produtos" class="produtos container">
        <h2>Nossos Destaques</h2>
        <div class="grid-produtos">
            <?php
            $sql = "SELECT * FROM produtos";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="card">';
                    echo '<div class="img-container"><img src="'.$row["imagem_url"].'" alt="'.$row["nome"].'"></div>';
                    echo '<div class="card-body">';
                    echo '<span class="categoria">'.$row["categoria"].'</span>';
                    echo '<h3>'.$row["nome"].'</h3>';
                    echo '<p>'.$row["descricao"].'</p>';
                    echo '<div class="preco">R$ '.number_format($row["preco"], 2, ',', '.').'</div>';
                    echo '<button>Adicionar ao Carrinho</button>';
                    echo '</div>';
                    echo '</div>';
                }
            } else {
                echo "<p>Nenhum produto encontrado no estoque.</p>";
            }
            ?>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contato">
        <div class="container">
            <p>&copy; 2025 Ótica Alta Visão - Todos os direitos reservados.</p>
            <div class="social">
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-whatsapp"></i>
            </div>
        </div>
    </footer>

</body>
</html>
