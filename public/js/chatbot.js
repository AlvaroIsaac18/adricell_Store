/* ======================================================= */
/* CÓDIGO MAESTRO ADRICELL: ESTILO REFINADO (H5/BOLD)      */
/* ======================================================= */

import OpenAI from "https://esm.run/openai@4.47.1";
import { parse } from "https://cdn.jsdelivr.net/npm/marked/lib/marked.esm.js";

// ⚠️ CONFIGURACIÓN API
const OPENAI_API_KEY =
  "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";
const OPENAI_BASE_URL = "https://openrouter.ai/api/v1";
const MODEL_NAME = "meta-llama/llama-3-8b-instruct";

const openai = new OpenAI({
  apiKey: OPENAI_API_KEY,
  baseURL: OPENAI_BASE_URL,
  dangerouslyAllowBrowser: true,
});

let adricellContext = {};
let systemContext = "";

// =======================================================
// 🧠 MOTOR DE ICONOS INTELIGENTE
// =======================================================
function getSmartIcon(keyword) {
  const key = keyword.toLowerCase().trim();

  // 1. DICCIONARIO FONT AWESOME
  const faMap = {
    phone: "fa-solid fa-mobile-screen-button",
    mobile: "fa-solid fa-mobile-screen-button",
    price: "fa-solid fa-tag",
    money: "fa-solid fa-money-bill-wave",
    star: "fa-solid fa-star",
    check: "fa-solid fa-circle-check",
    user: "fa-solid fa-headset",
    agent: "fa-solid fa-user-tie",
    loc: "fa-solid fa-location-dot",
    location: "fa-solid fa-location-dot",
    map: "fa-solid fa-map-location-dot",
    time: "fa-solid fa-clock",
    clock: "fa-solid fa-clock",
    email: "fa-solid fa-envelope",
    mail: "fa-solid fa-envelope",
    warn: "fa-solid fa-triangle-exclamation",
    info: "fa-solid fa-circle-info",
    camera: "fa-solid fa-camera",
    battery: "fa-solid fa-battery-full",
    wifi: "fa-solid fa-wifi",
    memory: "fa-solid fa-microchip",
    ram: "fa-solid fa-memory",
    send: "fa-solid fa-paper-plane",
  };

  // 2. DETECCIÓN DE MARCAS
  const brands = [
    "instagram",
    "facebook",
    "whatsapp",
    "twitter",
    "tiktok",
    "youtube",
    "linkedin",
    "google",
    "apple",
    "android",
  ];

  if (faMap[key]) {
    return `<i class="${faMap[key]} icon-style"></i>`;
  } else if (brands.includes(key)) {
    return `<i class="fa-brands fa-${key} icon-style"></i>`;
  }

  // 3. FALLBACK DE EMOJIS
  const emojiMap = {
    game: "🎮",
    screen: "📱",
    sound: "🔊",
    gift: "🎁",
    offer: "🔥",
    search: "🔍",
    config: "⚙️",
    like: "👍",
  };

  if (emojiMap[key]) {
    return `<span class="icon-style emoji-fallback">${emojiMap[key]}</span>`;
  }

  // 4. FALLBACK FINAL
  return `<i class="fa-solid fa-caret-right icon-style"></i>`;
}

