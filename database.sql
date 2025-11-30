CREATE DATABASE otica_alta_visao;
USE otica_alta_visao;

CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem_url VARCHAR(255),
    categoria VARCHAR(50)
);

-- Dados de exemplo (usando imagens de placeholder)
INSERT INTO produtos (nome, descricao, preco, imagem_url, categoria) VALUES
('Ray-Ban Aviator Classic', 'Armação dourada clássica com lentes verdes G-15.', 790.00, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?auto=format&fit=crop&w=500&q=60', 'Sol'),
('Oakley Holbrook', 'Design atemporal com tecnologia de lentes Prizm.', 650.00, 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?auto=format&fit=crop&w=500&q=60', 'Esporte'),
('Armação Acetato Premium', 'Leveza e estilo para o seu dia a dia. Compatível com lentes multifocais.', 299.90, 'https://images.unsplash.com/photo-1577803645773-f96470509666?auto=format&fit=crop&w=500&q=60', 'Grau'),
('Lente Blue UV Protection', 'Proteção contra luz azul de telas. Ideal para programadores.', 150.00, 'https://images.unsplash.com/photo-1591076482161-42ce6da69f67?auto=format&fit=crop&w=500&q=60', 'Lentes'),
('Prada Cinema', 'Elegância sofisticada com armação em metal leve.', 1200.00, 'https://images.unsplash.com/photo-1508296695146-257a814070b4?auto=format&fit=crop&w=500&q=60', 'Luxo');
