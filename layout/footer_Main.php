   <footer class="adrice-footer scroll-effect reveal-element">
       <div class="container">
           <div class="footer-top">
               <div class="footer-brand">
                   <div class="adrice-logo">ADRICELL</div>
                   <div class="social-icons">
                       <a href="#" target="_blank"><i class="bi bi-facebook"></i></a>
                       <a href="#" target="_blank"><i class="bi bi-instagram"></i></a>
                       <a href="#" target="_blank"><i class="bi bi-youtube"></i></a>
                   </div>
               </div>

               <div class="footer-column">
                   <h4 class="column-title">Compañía</h4>
                   <ul class="footer-links">
                       <li><a href="#">Catálogo</a></li>
                       <li><a href="#">Ofertas</a></li>
                       <li><a href="#">Sobre Nosotros</a></li>
                   </ul>
               </div>

               <div class="footer-column">
                   <h4 class="column-title">Soporte</h4>
                   <ul class="footer-links">
                       <li><a href="#">Centro de Ayuda</a></li>
                       <li><a href="#">Garantías</a></li>
                       <li><a href="#">Contáctanos</a></li>
                   </ul>
               </div>

               <div class="footer-column footer-newsletter">
                   <h4 class="column-title">Suscríbete</h4>
                   <p>Recibe ofertas exclusivas de ADRICELL.</p>
                   <form class="newsletter-form">
                       <input type="email" placeholder="Tu Email" required />
                       <button type="submit">Suscribirse</button>
                   </form>
               </div>
           </div>

           <div class="footer-bottom">
               <p class="copyright">
                   Copyright &copy; 2025 ADRICELL. Todos los derechos reservados.
               </p>
               <div class="legal-links">
                   <a href="#">Privacidad</a>
                   <a href="#">Cookies</a>
               </div>
           </div>
       </div>
   </footer>
   <button id="adricell-chat-trigger" class="adricell-chat-btn">
       <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none"
           stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
           <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
       </svg>
       <span class="notification-badge">1</span>
   </button>

   <div id="adricell-chat-window" class="adricell-chat-window none">
       <div class="chat-header">
           <div class="header-info">
               <div class="avatar-bot">
                   <img src="https://ui-avatars.com/api/?name=Cell+Bot&background=fff&color=f04fac" alt="Bot Avatar" />
                   <span class="status-dot"></span>
               </div>
               <div class="text-info">
                   <h4>Chat con Adricell</h4>
                   <p>Respondemos en segundos</p>
               </div>
           </div>
           <button id="close-chat-btn" class="close-btn">
               <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                   stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                   <line x1="18" y1="6" x2="6" y2="18"></line>
                   <line x1="6" y1="6" x2="18" y2="18"></line>
               </svg>
           </button>
       </div>

       <div id="chat-messages" class="chat-body">
           <div class="message bot-message">
               <p>
                   ¡Hola! Soy Cell, tu asistente virtual de ADRICELL. ¿En qué puedo
                   ayudarte hoy?
               </p>
               <div class="quick-actions">
                   <button onclick="sendQuickMessage('Ver catálogo')">
                       Ver catálogo
                   </button>
                   <button onclick="sendQuickMessage('Soporte técnico')">
                       Soporte
                   </button>
               </div>
           </div>
       </div>

       <div class="chat-footer">
           <form id="chat-form" onsubmit="handleChatSubmit(event)">
               <input type="text" id="user-input" placeholder="Escribe tu mensaje..." autocomplete="off" />
               <button type="submit" id="send-btn">
                   <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                       <line x1="22" y1="2" x2="11" y2="13"></line>
                       <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                   </svg>
               </button>
           </form>
       </div>
   </div>
   <script src="https://cdn.skypack.dev/openai@4.47.1"></script>

   <script src="<?php echo APP_URL; ?>public/js/bootstrap.bundle.min.js"></script>
   <script src="<?php echo APP_URL; ?>public/js/script_public.js"></script>
   <script type="module" src="<?php echo APP_URL; ?>public/js/chatbot.js"></script>
   </body>

   </html>