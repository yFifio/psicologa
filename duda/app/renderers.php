<?php

function renderLoginPage() {
    $error = $_GET['error'] ?? null;
?>
    <div class="w-full max-w-md mx-auto h-full p-8 flex flex-col justify-center items-center text-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-500 mb-4">
            <path d="M12 8V4H8" /><rect width="16" height="12" x="4" y="8" rx="2" /><path d="M2 14h2" /><path d="M20 14h2" /><path d="M15 13h-2.5" /><path d="M12.5 13H10" /><path d="m10 16.5 1.5-3 1.5 3" />
        </svg>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Mente em Foco</h1>
        <p class="text-gray-600 mb-10">Sua mente em foco, todos os dias.</p>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Email ou senha incorretos.</span>
            </div>
        <?php endif; ?>

        <form action="index.php" method="post" class="w-full">
            <input type="hidden" name="action" value="login">
            <div class="mb-4 text-left">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="seu.email@exemplo.com">
            </div>
            <div class="mb-6 text-left">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <input type="password" id="password" name="password" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="••••••••">
            </div>

            <button type="submit" class="w-full bg-purple-600 text-white font-semibold p-4 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200">
                Entrar
            </button>
        </form>
        
        <div class="text-center mt-6">
            <span class="text-sm text-gray-600">Não tem uma conta?</span>
            <a href="index.php?page=register" class="text-sm text-purple-600 font-semibold hover:underline">Registre-se</a>
        </div>
    </div>
<?php
}

// --- Funções do Paciente ---

function renderPacienteHome() {
    checkAuth('paciente'); // Verifica se é paciente
    $nome = htmlspecialchars($_SESSION['user_nome']);
    global $pdo; // Precisamos do PDO para a verificação

    // Verifica se o paciente já tem um psicólogo
    $stmt_check = $pdo->prepare("SELECT psicologo_id FROM pacientes WHERE id = ?");
    $stmt_check->execute([$_SESSION['user_id']]);
    $tem_psicologo = $stmt_check->fetchColumn();

    $success_message = $_GET['success'] ?? null;
?>
    <!-- Header "Como você está?" -->
    <div class="p-6 bg-purple-50 rounded-b-3xl shadow-sm">
        <div class="flex justify-between items-center mb-4">
            <a href="index.php?action=logout" class="bg-gray-200 text-gray-700 rounded-full p-3 shadow-md hover:bg-gray-300" title="Sair"><i data-lucide="log-out"></i></a>
            <button onclick="toggleModal(true)" class="bg-red-500 text-white rounded-full p-3 shadow-md hover:bg-red-600" title="SOS"><i data-lucide="siren"></i></button>
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Olá, <?php echo $nome; ?>!</h1>
        <p class="text-lg text-gray-600 mb-6">Como você está se sentindo hoje?</p>
        <div class="flex justify-around bg-white p-3 rounded-lg shadow-sm">
            <?php
            $moods = [
                ['icon' => 'smile', 'label' => 'Feliz', 'color' => 'text-yellow-500'],
                ['icon' => 'meh', 'label' => 'Neutro', 'color' => 'text-blue-500'],
                ['icon' => 'frown', 'label' => 'Triste', 'color' => 'text-indigo-500'],
                ['icon' => 'angry', 'label' => 'Irritada', 'color' => 'text-red-500'],
                ['icon' => 'loader-2', 'label' => 'Ansiosa', 'color' => 'text-purple-500'],
            ];
            foreach ($moods as $mood) {
                echo "<a href='index.php?action=checkin&humor={$mood['label']}' class='flex flex-col items-center {$mood['color']} hover:opacity-75 transition-opacity'>";
                echo "<i data-lucide='{$mood['icon']}' class='w-10 h-10 mb-1'></i>";
                echo "<span class='text-xs font-medium'>{$mood['label']}</span>";
                echo "</a>";
            }
            ?>
        </div>
    </div>

    <!-- Conteúdo Principal -->
    <div class="p-6 space-y-6">
        <?php if ($success_message === 'psicologo_selected'): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative w-full" role="alert">
                Psicólogo(a) selecionado(a) com sucesso!
            </div>
        <?php endif; ?>

        <?php if (!$tem_psicologo): ?>
        <a href="index.php?page=paciente_selecionar_psicologo" class="block p-5 bg-yellow-100 rounded-xl shadow-lg hover:shadow-xl transition-shadow border-2 border-yellow-300">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-yellow-200 rounded-lg"><i data-lucide="user-plus" class="text-yellow-700"></i></div>
                <div><h2 class="text-lg font-semibold text-yellow-800">Escolha seu Psicólogo</h2><p class="text-yellow-700">Selecione um profissional para te acompanhar.</p></div>
                <i data-lucide="chevron-right" class="text-yellow-600 ml-auto"></i>
            </div>
        </a>
        <?php endif; ?>
        <a href="index.php?page=paciente_diario" class="block p-5 bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-green-100 rounded-lg"><i data-lucide="book-open" class="text-green-600"></i></div>
                <div><h2 class="text-lg font-semibold text-gray-800">Diário Guiado</h2><p class="text-gray-500">Vamos refletir sobre o seu dia?</p></div>
                <i data-lucide="chevron-right" class="text-gray-400 ml-auto"></i>
            </div>
        </a>
        <a href="index.php?page=paciente_sos" class="block p-5 bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-blue-100 rounded-lg"><i data-lucide="heart-pulse" class="text-blue-600"></i></div>
                <div><h2 class="text-lg font-semibold text-gray-800">SOS Mente</h2><p class="text-gray-500">Ferramentas para se acalmar agora.</p></div>
                <i data-lucide="chevron-right" class="text-gray-400 ml-auto"></i>
            </div>
        </a>
        <a href="index.php?page=paciente_aprender" class="block p-5 bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow">
            <div class="flex items-center space-x-4">
                <div class="p-3 bg-yellow-100 rounded-lg"><i data-lucide="lightbulb" class="text-yellow-600"></i></div>
                <div><h2 class="text-lg font-semibold text-gray-800">Espaço de Aprendizado</h2><p class="text-gray-500">Conteúdos da sua psicóloga.</p></div>
                <i data-lucide="chevron-right" class="text-gray-400 ml-auto"></i>
            </div>
        </a>
    </div>
    <?php renderPacienteNav('home'); ?>
<?php
}


