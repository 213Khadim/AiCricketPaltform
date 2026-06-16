<template>
  <AppLayout>
    <Head :title="post.title" />
    <div class="article-view">
      <div class="article-nav">
        <Link :href="route('home')">Home</Link><span class="sep">›</span>
        <Link :href="route('blog.index')">Blog</Link><span class="sep">›</span>
        <span style="color:var(--text-muted)">{{ post.title.slice(0,30) }}...</span>
      </div>

      <span class="card-category" :class="'cat-' + (post.category?.name||'').toLowerCase()" style="position:static;display:inline-block;margin-bottom:0.75rem">{{ post.category?.name }}</span>
      <h1 class="article-title">{{ post.title }}</h1>
      <div class="article-meta">
        <span>📅 {{ formatDate(post.created_at) }}</span>
        <span>👁 {{ post.views }}</span>
        <span>⏱ {{ post.read_time }}</span>
        <span>✍️ CricketAI</span>
      </div>

      <div class="article-thumb">{{ post.emoji }}</div>

      <div class="article-body">
        <p>{{ post.excerpt }}</p>
        <template v-if="post.body">
          <p v-for="(para, i) in post.body.split('\n\n')" :key="i">{{ para }}</p>
        </template>
        <template v-else>
          <p>Cricket has always been more than just a sport — it is a cultural phenomenon that connects billions of fans across the globe. From the dusty maidans of Mumbai to the gleaming pitches of Lord's, the game transcends boundaries and generations.</p>
          <h3>The Bigger Picture</h3>
          <p>As teams continue to evolve their strategies and players push the limits of human performance, analysts and fans alike are turning to artificial intelligence to gain deeper insights.</p>
          <h3>What's Next?</h3>
          <p>With upcoming tournaments, fresh talent emerging from domestic circuits, and seasoned veterans setting new records, the cricket world is alive with excitement. Stay tuned to CricketAI.</p>
        </template>
      </div>

      <Link :href="route('blog.index')" class="back-btn">← Back to Blog</Link>

      <!-- Related -->
      <div v-if="related.length" style="margin-top:2.5rem">
        <div style="font-family:var(--font-display);font-size:1.2rem;font-weight:700;margin-bottom:1rem">Related <span style="color:var(--gold)">Articles</span></div>
        <div class="cards-grid">
          <Link class="blog-card" v-for="r in related" :key="r.id" :href="route('blog.show', r.slug)">
            <div class="card-thumb" style="background:linear-gradient(135deg,var(--green-mid),#0D3520)">
              <div class="card-thumb-inner">{{ r.emoji }}</div>
            </div>
            <div class="card-body">
              <div class="card-title">{{ r.title }}</div>
              <div class="card-excerpt">{{ r.excerpt }}</div>
            </div>
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({ post: Object, related: Array });

function formatDate(d) {
  if (!d) return '';
  return new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}
</script>

<style scoped>
.article-view{max-width:740px;margin:0 auto;padding:1.5rem 1rem 3rem}
.article-nav{display:flex;align-items:center;gap:0.4rem;margin-bottom:1.25rem;font-size:0.8rem;color:var(--text-muted);flex-wrap:wrap}
.article-nav a{color:var(--text-muted);text-decoration:none;transition:color 0.2s}
.article-nav a:hover{color:var(--gold)}
.sep{color:var(--border)}
.article-title{font-family:var(--font-display);font-size:clamp(1.4rem,5vw,2.2rem);font-weight:900;line-height:1.2;margin:0.75rem 0 0.9rem;color:var(--cream)}
.article-meta{display:flex;align-items:center;gap:1rem;font-size:0.79rem;color:var(--text-muted);margin-bottom:1.5rem;padding-bottom:1.25rem;border-bottom:1px solid var(--border);flex-wrap:wrap}
.article-thumb{width:100%;aspect-ratio:16/7;background:linear-gradient(135deg,var(--green-mid),#0D3520);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:5rem;margin-bottom:1.75rem}
.article-body{font-size:0.97rem;line-height:1.85;color:#C5D8CC}
.article-body p{margin-bottom:1.25rem}
.article-body h3{font-family:var(--font-display);font-size:1.2rem;font-weight:700;color:var(--cream);margin:1.75rem 0 0.85rem}
.back-btn{display:inline-block;margin-top:1.5rem;color:var(--text-muted);border:1px solid var(--border);padding:0.5rem 1rem;border-radius:6px;font-size:0.83rem;text-decoration:none;transition:all 0.2s}
.back-btn:hover{border-color:var(--gold);color:var(--gold)}
</style>
