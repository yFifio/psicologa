/**
 * Módulo do Dashboard Dinâmico
 *
 * Este script busca dados de humor de uma API e renderiza um gráfico de barras dinâmico.
 * VERSÃO ROBUSTA: A lógica de mapeamento de cores e altura está centralizada aqui para garantir consistência.
 */
document.addEventListener("DOMContentLoaded", () => {
  const moodDisplayContainer = document.getElementById(
    "mood-display-container"
  );
  // Renomeado de chartContainer para refletir que não é mais um gráfico de barras, mas sim um display de humor.

  if (moodDisplayContainer) {
    const patientId = moodDisplayContainer.dataset.patientId;
    const initialMoodDataJson = moodDisplayContainer.dataset.moodInitialData; // Novo atributo

    if (initialMoodDataJson) {
      try {
        const initialMoodData = JSON.parse(initialMoodDataJson);
        renderMoodDisplay(initialMoodData);
      } catch (e) {
        console.error(
          "dashboard.js: Erro ao analisar dados iniciais do humor:",
          e
        );
        moodDisplayContainer.innerHTML =
          '<p class="text-red-500 text-center py-10">Erro ao processar dados iniciais do gráfico.</p>';
      }
    } else if (patientId) {
      // Fallback para AJAX se os dados iniciais não forem fornecidos
      fetchMoodData(patientId);
    } else {
      // Se não houver patientId nem initialMoodDataJson
      moodDisplayContainer.innerHTML =
        '<p class="text-red-500 text-center py-10">Erro: ID do paciente não encontrado para carregar o gráfico.</p>';
    }
  }
});

/**
 * Busca os dados de humor do paciente na API.
 * @param {string} patientId O ID do paciente.
 */
async function fetchMoodData(patientId) {
  try {
    const response = await fetch(
      `index.php?action=get_patient_mood_data&paciente_id=${patientId}`
    );
    if (!response.ok) {
      throw new Error(
        `Falha ao buscar dados do humor. Status: ${response.status}`
      );
    }
    const data = await response.json();
    renderMoodDisplay(data);
  } catch (error) {
    document.getElementById(
      "mood-display-container"
    ).innerHTML = `<p class="text-red-500 text-center">Não foi possível carregar os dados de humor.</p>`;
  }
}

/**
 * Renderiza os ícones de humor no container.
 * @param {Array} moodData Os dados de humor vindos da API (contém apenas {humor, data_formatada}).
 * Esta função substitui a renderização do gráfico de barras por uma sequência de ícones.
 */
function renderMoodDisplay(moodData) {
  const moodDisplayContainer = document.getElementById(
    "mood-display-container"
  );
  // Atualizado o ID para corresponder ao novo nome do contêiner no HTML.
  moodDisplayContainer.innerHTML = ""; // Limpa o container

  if (!moodData || moodData.length === 0) {
    moodDisplayContainer.innerHTML =
      '<p class="text-gray-500 text-center py-10">Nenhum registro de humor encontrado para exibir.</p>';
    return;
  }

  // Mapeamento de humor para ícone Lucide e classe de cor Tailwind.
  const moodIconMap = {
    feliz: { icon: "smile", colorClass: "text-yellow-500" },
    neutro: { icon: "meh", colorClass: "text-blue-500" },
    ansiosa: { icon: "loader-2", colorClass: "text-purple-500" },
    irritada: { icon: "angry", colorClass: "text-red-500" },
    triste: { icon: "frown", colorClass: "text-indigo-500" },
    default: { icon: "circle", colorClass: "text-gray-400" }, // Fallback para humor não mapeado
  };

  const moodIconsWrapper = document.createElement("div");
  moodIconsWrapper.className =
    "flex justify-around items-center py-4 border-b border-gray-200";

  moodData.forEach((record) => {
    // Normaliza o nome do humor para garantir a correspondência
    const normalizedHumor = record.humor
      .toLowerCase()
      .replace("á", "a")
      .replace(" ", ""); // Remove espaços e acentos para corresponder às chaves do mapa.
    const { icon, colorClass } =
      moodIconMap[normalizedHumor] || moodIconMap.default;

    const dayWrapper = document.createElement("div");
    dayWrapper.className = "flex flex-col items-center w-1/7 text-center p-1";
    // w-1/7 para distribuir os 7 dias igualmente.
    dayWrapper.title = `${record.humor} em ${record.data_formatada}`;

    const moodIcon = document.createElement("i");
    moodIcon.setAttribute("data-lucide", icon);
    moodIcon.className = `w-8 h-8 mb-1 ${colorClass}`; // Define o tamanho e a cor do ícone.

    const label = document.createElement("span");
    label.className = "text-xs font-medium text-gray-500 leading-tight"; // Estilo para a data/hora.
    label.innerHTML = record.data_formatada.replace(" ", "<br>"); // Quebra a linha para exibir data e hora em linhas separadas.

    dayWrapper.appendChild(moodIcon);
    dayWrapper.appendChild(label);
    moodIconsWrapper.appendChild(dayWrapper);
  });

  moodDisplayContainer.appendChild(moodIconsWrapper);

  // Importante: Re-renderizar os ícones Lucide após adicionar novos elementos ao DOM
  if (typeof lucide !== "undefined" && lucide.createIcons) {
    lucide.createIcons();
  }
}