function renderRegisterPage() {
    $error = $_GET['error'] ?? null;
    $error_message = '';
    if ($error === 'empty') {
        $error_message = 'Todos os campos são obrigatórios.';
    } elseif ($error === 'exists') {
        $error_message = 'Este email já está cadastrado.';
    }
?>
    <div class="w-full max-w-md mx-auto h-full p-8 flex flex-col justify-center items-center text-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-purple-500 mb-4"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Crie sua Conta</h1>
        <p class="text-gray-600 mb-10">Comece sua jornada com o Mente em Foco.</p>

        <?php if ($error_message): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline"><?php echo $error_message; ?></span>
            </div>
        <?php endif; ?>

        <form action="index.php" method="post" class="w-full">
            <input type="hidden" name="action" value="register">
            <div class="mb-4 text-left">
                <label for="nome" class="block text-sm font-medium text-gray-700 mb-1">Nome Completo</label>
                <input type="text" id="nome" name="nome" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="Seu nome">
            </div>
            <div class="mb-4 text-left">
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="seu.email@exemplo.com">
            </div>
            <div class="mb-4 text-left">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Senha</label>
                <input type="password" id="password" name="password" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="••••••••">
            </div>
            <div class="mb-6 text-left">
                <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">Eu sou</label>
                <select id="tipo" name="tipo" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400">
                    <option value="paciente">Paciente</option>
                    <option value="psicologo">Psicólogo</option>
                </select>
            </div>

            <button type="submit" class="w-full bg-purple-600 text-white font-semibold p-4 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200">
                Registrar
            </button>
        </form>
        
        <div class="text-center mt-6">
            <span class="text-sm text-gray-600">Já tem uma conta?</span>
            <a href="index.php?page=login" class="text-sm text-purple-600 font-semibold hover:underline">Faça Login</a>
        </div>
    </div>
<?php
}

