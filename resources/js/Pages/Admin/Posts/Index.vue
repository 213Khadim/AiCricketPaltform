<template>
  <AdminLayout>
    <Head title="Blog Posts" />
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;padding-bottom:0.85rem;border-bottom:1px solid var(--border)">
      <div class="admin-page-title" style="margin:0;padding:0;border:none">📝 Blog Posts</div>
      <button class="btn-gold" @click="openModal()">+ New Post</button>
    </div>

    <div class="table-scroll">
      <table class="admin-table">
        <thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Views</th><th>Actions</th></tr></thead>
        <tbody>
          <tr v-for="post in posts.data" :key="post.id">
            <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ post.emoji }} {{ post.title }}</td>
            <td>{{ post.category?.name || '—' }}</td>
            <td><span class="status-badge" :class="post.status === 'published' ? 'status-active' : 'status-draft'">{{ post.status }}</span></td>
            <td>{{ post.views }}</td>
            <td style="white-space:nowrap">
              <button class="table-action" @click="openModal(post)">✏️ Edit</button>
              <button class="table-action danger" @click="deletePost(post)">🗑</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal -->
    <div v-if="showModal" style="position:fixed;inset:0;background:rgba(0,0,0,0.78);z-index:2000;display:flex;align-items:center;justify-content:center;padding:1rem" @click.self="showModal=false">
      <div style="background:var(--card-bg);border:1px solid var(--border);border-radius:16px;padding:1.5rem;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;position:relative">
        <button @click="showModal=false" style="position:absolute;top:1rem;right:1rem;background:none;border:none;color:var(--text-muted);font-size:1.25rem;cursor:pointer">✕</button>
        <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:700;margin-bottom:1.1rem">{{ editingPost ? 'Edit Post' : 'New Post' }}</h3>

        <div class="form-group">
          <label class="form-label">Title *</label>
          <input class="form-input" v-model="form.title" placeholder="Article title..."/>
        </div>
        <div class="form-group">
          <label class="form-label">Category</label>
          <select class="form-input" v-model="form.category_id">
            <option value="">— Select Category —</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Emoji</label>
          <input class="form-input" v-model="form.emoji" placeholder="🏏" maxlength="4"/>
        </div>
        <div class="form-group">
          <label class="form-label">Excerpt *</label>
          <textarea class="form-input" style="height:80px;resize:vertical" v-model="form.excerpt" placeholder="Short description..."></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Body</label>
          <textarea class="form-input" style="height:140px;resize:vertical" v-model="form.body" placeholder="Full article content..."></textarea>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.75rem">
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-input" v-model="form.status">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Featured</label>
            <select class="form-input" v-model="form.is_featured">
              <option :value="false">No</option>
              <option :value="true">Yes</option>
            </select>
          </div>
        </div>
        <div style="display:flex;gap:0.65rem;justify-content:flex-end;margin-top:1rem">
          <button @click="showModal=false" style="background:transparent;border:1px solid var(--border);color:var(--text-muted);padding:0.58rem 1.1rem;border-radius:8px;font-size:0.83rem;cursor:pointer">Cancel</button>
          <button class="btn-gold" @click="savePost">{{ editingPost ? 'Update' : 'Publish' }}</button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({ posts: Object, categories: Array });

const showModal   = ref(false);
const editingPost = ref(null);
const form = ref({ title: '', category_id: '', emoji: '🏏', excerpt: '', body: '', status: 'published', is_featured: false });

function openModal(post = null) {
  editingPost.value = post;
  if (post) {
    form.value = { title: post.title, category_id: post.category_id || '', emoji: post.emoji, excerpt: post.excerpt, body: post.body || '', status: post.status, is_featured: post.is_featured };
  } else {
    form.value = { title: '', category_id: '', emoji: '🏏', excerpt: '', body: '', status: 'published', is_featured: false };
  }
  showModal.value = true;
}

function savePost() {
  if (!form.value.title || !form.value.excerpt) return;
  if (editingPost.value) {
    router.patch(route('admin.posts.update', editingPost.value.id), form.value, { onSuccess: () => showModal.value = false });
  } else {
    router.post(route('admin.posts.store'), form.value, { onSuccess: () => showModal.value = false });
  }
}

function deletePost(post) {
  if (confirm(`Delete "${post.title}"?`)) {
    router.delete(route('admin.posts.destroy', post.id));
  }
}
</script>
