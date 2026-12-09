DROP DATABASE IF EXISTS stranger_things_db;
CREATE DATABASE stranger_things_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE stranger_things_db;

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `senha` varchar(255) NOT NULL,
  `tipo` varchar(20) NOT NULL DEFAULT 'investigador',
  `criado_em` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `locais` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `tipo` varchar(20) NOT NULL DEFAULT 'seguro',
  `descricao` text DEFAULT NULL,
  `pos_x` int(11) NOT NULL DEFAULT 50,
  `pos_y` int(11) NOT NULL DEFAULT 50,
  `imagem` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `monstros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `perigo` tinyint(4) NOT NULL DEFAULT 3,
  `descricao` text DEFAULT NULL,
  `fraqueza` varchar(150) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `id_local` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_local`) REFERENCES `locais` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `desaparecidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `idade` int(11) DEFAULT NULL,
  `data_desaparecimento` date DEFAULT NULL,
  `situacao` enum('Desaparecido','Encontrado','Não sobreviveu') NOT NULL DEFAULT 'Desaparecido',
  `descricao` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `id_local` int(11) DEFAULT NULL,
  `id_monstro` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`id_local`) REFERENCES `locais` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`id_monstro`) REFERENCES `monstros` (`id`) ON DELETE SET NULL,
  CONSTRAINT `situacao_valida` CHECK (`situacao` IN ('Desaparecido', 'Encontrado', 'Não sobreviveu'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `usuarios` (`nome`, `email`, `senha`, `tipo`) VALUES
('Las Vegas', 'lasvegas@gmail.com', '$2y$10$jzTVZk2fKWAUDFp0mELyVe38IKzE3OjQ7eS19bdT6ZfONEbpnzvPC', 'admin'),
('Investigador Teste', 'investigador@hawkins.com', '$2y$10$SpdgiJ6N1Mz//hdyiVOIs.SLdaScw1eko7RwGXR7IXEEgg4QwX9je', 'investigador');

INSERT INTO `locais` (`id`, `nome`, `tipo`, `descricao`, `pos_x`, `pos_y`, `imagem`) VALUES
(1, 'Laboratório Nacional de Hawkins', 'perigo', 'Área restrita do governo. Foi aqui que abriram o primeiro portal para o Mundo Invertido.', 42, 45, NULL),
(2, 'Floresta Mirkwood', 'perigo', 'Floresta escura onde a bicicleta de Will Byers foi encontrada em 1983.', 16, 30, NULL),
(3, 'Casa dos Byers', 'alerta', 'Casa de Joyce e Will. As luzes de Natal piscam sozinhas na parede da sala.', 26, 72, NULL),
(4, 'Delegacia de Hawkins', 'seguro', 'Base do chefe de polícia Jim Hopper. Ponto de encontro dos investigadores.', 60, 20, NULL),
(5, 'Hawkins Middle School', 'seguro', 'Escola dos garotos e sede do clube de rádio amador.', 64, 82, NULL),
(6, 'Shopping Starcourt', 'alerta', 'Shopping novo da cidade. Esconde um laboratório secreto no subsolo.', 84, 42, NULL),
(7, 'Casa dos Creel', 'perigo', 'Residência ligada à origem dos poderes de Henry Creel. Abandonada desde 1959, quando uma tragédia atingiu a família.', 50, 86, NULL),
(8, 'Cabana do Hopper', 'seguro', 'Cabana escondida no meio da floresta, onde Jim Hopper e Eleven moraram longe dos olhos do governo.', 34, 14, NULL);

INSERT INTO `monstros` (`id`, `nome`, `perigo`, `descricao`, `fraqueza`, `imagem`, `id_local`) VALUES
(1, 'Demogorgon', 4, 'Criatura humanoide de grandes proporções com cabeça semelhante a uma flor. Primeira aparição em 1983. Está relacionada aos primeiros desaparecimentos investigados em Hawkins.', 'Fogo e luz forte', 'demogorgon.webp', 2),
(2, 'Demo-cães', 3, 'Filhotes de Demogorgon que andam em matilha pelos túneis embaixo da cidade.', 'Calor intenso', 'demo-caes.webp', 1),
(3, 'Devorador de Mentes', 5, 'Uma sombra gigante que controla as outras criaturas e possui pessoas da cidade.', 'Fechar o portal', 'devorador-de-mentes.webp', 6),
(4, 'Vecna', 5, 'Ser poderoso que invade a mente das vítimas usando os medos e traumas delas.', 'Música favorita da vítima', 'monstro-vecna.svg', 7),
(5, 'Demo-morcegos', 2, 'Criaturas voadoras que vivem no céu vermelho do Mundo Invertido e atacam em bando.', 'Fogo', 'demo-morcegos.webp', 2),
(6, 'Dart', 2, 'Filhote encontrado por Dustin dentro da lixeira. Cresceu muito rápido e virou um Demo-cão.', 'Fogo e frio', 'dart.webp', NULL),
(7, 'Monstro de Starcourt', 5, 'Manifestação física do Devorador de Mentes, formada pelo corpo das pessoas possuídas. Atacou o Shopping Starcourt em 1985.', 'Fogos de artifício e fechar o portal', 'monstro-de-starcourt.webp', 6);

INSERT INTO `desaparecidos` (`nome`, `idade`, `data_desaparecimento`, `situacao`, `descricao`, `imagem`, `id_local`, `id_monstro`) VALUES
('Will Byers', 12, '1983-11-06', 'Encontrado', 'Desapareceu enquanto voltava para casa de bicicleta e ficou preso no Mundo Invertido. Foi localizado e resgatado por Joyce Byers e Jim Hopper.', 'will-byers.jpg', 2, 1),
('Barbara Holland', 16, '1983-11-07', 'Não sobreviveu', 'Melhor amiga de Nancy Wheeler. Desapareceu durante uma festa na casa de Steve Harrington e não sobreviveu ao encontro com o Demogorgon no Mundo Invertido.', 'barb-holland.jpg', NULL, 1),
('Bob Newby', 45, '1984-11-02', 'Não sobreviveu', 'Namorado de Joyce Byers. Ajudou o grupo a escapar do Laboratório de Hawkins, mas não sobreviveu ao ataque dos Demo-cães.', 'bob-newby.jpg', 1, 2),
('Billy Hargrove', 18, '1985-07-04', 'Não sobreviveu', 'Irmão postiço de Max Mayfield. Foi controlado pelo Devorador de Mentes e morreu durante o confronto final no Shopping Starcourt.', 'billy-hargrove.jpg', 6, 3),
('Jim Hopper', 42, '1985-07-04', 'Encontrado', 'Considerado morto após o incidente no Shopping Starcourt. Foi mantido prisioneiro em Kamchatka, na Rússia, e resgatado por Joyce e Murray.', 'jim-hopper.jpg', NULL, NULL),
('Dr. Alexei', NULL, '1985-07-04', 'Não sobreviveu', 'Cientista soviético envolvido na abertura de um portal para o Mundo Invertido. Colaborou com Hopper, Joyce e Murray antes de morrer na Feira de Hawkins.', 'dr-alexei.jpg', NULL, NULL),
('Dr. Sam Owens', NULL, '1986-03-01', 'Desaparecido', 'Cientista envolvido nas investigações sobrenaturais e na recuperação dos poderes de Eleven. Última localização: Laboratório do Projeto Nina. Seu destino não foi esclarecido no encerramento da série.', 'dr-sam-owens.jpg', NULL, NULL),
('Chrissy Cunningham', 17, '1986-03-21', 'Não sobreviveu', 'Líder de torcida da Escola Secundária de Hawkins. Foi a primeira vítima de Vecna na quarta temporada, no trailer de Eddie Munson.', 'chrissy-cunningham.jpg', NULL, 4),
('Fred Benson', 17, '1986-03-22', 'Não sobreviveu', 'Estudante e integrante do jornal escolar. Investigava o caso de Chrissy ao lado de Nancy quando se tornou vítima de Vecna, numa estrada de Hawkins.', 'fred-benson.jpg', NULL, 4),
('Patrick McKinney', 17, '1986-03-24', 'Não sobreviveu', 'Jogador do time de basquete de Hawkins. Tornou-se a terceira vítima de Vecna, no Lover\'s Lake.', 'patrick-mckinney.jpg', NULL, 4),
('Eddie Munson', 20, '1986-03-25', 'Não sobreviveu', 'Líder do Hellfire Club, injustamente acusado pela morte de Chrissy. Morreu no Mundo Invertido durante a missão do grupo contra Vecna.', 'eddie-munson.jpg', NULL, 5),
('Jane Hopper (Eleven)', 16, '1987-11-01', 'Desaparecido', 'Desapareceu durante os acontecimentos finais da quinta temporada. Última localização: Mundo Invertido. Seu destino permanece desconhecido, sem confirmação definitiva de sua sobrevivência.', 'eleven-desaparecida.jpg', NULL, NULL),
('Holly Wheeler', NULL, '1987-11-01', 'Encontrado', 'Irmã mais nova de Mike e Nancy Wheeler. Foi sequestrada por um Demogorgon e levada para o Abismo, sendo resgatada durante o confronto final contra Vecna.', 'holly-wheeler.jpg', NULL, 1),
('Derek Turnbow', NULL, '1987-11-01', 'Encontrado', 'Estudante de Hawkins sequestrado e levado para o Abismo como parte dos planos de Vecna. Foi resgatado junto com as outras crianças.', 'derek-turnbow.jpg', NULL, 4),
('Mary', NULL, '1987-11-01', 'Encontrado', 'Colega de escola de Holly Wheeler. Foi uma das crianças levadas por Vecna para o Abismo e recuperadas na operação de resgate.', 'mary.jpg', NULL, 4),
('Valerie', NULL, '1987-11-01', 'Encontrado', 'Estudante de Hawkins capturada por Vecna e levada para o Abismo. Sobreviveu e voltou ao mundo real após o resgate das crianças.', 'valerie.jpg', NULL, 4);