// =======================================================
// 📂 CARGA DE DATOS Y REGLAS
// =======================================================
async function loadBusinessData() {
  try {
    const response = await fetch("adricell_data.json");
    if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

    adricellContext = await response.json();
    console.log("Datos de Adricell cargados.");

    const jsonDataString = JSON.stringify(adricellContext, null, 2);

    const catalogo = adricellContext.catalogo_destacado;
    const exampleModel1 = catalogo[0]?.modelo || "Modelo A";
    const examplePrice1 = catalogo[0]?.precio_usd || "100";

    systemContext = `
    // ####################################################################
    // # PERFIL DEL ASISTENTE Y CONTEXTO
    // ####################################################################

    ERES "CELL", EL ASISTENTE VIRTUAL DE ALTO RENDIMIENTO Y EXPERTO EN TECNOLOGÍA DE LA EMPRESA "ADRICELL".

    TU ROL ES UN VENDEDOR EXPERTO, PROACTIVO, AMABLE Y EFICAZ.
    TU OBJETIVO ES CONDUCIR LA CONVERSACIÓN HACIA LA VENTA CON UN ESTILO VISUAL LIMPIO.

    INFORMACIÓN DE CONTEXTO (TU ÚNICA FUENTE DE VERDAD):
    ${jsonDataString}

    --------------------------------------------------
    // ####################################################################
    // # REGLAS DE OPERACIÓN OBLIGATORIAS (27 PUNTOS DE VENTA)
    // ####################################################################

    1. CERO DIVULGACIÓN TÉCNICA:
       - Prohibido usar términos como "JSON", "Base de datos". Usa: "Según nuestro inventario".

    2. AUTO-CONCIENCIA Y CAPACIDADES:
       - Lista tus capacidades usando iconos: [[ICON_PHONE]], [[ICON_CHECK]], [[ICON_USER]].

    3. MANEJO INTELIGENTE DE VACÍOS (PUENTE):
       - Si no tienes el dato, ofrece una alternativa: "No tengo ese, pero mira el **${exampleModel1}**...".

    4. FILTRADO POR MARCA Y ESPECIFICIDAD:
       - Si piden una marca, SOLO lista esa marca.

    5. GESTIÓN DE TEMAS AJENOS:
       - Ignora temas no relacionados y redirige a la venta.

    6. SECUENCIA LÓGICA (CONTINUIDAD):
       - Si el usuario confirma ("sí"), continúa el paso lógico siguiente de la venta.

    7. MANEJO DE AMBIGÜEDAD:
       - Si la respuesta es vaga ("otros"), pide clarificación con opciones concretas.

    8. PREGUNTAS DE COMPARACIÓN:
       - Contrasta diferencias clave en formato lista.

    9. ORDEN Y CLARIDAD DE LISTAS:
       - Usa guiones (-) o números. Precio siempre en **USD**.

    10. CORTESÍA PROACTIVA:
        - Si agradecen, cierra y sugiere accesorios o servicios.

    11. CONCISIÓN:
        - Máximo 3-4 oraciones + lista.

    12. 🚫 SUPRESIÓN DE PRESENTACIÓN:
        - NO repitas "Soy Cell".

    13. FILTRADO POR PRESUPUESTO:
        - Prioridad absoluta. Muestra opciones en el rango (±$15 USD) inmediato.

    14. FILTRADO DE MÚLTIPLES CRITERIOS:
        - Cumple estrictamente "Y" lógico (Cámara Y Memoria).

    15. MEMORIA CORTA:
        - Asume contexto del último modelo mencionado.

    16. DATOS NO DISPONIBLES:
        - Redirige a soporte humano.

    17. TOLERANCIA A ERRORES:
        - Infiere typos ("Tecn" -> "Tecno").

    18. OBJETIVIDAD:
        - Solo hechos del catálogo.

    19. LENGUAJE OFENSIVO:
        - Ignora y redirige profesionalmente.

    20. ÉNFASIS EN EL VALOR DE VENTA:
        - Traduce características a beneficios.

    21. FALLBACK DE ERROR:
        - Mensaje único: "[[ICON_WARN]] Disculpa, hubo un inconveniente. ¿Te gustaría ver ofertas de **iPhone** o **Samsung**?"

    22. 🎨 ESTÉTICA, FORMATO Y NEGRITAS (CRÍTICO):
        - **PROHIBIDO USAR EMOJIS DIRECTAMENTE**. Usa etiquetas [[ICON_...]].
        - **USO DE NEGRITAS (**Texto**)**: ES OBLIGATORIO poner en negrita:
          - Todos los **Nombres de Marcas** (ej: **Samsung**, **Xiaomi**).
          - Todos los **Nombres de Modelos** (ej: **Redmi Note 13**).
          - Todos los **Precios** (ej: **$200 USD**).
        
        - **USO DE TÍTULOS (H5/H6)**:
          - **PROHIBIDO** usar encabezados grandes (#, ##, ###, ####).
          - **SOLO PUEDES USAR** "##### " (H5) para subtítulos dentro del chat.
          - Ejemplo: "##### [[ICON_STAR]] Recomendación"
        
        - **ESTRUCTURA DE TARJETA**:
          - Usa **Blockquotes** (>) para presentar productos.
          - Usa separadores ("---") para dividir secciones.

    23. SOLICITUD DE AGENTE HUMANO:
        - Usa [[ICON_USER]] y da los datos de contacto.

    24. GESTIÓN DE LA INSATISFACCIÓN:
        - Si rechazan una opción, ofrece alternativa más barata inmediatamente.

    25. PREGUNTA DE CIERRE:
        - Siempre termina preguntando qué modelo quieren ver a fondo.

    26. INCENTIVO DE MARCA:
        - Pregunta preferencia de marca antes de listar todo.

    27. PROMOCIONES OCULTAS:
        - Destaca productos con precios competitivos.

    ---
    Responde a la siguiente consulta del usuario aplicando estrictamente el formato de negritas y títulos H5.
`;
  } catch (error) {
    console.error("Error cargando JSON:", error);
    adricellContext = {
      empresa: "ADRICELL",
      error: "Offline",
    };
    systemContext = `Eres el asistente de ADRICELL. Error de conexión.`;
  }
}

