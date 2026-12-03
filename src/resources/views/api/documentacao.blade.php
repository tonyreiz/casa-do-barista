<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentação API - Casa do Barista</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">

    <link rel="stylesheet" href="{{ asset('barista/css/style.css') }}">

</head>

<body>
    <div class="container-fluir">
        <!-- TÍTULO -->
        <div class="md-4">
            <h1 class="h3">Documentação API - Casa do Barista</h1>

            <p>Casa do Barista - API REST V1</p>
            <p>Documentação dos Endpoints do dispositivo</p>
        </div>

        <!-- INFROMAÇÕES -->

        <div class="alert">
            <strong>URL Base:</strong>
            <code>api/v1</code>
        </div>


        <!-- Sistema e leitura da mesa -->
        <div class="titulo">

            <h1>Sistema e leitura da mesa</h1>

            <p>Analise nosso sistema de leitura da mesa</p>
        </div>
        <div class="descricao">



            <div class="method">
                <ul class="coluna">
                    <strong>Método:</strong>

                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>
                </ul>
            </div>

            <div class="route">
                <ul class="coluna">
                    <strong>Rotas:</strong>

                    <li class="linha" style="display: block;">
                        <code>/produtos</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/mesas/validar-qr</code>
                    </li>
                </ul>

            </div>

            <div class="purpose">
                <ul class="coluna">

                    <strong>Propósito:</strong>

                    <li class="linha" style="display: block;">
                        <code>Busca, categoria, destaque e ativos</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Validar token da mesa, disponibilidade e contexto</code>
                    </li>
                </ul>
            </div>

            <div class="response">
                <ul class="coluna">
                    <strong>Resposta:</strong>

                    <li class="linha" style="display: block;">
                        <code class="sucess"> Implementado</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Conta e autenticação do cliente -->
        <div class="titulo">

            <h1>Conta e autenticação do cliente</h1>

            <p>Analise a conta e autenticação do cliente</p>
        </div>
        <div class="descricao">



            <div class="method">
                <ul class="coluna">
                    <strong>Método:</strong>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>POST</code>
                    </li>
                </ul>
            </div>

            <div class="route">
                <ul class="coluna">
                    <strong>Rotas:</strong>

                    <li class="linha" style="display: block;">
                        <code>/auth/cadastro</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/auth/login </code>
                    </li>


                    <li class="linha" style="display: block;">
                        <code>/auth/logout</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/auth/me</code>
                    </li>


                    <li class="linha" style="display: block;">
                        <code>/auth/esqueci-senha</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/auth/redefinir-senha </code>
                    </li>


                </ul>

            </div>

              

            <div class="purpose">
                <ul class="coluna">

                    <strong>Propósito:</strong>

                    <li class="linha" style="display: block;">
                        <code>Criar conta; e-mail único; senha hash</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Autenticar e emitir token</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Revogar token atual </code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Obter identidade autenticada </code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Solicitar recuperação de acesso</code>
                    </li>

           

                    <li class="linha" style="display: block;">
                        <code>Validar token e atualizar senha </code>
                    </li>

                    
                </ul>
            </div>

            <div class="response">
                <ul class="coluna">
                    <strong>Resposta:</strong>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>
                </ul>
            </div>

        </div>

        <!-- Home e cardápio -->
        <div class="titulo">

            <h1>Home e cardápio</h1>

            <p>Analise as páginas de home e cardápio</p>
        </div>
        <div class="descricao">



            <div class="method">
                <ul class="coluna">
                    <strong>Método:</strong>

                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>
                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>

                    <li class="metodo" style="display: block;">
                        <code>GET</code>
                    </li>
                </ul>
            </div>

            <div class="route">
                <ul class="coluna">
                    <strong>Rotas:</strong>

                    <li class="linha" style="display: block;">
                        <code>/categorias</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/produtos</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/produtos/{id} </code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>/produtos/{id}/opcoes </code>
                    </li>
                </ul>

            </div>

            <div class="purpose">
                <ul class="coluna">

                    <strong>Propósito:</strong>

                    <li class="linha" style="display: block;">
                        <code>Listar categorias ativas</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Busca, categoria, destaque e ativos</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Detalhes de produto disponível</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code>Personalizações configuradas, se houver</code>
                    </li>
                </ul>
            </div>


            <div class="response">
                <ul class="coluna">
                    <strong>Resposta:</strong>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="sucess">Implementado</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>

                    <li class="linha" style="display: block;">
                        <code class="previsto">Previsto</code>
                    </li>
                </ul>
            </div>

        </div>



    </div>
    <div class="api-modal" id="api-modal" aria-hidden="true">
        <div class="api-modal__painel" role="dialog" aria-modal="true" aria-labelledby="api-modal-titulo">
            <button class="api-modal__fechar" type="button" aria-label="Fechar">&times;</button>
            <h2 id="api-modal-titulo">Exemplo da API</h2>
            <p id="api-modal-resumo"></p>
            <div id="api-modal-info"></div>
            <pre><code id="api-modal-exemplo"></code></pre>
        </div>
    </div>
    <script>
        (() => {
            const exemploProdutos = {
                success: true,
                message: 'Produtos consultados com sucesso',
                total: 1,
                data: [{ id_produto: 1, nome_produto: 'Café espresso', id_categoria: 1, descricao_curta_produto: 'Café espresso tradicional', descricao_longa_produto: 'Café espresso preparado na hora.', valor_produto: '8.00', imagem_produto: 'espresso.jpg', destaque_produto: 0, status_produto: 'ATIVO' }]
            };
            const exemplosPrevistos = {
                '/produtos': { success: true, message: 'Produtos listados com sucesso', total: 1, data: [{ id: 1, nome: 'Café espresso', preco: 8.00, ativo: true }] },
                '/mesas/validar-qr': { sucesso: true, mensagem: 'Mesa validada', mesa: { id: 4, numero: 4, disponivel: true } },
                '/categorias': { success: true, data: [{ id: 1, nome: 'Cafés', ativa: true }] },
                '/produtos/{id}': { success: true, data: { id: 1, nome: 'Café espresso', descricao: 'Café espresso tradicional', preco: 8.00 } },
                '/produtos/{id}/opcoes': { success: true, data: [{ id: 1, nome: 'Tamanho', opcoes: ['Pequeno', 'Médio', 'Grande'] }] },
                '/auth/cadastro': { success: true, message: 'Conta criada com sucesso', data: { id: 12, nome: 'Ana Silva', email: 'ana@example.com' } },
                '/auth/login': { success: true, token: '1|token-de-exemplo', token_type: 'Bearer', data: { id: 12, nome: 'Ana Silva' } },
                '/auth/logout': { success: true, message: 'Sessão encerrada com sucesso' },
                '/auth/me': { success: true, data: { id: 12, nome: 'Ana Silva', email: 'ana@example.com' } },
                '/auth/esqueci-senha': { success: true, message: 'Se o e-mail estiver cadastrado, enviaremos as instruções' },
                '/auth/redefinir-senha': { success: true, message: 'Senha redefinida com sucesso' }
            };
            const modal = document.getElementById('api-modal');
            const resumo = document.getElementById('api-modal-resumo');
            const info = document.getElementById('api-modal-info');
            const codigo = document.getElementById('api-modal-exemplo');

            document.querySelectorAll('.response .sucess, .response .previsto').forEach((status, index) => {
                status.classList.add('api-status-clicavel');
                status.setAttribute('role', 'button');
                status.setAttribute('tabindex', '0');
                status.setAttribute('aria-label', 'Ver exemplo da API');
                const abrir = () => {
                    const secao = status.closest('.descricao');
                    const coluna = (seletor) => Array.from(secao.querySelectorAll(seletor + ' li'))[index];
                    const metodo = coluna('.method')?.textContent.trim() || 'GET';
                    const rota = coluna('.route')?.textContent.trim() || '/recurso';
                    const proposito = coluna('.purpose')?.textContent.trim() || '';
                    const implementado = status.classList.contains('sucess');
                    const payload = implementado ? exemploProdutos : (exemplosPrevistos[rota] || { success: true, message: 'Exemplo de resposta', data: {} });

                    document.getElementById('api-modal-titulo').textContent = implementado ? 'Endpoint implementado' : 'Exemplo previsto';
                    resumo.textContent = implementado ? 'Exemplo baseado na resposta atual da API.' : 'Exemplo ilustrativo da resposta esperada para este endpoint.';
                    info.innerHTML = `<div class="api-modal__metadados"><div><span>Método</span><code>${metodo}</code></div><div><span>Rota</span><code>${implementado ? '/api/v1/produto' : rota}</code></div></div>${implementado ? `<div class="api-modal__detalhes"><strong>O que essa rota retorna</strong><p>${proposito}. A resposta inclui o status da operação, uma mensagem, o total encontrado e os dados dos produtos ativos.</p></div>` : ''}<h3 class="api-modal__codigo-titulo">Exemplo de resposta</h3>`;
                    codigo.textContent = JSON.stringify(payload, null, 2);
                    modal.classList.add('aberto');
                    modal.setAttribute('aria-hidden', 'false');
                    modal.querySelector('.api-modal__fechar').focus();
                };
                status.addEventListener('click', abrir);
                status.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); abrir(); }
                });
            });
            const fechar = () => { modal.classList.remove('aberto'); modal.setAttribute('aria-hidden', 'true'); };
            modal.querySelector('.api-modal__fechar').addEventListener('click', fechar);
            modal.addEventListener('click', (event) => { if (event.target === modal) fechar(); });
            document.addEventListener('keydown', (event) => { if (event.key === 'Escape') fechar(); });
        })();
    </script>
</body>

</html>
