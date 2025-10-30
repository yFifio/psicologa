<?php

function handleLogin($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            // Login bem-sucedido
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_tipo'] = $user['tipo'];
            $_SESSION['user_nome'] = $user['nome'];

            // Redireciona para o dashboard correto
            if ($user['tipo'] === 'paciente') {
                header("Location: index.php?page=paciente_home");
            } else {
                header("Location: index.php?page=psicologo_home");
            }
            exit;
        } else {
            // Falha no login
            header("Location: index.php?page=login&error=1");
            exit;
        }
    }
}

function handleLogout() {
    session_unset();
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

function handleCheckin($pdo) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'paciente') {
        header("Location: index.php?page=login");
        exit;
    }
    
    $humor = $_GET['humor'] ?? null;
    if ($humor) {
        $stmt = $pdo->prepare("INSERT INTO checkins_humor (paciente_id, humor) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $humor]);
    }
    header("Location: index.php?page=paciente_home&checkin=success");
    exit;
}

function handleDiario($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'paciente') {
            header("Location: index.php?page=login");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO diarios (paciente_id, situacao, pensamento, emocao, resposta_alternativa, reavaliacao, compartilhado) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['user_id'],
            $_POST['situacao'] ?? '',
            $_POST['pensamento'] ?? '',
            $_POST['emocao'] ?? '',
            $_POST['resposta_alternativa'] ?? '',
            $_POST['reavaliacao'] ?? '',
            isset($_POST['share']) ? 1 : 0
        ]);
        
        header("Location: index.php?page=paciente_home&diary=success");
        exit;
    }
}

function handleRegister($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = $_POST['password'] ?? '';
        $tipo = $_POST['tipo'] ?? '';

        // Validação simples
        if (empty($nome) || empty($email) || empty($senha) || empty($tipo)) {
            header("Location: index.php?page=register&error=empty");
            exit;
        }

        // Verificar se o email já existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            header("Location: index.php?page=register&error=exists");
            exit;
        }

        // Hash da senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

        // Inserir no banco de dados
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $email, $senhaHash, $tipo]);
        $userId = $pdo->lastInsertId();

        // Se for um paciente, cria a entrada correspondente na tabela 'pacientes'
        // Para este exemplo, o psicólogo será atribuído posteriormente.
        if ($tipo === 'paciente') {
            $stmt_pac = $pdo->prepare("INSERT INTO pacientes (id, psicologo_id) VALUES (?, NULL)");
            $stmt_pac->execute([$userId]);
        } elseif ($tipo === 'psicologo') {
            // Se for um psicólogo, cria a entrada correspondente na tabela 'psicologos'
            $stmt_psi = $pdo->prepare("INSERT INTO psicologos (id) VALUES (?)");
            $stmt_psi->execute([$userId]);
        }

        // Login automático após o registro
        $_SESSION['user_id'] = $userId;
        $_SESSION['user_tipo'] = $tipo;
        $_SESSION['user_nome'] = $nome;

        if ($tipo === 'paciente') {
            header("Location: index.php?page=paciente_home");
        } else {
            header("Location: index.php?page=psicologo_home");
        }
        exit;
    }
}

function handleAssignPatient($pdo) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'psicologo') {
        header("Location: index.php?page=login");
        exit;
    }

    $psicologo_id = $_SESSION['user_id'];

    // Validação adicional: Garante que o psicólogo logado realmente existe na tabela 'psicologos'
    $stmt_check_psi = $pdo->prepare("SELECT id FROM psicologos WHERE id = ?");
    $stmt_check_psi->execute([$psicologo_id]);
    if (!$stmt_check_psi->fetch()) {
        // Se o psicólogo não estiver na tabela 'psicologos', redireciona com erro
        // Isso pode acontecer se o psicólogo se registrou antes da correção do handleRegister
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=psicologo_nao_registrado_corretamente");
        exit;
    }

    $paciente_id = $_GET['paciente_id'] ?? null; // Usando GET para simplicidade na URL do botão

    if (!$paciente_id) {
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=no_patient_id");
        exit;
    }

    // Verificar se o paciente existe e se já está atribuído
    $stmt_check = $pdo->prepare("SELECT psicologo_id FROM pacientes WHERE id = ?");
    $stmt_check->execute([$paciente_id]);
    $current_psicologo = $stmt_check->fetchColumn();

    if ($current_psicologo === false) { // Paciente não encontrado na tabela 'pacientes'
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=patient_not_found");
        exit;
    }

    if ($current_psicologo !== null && $current_psicologo != $psicologo_id) {
        // Paciente já atribuído a outro psicólogo
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=already_assigned");
        exit;
    }

    // Atribuir o paciente ao psicólogo logado
    $stmt_assign = $pdo->prepare("UPDATE pacientes SET psicologo_id = ? WHERE id = ?");
    $stmt_assign->execute([$psicologo_id, $paciente_id]);

    header("Location: index.php?page=psicologo_gerenciar_pacientes&success=assigned");
    exit;
}