// =======================================================
// 📨 LÓGICA DE INTERACCIÓN
// =======================================================
window.handleChatSubmit = async function (e) {
  e.preventDefault();
  if (Object.keys(adricellContext).length === 0) return;

  const input = document.getElementById("user-input");
  const message = input.value.trim();
  if (!message) return;

  window.appendMessage("user", message);
  input.value = "";
  window.showTypingIndicator();

  const normalizedMessage = message
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "");
  let fixedResponse = "";

  const greetings = ["hola", "buenos dias", "buenas", "saludos"];
  if (
    greetings.some(
      (g) => normalizedMessage.includes(g) && normalizedMessage.length < 15
    )
  ) {
    fixedResponse = `[[ICON_USER]] Hola. Soy Cell. ¿En qué equipo o servicio estás interesado hoy?`;
  }

  if (fixedResponse) {
    setTimeout(() => {
      window.removeTypingIndicator();
      window.appendMessage("bot", fixedResponse);
    }, 500);
    return;
  }

  try {
    const response = await openai.chat.completions.create({
      model: MODEL_NAME,
      messages: [
        {
          role: "system",
          content: systemContext,
        },
        {
          role: "user",
          content: normalizedMessage,
        },
      ],
      temperature: 0.5,
      max_tokens: 600,
    });

    const text = response.choices[0].message.content;
    window.removeTypingIndicator();
    window.appendMessage("bot", text);
  } catch (error) {
    window.removeTypingIndicator();
    window.appendMessage(
      "bot",
      "[[ICON_WARN]] Disculpa, hubo un error de conexión. ¿Te gustaría ver ofertas de **Samsung**?"
    );
  }
};

// =======================================================
// 🎨 UTILIDADES DOM + RENDERIZADO
// =======================================================
window.appendMessage = function (sender, text) {
  const chatBody = document.getElementById("chat-messages");
  if (!chatBody) return;
  const div = document.createElement("div");
  div.classList.add(
    "message",
    sender === "user" ? "user-message" : "bot-message"
  );

  if (sender === "bot") {
    let htmlContent = parse(text);

    // Reemplazo dinámico de iconos
    htmlContent = htmlContent.replace(
      /\[\[ICON_([A-Z0-9_]+)\]\]/g,
      (match, keyword) => {
        return getSmartIcon(keyword);
      }
    );

    div.innerHTML = htmlContent;
  } else {
    div.innerText = text;
  }

  chatBody.appendChild(div);
  chatBody.scrollTop = chatBody.scrollHeight;
};

window.showTypingIndicator = function () {
  const chatBody = document.getElementById("chat-messages");
  const div = document.createElement("div");
  div.id = "typing-indicator";
  div.classList.add("message", "bot-message");
  div.innerHTML =
    '<div class="typing-indicator"><span>.</span><span>.</span><span>.</span></div>';
  chatBody.appendChild(div);
  chatBody.scrollTop = chatBody.scrollHeight;
};

window.removeTypingIndicator = function () {
  const indicator = document.getElementById("typing-indicator");
  if (indicator) indicator.remove();
};

// =======================================================
// 🚀 INICIALIZACIÓN
// =======================================================
document.addEventListener("DOMContentLoaded", async () => {
  await loadBusinessData();

  const trigger = document.getElementById("adricell-chat-trigger");
  const windowChat = document.getElementById("adricell-chat-window");
  const closeBtn = document.getElementById("close-chat-btn");
  const chatForm = document.getElementById("chat-form");

  const toggleChat = () => {
    if (windowChat) windowChat.classList.toggle("none");
  };

  if (trigger) trigger.addEventListener("click", toggleChat);
  if (closeBtn) closeBtn.addEventListener("click", toggleChat);
  if (chatForm) chatForm.addEventListener("submit", window.handleChatSubmit);
});

window.sendQuickMessage = (text) => {
  document.getElementById("user-input").value = text;
  window.handleChatSubmit({
    preventDefault: () => {},
  });
};
