--
-- Estrutura para a tabela `usuarios`
--
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `cpf` varchar(14) NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(20) NULL,
  `endereco` varchar(200) NULL,
  `cidade` varchar(50) NULL,
  `estado` char(2) NULL,
  `senha` varchar(255) NOT NULL,
  `tipo_usuario` enum('cliente','administrador') NOT NULL DEFAULT 'cliente',
  `data_criacao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--
INSERT INTO `usuarios` (`id`, `nome`, `cpf`, `email`, `telefone`, `endereco`, `cidade`, `estado`, `senha`, `tipo_usuario`, `data_criacao`) VALUES
(1, 'APARECIDA DA SILVA FERREIRA', '44444444444444', 'aparecida.ferreira@gmail.com', '99999-9999', 'r Araucaria', 'Cascavel', 'AC', '$2y$10$EryLEtGWwkcc2/Ee5nfv/et9pkl1qcLZuZtgOiXPaWaw8vyzTPKuC', 'cliente', '2025-07-24 17:45:39');
(2, 'Administrador Principal', '12345678901', 'admin@potulskijoias.com', '(45) 98829-1234', 'Av. Principal, 123', 'Cascavel', 'PR', '$2y$10$SaFbIr1BQ7L.ZfS8HRShSOSWxI9SosCncChzHGkybH6Z9VkYJ7W1K', 'administrador', NOW());

--
-- Índices para tabelas despejadas
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para a tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;
