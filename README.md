# 📦 API de Produtos e Categorias

Este é um projeto de API desenvolvido em **Laravel 11** para o gerenciamento de produtos e categorias, estruturado com foco em performance, validação de dados rigorosa e tratamento de exceções robusto (`try-catch`).

---

## 🚀 Fluxo de Trabalho (Windows ➔ Linux via WinSCP)

Como o ambiente de execução está isolado dentro de uma Máquina Virtual Linux (Debian), o fluxo de desenvolvimento segue estes passos:

1. **Desenvolvimento:** O código é escrito no Windows utilizando o VS Code.
2. **Transferência (WinSCP):** Os arquivos alterados são enviados para a pasta do servidor no Linux via WinSCP.
3. **Execução:** Os comandos do Artisan e do banco de dados são monitorados e executados através do terminal SSH.

---

## 🛠️ Como Configurar e Rodar o Ambiente

Siga os passos abaixo no terminal do seu **Windows** e **SSH (Linux)** para subir o projeto:

### 1. Estabelecer o Túnel SSH (No Windows)
Para que o Laravel no Windows se conecte com segurança ao banco de dados MariaDB que está rodando dentro do Linux, abra o **PowerShell** no Windows e ative o túnel:
```bash
ssh competidor@127.0.0.1 -p 2222 -L 3307:127.0.0.1:3306
⚠️ Mantenha essa janela do terminal aberta durante todo o desenvolvimento.2. Configurar o Banco de Dados (No Windows)Certifique-se de que o seu arquivo .env na raiz do projeto está apontando para a porta do túnel (3307):Ini, TOMLDB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=api_produtos
DB_USERNAME=dev_externo
DB_PASSWORD=sua_senha_aqui
3. Rodar as Migrations (No Windows)Com o arquivo de rotas e tabelas ajustados na ordem cronológica correta, limpe o cache e suba o banco:Bashphp artisan config:clear
php artisan migrate:fresh
4. Iniciar o Servidor (No Windows)Inicie o servidor embutido do Laravel para ouvir as requisições do seu cliente de API (Postman/Insomnia):Bashphp artisan serve
O servidor estará disponível em: http://127.0.0.1:8000🛣️ Endpoints da APITodas as respostas retornam dados estruturados em formato JSON acompanhados dos respectivos códigos de status HTTP (200 OK, 201 Created, 404 Not Found, 500 Internal Error).📂 CategoriasMétodoEndpointDescriçãoGET/api/categoriasLista todas as categorias cadastradasPOST/api/categoriasCria uma nova categoriaGET/api/categorias/{id}Busca os detalhes de uma categoria específicaPUT/api/categorias/{id}Atualiza o nome de uma categoria existenteDELETE/api/categorias/{id}Remove uma categoria do sistema📦 ProdutosMétodoEndpointDescriçãoGET/api/produtosLista todos os produtos (trazendo os dados da categoria junto)POST/api/produtosCria um novo produto vinculado a uma categoria existenteGET/api/produtos/{id}Busca os detalhes de um produto específicoPUT/api/produtos/{id}Atualiza as informações de um produtoDELETE/api/produtos/{id}Remove um produto do sistema🧪 Estrutura de Testes (Exemplos de POST)Para testar no seu cliente de API (Postman, Insomnia ou Thunder Client), lembre-se de adicionar nos Headers a chave Accept: application/json e enviar o corpo em formato JSON Raw.1. Criar Categoria (POST /api/categorias)JSON{
    "nome": "Eletrônicos"
}
2. Criar Produto (POST /api/produtos)JSON{
    "nome": "Teclado Mecânico RGB",
    "preco": 249.90,
    "estoque": 15,
    "categoria_id": 1
}
🧹 Comandos Úteis de LimpezaSe o Laravel apresentar comportamentos inesperados ou travar rotas antigas após a transferência via WinSCP, rode no terminal:Bashphp artisan route:clear   # Limpa o cache de rotas
php artisan config:clear  # Limpa o cache de configuração