function handleSelectPsicologo($pdo) {
    checkAuth('paciente');
    $paciente_id = $_SESSION['user_id'];
    $psicologo_id = $_POST['psicologo_id'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$psicologo_id) {
        header("Location: index.php?page=paciente_selecionar_psicologo&error=invalid");
        exit;
    }

    // Atualiza o psicólogo do paciente no banco de dados
    $stmt = $pdo->prepare("UPDATE pacientes SET psicologo_id = ? WHERE id = ?");
    $stmt->execute([$psicologo_id, $paciente_id]);

    // Redireciona para a home com mensagem de sucesso
    header("Location: index.php?page=paciente_home&success=psicologo_selected");
    exit;
}

function handleGetPatientMoodData($pdo) {
    header('Content-Type: application/json');
    $paciente_id = $_GET['paciente_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;
    $user_tipo = $_SESSION['user_tipo'] ?? null;

    // Validação de segurança
    if (!$paciente_id || !$user_id) {
        http_response_code(401); // Unauthorized
        echo json_encode(['error' => 'Autenticação necessária.']);
        exit;
    }

    // Se for um paciente, só pode ver os próprios dados
    if ($user_tipo === 'paciente' && $user_id != $paciente_id) {
        http_response_code(403); // Forbidden
        echo json_encode(['error' => 'Acesso negado.']);
        exit;
    }

    // Busca os últimos 7 registros de humor
    $stmt = $pdo->prepare("SELECT humor, DATE(data) as dia FROM checkins_humor WHERE paciente_id = ? ORDER BY data DESC LIMIT 7");
    $stmt->execute([$paciente_id]);
    $humores = array_reverse($stmt->fetchAll());

    // Simplifica os dados para o frontend. O JS cuidará da apresentação (cor, altura).
    $data_para_grafico = array_map(function($item) {
        return [
            'humor' => $item['humor'],
            'dia_formatado' => date('d/m', strtotime($item['dia']))
        ];
    }, $humores);

    echo json_encode($data_para_grafico);
    exit;
}

function handleSavePatientDetails($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkAuth('psicologo');

        $psicologo_id = $_SESSION['user_id'];
        $paciente_id = $_POST['paciente_id'] ?? null;
        $note_text = $_POST['note_text'] ?? '';

        if (!$paciente_id) {
            header("Location: index.php?page=psicologo_home&error=no_patient_id_for_details");
            exit;
        }

        // 1. Salvar Anotação de Sessão
        if (!empty($note_text)) {
            $stmt = $pdo->prepare("INSERT INTO session_notes (psicologo_id, paciente_id, note_text) VALUES (?, ?, ?)");
            $stmt->execute([$psicologo_id, $paciente_id, $note_text]);
        }

        // 2. Lidar com Upload de Áudio
        if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/audio/'; // Certifique-se que este diretório existe e tem permissão de escrita
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $file_name = uniqid('audio_') . '_' . basename($_FILES['audio_file']['name']);
            $target_file = $upload_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            // Validação básica do tipo de arquivo
            $allowed_types = ['mp3', 'wav', 'ogg', 'm4a'];
            if (!in_array($file_type, $allowed_types)) {
                header("Location: index.php?page=psicologo_paciente&id={$paciente_id}&error=invalid_audio_type");
                exit;
            }

            if (move_uploaded_file($_FILES['audio_file']['tmp_name'], $target_file)) {
                $stmt = $pdo->prepare("INSERT INTO patient_audio_records (psicologo_id, paciente_id, file_path) VALUES (?, ?, ?)");
                $stmt->execute([$psicologo_id, $paciente_id, $target_file]);
            } else {
                header("Location: index.php?page=psicologo_paciente&id={$paciente_id}&error=audio_upload_failed");
                exit;
            }
        }

        header("Location: index.php?page=psicologo_paciente&id={$paciente_id}&success=details_saved");
        exit;
    }
}

function handleDischargePatient($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $paciente_id = $_GET['paciente_id'] ?? null;

    if (!$paciente_id) {
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=no_patient_id_for_discharge");
        exit;
    }

    // Atualiza o status do paciente para 'alta', mantendo o vínculo com o psicólogo.
    // Isso requer que a coluna 'status' exista na tabela 'pacientes'.
    $stmt = $pdo->prepare("UPDATE pacientes SET status = 'alta' WHERE id = ? AND psicologo_id = ?");
    $stmt->execute([$paciente_id, $psicologo_id]);

    // Redireciona com mensagem de sucesso
    header("Location: index.php?page=psicologo_gerenciar_pacientes&success=patient_discharged");
    exit;
}

function handleReactivatePatient($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $paciente_id = $_GET['paciente_id'] ?? null;

    if (!$paciente_id) {
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=no_patient_id_for_reactivation");
        exit;
    }

    // Atualiza o status do paciente para 'ativo'.
    $stmt = $pdo->prepare("UPDATE pacientes SET status = 'ativo' WHERE id = ? AND psicologo_id = ?");
    $stmt->execute([$paciente_id, $psicologo_id]);

    // Redireciona com mensagem de sucesso
    header("Location: index.php?page=psicologo_gerenciar_pacientes&success=patient_reactivated");
    exit;
}

