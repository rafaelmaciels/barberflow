# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]
### Added
- **Ambiente de DemonstraÃ§Ã£o (Railway):** Adicionado ao README o link oficial e as credenciais de acesso para o ambiente de testes (DemonstraÃ§Ã£o) hospedado no Railway.
- **RemarcaÃ§Ã£o na Fila:** ImplementaÃ§Ã£o de Janela Interativa (Modal Bootstrap) direto na tabela da Fila de Atendimento do Dashboard para reagendar um cliente. A alteraÃ§Ã£o para o status "Remarcado" intercepta a aÃ§Ã£o, busca via Fetch (API) horÃ¡rios disponÃ­veis em tempo real e reagenda com a nova data, sumindo imediatamente da fila de hoje.
- **Formas de Pagamento:** Ao concluir um agendamento, o sistema agora solicita a forma de pagamento (Pix, CrÃ©dito, DÃ©bito, EspÃ©cie) e salva automaticamente o tipo da transaÃ§Ã£o no relatÃ³rio financeiro, incluindo filtros por forma de pagamento.
- **Cancelamento AutomÃ¡tico (TolerÃ¢ncia):** Nova regra no Model de Agendamentos que converte automaticamente para "cancelado" clientes aguardando hÃ¡ mais de 1 hora do horÃ¡rio marcado. A limpeza Ã© disparada silenciosamente atravÃ©s da atualizaÃ§Ã£o da TV ou acessos ao Painel.
- **Pipeline CI/CD (GitHub Actions):** Deploy automatizado (`deploy-demo.yml`) configurado para atualizar a instÃ¢ncia de DemonstraÃ§Ã£o na AWS usando AWS Systems Manager (SSM) a cada push na branch principal.
- **ServiÃ§o de Cortesia (Fidelidade):** Novo atributo `is_admin_only` (Exclusivo para AdministraÃ§Ã£o) em ServiÃ§os. Permite criar serviÃ§os invisÃ­veis para clientes no site e para funcionÃ¡rios no painel. Somente Administradores podem aplicar esses serviÃ§os nos agendamentos.
- **Deploy AWS EC2:** AdiÃ§Ã£o de scripts de provisionamento de infraestrutura (`user-data.sh`) para AWS (LEMP stack) e `.env.producao` atualizado para uso do novo servidor e Certificado SSL Let's Encrypt.
- **MÃ³dulo de GestÃ£o de UsuÃ¡rios (RBAC):** CriaÃ§Ã£o de nÃ­veis de acesso diferenciados (Administrador vs FuncionÃ¡rio/Barbeiro).
- **VÃ­nculo de UsuÃ¡rio e Barbeiro:** Ao criar um usuÃ¡rio do tipo "FuncionÃ¡rio", ele Ã© vinculado a um barbeiro especÃ­fico, restringindo o acesso dele Ã  sua prÃ³pria agenda e impedindo visualizaÃ§Ã£o da agenda de outros.
- **ProteÃ§Ã£o contra ExclusÃ£o:** RemoÃ§Ã£o do botÃ£o e do acesso para exclusÃ£o de agendamentos e transaÃ§Ãµes financeiras para usuÃ¡rios de nÃ­vel "FuncionÃ¡rio" (somente Administrador pode excluir).
- RefatoraÃ§Ã£o visual global focada em UI/UX Premium (Design mais limpo e profissional, utilizando o tema Azul).
- Sistema nativo de Modo Escuro (Dark Mode) acionado por botÃµes â˜€ï¸ / ðŸŒ™ e persistido via `localStorage`.
- Limpeza global de classes Bootstrap hardcoded (migraÃ§Ã£o para o sistema de variÃ¡veis e esquema de cores automÃ¡tico).
- MÃ³dulo Instalador SaaS (Wizard web) contendo setup de banco de dados, SMTP, empresa e administrador inicial.
- MÃ³dulo de RelatÃ³rios completo com filtros dinÃ¢micos e exportaÃ§Ã£o automÃ¡tica nativa para PDF e Excel (Agendamentos, Financeiro e Desempenho).
- Painel "Fila Ao Vivo" na pÃ¡gina pÃºblica de agendamento (gatilho de escassez/prova social).
- MÃ³dulo de Bloqueios de Agenda (FÃ©rias/Folgas) com validaÃ§Ã£o dinÃ¢mica em tempo real no agendamento pÃºblico e backend.
- IntegraÃ§Ã£o de player do YouTube na tela da TV da RecepÃ§Ã£o (`/fila`), com player sem controles e em loop automÃ¡tico.
- Painel no Dashboard para gerenciar e salvar a URL do vÃ­deo do YouTube.
- Layout aprimorado da Tela da TV, priorizando espaÃ§o lateral para exibiÃ§Ã£o de vÃ­deo e lista compacta (mÃ¡ximo de 3) de clientes aguardando.
- Arquitetura inicial baseada no padrÃ£o SaaS.
- ConfiguraÃ§Ãµes do Git e arquivos de documentaÃ§Ã£o (README, CHANGELOG, etc).

