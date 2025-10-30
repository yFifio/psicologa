/**
 * Módulo de Chat Dinâmico
 *
 * Este script gerencia a interface de chat, enviando e recebendo mensagens via AJAX.
 */

document.addEventListener("DOMContentLoaded", () => {
  const chatBox = document.getElementById("chat-box");
  const chatForm = document.getElementById("chat-form");
  const messageInput = document.getElementById("message-input");

  if (chatBox && chatForm && messageInput) {
    const senderId = chatBox.dataset.senderId;
    const receiverId = chatBox.dataset.receiverId;

    if (!senderId || !receiverId) {
      console.error(
        "chat.js: Sender ID or Receiver ID not found in chat-box data attributes."
      );
      chatBox.innerHTML =
        '<p class="text-red-500 text-center">Erro: IDs de usuário não configurados para o chat.</p>';
      return;
    }

    console.log(
      `chat.js: Initializing chat for Sender: ${senderId}, Receiver: ${receiverId}`
    );

    // Função para carregar mensagens
    async function loadMessages() {
      try {
        const response = await fetch(
          `index.php?action=get_messages&sender_id=${senderId}&receiver_id=${receiverId}`
        );
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        const messages = await response.json();
        displayMessages(messages);
      } catch (error) {
        console.error("chat.js: Error loading messages:", error);
        chatBox.innerHTML =
          '<p class="text-red-500 text-center">Não foi possível carregar as mensagens.</p>';
      }
    }

    // Função para exibir mensagens
    function displayMessages(messages) {
      chatBox.innerHTML = ""; // Limpa a caixa de chat
      if (messages.length === 0) {
        chatBox.innerHTML =
          '<p class="text-gray-500 text-center py-4">Nenhuma mensagem ainda. Comece a conversar!</p>';
        return;
      }

      messages.forEach((msg) => {
        const messageElement = document.createElement("div");
        const isMyMessage = msg.sender_id == senderId; // Comparar com o senderId do JS
        messageElement.className = `flex mb-4 ${
          isMyMessage ? "justify-end" : "justify-start"
        }`;

        messageElement.innerHTML = `
                    <div class="max-w-[70%] p-3 rounded-lg ${
                      isMyMessage
                        ? "bg-purple-600 text-white"
                        : "bg-gray-200 text-gray-800"
                    }">
                        <p class="text-sm">${msg.message}</p>
                        <span class="text-xs opacity-75">${new Date(
                          msg.timestamp
                        ).toLocaleTimeString([], {
                          hour: "2-digit",
                          minute: "2-digit",
                        })}</span>
                    </div>
                `;
        chatBox.appendChild(messageElement);
      });
      chatBox.scrollTop = chatBox.scrollHeight; // Rola para o final
    }

    // Função para enviar mensagem
    chatForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const message = messageInput.value.trim();

      if (message === "") return;

      try {
        const formData = new FormData();
        formData.append("action", "send_message");
        formData.append("receiver_id", receiverId);
        formData.append("message", message);

        const response = await fetch("index.php", {
          method: "POST",
          body: formData,
        });

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        const result = await response.json();
        if (result.success) {
          messageInput.value = ""; // Limpa o input
          loadMessages(); // Recarrega as mensagens para ver a nova
        } else {
          console.error("chat.js: Failed to send message:", result.error);
          alert("Erro ao enviar mensagem: " + result.error);
        }
      } catch (error) {
        console.error("chat.js: Error sending message:", error);
        alert("Erro de rede ao enviar mensagem.");
      }
    });

    // Carrega as mensagens ao iniciar
    loadMessages();

    // Atualiza as mensagens a cada 3 segundos (polling)
    setInterval(loadMessages, 3000);
  } else {
    console.log("chat.js: Chat elements not found on this page.");
  }
});