function handleDismissPatient($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $paciente_id = $_GET['paciente_id'] ?? null;

    if (!$paciente_id) {
        header("Location: index.php?page=psicologo_gerenciar_pacientes&error=no_patient_id_for_dismissal");
        exit;
    }

    // Desvincula o paciente do psicólogo e reseta o status para 'ativo'
    $stmt = $pdo->prepare("UPDATE pacientes SET psicologo_id = NULL, status = 'ativo' WHERE id = ? AND psicologo_id = ?");
    $stmt->execute([$paciente_id, $psicologo_id]);

    // Redireciona com mensagem de sucesso
    header("Location: index.php?page=psicologo_gerenciar_pacientes&success=patient_dismissed");
    exit;
}

function handleCreateContent($pdo) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkAuth('psicologo'); // Garante que apenas psicólogos podem criar conteúdo

        $psicologo_id = $_SESSION['user_id'];
        $titulo = $_POST['titulo'] ?? '';
        $conteudo = $_POST['conteudo'] ?? ''; // Usaremos 'conteudo' como o corpo do post
        $tipo = 'forum_post'; // Define um tipo específico para esses posts de "fórum"
        $url_imagem = ''; // Para posts de fórum simples, a imagem não é necessária

        if (empty($titulo) || empty($conteudo)) {
            header("Location: index.php?page=psicologo_criar_conteudo&error=empty_fields");
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO conteudos (psicologo_id, titulo, descricao, url_imagem, tipo) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$psicologo_id, $titulo, $conteudo, $url_imagem, $tipo]);

        header("Location: index.php?page=psicologo_criar_conteudo&success=content_created");
        exit;
    }
}

function handleDeleteAudio($pdo) {
    checkAuth('psicologo');
    $psicologo_id = $_SESSION['user_id'];
    $audio_id = $_GET['id'] ?? null;
    $paciente_id = $_GET['paciente_id'] ?? null; // Para redirecionar de volta

    if (!$audio_id || !$paciente_id) {
        header("Location: index.php?page=psicologo_home&error=missing_audio_or_patient_id");
        exit;
    }

    // Verifica se o áudio pertence ao psicólogo e paciente corretos
    $stmt_check = $pdo->prepare("SELECT file_path FROM patient_audio_records WHERE id = ? AND psicologo_id = ? AND paciente_id = ?");
    $stmt_check->execute([$audio_id, $psicologo_id, $paciente_id]);
    $file_path = $stmt_check->fetchColumn();

    if ($file_path) {
        // Exclui o arquivo do sistema de arquivos
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Exclui o registro do banco de dados
        $stmt_delete = $pdo->prepare("DELETE FROM patient_audio_records WHERE id = ?");
        $stmt_delete->execute([$audio_id]);
        header("Location: index.php?page=psicologo_paciente&id={$paciente_id}&success=audio_deleted");
        exit;
    } else {
        header("Location: index.php?page=psicologo_paciente&id={$paciente_id}&error=audio_not_found_or_unauthorized");
        exit;
    }
}

function handleSendMessage($pdo) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Não autenticado.']);
        exit;
    }

    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'] ?? null;
    $message = $_POST['message'] ?? '';

    if (!$receiver_id || empty($message)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Dados incompletos.']);
        exit;
    }

    // Validação de relacionamento (opcional, mas recomendado para garantir que só conversem com psicólogo/paciente atribuído)
    $user_tipo = $_SESSION['user_tipo'];
    if ($user_tipo === 'paciente') {
        $stmt_check_rel = $pdo->prepare("SELECT 1 FROM pacientes WHERE id = ? AND psicologo_id = ?");
        $stmt_check_rel->execute([$sender_id, $receiver_id]);
        if (!$stmt_check_rel->fetch()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Você não pode enviar mensagens para este psicólogo.']);
            exit;
        }
    } elseif ($user_tipo === 'psicologo') {
        $stmt_check_rel = $pdo->prepare("SELECT 1 FROM pacientes WHERE id = ? AND psicologo_id = ?");
        $stmt_check_rel->execute([$receiver_id, $sender_id]);
        if (!$stmt_check_rel->fetch()) {
            http_response_code(403);
            echo json_encode(['success' => false, 'error' => 'Você não pode enviar mensagens para este paciente.']);
            exit;
        }
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO chat_messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$sender_id, $receiver_id, $message]);
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Erro no banco de dados: ' . $e->getMessage()]);
    }
    exit;
}

function handleGetMessages($pdo) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Não autenticado.']);
        exit;
    }

    $user_id = $_SESSION['user_id'];
    $other_user_id = $_GET['receiver_id'] ?? $_GET['sender_id'] ?? null; // Pode vir como receiver_id ou sender_id dependendo do contexto

    if (!$other_user_id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'ID do outro usuário não fornecido.']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT id, sender_id, receiver_id, message, timestamp FROM chat_messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY timestamp ASC");
    $stmt->execute([$user_id, $other_user_id, $other_user_id, $user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($messages);
    exit;
}