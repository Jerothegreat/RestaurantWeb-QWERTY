<?php /* Sakura AI Chat Widget — include in page footers */ ?>
<style>
.sakura-chat-bubble{position:fixed;bottom:24px;right:24px;width:56px;height:56px;border-radius:50%;background:#c0392b;color:#fff;font-size:24px;border:none;cursor:pointer;box-shadow:0 4px 12px rgba(0,0,0,.3);z-index:9999;display:flex;align-items:center;justify-content:center;}
.sakura-chat-panel{position:fixed;bottom:92px;right:24px;width:300px;height:450px;background:#fff;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.2);z-index:9999;display:none;flex-direction:column;overflow:hidden;font-family:sans-serif;}
.sakura-chat-panel.open{display:flex;}
.sakura-chat-header{background:#c0392b;color:#fff;padding:12px 16px;font-weight:600;font-size:15px;flex-shrink:0;}
.sakura-chat-messages{flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:8px;}
.sakura-chat-msg{max-width:80%;padding:8px 12px;border-radius:12px;font-size:13px;line-height:1.4;word-wrap:break-word;}
.sakura-chat-msg.user{background:#c0392b;color:#fff;align-self:flex-end;border-bottom-right-radius:4px;}
.sakura-chat-msg.assistant{background:#f0f0f0;color:#333;align-self:flex-start;border-bottom-left-radius:4px;}
.sakura-chat-msg.typing{color:#999;font-style:italic;}
.sakura-chat-footer{display:flex;border-top:1px solid #eee;padding:8px;gap:8px;flex-shrink:0;}
.sakura-chat-input{flex:1;border:1px solid #ddd;border-radius:8px;padding:8px 10px;font-size:13px;outline:none;}
.sakura-chat-send{background:#c0392b;color:#fff;border:none;border-radius:8px;padding:8px 14px;cursor:pointer;font-size:13px;font-weight:600;}
.sakura-chat-send:disabled{opacity:.5;cursor:default;}
</style>

<button class="sakura-chat-bubble" id="sakuraChatBtn" aria-label="Open chat">💬</button>
<div class="sakura-chat-panel" id="sakuraChatPanel">
  <div class="sakura-chat-header">Sakura AI ✨</div>
  <div class="sakura-chat-messages" id="sakuraChatMessages"></div>
  <div class="sakura-chat-footer">
    <input class="sakura-chat-input" id="sakuraChatInput" type="text" placeholder="Ask about our menu…" maxlength="500" />
    <button class="sakura-chat-send" id="sakuraChatSend">Send</button>
  </div>
</div>

<script>
(function () {
  var history = [];
  var btn   = document.getElementById('sakuraChatBtn');
  var panel = document.getElementById('sakuraChatPanel');
  var msgs  = document.getElementById('sakuraChatMessages');
  var input = document.getElementById('sakuraChatInput');
  var send  = document.getElementById('sakuraChatSend');

  btn.addEventListener('click', function () {
    panel.classList.toggle('open');
    if (panel.classList.contains('open') && history.length === 0) addMsg('assistant', 'Hi! I\'m Sakura AI. How can I help you today?');
  });

  function addMsg(role, text) {
    var div = document.createElement('div');
    div.className = 'sakura-chat-msg ' + role;
    div.textContent = text;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
    return div;
  }

  function setLoading(on) {
    send.disabled = on;
    input.disabled = on;
  }

  function sendMessage() {
    var text = input.value.trim();
    if (!text) return;
    input.value = '';
    addMsg('user', text);
    history.push({ role: 'user', content: text });

    setLoading(true);
    var typingEl = addMsg('assistant typing', 'Typing…');

    fetch('/api/chat.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ messages: history })
    })
      .then(function (r) { return r.json(); })
      .then(function (data) {
        msgs.removeChild(typingEl);
        if (data.error) {
          addMsg('assistant', data.error);
        } else {
          addMsg('assistant', data.reply);
          history.push({ role: 'assistant', content: data.reply });
        }
      })
      .catch(function () {
        msgs.removeChild(typingEl);
        addMsg('assistant', 'Something went wrong. Please try again.');
      })
      .finally(function () { setLoading(false); });
  }

  send.addEventListener('click', sendMessage);
  input.addEventListener('keydown', function (e) { if (e.key === 'Enter') sendMessage(); });
}());
</script>