function renderPacienteSelecionarPsicologo($pdo) {
    checkAuth('paciente');

    // Busca todos os usuários que são psicólogos
    // Modificado para JOIN com a tabela 'psicologos' para garantir que apenas psicólogos válidos sejam listados
    $stmt = $pdo->prepare("
        SELECT u.id, u.nome 
        FROM usuarios u 
        JOIN psicologos p ON u.id = p.id WHERE u.tipo = 'psicologo' ORDER BY u.nome");
    $stmt->execute();
    $psicologos = $stmt->fetchAll();
?>
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="index.php?page=paciente_home" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <h1 class="text-2xl font-bold text-gray-800 ml-4">Selecionar Psicólogo(a)</h1>
        </div>
        <p class="text-gray-600 mb-6">Escolha um profissional da lista abaixo para iniciar seu acompanhamento.</p>

        <?php if (empty($psicologos)): ?>
            <p class="text-gray-500 text-center">Nenhum psicólogo disponível no momento.</p>
        <?php else: ?>
            <form action="index.php" method="post" class="space-y-4">
                <input type="hidden" name="action" value="select_psicologo">
                <div class="space-y-3">
                    <?php foreach ($psicologos as $psicologo): ?>
                    <label class="flex items-center bg-white p-4 rounded-xl shadow-lg cursor-pointer hover:bg-purple-50 transition">
                        <input type="radio" name="psicologo_id" value="<?php echo $psicologo['id']; ?>" class="h-5 w-5 text-purple-600 border-gray-300 focus:ring-purple-500">
                        <div class="ml-4 flex items-center">
                             <img src="https://placehold.co/40x40/E9D5FF/6B21A8?text=<?php echo substr($psicologo['nome'], 0, 1); ?>" alt="Avatar" class="w-10 h-10 rounded-full mr-3">
                             <span class="text-lg font-medium text-gray-800"><?php echo htmlspecialchars($psicologo['nome']); ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full bg-purple-600 text-white font-semibold p-4 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200">
                        Confirmar Seleção
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
    <?php // A navegação pode ser omitida ou simplificada aqui, já que é uma tela de ação única ?>
    <div class="h-20"></div>
<?php
}

function renderPacienteDiario() {
    checkAuth('paciente');
?>
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="index.php?page=paciente_home" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <h1 class="text-2xl font-bold text-gray-800 ml-4">Diário Guiado</h1>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg space-y-6">
            <p class="text-gray-600">Use este espaço para registrar um evento e como você se sentiu. Lembre-se do modelo TCC.</p>
            <form action="index.php" method="post" class="space-y-6">
                <input type="hidden" name="action" value="diary">
                <div>
                    <label class="font-semibold text-gray-700 mb-1 block">1. Situação</label>
                    <p class="text-sm text-gray-500 mb-2">O que aconteceu? Onde? Com quem?</p>
                    <textarea name="situacao" class="w-full p-3 border border-gray-300 rounded-lg h-24" placeholder="Ex: Tive uma discussão com..."></textarea>
                </div>
                <div>
                    <label class="font-semibold text-gray-700 mb-1 block">2. Pensamento</label>
                    <p class="text-sm text-gray-500 mb-2">O que passou pela sua cabeça naquele momento?</p>
                    <textarea name="pensamento" class="w-full p-3 border border-gray-300 rounded-lg h-24" placeholder="Eu pensei que..."></textarea>
                </div>
                <div>
                    <label class="font-semibold text-gray-700 mb-1 block">3. Emoção</label>
                    <p class="text-sm text-gray-500 mb-2">Quais emoções você sentiu? (Ex: Raiva, Medo, Tristeza)</p>
                    <input name="emocao" type="text" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Eu me senti...">
                </div>
                <div>
                    <label class="font-semibold text-gray-700 mb-1 block">4. Resposta Alternativa</label>
                    <p class="text-sm text-gray-500 mb-2">Existe uma forma mais realista ou útil de ver essa situação?</p>
                    <textarea name="resposta_alternativa" class="w-full p-3 border border-gray-300 rounded-lg h-24" placeholder="Talvez..."></textarea>
                </div>
                <div>
                    <label class="font-semibold text-gray-700 mb-1 block">5. Reavaliação</label>
                    <p class="text-sm text-gray-500 mb-2">Como você se sente sobre a situação agora?</p>
                    <input name="reavaliacao" type="text" class="w-full p-3 border border-gray-300 rounded-lg" placeholder="Agora eu me sinto...">
                </div>
                <div class="flex items-center justify-between pt-4">
                    <div class="flex items-center">
                        <input id="share" name="share" type="checkbox" checked class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                        <label for="share" class="ml-2 block text-sm text-gray-700">Compartilhar com psicólogo</label>
                    </div>
                    <button type="submit" class="bg-purple-600 text-white font-semibold py-2 px-6 rounded-lg hover:bg-purple-700 transition-colors">
                        Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
    <?php renderPacienteNav('diario'); ?>
<?php
}

function renderPacienteSOS() {
    checkAuth('paciente');
?>
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="index.php?page=paciente_home" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <h1 class="text-2xl font-bold text-gray-800 ml-4">SOS Mente</h1>
        </div>
        <p class="text-gray-600 mb-6">Ferramentas rápidas para te ajudar a encontrar o equilíbrio.</p>
        <div class="space-y-4">
            <!-- Respiração -->
            <div class="bg-white p-5 rounded-xl shadow-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Respiração Guiada</h2>
                <div class="flex flex-col items-center justify-center p-4">
                    <div class="breathing-circle w-32 h-32 bg-purple-200 rounded-full flex items-center justify-center">
                        <span class="breathing-text font-medium text-purple-700">Inspire</span>
                    </div>
                </div>
                <p class="text-center text-gray-500 mt-2">Siga a animação. Inspire quando o círculo crescer, expire quando diminuir.</p>
            </div>
            <!-- Grounding -->
            <div class="bg-white p-5 rounded-xl shadow-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-4">Técnica de Grounding (5-4-3-2-1)</h2>
                <ul class="space-y-3 list-inside text-gray-700">
                    <li class="flex items-center"><i data-lucide="eye" class="w-5 h-5 text-purple-500 mr-3"></i><strong>5 coisas</strong> que você pode ver.</li>
                    <li class="flex items-center"><i data-lucide="hand" class="w-5 h-5 text-purple-500 mr-3"></i><strong>4 coisas</strong> que você pode tocar.</li>
                    <li class="flex items-center"><i data-lucide="ear" class="w-5 h-5 text-purple-500 mr-3"></i><strong>3 coisas</strong> que você pode ouvir.</li>
                    <li class="flex items-center"><i data-lucide="wind" class="w-5 h-5 text-purple-500 mr-3"></i><strong>2 coisas</strong> que você pode cheirar.</li>
                    <li class="flex items-center"><i data-lucide="smile" class="w-5 h-5 text-purple-500 mr-3"></i><strong>1 coisa</strong> que você pode provar.</li>
                </ul>
            </div>
        </div>
    </div>
    <?php renderPacienteNav('sos'); ?>
<?php
}

function renderPacienteRelatorios($pdo) {
    checkAuth('paciente');
    $paciente_id = $_SESSION['user_id'];
    
    // Busca os últimos 7 registros de humor diretamente aqui para embutir no HTML
    $stmt_mood = $pdo->prepare("SELECT humor, data FROM checkins_humor WHERE paciente_id = ? ORDER BY data DESC LIMIT 7");
    $stmt_mood->execute([$paciente_id]);
    $humores_raw = array_reverse($stmt_mood->fetchAll());

    // Simplifica os dados para o frontend. O JS cuidará da apresentação (cor, altura).
    $mood_data_for_js = array_map(function($item) {
        return ['humor' => $item['humor'], 'data_formatada' => date('d/m H:i', strtotime($item['data']))];
    }, $humores_raw);

    $initial_mood_data_json = htmlspecialchars(json_encode($mood_data_for_js), ENT_QUOTES, 'UTF-8');

    $stmt_diario = $pdo->prepare("SELECT emocao FROM diarios WHERE paciente_id = ? AND emocao != '' ORDER BY data DESC LIMIT 5");
    $stmt_diario->execute([$paciente_id]);
    $emocoes = $stmt_diario->fetchAll();

?>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Seus Relatórios</h1>
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Seu Humor Recente</h2>
            <!-- Os dados de humor serão renderizados aqui pelo dashboard.js (anteriormente mood-chart-container) -->
            <div id="mood-display-container" 
                 data-patient-id="<?php echo $paciente_id; ?>" data-mood-initial-data='<?php echo $initial_mood_data_json; ?>'>
                <p class="text-gray-500 text-center py-10">Carregando dados de humor...</p>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Insights</h2>
            <ul class="space-y-3 list-inside text-gray-700">
                <li class="flex items-start"><i data-lucide="bar-chart-2" class="w-5 h-5 text-purple-500 mr-3 mt-1"></i><span>Acompanhe seus registros de humor para identificar padrões.</span></li>
                <?php if ($emocoes): ?>
                <li class="flex items-start"><i data-lucide="book-open" class="w-5 h-5 text-purple-500 mr-3 mt-1"></i><span>Emoções recentes no diário: "<?php echo htmlspecialchars(implode('", "', array_column($emocoes, 'emocao'))); ?>"</span></li>
                <?php endif; ?>
            </ul>
        </div>
        <div class="mt-6">
            <a href="index.php?page=paciente_aprender" class="block w-full bg-purple-600 text-white font-semibold p-4 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200 text-center">
                <i data-lucide="book-open" class="inline-block mr-2"></i>
                Acessar Espaço de Aprendizado
            </a>
        </div>
    </div>
    <?php renderPacienteNav('relatorios'); ?>
<?php
}

function renderPacienteAprender($pdo) {
    checkAuth('paciente');
    
    // Busca o ID do psicólogo do paciente
    $stmt_psico = $pdo->prepare("SELECT psicologo_id FROM pacientes WHERE id = ?");
    $stmt_psico->execute([$_SESSION['user_id']]);
    $psicologo_id = $stmt_psico->fetchColumn();
    
    // Busca conteúdos daquele psicólogo
    $stmt_conteudo = $pdo->prepare("SELECT * FROM conteudos WHERE psicologo_id = ? AND tipo = 'forum_post' ORDER BY criado_em DESC"); // Filtra apenas posts do tipo 'forum_post'
    $stmt_conteudo->execute([$psicologo_id]);
    $conteudos = $stmt_conteudo->fetchAll();
?>
    <div class="p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Espaço de Aprendizado</h1>
        <p class="text-gray-600 mb-6">Conteúdos selecionados pela sua psicóloga para te auxiliar na sua jornada.</p>
        <div class="space-y-4">
            <?php if (empty($conteudos) && $psicologo_id): ?>
                <p class="text-gray-500 text-center py-10">Sua psicóloga ainda não publicou nenhum conteúdo.</p>
            <?php elseif (empty($conteudos) && !$psicologo_id): ?>
                <p class="text-gray-500 text-center py-10">Você precisa selecionar um psicólogo para ver o conteúdo.</p>
            <?php endif; ?>
            <?php foreach ($conteudos as $item): ?>
            <div class="bg-white p-5 rounded-xl shadow-lg">
                <h2 class="text-lg font-semibold text-gray-800 mb-2"><?php echo htmlspecialchars($item['titulo']); ?></h2>
                <p class="text-gray-700 mb-3"><?php echo nl2br(htmlspecialchars($item['descricao'])); ?></p>
                <div class="text-xs text-gray-500">Publicado em: <?php echo date('d/m/Y H:i', strtotime($item['criado_em'])); ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPacienteNav('aprender'); ?>
<?php
}

function renderPacienteChat($pdo) {
    checkAuth('paciente');
    $paciente_id = $_SESSION['user_id'];
    $paciente_nome = htmlspecialchars($_SESSION['user_nome']);

    // Busca o psicólogo atribuído ao paciente
    $stmt_psico = $pdo->prepare("SELECT p.psicologo_id, u.nome as psicologo_nome FROM pacientes p JOIN usuarios u ON p.psicologo_id = u.id WHERE p.id = ?");
    $stmt_psico->execute([$paciente_id]);
    $psicologo_info = $stmt_psico->fetch();

    $psicologo_id = $psicologo_info['psicologo_id'] ?? null;
    $psicologo_nome = $psicologo_info['psicologo_nome'] ?? 'Nenhum Psicólogo Atribuído';

    if (!$psicologo_id) {
        // Se não houver psicólogo atribuído, redireciona para a página de seleção
        header("Location: index.php?page=paciente_selecionar_psicologo&error=no_psicologo_for_chat");
        exit;
    }
?>
    <div class="p-6 flex flex-col h-full">
        <div class="flex items-center mb-6">
            <a href="index.php?page=paciente_home" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <img src="https://placehold.co/40x40/E9D5FF/6B21A8?text=<?php echo substr($psicologo_nome, 0, 1); ?>" alt="Avatar do Psicólogo" class="w-10 h-10 rounded-full ml-4">
            <h1 class="text-2xl font-bold text-gray-800 ml-3">Chat com <?php echo htmlspecialchars($psicologo_nome); ?></h1>
        </div>

        <!-- Caixa de Mensagens -->
        <div id="chat-box" class="flex-1 bg-gray-100 p-4 rounded-lg overflow-y-auto mb-4"
             data-sender-id="<?php echo $paciente_id; ?>"
             data-receiver-id="<?php echo $psicologo_id; ?>">
            <p class="text-gray-500 text-center py-10">Carregando mensagens...</p>
        </div>

        <!-- Formulário de Envio de Mensagens -->
        <form id="chat-form" class="flex items-center bg-white p-3 rounded-lg shadow-md">
            <input type="text" id="message-input" placeholder="Digite sua mensagem..." class="flex-1 p-2 border-none focus:outline-none">
            <button type="submit" class="bg-purple-600 text-white p-2 rounded-lg ml-2 hover:bg-purple-700">
                <i data-lucide="send" class="w-5 h-5"></i>
            </button>
        </form>
    </div>
    <?php renderPacienteNav('chat'); ?>
    <!-- Inclui o script de chat -->
    <script src="chat.js" defer></script>
<?php
}

function renderPacienteNav($activePage) {
    // ... (Esta função não precisa de $pdo e permanece a mesma) ...
    $navItems = [
        'home' => ['icon' => 'home', 'label' => 'Início', 'page' => 'paciente_home'],
        'diario' => ['icon' => 'book-open', 'label' => 'Diário', 'page' => 'paciente_diario'],
        'relatorios' => ['icon' => 'bar-chart-2', 'label' => 'Relatórios', 'page' => 'paciente_relatorios'],
        'chat' => ['icon' => 'message-circle', 'label' => 'Chat', 'page' => 'paciente_chat'], // Substituído 'Aprender' por 'Chat'
    ];
?>
    <!-- Navegação Inferior Fixa -->
    <div class="h-20"></div> <!-- Espaçador para o conteúdo não ficar embaixo da nav -->
    <nav class="fixed bottom-0 left-0 right-0 w-full max-w-md mx-auto bg-white border-t border-gray-200 shadow-t-lg">
        <div class="flex justify-around h-20 items-center">
            <?php
            foreach ($navItems as $key => $item) {
                $isActive = ($key === $activePage);
                $colorClass = $isActive ? 'text-purple-600' : 'text-gray-400';
                echo "<a href='index.php?page={$item['page']}' class='flex flex-col items-center justify-center w-full {$colorClass} hover:text-purple-500 transition-colors'>";
                echo "<i data-lucide='{$item['icon']}' class='w-7 h-7 mb-1'></i>";
                echo "<span class='text-xs font-medium'>{$item['label']}</span>";
                echo "</a>";
            }
            ?>
        </div>
    </nav>
<?php
}

// --- Funções do Psicólogo ---

function renderPsicologoHome($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $psicologo_nome = htmlspecialchars($_SESSION['user_nome']);

    // Busca pacientes
    $stmt_pac = $pdo->prepare("SELECT u.id, u.nome FROM usuarios u JOIN pacientes p ON u.id = p.id WHERE p.psicologo_id = ?");
    $stmt_pac->execute([$psicologo_id]);
    $pacientes = $stmt_pac->fetchAll();

    // Busca alertas (pacientes com humor 'Triste' nos últimos 3 dias)
    $stmt_alert = $pdo->prepare("
        SELECT DISTINCT u.id, u.nome
        FROM usuarios u
        JOIN pacientes p ON u.id = p.id
        JOIN checkins_humor h ON u.id = h.paciente_id
        WHERE p.psicologo_id = ? AND h.humor IN ('Triste', 'Ansiosa') AND h.data >= CURDATE() - INTERVAL 3 DAY
    ");
    $stmt_alert->execute([$psicologo_id]);
    $alertas = $stmt_alert->fetchAll();
?>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Olá, <?php echo $psicologo_nome; ?>!</h1>
            <a href="index.php?action=logout" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="log-out"></i></a>
        </div>

        <!-- Lista de Pacientes -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Meus Pacientes (<?php echo count($pacientes); ?>)</h2>
        <div class="space-y-4">
            <?php foreach ($pacientes as $paciente): ?>
            <a href="index.php?page=psicologo_paciente&id=<?php echo $paciente['id']; ?>" class="block w-full bg-white p-5 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($paciente['nome'], 0, 1); ?>" alt="[Imagem de Paciente]" class="w-12 h-12 rounded-full">
                    <div class="flex-1">
                        <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($paciente['nome']); ?></h3>
                    </div>
                    <i data-lucide="chevron-right" class="text-gray-400"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPsicologoNav('home'); ?>
<?php
}

function renderPsicologoMeusPacientes($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];

    // Busca todos os pacientes atribuídos a este psicólogo
    $stmt = $pdo->prepare("
        SELECT 
            u.id, 
            u.nome,
            u.email
        FROM usuarios u
        JOIN pacientes p ON u.id = p.id
        WHERE p.psicologo_id = ?
        ORDER BY u.nome
    ");
    $stmt->execute([$psicologo_id]);
    $pacientes = $stmt->fetchAll();
?>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Meus Pacientes</h1>
            <a href="index.php?action=logout" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="log-out"></i></a>
        </div>
        <p class="text-gray-600 mb-6">Selecione um paciente para ver o diário de sessões e detalhes.</p>

        <div class="space-y-4">
            <?php if (empty($pacientes)): ?>
                <p class="text-gray-500 text-center py-10">Você ainda não tem pacientes atribuídos. Atribua um paciente na seção "Gerenciar Pacientes".</p>
            <?php endif; ?>
            <?php foreach ($pacientes as $paciente): ?>
            <a href="index.php?page=psicologo_paciente&id=<?php echo $paciente['id']; ?>" class="block w-full bg-white p-5 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($paciente['nome'], 0, 1); ?>" alt="Avatar" class="w-12 h-12 rounded-full">
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800 truncate"><?php echo htmlspecialchars($paciente['nome']); ?></h3>
                        </div>
                        <p class="text-sm text-gray-500 truncate"><?php echo htmlspecialchars($paciente['email']); ?></p>
                    </div>
                    <i data-lucide="chevron-right" class="text-gray-400"></i>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPsicologoNav('pacientes'); ?>
<?php
}

function renderPsicologoPacienteDetalhe($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $paciente_id = $_GET['id'] ?? null;

    if (!$paciente_id) { header("Location: index.php?page=psicologo_home"); exit; }

    // Validação de segurança: Este paciente pertence a este psicólogo?
    $stmt_val = $pdo->prepare("SELECT u.nome FROM usuarios u JOIN pacientes p ON u.id = p.id WHERE p.id = ? AND p.psicologo_id = ?");
    $stmt_val->execute([$paciente_id, $psicologo_id]);
    $paciente_nome = $stmt_val->fetchColumn();

    if (!$paciente_nome) {
        // Se o paciente não for atribuído a este psicólogo, ou não existir
        header("Location: index.php?page=psicologo_home");
        exit;
    }
    
    // Busca os últimos 7 registros de humor
    $stmt_mood = $pdo->prepare("SELECT humor, data FROM checkins_humor WHERE paciente_id = ? ORDER BY data DESC LIMIT 7");
    $stmt_mood->execute([$paciente_id]);
    $humores_raw = array_reverse($stmt_mood->fetchAll());
    $mood_data_for_js = array_map(function($item) {
        return ['humor' => $item['humor'], 'data_formatada' => date('d/m H:i', strtotime($item['data']))];
    }, $humores_raw);
    $initial_mood_data_json = htmlspecialchars(json_encode($mood_data_for_js), ENT_QUOTES, 'UTF-8');

    // Busca diários compartilhados
    $stmt_diarios = $pdo->prepare("SELECT * FROM diarios WHERE paciente_id = ? AND compartilhado = 1 ORDER BY data DESC");
    $stmt_diarios->execute([$paciente_id]);
    $diarios = $stmt_diarios->fetchAll();

    // Busca anotações de sessão
    $stmt_notes = $pdo->prepare("SELECT * FROM session_notes WHERE psicologo_id = ? AND paciente_id = ? ORDER BY created_at DESC");
    $stmt_notes->execute([$psicologo_id, $paciente_id]);
    $session_notes = $stmt_notes->fetchAll();

    // Busca gravações de áudio
    $stmt_audio = $pdo->prepare("SELECT * FROM patient_audio_records WHERE psicologo_id = ? AND paciente_id = ? ORDER BY uploaded_at DESC");
    $stmt_audio->execute([$psicologo_id, $paciente_id]);
    $audio_records = $stmt_audio->fetchAll();

    $error = $_GET['error'] ?? null;
    $success = $_GET['success'] ?? null;

?>
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="index.php?page=psicologo_meus_pacientes" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <img src="https://placehold.co/40x40/E9D5FF/6B21A8?text=<?php echo substr($paciente_nome, 0, 1); ?>" alt="[Imagem de Paciente]" class="w-10 h-10 rounded-full ml-4">
            <h1 class="text-2xl font-bold text-gray-800 ml-3"><?php echo htmlspecialchars($paciente_nome); ?></h1>
        </div>
        
        <?php if ($error === 'invalid_audio_type'): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Tipo de arquivo de áudio inválido. Apenas MP3, WAV, OGG, M4A são permitidos.</span>
            </div>
        <?php elseif ($error === 'audio_upload_failed'): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Falha ao fazer upload do arquivo de áudio.</span>
            </div>
        <?php elseif ($error === 'audio_not_found_or_unauthorized'): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Áudio não encontrado ou você não tem permissão para excluí-lo.</span>
            </div>
        <?php endif; ?>
        <?php if ($success === 'details_saved'): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Detalhes do paciente salvos com sucesso!</span>
            </div>
        <?php elseif ($success === 'audio_deleted'): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Áudio excluído com sucesso!</span>
            </div>
        <?php endif; ?>

        <!-- Seção de Anotações e Áudio (Diário Pessoal do Psicólogo) -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Diário da Sessão</h2>
            <form action="index.php" method="post" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="action" value="save_patient_details">
                <input type="hidden" name="paciente_id" value="<?php echo $paciente_id; ?>">
                <div>
                    <label for="note_text" class="block text-sm font-medium text-gray-700 mb-1">Nova Anotação</label>
                    <textarea id="note_text" name="note_text" rows="4" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="Escreva suas anotações sobre a sessão aqui..."></textarea>
                </div>
                <div>
                    <label for="audio_file" class="block text-sm font-medium text-gray-700 mb-1">Anexar Áudio da Sessão</label>
                    <input type="file" id="audio_file" name="audio_file" accept="audio/mpeg,audio/wav,audio/ogg,audio/mp4" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200">
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white font-semibold p-3 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200">
                    Salvar no Diário
                </button>
            </form>
        </div>

        <!-- Histórico de Anotações e Áudios -->
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Histórico de Sessões</h2>
            <div class="space-y-4">
                <?php if (empty($session_notes) && empty($audio_records)): ?>
                    <p class="text-gray-500 text-center py-4">Nenhum histórico de anotações ou áudios para este paciente.</p>
                <?php endif; ?>
                <!-- Lista de Áudios -->
                <?php foreach ($audio_records as $audio): ?>
                    <div class="flex items-center justify-between bg-gray-50 p-3 rounded-lg">
                        <div class="flex items-center">
                            <i data-lucide="mic" class="w-5 h-5 text-gray-600 mr-3"></i>
                            <span class="text-sm text-gray-700">Áudio de <?php echo date('d/m/Y H:i', strtotime($audio['uploaded_at'])); ?></span>
                        </div>
                        <div class="flex items-center space-x-2">
                            <button onclick="alert('Funcionalidade de transcrição ainda não implementada.')" class="p-2 text-blue-600 hover:bg-blue-100 rounded-lg" title="Transcrever Áudio (Em breve)">
                                <i data-lucide="file-text" class="w-5 h-5"></i>
                            </button>
                            <a href="<?php echo htmlspecialchars($audio['file_path']); ?>" download class="p-2 text-green-600 hover:bg-green-100 rounded-lg" title="Baixar Áudio">
                                <i data-lucide="download" class="w-5 h-5"></i>
                            </a>
                            <a href="index.php?action=delete_audio&id=<?php echo $audio['id']; ?>&paciente_id=<?php echo $paciente_id; ?>" onclick="return confirm('Tem certeza que deseja excluir este áudio?');" class="p-2 text-red-600 hover:bg-red-100 rounded-lg" title="Excluir Áudio">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <!-- Lista de Anotações -->
                <?php foreach ($session_notes as $note): ?>
                    <div class="bg-gray-50 p-3 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">Anotação de <?php echo date('d/m/Y H:i', strtotime($note['created_at'])); ?></p>
                        <p class="text-sm text-gray-800"><?php echo nl2br(htmlspecialchars($note['note_text'])); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Humor da Paciente (Últimos 7 dias)</h2>
            <div id="mood-display-container" 
                 data-patient-id="<?php echo $paciente_id; ?>" data-mood-initial-data='<?php echo $initial_mood_data_json; ?>'>
                <p class="text-gray-500 text-center py-10">Carregando dados de humor...</p>
            </div>
        </div>

        <!-- Seção de Chat para o Psicólogo -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Chat com <?php echo htmlspecialchars($paciente_nome); ?></h2>
        <div class="bg-white p-6 rounded-xl shadow-lg mb-6 flex flex-col h-96">
            <!-- Caixa de Mensagens -->
            <div id="chat-box" class="flex-1 bg-gray-100 p-4 rounded-lg overflow-y-auto mb-4"
                 data-sender-id="<?php echo $psicologo_id; ?>"
                 data-receiver-id="<?php echo $paciente_id; ?>">
                <p class="text-gray-500 text-center py-10">Carregando mensagens...</p>
            </div>

            <!-- Formulário de Envio de Mensagens -->
            <form id="chat-form" class="flex items-center bg-white p-3 rounded-lg shadow-md">
                <input type="text" id="message-input" placeholder="Digite sua mensagem..." class="flex-1 p-2 border-none focus:outline-none">
                <button type="submit" class="bg-purple-600 text-white p-2 rounded-lg ml-2 hover:bg-purple-700">
                    <i data-lucide="send" class="w-5 h-5"></i>
                </button>
            </form>
            <!-- Inclui o script de chat -->
            <script src="chat.js" defer></script>
        </div>

        <!-- Entradas do Diário -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Diários Compartilhados</h2>
        <div class="space-y-4">
            <?php if (empty($diarios)): ?>
                <p class="text-gray-500">Nenhum diário compartilhado por este paciente.</p>
            <?php endif; ?>
            <?php foreach ($diarios as $diario): ?>
            <div class="bg-white p-5 rounded-xl shadow-lg">
                <h3 class="font-semibold text-gray-800 mb-1">Entrada de <?php echo date('d/m/Y', strtotime($diario['data'])); ?></h3>
                <p class="text-sm text-gray-500 mb-3">Emoção relatada: <span class="font-medium text-indigo-500"><?php echo htmlspecialchars($diario['emocao']); ?></span></p>
                <p class="text-gray-700 line-clamp-2"><strong class="text-gray-800">Situação:</strong> <?php echo htmlspecialchars($diario['situacao']); ?></p>
                <p class="text-gray-700 line-clamp-2"><strong class="text-gray-800">Pensamento:</strong> "<?php echo htmlspecialchars($diario['pensamento']); ?>"</p>
                <button onclick='showDiaryModal(<?php echo json_encode($diario); ?>)' class="text-sm text-purple-600 font-medium mt-2 inline-block">Ver entrada completa</button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modal do Diário Completo -->
    <div id="diary-modal" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex-col items-center justify-center p-4 hidden" onclick="hideDiaryModal()">
        <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-lg max-h-full overflow-y-auto" onclick="event.stopPropagation()">
            <div class="flex justify-between items-center mb-4">
                <h2 id="diary-modal-title" class="text-xl font-bold text-gray-800">Entrada do Diário</h2>
                <button onclick="hideDiaryModal()" class="p-1 text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <div id="diary-modal-content" class="space-y-4 text-gray-700">
                <!-- O conteúdo será injetado aqui pelo JavaScript -->
            </div>
        </div>
    </div>

    <script>
        function showDiaryModal(diaryData) {
            const modal = document.getElementById('diary-modal');
            const title = document.getElementById('diary-modal-title');
            const content = document.getElementById('diary-modal-content');

            const entryDate = new Date(diaryData.data).toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric' });
            title.textContent = `Entrada de ${entryDate}`;

            content.innerHTML = `
                <div class="p-3 bg-gray-50 rounded-lg"><p><strong class="text-gray-800">Situação:</strong> ${diaryData.situacao}</p></div>
                <div class="p-3 bg-gray-50 rounded-lg"><p><strong class="text-gray-800">Pensamento:</strong> ${diaryData.pensamento}</p></div>
                <div class="p-3 bg-gray-50 rounded-lg"><p><strong class="text-gray-800">Emoção:</strong> ${diaryData.emocao}</p></div>
                <div class="p-3 bg-gray-50 rounded-lg"><p><strong class="text-gray-800">Resposta Alternativa:</strong> ${diaryData.resposta_alternativa}</p></div>
                <div class="p-3 bg-gray-50 rounded-lg"><p><strong class="text-gray-800">Reavaliação:</strong> ${diaryData.reavaliacao}</p></div>
            `;

            modal.style.display = 'flex';
        }

        function hideDiaryModal() {
            const modal = document.getElementById('diary-modal');
            modal.style.display = 'none';
        }
    </script>

    <?php renderPsicologoNav('pacientes'); ?>
<?php
}

function renderPsicologoGerenciarPacientes($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];

    $error = $_GET['error'] ?? null;
    $success = $_GET['success'] ?? null;

    // Busca pacientes em andamento (atribuídos e com status 'ativo')
    $stmt_my_patients = $pdo->prepare("SELECT u.id, u.nome, u.email FROM usuarios u JOIN pacientes p ON u.id = p.id WHERE p.psicologo_id = ? AND p.status = 'ativo' ORDER BY u.nome");
    $stmt_my_patients->execute([$psicologo_id]);
    $pacientes_em_andamento = $stmt_my_patients->fetchAll();

    // Busca pacientes que tiveram alta (atribuídos e com status 'alta')
    $stmt_discharged_patients = $pdo->prepare("SELECT u.id, u.nome, u.email FROM usuarios u JOIN pacientes p ON u.id = p.id WHERE p.psicologo_id = ? AND p.status = 'alta' ORDER BY u.nome");
    $stmt_discharged_patients->execute([$psicologo_id]);
    $pacientes_com_alta = $stmt_discharged_patients->fetchAll();

    // Busca pacientes não atribuídos
    // Nota: Se um paciente recebe alta e psicologo_id é setado para NULL, ele aparecerá aqui.
    // Se o psicologo_id permanece e apenas o status muda, ele não aparecerá aqui.
    $stmt_unassigned_patients = $pdo->prepare("SELECT u.id, u.nome, u.email FROM usuarios u JOIN pacientes p ON u.id = p.id WHERE p.psicologo_id IS NULL ORDER BY u.nome");
    $stmt_unassigned_patients->execute();
    $unassigned_patients = $stmt_unassigned_patients->fetchAll();

?>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Gerenciar Pacientes</h1>
            <a href="index.php?action=logout" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="log-out"></i></a>
        </div>
        <p class="text-gray-600 mb-6">Atribua pacientes a você ou visualize seus pacientes atuais.</p>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <?php if ($error === 'no_patient_id') echo 'ID do paciente não fornecido.'; ?>
                <?php if ($error === 'patient_not_found') echo 'Paciente não encontrado.'; ?>
                <?php if ($error === 'already_assigned') echo 'Este paciente já está atribuído a outro psicólogo.'; ?>
                <?php if ($error === 'no_patient_id_for_discharge') echo 'ID do paciente para dar alta não foi fornecido.'; ?>
                <?php if ($error === 'no_patient_id_for_reactivation') echo 'ID do paciente para reativar não foi fornecido.'; ?>
                <?php if ($error === 'no_patient_id_for_dismissal') echo 'ID do paciente para dispensar não foi fornecido.'; ?>

            </div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <?php if ($success === 'assigned') echo 'Paciente atribuído com sucesso!'; ?>
                <?php if ($success === 'patient_discharged') echo 'Paciente recebeu alta com sucesso!'; ?>
                <?php if ($success === 'patient_reactivated') echo 'Paciente reativado com sucesso!'; ?>
                <?php if ($success === 'patient_dismissed') echo 'Paciente dispensado e movido para "Não Atribuídos".'; ?>
            </div>
        <?php endif; ?>

        <!-- Pacientes em Andamento -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Pacientes em Andamento (<?php echo count($pacientes_em_andamento); ?>)</h2>
        <div class="space-y-4 mb-8">
            <?php if (empty($pacientes_em_andamento)): ?>
                <p class="text-gray-500">Você ainda não tem pacientes atribuídos.</p>
            <?php endif; ?>
            <?php foreach ($pacientes_em_andamento as $paciente): ?>
            <div class="bg-white p-5 rounded-xl shadow-lg flex items-center space-x-4">
                <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($paciente['nome'], 0, 1); ?>" alt="[Imagem de Paciente]" class="w-12 h-12 rounded-full">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($paciente['nome']); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($paciente['email']); ?></p>
                </div>
                <div class="flex space-x-2">
                    <a href="index.php?page=psicologo_paciente&id=<?php echo $paciente['id']; ?>" class="text-purple-600 hover:underline text-sm">Ver Detalhes</a>
                    <a href="index.php?action=discharge_patient&paciente_id=<?php echo $paciente['id']; ?>" onclick="return confirm('Tem certeza que deseja dar alta a este paciente?');" class="bg-red-500 text-white font-semibold py-1 px-3 rounded-lg text-sm hover:bg-red-600 transition-colors">Dar Alta</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pacientes que Tiveram Alta -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Pacientes que Tiveram Alta (<?php echo count($pacientes_com_alta); ?>)</h2>
        <div class="space-y-4 mb-8">
            <?php if (empty($pacientes_com_alta)): ?>
                <p class="text-gray-500">Nenhum paciente com alta registrado.</p>
            <?php endif; ?>
            <?php foreach ($pacientes_com_alta as $paciente): ?>
            <div class="bg-white p-5 rounded-xl shadow-lg flex items-center space-x-4 opacity-70">
                <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($paciente['nome'], 0, 1); ?>" alt="[Imagem de Paciente]" class="w-12 h-12 rounded-full grayscale">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($paciente['nome']); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($paciente['email']); ?></p>
                </div>
                <div class="flex space-x-2">
                    <a href="index.php?action=reactivate_patient&paciente_id=<?php echo $paciente['id']; ?>" class="bg-green-500 text-white font-semibold py-1 px-3 rounded-lg text-sm hover:bg-green-600 transition-colors">Reativar</a>
                    <a href="index.php?action=dismiss_patient&paciente_id=<?php echo $paciente['id']; ?>" onclick="return confirm('Tem certeza que deseja dispensar este paciente? Ele voltará para a lista de não atribuídos.');" class="bg-gray-500 text-white font-semibold py-1 px-3 rounded-lg text-sm hover:bg-gray-600 transition-colors">Dispensar</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pacientes Não Atribuídos -->
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Pacientes Não Atribuídos (<?php echo count($unassigned_patients); ?>)</h2>
        <div class="space-y-4">
            <?php if (empty($unassigned_patients)): ?>
                <p class="text-gray-500">Não há pacientes não atribuídos no momento.</p>
            <?php endif; ?>
            <?php foreach ($unassigned_patients as $paciente): ?>
            <div class="bg-white p-5 rounded-xl shadow-lg flex items-center space-x-4">
                <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($paciente['nome'], 0, 1); ?>" alt="[Imagem de Paciente]" class="w-12 h-12 rounded-full">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($paciente['nome']); ?></h3>
                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($paciente['email']); ?></p>
                </div>
                <a href="index.php?action=assign_patient&paciente_id=<?php echo $paciente['id']; ?>" class="bg-purple-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-purple-700 transition-colors">Atribuir a mim</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPsicologoNav('gerenciar_pacientes'); ?>
<?php
}

function renderPsicologoChatList($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];

    // Busca todos os pacientes do psicólogo, a última mensagem e um contador de mensagens não lidas
    $stmt = $pdo->prepare("
        SELECT 
            u.id, 
            u.nome,
            (SELECT message FROM chat_messages 
             WHERE (sender_id = u.id AND receiver_id = p.psicologo_id) OR (sender_id = p.psicologo_id AND receiver_id = u.id)
             ORDER BY timestamp DESC LIMIT 1) as last_message,
            (SELECT COUNT(*) FROM chat_messages 
             WHERE sender_id = u.id AND receiver_id = p.psicologo_id AND is_read = 0) as unread_count
        FROM usuarios u
        JOIN pacientes p ON u.id = p.id
        WHERE p.psicologo_id = ?
        ORDER BY (SELECT timestamp FROM chat_messages WHERE (sender_id = u.id AND receiver_id = p.psicologo_id) OR (sender_id = p.psicologo_id AND receiver_id = u.id) ORDER BY timestamp DESC LIMIT 1) DESC
    ");
    $stmt->execute([$psicologo_id]);
    $conversas = $stmt->fetchAll();
?>
    <div class="p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Conversas</h1>
            <a href="index.php?action=logout" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="log-out"></i></a>
        </div>
        <p class="text-gray-600 mb-6">Veja suas conversas recentes com pacientes.</p>

        <div class="space-y-4">
            <?php if (empty($conversas)): ?>
                <p class="text-gray-500 text-center py-10">Você ainda não tem conversas ativas. Atribua um paciente para começar.</p>
            <?php endif; ?>
            <?php foreach ($conversas as $conversa): ?>
            <a href="index.php?page=psicologo_paciente&id=<?php echo $conversa['id']; ?>" class="block w-full bg-white p-5 rounded-xl shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center space-x-4">
                    <img src="https://placehold.co/48x48/E9D5FF/6B21A8?text=<?php echo substr($conversa['nome'], 0, 1); ?>" alt="Avatar" class="w-12 h-12 rounded-full">
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold text-gray-800 truncate"><?php echo htmlspecialchars($conversa['nome']); ?></h3>
                            <?php if ($conversa['unread_count'] > 0): ?>
                                <span class="bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"><?php echo $conversa['unread_count']; ?></span>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-500 truncate"><?php echo htmlspecialchars($conversa['last_message'] ?? 'Nenhuma mensagem ainda.'); ?></p>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPsicologoNav('chat'); ?>
<?php
}

function renderPsicologoCriarConteudo($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];

    $error = $_GET['error'] ?? null;
    $success = $_GET['success'] ?? null;

    // Busca os posts existentes deste psicólogo
    $stmt_conteudo = $pdo->prepare("SELECT * FROM conteudos WHERE psicologo_id = ? AND tipo = 'forum_post' ORDER BY criado_em DESC");
    $stmt_conteudo->execute([$psicologo_id]);
    $conteudos = $stmt_conteudo->fetchAll();
?>
    <div class="p-6">
        <div class="flex items-center mb-6">
            <a href="index.php?page=psicologo_home" class="p-2 rounded-lg hover:bg-gray-100"><i data-lucide="arrow-left"></i></a>
            <h1 class="text-2xl font-bold text-gray-800 ml-4">Gerenciar Conteúdo</h1>
        </div>
        <p class="text-gray-600 mb-6">Crie e gerencie os posts que seus pacientes verão no "Espaço de Aprendizado".</p>

        <?php if ($error === 'empty_fields'): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Título e conteúdo não podem estar vazios.</span>
            </div>
        <?php endif; ?>
        <?php if ($success === 'content_created'): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative w-full mb-4" role="alert">
                <span class="block sm:inline">Conteúdo publicado com sucesso!</span>
            </div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-xl shadow-lg mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Novo Post</h2>
            <form action="index.php" method="post" class="space-y-4">
                <input type="hidden" name="action" value="create_content">
                <div>
                    <label for="titulo" class="block text-sm font-medium text-gray-700 mb-1">Título do Post</label>
                    <input type="text" id="titulo" name="titulo" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="Ex: Entendendo a Ansiedade">
                </div>
                <div>
                    <label for="conteudo" class="block text-sm font-medium text-gray-700 mb-1">Conteúdo</label>
                    <textarea id="conteudo" name="conteudo" rows="8" required class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" placeholder="Escreva o conteúdo do seu post aqui..."></textarea>
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white font-semibold p-3 rounded-lg shadow-md hover:bg-purple-700 transition-colors duration-200">
                    Publicar Post
                </button>
            </form>
        </div>

        <h2 class="text-xl font-semibold text-gray-800 mb-4">Meus Posts Publicados</h2>
        <div class="space-y-4">
            <?php if (empty($conteudos)): ?>
                <p class="text-gray-500 text-center py-10">Você ainda não publicou nenhum conteúdo.</p>
            <?php endif; ?>
            <?php foreach ($conteudos as $item): ?>
                <div class="bg-white p-5 rounded-xl shadow-lg">
                    <h3 class="font-semibold text-gray-800 mb-1"><?php echo htmlspecialchars($item['titulo']); ?></h3>
                    <p class="text-sm text-gray-500">Publicado em: <?php echo date('d/m/Y H:i', strtotime($item['criado_em'])); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php renderPsicologoNav('conteudo'); ?>
<?php
}

