<template>
  <div class="auth-page">
    <Head title="Admin Login" />
    <div class="auth-box">
      <div class="auth-logo">⚙️ Admin Panel</div>
      <h2>Admin Login</h2>
      <p>CricketAI administration</p>

      <form @submit.prevent="submit">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input class="form-input" type="email" v-model="form.email" placeholder="admin@cricketai.com" required/>
          <div class="field-error" v-if="form.errors.email">{{ form.errors.email }}</div>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" v-model="form.password" placeholder="••••••••" required/>
        </div>
        <button type="submit" class="btn-submit" :disabled="form.processing">
          {{ form.processing ? 'Signing in...' : 'Admin Sign In' }}
        </button>
      </form>

      <p style="text-align:center;margin-top:1rem;font-size:0.78rem;color:var(--text-muted)">
        <Link :href="route('home')" style="color:var(--text-muted)">← Back to site</Link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '' });

function submit() {
  form.post(route('admin.login.post'));
}
</script>

<style scoped>
.auth-page{min-height:100vh;background:#061A0E;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.auth-box{width:100%;max-width:380px;background:#112B1C;border:1px solid #1E4A32;border-radius:16px;padding:2rem}
.auth-logo{font-family:'Playfair Display',serif;font-size:1.4rem;font-weight:900;color:#D4AF37;text-align:center;margin-bottom:1.5rem;display:block}
h2{font-family:'Playfair Display',serif;font-size:1.5rem;font-weight:900;text-align:center;margin-bottom:0.25rem;color:#F5F0E8}
p{text-align:center;color:#8BA898;font-size:0.85rem;margin-bottom:1.5rem}
.form-group{margin-bottom:0.9rem}
.form-label{font-size:0.75rem;font-weight:600;color:#8BA898;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:0.35rem;display:block}
.form-input{width:100%;background:#1C3D2E;border:1px solid #1E4A32;border-radius:8px;padding:0.62rem 0.85rem;color:#F5F0E8;font-size:0.86rem;outline:none;transition:border-color 0.2s}
.form-input:focus{border-color:#D4AF37}
.form-input::placeholder{color:#8BA898}
.btn-submit{width:100%;background:#D4AF37;color:#0A2A1A;border:none;padding:0.75rem;border-radius:8px;font-weight:700;font-size:0.95rem;cursor:pointer;transition:all 0.2s;margin-top:0.5rem}
.btn-submit:hover{background:#F0D060}
.btn-submit:disabled{opacity:0.6;cursor:not-allowed}
.field-error{color:#EF5350;font-size:0.75rem;margin-top:0.25rem}
</style>