### Fixed
- **Upload de Imagens:** AtualizaÃ§Ã£o no `SettingsController` e `BarberService` para explicitamente utilizar o disco `public` padrÃ£o de uploads no Laravel 11, corrigindo o problema de imagens que nÃ£o carregavam.
- **ExclusÃ£o de Barbeiros:** CorreÃ§Ã£o no botÃ£o de excluir da pÃ¡gina de Barbeiros para utilizar o evento `onsubmit` padrÃ£o, resolvendo a falha no funcionamento que existia devido Ã  lÃ³gica do SweetAlert.
- **Filtros de RelatÃ³rio Financeiro:** CorreÃ§Ã£o no backend e front-end para usar os enumeradores corretos do banco de dados (`entrada`/`saida`) no lugar de `receita`/`despesa`, resolvendo o problema de resultados em branco no filtro.
- **OrdenaÃ§Ã£o de RelatÃ³rios e Financeiro:** ForÃ§ada a ordenaÃ§Ã£o combinada por `data`, `hora` e `id` (descendente) no backend (e ajuste na renderizaÃ§Ã£o do DataTables) para garantir que os lanÃ§amentos mais recentes fiquem de fato no topo da lista, superando a ambiguidade quando existem vÃ¡rias transaÃ§Ãµes na mesma data.
- AlteraÃ§Ã£o do builder no `railway.json` de NIXPACKS para RAILPACK para forÃ§ar o uso do Node.js 22 e resolver incompatibilidades com o Vite 8.
- AdiÃ§Ã£o do arquivo `railway.json` para executar as migrations automaticamente no processo de Release (contorno para a limitaÃ§Ã£o de terminal no plano gratuito do Railway).
- CorreÃ§Ã£o nos requisitos do `composer.json` (`ext-gd`, `ext-zip` e `php ^8.4`) para permitir o deploy automÃ¡tico com sucesso no ambiente Nixpacks do Railway.
- CorreÃ§Ã£o de erro de sintaxe Javascript causado por comentÃ¡rios minificados em uma Ãºnica linha (afetou o agendamento pÃºblico, calendÃ¡rio de ediÃ§Ã£o e TV).
- **Dark Mode:** CorreÃ§Ã£o de classes CSS hardcoded (como bg-white) no painel de Fila de Atendimento do Dashboard, permitindo a correta renderizaÃ§Ã£o e leitura em modo escuro.
- **Dark Mode (SweetAlert):** AdiÃ§Ã£o de tema escuro global para todos os modais de notificaÃ§Ã£o interativos (SweetAlert2), alÃ©m da remoÃ§Ã£o de fundos amarelos (bg-warning) estÃ¡ticos no destaque de clientes em atendimento.


