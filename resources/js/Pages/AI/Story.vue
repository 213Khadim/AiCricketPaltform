<template>
  <AppLayout>
    <Head title="AI Story Maker" />
    <div class="story-page">
      <div class="story-header">
        <div class="ai-badge"><span class="ai-dot"></span> Generator Active</div>
        <h2>AI <span style="color:var(--gold)">Story</span> Maker</h2>
        <p>Create unique cricket stories powered by AI</p>
      </div>

      <!-- Prompt Chips -->
      <div class="story-prompts">
        <span class="prompt-chip" v-for="p in storyPrompts" :key="p" @click="storyInput=p">{{ p }}</span>
      </div>

      <!-- Input -->
      <div class="story-input-box">
        <textarea class="story-textarea" v-model="storyInput" placeholder="Describe your story idea... e.g. 'Last-ball six in World Cup final'"></textarea>
        <div class="story-options">
          <select class="style-select" v-model="storyStyle">
            <option>Cricket Fiction</option>
            <option>Motivation Story</option>
            <option>Fantasy Sports</option>
            <option>Horror Cricket</option>
            <option>Comedy Cricket</option>
          </select>
          <select class="style-select" v-model="storyLength">
            <option>Short (200 words)</option>
            <option>Medium (500 words)</option>
            <option>Long (1000 words)</option>
          </select>
          <button class="generate-btn" @click="generateStory" :disabled="!storyInput.trim() || storyLoading || limitReached">
            <span v-if="!storyLoading">✨ Generate Story</span>
            <span v-else>⏳ Generating...</span>
          </button>
        </div>
      </div>

      <!-- Limit warning -->
      <div v-if="limitReached" class="limit-banner">
        ⚠️ Daily story limit reached.
        <Link :href="route('user.subscription')" style="color:var(--gold);font-weight:700">Upgrade plan →</Link>
      </div>

      <!-- Output -->
      <div class="story-output" v-if="storyOutput || storyLoading">
        <div class="output-header">
          <div class="output-title">📖 {{ storyTitle || 'Generated Story' }}</div>
          <div class="output-actions" v-if="storyOutput">
            <button class="action-btn" @click="copyStory">📋 Copy</button>
            <button class="action-btn" @click="saveStory">⭐ Save</button>
          </div>
        </div>
        <div v-if="storyLoading" class="loading-spinner">
          <div class="spinner"></div><span>Crafting your story...</span>
        </div>
        <div class="story-content" v-else>
          <p v-for="(para, i) in storyOutput.split('\n\n')" :key="i">{{ para }}</p>
        </div>
      </div>

      <!-- Saved Stories -->
      <div style="margin-top:1.5rem" v-if="savedStories.length">
        <div style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;margin-bottom:0.85rem">⭐ Saved Stories</div>
        <div style="display:flex;flex-direction:column;gap:0.65rem">
          <div v-for="s in savedStories" :key="s.id"
            style="background:var(--card-bg);border:1px solid var(--border);border-radius:10px;padding:0.9rem;display:flex;align-items:center;gap:0.85rem;cursor:pointer"
            @click="storyOutput=s.content;storyTitle=s.title">
            <span style="font-size:1.35rem">📖</span>
            <div>
              <div style="font-weight:600;font-size:0.85rem">{{ s.title }}</div>
              <div style="font-size:0.72rem;color:var(--text-muted)">{{ s.style }} · {{ s.date }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import axios from 'axios';

const storyInput  = ref('');
const storyStyle  = ref('Cricket Fiction');
const storyLength = ref('Medium (500 words)');
const storyOutput = ref('');
const storyLoading = ref(false);
const storyTitle  = ref('');
const savedStories = ref([]);
const limitReached = ref(false);

const storyPrompts = ['🏏 Last-ball WC six', '🌙 Babar comeback story', '👻 Haunted ground horror', '🔮 AI predicts impossible match', '🦁 Shaheen\'s best spell', '🏆 Underdog wins IPL'];

async function generateStory() {
  if (!storyInput.value.trim() || storyLoading.value) return;
  storyLoading.value = true;
  storyOutput.value = '';
  storyTitle.value = '';

  try {
    const res = await axios.post(route('ai.story.generate'), {
      prompt: storyInput.value,
      style:  storyStyle.value,
      length: storyLength.value,
    });
    storyTitle.value  = res.data.title;
    storyOutput.value = res.data.body;
  } catch (err) {
    if (err.response?.status === 429) {
      limitReached.value = true;
    } else {
      storyTitle.value  = 'The Last Over';
      storyOutput.value = 'Something went wrong. Please try again.';
    }
  }

  storyLoading.value = false;
}

function copyStory() {
  navigator.clipboard.writeText(storyTitle.value + '\n\n' + storyOutput.value);
}

function saveStory() {
  savedStories.value.unshift({
    id:      Date.now(),
    title:   storyTitle.value || 'My Cricket Story',
    content: storyOutput.value,
    style:   storyStyle.value,
    date:    new Date().toLocaleDateString(),
  });
}
</script>

<style scoped>
.story-page{max-width:860px;margin:0 auto;padding:1.25rem 1rem 3rem}
.story-header{text-align:center;padding:1.25rem 0 1rem}
.story-header h2{font-family:var(--font-display);font-size:clamp(1.5rem,5vw,2rem);font-weight:900;color:var(--cream)}
.story-header p{color:var(--text-muted);margin-top:0.4rem;font-size:0.88rem}
.story-prompts{display:flex;gap:0.4rem;overflow-x:auto;margin:0.75rem 0;padding-bottom:0.25rem}
.story-prompts::-webkit-scrollbar{height:0}
.prompt-chip{background:var(--card-bg);border:1px solid var(--border);color:var(--text-muted);padding:0.42rem 0.9rem;border-radius:20px;font-size:0.78rem;cursor:pointer;transition:all 0.2s;white-space:nowrap;flex-shrink:0}
.prompt-chip:hover{border-color:var(--gold);color:var(--gold)}
.story-input-box{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;padding:1.25rem;margin-bottom:1.25rem}
.story-textarea{width:100%;background:var(--green-mid);border:1px solid var(--border);border-radius:10px;padding:0.9rem;color:var(--cream);font-family:var(--font-body);font-size:0.9rem;resize:vertical;min-height:90px;outline:none;transition:border-color 0.2s;line-height:1.6}
.story-textarea:focus{border-color:var(--gold)}
.story-textarea::placeholder{color:var(--text-muted)}
.story-options{display:flex;gap:0.65rem;margin-top:0.9rem;flex-wrap:wrap;align-items:center}
.style-select{background:var(--green-mid);border:1px solid var(--border);color:var(--cream);padding:0.48rem 0.7rem;border-radius:8px;font-family:var(--font-body);font-size:0.83rem;outline:none;cursor:pointer;flex:1;min-width:120px}
.generate-btn{background:linear-gradient(135deg,var(--gold),var(--gold-light));color:var(--green-deep);border:none;padding:0.7rem 1.5rem;border-radius:8px;font-weight:800;font-size:0.92rem;cursor:pointer;transition:all 0.25s;width:100%;display:flex;align-items:center;justify-content:center;gap:0.4rem;margin-top:0.25rem}
.generate-btn:hover{transform:translateY(-2px);box-shadow:0 6px 20px rgba(212,175,55,0.3)}
.generate-btn:disabled{opacity:0.6;cursor:not-allowed;transform:none}
.limit-banner{background:rgba(192,57,43,0.15);border:1px solid rgba(192,57,43,0.3);border-radius:8px;padding:0.65rem 1rem;font-size:0.83rem;color:#EF5350;margin-bottom:1rem;text-align:center}
.story-output{background:var(--card-bg);border:1px solid var(--border);border-radius:14px;overflow:hidden}
.output-header{background:var(--green-mid);padding:0.85rem 1.25rem;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border);gap:0.75rem;flex-wrap:wrap}
.output-title{font-family:var(--font-display);font-size:0.95rem;font-weight:700;flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--cream)}
.output-actions{display:flex;gap:0.4rem;flex-shrink:0}
.action-btn{background:transparent;border:1px solid var(--border);color:var(--text-muted);padding:0.32rem 0.65rem;border-radius:6px;font-size:0.72rem;cursor:pointer;transition:all 0.2s}
.action-btn:hover{border-color:var(--gold);color:var(--gold)}
.story-content{padding:1.5rem;font-family:var(--font-display);font-size:0.97rem;line-height:1.9;color:var(--cream)}
.story-content p{margin-bottom:1rem}
.loading-spinner{display:flex;flex-direction:column;align-items:center;justify-content:center;padding:2.5rem;gap:0.85rem;color:var(--text-muted)}
.spinner{width:36px;height:36px;border:3px solid var(--border);border-top-color:var(--gold);border-radius:50%;animation:spin .8s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
</style>
