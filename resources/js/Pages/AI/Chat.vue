<template>
  <AppLayout>
    <Head title="AI Chat" />
    <div class="chat-page">
      <div class="chat-header">
        <div class="ai-badge"><span class="ai-dot"></span> AI Online</div>
        <h2>Cricket <span style="color:var(--gold)">AI</span> Assistant</h2>
        <p>Ask anything about cricket</p>
      </div>

      <div class="mode-toggle">
        <button class="mode-btn" :class="{active: chatMode==='cricket'}" @click="chatMode='cricket'">🏏 Cricket</button>
        <button class="mode-btn" :class="{active: chatMode==='general'}" @click="chatMode='general'">🌐 General</button>
      </div>

      <!-- Suggested questions -->
      <div class="suggested-qs" v-if="messages.length <= 1">
        <span class="sug-q" v-for="q in suggestedQuestions" :key="q" @click="sendSuggested(q)">{{ q }}</span>
      </div>

      <!-- Messages -->
      <div class="messages" ref="msgContainer">
        <div class="msg" :class="m.role" v-for="(m,i) in messages" :key="i">
          <div class="msg-avatar" :class="m.role==='ai' ? 'ai-av' : 'user-av'">{{ m.role==='ai' ? '🤖' : 'U' }}</div>
          <div>
            <div class="msg-bubble">{{ m.content }}</div>
            <div class="msg-time">{{ m.time }}</div>
          </div>
        </div>
        <div class="msg ai" v-if="isTyping">
          <div class="msg-avatar ai-av">🤖</div>
          <div class="msg-bubble">
            <div class="typing-indicator">
              <div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Limit warning -->
      <div v-if="limitReached" class="limit-banner">
        ⚠️ Daily AI limit reached.
        <Link :href="route('user.subscription')" style="color:var(--gold);font-weight:700">Upgrade plan →</Link>
      </div>

      <!-- Input -->
      <div class="chat-input-area">
        <div class="chat-input-row">
          <textarea class="chat-input" v-model="chatInput" placeholder="Ask about cricket..." rows="1"
            @keydown.enter.exact.prevent="sendMessage" @input="autoResize" :disabled="limitReached"></textarea>
          <button class="send-btn" @click="sendMessage" :disabled="!chatInput.trim() || isTyping || limitReached">➤</button>
        </div>
        <div class="chat-hint">Powered by Claude AI · Enter to send</div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, nextTick } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';

const chatInput   = ref('');
const isTyping    = ref(false);
const chatMode    = ref('cricket');
const limitReached = ref(false);
const msgContainer = ref(null);

const messages = ref([{
  role: 'ai',
  content: 'Assalam-o-Alaikum! 🏏 Main CricketAI hun — aapka smart cricket assistant. Cricket ke baare mein kuch bhi poochhen: stats, predictions, analysis, ya sirf baatein!',
  time: now()
}]);

const suggestedQuestions = ['🏏 Who will win IPL 2025?', '⭐ Virat vs Babar stats?', '🌙 PSL 2025 schedule?', '🏆 WC 2027 favorites?'];

async function sendMessage() {
  const input = chatInput.value.trim();
  if (!input || isTyping.value) return;

  messages.value.push({ role: 'user', content: input, time: now() });
  chatInput.value = '';
  isTyping.value = true;
  scrollToBottom();

  try {
    const res = await axios.post(route('ai.chat.send'), {
      message: input,
      mode:    chatMode.value,
    });
    messages.value.push({ role: 'ai', content: res.data.reply, time: now() });
  } catch (err) {
    if (err.response?.status === 429) {
      limitReached.value = true;
      messages.value.push({ role: 'ai', content: err.response.data.message, time: now() });
    } else {
      messages.value.push({ role: 'ai', content: 'Something went wrong. Please try again.', time: now() });
    }
  }

  isTyping.value = false;
  nextTick(scrollToBottom);
}

function sendSuggested(q) { chatInput.value = q; sendMessage(); }

function scrollToBottom() {
  nextTick(() => { if (msgContainer.value) msgContainer.value.scrollTop = msgContainer.value.scrollHeight; });
}

function autoResize(e) {
  e.target.style.height = 'auto';
  e.target.style.height = Math.min(e.target.scrollHeight, 110) + 'px';
}

function now() {
  return new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
}
</script>

