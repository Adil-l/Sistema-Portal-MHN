<?php require_once __DIR__ . '/../config/db.php'; ?>

<!-- Page Header -->
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Contato" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Comunicação</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Contato</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Entre em contacto connosco para mais informações ou para agendar visitas</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full">
      <path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/>
    </svg>
  </div>
</section>

<!-- Contact Content -->
<section class="py-16 bg-background bg-pattern">
  <div class="container mx-auto px-4">
    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12">

      <!-- Contact Info -->
      <div>
        <h2 class="reveal font-display text-2xl font-bold text-green-dark mb-8">Informações de Contacto</h2>
        <div class="space-y-6">

          <div class="reveal delay-1 flex items-start gap-4 p-5 bg-white rounded-xl shadow-md">
            <div class="w-12 h-12 rounded-lg bg-gold/10 flex items-center justify-center shrink-0">
              <i data-lucide="map-pin" class="w-6 h-6 text-gold"></i>
            </div>
            <div>
              <h3 class="font-semibold text-green-dark mb-1">Endereço</h3>
              <p class="text-muted-foreground">Rua dos Lusíadas, Praça da Travessia do Zambeze nº 104, Maputo, Moçambique</p>
            </div>
          </div>

          <div class="reveal delay-2 flex items-start gap-4 p-5 bg-white rounded-xl shadow-md">
            <div class="w-12 h-12 rounded-lg bg-gold/10 flex items-center justify-center shrink-0">
              <i data-lucide="phone" class="w-6 h-6 text-gold"></i>
            </div>
            <div>
              <h3 class="font-semibold text-green-dark mb-1">Telefone</h3>
              <p class="text-muted-foreground">+258 21 491 223</p>
              <p class="text-muted-foreground">+258 85 143 2766 (Marcações)</p>
            </div>
          </div>

          <div class="reveal delay-3 flex items-start gap-4 p-5 bg-white rounded-xl shadow-md">
            <div class="w-12 h-12 rounded-lg bg-gold/10 flex items-center justify-center shrink-0">
              <i data-lucide="mail" class="w-6 h-6 text-gold"></i>
            </div>
            <div>
              <h3 class="font-semibold text-green-dark mb-1">Email</h3>
              <p class="text-muted-foreground">mhn@uem.mz</p>
            </div>
          </div>

          <div class="reveal delay-4 flex items-start gap-4 p-5 bg-white rounded-xl shadow-md">
            <div class="w-12 h-12 rounded-lg bg-gold/10 flex items-center justify-center shrink-0">
              <i data-lucide="clock" class="w-6 h-6 text-gold"></i>
            </div>
            <div>
              <h3 class="font-semibold text-green-dark mb-1">Horário de Atendimento</h3>
              <p class="text-muted-foreground">Terça a Quinta: 08:30 - 15:30</p>
              <p class="text-muted-foreground">Sexta a Domingo: 10:00 - 17:00</p>
            </div>
          </div>

        </div>
      </div>

      <!-- Contact Form -->
      <div>
        <h2 class="reveal font-display text-2xl font-bold text-green-dark mb-8">Envie-nos uma Mensagem</h2>

        <!-- Success/Error messages -->
        <div id="form-success" class="hidden mb-6 p-4 bg-green-mid/10 border border-green-mid/30 rounded-xl">
          <div class="flex items-center gap-3">
            <i data-lucide="check-circle" class="w-6 h-6 text-green-mid shrink-0"></i>
            <p class="text-green-dark font-medium">Mensagem enviada com sucesso! Entraremos em contacto brevemente.</p>
          </div>
        </div>
        <div id="form-error" class="hidden mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
          <div class="flex items-center gap-3">
            <i data-lucide="alert-circle" class="w-6 h-6 text-red-500 shrink-0"></i>
            <p class="text-red-700 font-medium" id="form-error-msg">Ocorreu um erro. Por favor tente novamente.</p>
          </div>
        </div>

        <div class="reveal delay-1 bg-white rounded-xl p-6 md:p-8 shadow-lg">
          <div class="space-y-5" id="contact-form">
            <div>
              <label for="c_name" class="block text-sm font-medium text-green-dark mb-2">Nome Completo <span class="text-red-500">*</span></label>
              <input type="text" id="c_name" required
                     class="w-full px-4 py-3 rounded-lg border border-border bg-beige/50 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold transition-colors"
                     placeholder="O seu nome">
            </div>

            <div>
              <label for="c_email" class="block text-sm font-medium text-green-dark mb-2">Email <span class="text-red-500">*</span></label>
              <input type="email" id="c_email" required
                     class="w-full px-4 py-3 rounded-lg border border-border bg-beige/50 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold transition-colors"
                     placeholder="seu.email@exemplo.com">
            </div>

            <div>
              <label for="c_phone" class="block text-sm font-medium text-green-dark mb-2">Telefone</label>
              <input type="tel" id="c_phone"
                     class="w-full px-4 py-3 rounded-lg border border-border bg-beige/50 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold transition-colors"
                     placeholder="+258 ...">
            </div>

            <div>
              <label for="c_subject" class="block text-sm font-medium text-green-dark mb-2">Assunto <span class="text-red-500">*</span></label>
              <select id="c_subject" required
                      class="w-full px-4 py-3 rounded-lg border border-border bg-beige/50 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold transition-colors">
                <option value="">Selecione um assunto</option>
                <option value="Agendamento">Agendar Visita</option>
                <option value="Pedido de Informação">Pedido de Informação</option>
              </select>
            </div>

            <div>
              <label for="c_message" class="block text-sm font-medium text-green-dark mb-2">Mensagem <span class="text-red-500">*</span></label>
              <textarea id="c_message" rows="5" required
                        class="w-full px-4 py-3 rounded-lg border border-border bg-beige/50 focus:outline-none focus:ring-2 focus:ring-gold/50 focus:border-gold transition-colors resize-none"
                        placeholder="Escreva a sua mensagem..."></textarea>
            </div>

            <button id="contact-submit"
                    class="w-full py-3 px-6 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors flex items-center justify-center gap-2">
              <i data-lucide="send" class="w-5 h-5"></i>
              Enviar Mensagem
            </button>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
