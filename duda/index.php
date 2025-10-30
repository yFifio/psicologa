<?php
// Inicia a sessão
session_start();

// Inclui o arquivo de conexão com o banco
require_once 'db_connect.php';

// Inclui os novos arquivos de lógica
require_once 'app/utils.php';
require_once 'app/handlers.php';
require_once 'app/renderers.php';

// Obtém a página e a ação da URL
$page = $_GET['page'] ?? 'login';
$action = $_POST['action'] ?? $_GET['action'] ?? null;

// Roteamento de Ações (POST e GET)
// Estas ações acontecem *antes* de carregar o HTML
try {
    if ($action) {
        switch ($action) {
            case 'login':                 handleLogin($pdo); break;
            case 'logout':                handleLogout(); break;
            case 'checkin':               handleCheckin($pdo); break;
            case 'diary':                 handleDiario($pdo); break;
            case 'register':              handleRegister($pdo); break;
            case 'select_psicologo':      handleSelectPsicologo($pdo); break;
            case 'assign_patient':        handleAssignPatient($pdo); break;
            case 'get_patient_mood_data': handleGetPatientMoodData($pdo); break;
            case 'send_message':          handleSendMessage($pdo); break;
            case 'create_content':        handleCreateContent($pdo); break;
            case 'discharge_patient':     handleDischargePatient($pdo); break; // Novo handler para dar alta ao paciente
            case 'reactivate_patient':    handleReactivatePatient($pdo); break; // Novo handler para reativar paciente
            case 'dismiss_patient':       handleDismissPatient($pdo); break; // Novo handler para dispensar paciente
            case 'save_patient_details':  handleSavePatientDetails($pdo); break; // Novo handler para salvar anotações e áudios
            case 'delete_audio':          handleDeleteAudio($pdo); break; // Novo handler para excluir áudios
            case 'get_messages':          handleGetMessages($pdo); break;
        }
    }
} catch (PDOException $e) {
    // Tratar erro de banco de dados
    echo "Erro de banco de dados: " . $e->getMessage();
    // Em uma aplicação real, logar o erro e mostrar uma mensagem amigável
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mente em Foco (PHP)</title>
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons via CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Fontes do Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f7fa; }
        /* Animação de Respiração */
        .breathing-circle { animation: breathe 8s infinite ease-in-out; }
        .breathing-text:before {
            content: 'Inspire';
            animation: breathe-text-content 8s infinite ease-in-out;
            font-size: 1rem;
        }
        .breathing-text { font-size: 0; }
        @keyframes breathe {
            0%, 100% { transform: scale(0.8); background-color: #C7D2FE; }
            50% { transform: scale(1.2); background-color: #E9D5FF; }
        }
        @keyframes breathe-text-content {
            0%, 40% { content: 'Inspire'; }
            50%, 90% { content: 'Expire'; }
            100% { content: 'Inspire'; }
        }
        /* Cores para o Gráfico de Humor Dinâmico */
        :root {
            --chart-color-feliz: #FBBF24;    /* bg-yellow-400 */
            --chart-color-neutro: #60A5FA;   /* bg-blue-400 */
            --chart-color-ansiosa: #A78BFA;  /* bg-purple-400 */
            --chart-color-irritada: #F87171; /* bg-red-400 */
            --chart-color-triste: #818CF8;   /* bg-indigo-400 */
            --chart-color-default: #D1D5DB; /* bg-gray-300 */
        }
    </style>
</head>
<body class="bg-gray-50 h-screen">
    <div class="relative w-full max-w-md mx-auto h-full bg-gray-50 shadow-lg overflow-y-auto pb-20">
        
        <?php
        if ($page !== 'login' && $page !== 'register' && !isset($_SESSION['user_id'])) {
             header("Location: index.php?page=login");
             exit;
        }

        switch ($page) {
            case 'paciente_home':
                renderPacienteHome($pdo); break;
            case 'register':
                renderRegisterPage(); break;
            case 'paciente_diario':
                renderPacienteDiario(); break;
            case 'paciente_sos':
                renderPacienteSOS(); break;
            case 'paciente_relatorios':
                renderPacienteRelatorios($pdo); break;
            case 'paciente_aprender':
                renderPacienteAprender($pdo); break;
            case 'paciente_chat':
                renderPacienteChat($pdo); break;
            case 'psicologo_home':
                renderPsicologoHome($pdo); break;
            case 'psicologo_gerenciar_pacientes':
                renderPsicologoGerenciarPacientes($pdo); break;
            case 'psicologo_meus_pacientes': // Nova página para a listagem de pacientes
                renderPsicologoMeusPacientes($pdo); break;
            case 'psicologo_criar_conteudo': // Nova página para o psicólogo criar conteúdo
                renderPsicologoCriarConteudo($pdo); break;
            case 'psicologo_paciente':
                renderPsicologoPacienteDetalhe($pdo); break;
            case 'psicologo_chat_list':
                renderPsicologoChatList($pdo); break;
            case 'paciente_selecionar_psicologo':
                renderPacienteSelecionarPsicologo($pdo); break;
            case 'login':
            default:
                renderLoginPage(); break;
        }
        ?>

    </div>

    <!-- Modal de SOS Mente (global) -->
    <div id="sos-modal" class="fixed inset-0 z-50 bg-black bg-opacity-50 flex-col items-center justify-center p-8 hidden" onclick="toggleModal(false)">
        <div class="bg-white p-6 rounded-xl shadow-2xl w-full max-w-sm" onclick="event.stopPropagation()">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-red-600">Preciso me Acalmar</h2>
                <button onclick="toggleModal(false)" class="p-1 text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <p class="text-gray-600 mb-4">Qual ferramenta você quer usar agora?</p>
            <div class="space-y-3">
                <a href="index.php?page=paciente_sos" class="block w-full text-center p-3 bg-purple-100 text-purple-700 font-semibold rounded-lg hover:bg-purple-200">
                    Respiração Guiada
                </a>
                <a href="index.php?page=paciente_sos" class="block w-full text-center p-3 bg-blue-100 text-blue-700 font-semibold rounded-lg hover:bg-blue-200">
                    Técnica de Grounding
                </a>
            </div>
        </div>
    </div>

    <script>
        // Renderiza os ícones do Lucide
        lucide.createIcons();

        // Função para o modal de SOS
        function toggleModal(show) {
            const modal = document.getElementById('sos-modal');
            if (show) {
                modal.style.display = 'flex';
            } else {
                modal.style.display = 'none';
            }
        }
    </script>
    <!-- Scripts dinâmicos -->
    <script src="dashboard.js" defer></script>
</body>
</html>