<style scoped>
.chat-page{max-width:860px;margin:0 auto;padding:1.25rem 1rem 1rem;height:calc(100vh - var(--nav-h));display:flex;flex-direction:column}
.chat-header{text-align:center;padding:0.75rem 0 1rem;border-bottom:1px solid var(--border);margin-bottom:0.75rem}
.chat-header h2{font-family:var(--font-display);font-size:clamp(1.3rem,4vw,1.8rem);font-weight:700;color:var(--cream)}
.chat-header p{color:var(--text-muted);font-size:0.83rem;margin-top:0.25rem}
.mode-toggle{display:flex;gap:0.4rem;justify-content:center;margin-bottom:0.65rem}
.mode-btn{background:var(--card-bg);border:1px solid var(--border);color:var(--text-muted);padding:0.32rem 0.85rem;border-radius:20px;font-size:0.75rem;font-weight:600;cursor:pointer;transition:all 0.2s}
.mode-btn.active{background:rgba(123,97,255,0.2);border-color:#7B61FF;color:#A78BFA}
.suggested-qs{display:flex;gap:0.4rem;overflow-x:auto;padding-bottom:0.4rem;margin-bottom:0.75rem}
.sug-q{background:var(--card-bg);border:1px solid var(--border);color:var(--text-muted);padding:0.38rem 0.8rem;border-radius:20px;font-size:0.75rem;cursor:pointer;transition:all 0.2s;white-space:nowrap;flex-shrink:0}
.sug-q:hover{border-color:var(--gold);color:var(--gold)}
.messages{flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:0.85rem;padding:0.5rem 0;min-height:0}
.msg{display:flex;gap:0.6rem;align-items:flex-start;max-width:82%}
.msg.user{align-self:flex-end;flex-direction:row-reverse}
.msg-avatar{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:0.85rem;flex-shrink:0}
.ai-av{background:linear-gradient(135deg,#7B61FF,#5B41DF)}
.user-av{background:var(--gold);color:var(--green-deep);font-weight:700;font-size:0.72rem}
.msg-bubble{padding:0.75rem 1rem;border-radius:12px;font-size:0.87rem;line-height:1.6}
.msg.ai .msg-bubble{background:var(--card-bg);border:1px solid var(--border);border-top-left-radius:4px;color:var(--cream)}
.msg.user .msg-bubble{background:var(--green-bright);border-top-right-radius:4px;color:white}
.msg-time{font-size:0.65rem;color:var(--text-muted);margin-top:0.25rem;text-align:right}
.typing-indicator{display:flex;align-items:center;gap:4px;padding:0.55rem 0.75rem}
.typing-dot{width:6px;height:6px;background:var(--text-muted);border-radius:50%;animation:typingBounce 1.2s ease-in-out infinite}
.typing-dot:nth-child(2){animation-delay:.2s}.typing-dot:nth-child(3){animation-delay:.4s}
.limit-banner{background:rgba(192,57,43,0.15);border:1px solid rgba(192,57,43,0.3);border-radius:8px;padding:0.65rem 1rem;font-size:0.83rem;color:#EF5350;margin-bottom:0.5rem;text-align:center}
.chat-input-area{padding-top:0.75rem;border-top:1px solid var(--border)}
.chat-input-row{display:flex;gap:0.6rem;align-items:flex-end}
.chat-input{flex:1;background:var(--card-bg);border:1px solid var(--border);border-radius:12px;padding:0.8rem 0.9rem;color:var(--cream);font-family:var(--font-body);font-size:0.88rem;resize:none;outline:none;transition:border-color 0.2s;max-height:110px;line-height:1.5}
.chat-input:focus{border-color:var(--gold)}
.chat-input::placeholder{color:var(--text-muted)}
.chat-input:disabled{opacity:0.5}
.send-btn{background:var(--gold);color:var(--green-deep);border:none;width:44px;height:44px;border-radius:10px;cursor:pointer;font-size:1rem;transition:all 0.2s;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.send-btn:hover{background:var(--gold-light)}
.send-btn:disabled{opacity:0.4;cursor:not-allowed}
.chat-hint{text-align:center;margin-top:0.4rem;font-size:0.68rem;color:var(--text-muted)}
@media(max-width:640px){
  .chat-page{height:calc(100vh - var(--nav-h) - var(--bottom-nav-h));padding:0.75rem 0.75rem 0.5rem}
  .msg{max-width:92%}
  .chat-hint{display:none}
}
</style>