(function() {
  document.getElementById('contact-submit').addEventListener('click', function() {
    var name    = document.getElementById('c_name').value.trim();
    var email   = document.getElementById('c_email').value.trim();
    var phone   = document.getElementById('c_phone').value.trim();
    var subjectSelect = document.getElementById('c_subject');
    var subject = subjectSelect.value;
    var subjectLabel = subjectSelect.options[subjectSelect.selectedIndex] ? subjectSelect.options[subjectSelect.selectedIndex].text : '';
    var message = document.getElementById('c_message').value.trim();
    var errBox  = document.getElementById('form-error');
    var errMsg  = document.getElementById('form-error-msg');
    var success = document.getElementById('form-success');
    var btn     = this;

    // Basic validation
    errBox.classList.add('hidden');
    success.classList.add('hidden');

    if (!name || !email || !subject || !message) {
      errMsg.textContent = 'Por favor preencha todos os campos obrigatórios.';
      errBox.classList.remove('hidden');
      if (typeof lucide !== 'undefined') lucide.createIcons();
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errMsg.textContent = 'Por favor insira um endereço de email válido.';
      errBox.classList.remove('hidden');
      if (typeof lucide !== 'undefined') lucide.createIcons();
      return;
    }

    btn.disabled = true;
    btn.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> A enviar...';

    fetch('api/contact_submit.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, phone, type: subject, subject: subjectLabel, message })
    })
    .then(r => r.json())
    .then(data => {
      if (data.success) {
        success.classList.remove('hidden');
        document.getElementById('c_name').value    = '';
        document.getElementById('c_email').value   = '';
        document.getElementById('c_phone').value   = '';
        document.getElementById('c_subject').value = '';
        document.getElementById('c_message').value = '';
      } else {
        errMsg.textContent = data.error || 'Ocorreu um erro. Por favor tente novamente.';
        errBox.classList.remove('hidden');
      }
      if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .catch(() => {
      errMsg.textContent = 'Erro de ligação. Por favor tente novamente.';
      errBox.classList.remove('hidden');
      if (typeof lucide !== 'undefined') lucide.createIcons();
    })
    .finally(() => {
      btn.disabled = false;
      btn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg> Enviar Mensagem';
    });
  });
})();
</script>