function renderPsicologoNav($activePage) {
    // ... (Esta função não precisa de $pdo e permanece a mesma) ...
    $navItems = [
        'home' => ['icon' => 'layout-dashboard', 'label' => 'Dashboard', 'page' => 'index.php?page=psicologo_home'],
        'pacientes' => ['icon' => 'users', 'label' => 'Meus Pacientes', 'page' => 'index.php?page=psicologo_meus_pacientes'], // Corrigido para apontar para a página de listagem de pacientes
        'gerenciar_pacientes' => ['icon' => 'user-plus', 'label' => 'Gerenciar', 'page' => 'index.php?page=psicologo_gerenciar_pacientes'], // Novo item de navegação
        'conteudo' => ['icon' => 'book-open', 'label' => 'Conteúdo', 'page' => 'index.php?page=psicologo_criar_conteudo'], // Agora aponta para a página de criação de conteúdo
        'chat' => ['icon' => 'message-circle', 'label' => 'Chat', 'page' => 'index.php?page=psicologo_chat_list'], // Agora aponta para a lista de chats
    ];
?>
    <!-- Navegação Inferior Fixa -->
    <div class="h-20"></div> <!-- Espaçador -->
    <nav class="fixed bottom-0 left-0 right-0 w-full max-w-md mx-auto bg-white border-t border-gray-200 shadow-t-lg">
        <div class="flex justify-around h-20 items-center">
            <?php
            foreach ($navItems as $key => $item) {
                $isActive = ($key === $activePage);
                $colorClass = $isActive ? 'text-purple-600' : 'text-gray-400';
                echo "<a href='{$item['page']}' class='flex flex-col items-center justify-center w-full {$colorClass} hover:text-purple-500 transition-colors'>";
                echo "<i data-lucide='{$item['icon']}' class='w-7 h-7 mb-1'></i>";
                echo "<span class='text-xs font-medium'>{$item['label']}</span>";
                echo "</a>";
            }
            ?>
        </div>
    </nav>
<?php
}