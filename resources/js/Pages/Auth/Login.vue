<template>
  <div class="auth-page">
    <Head title="Login" />
    <div class="auth-box">
      <Link :href="route('home')" class="auth-logo">🏏 CricketAI</Link>
      <h2>Welcome Back</h2>
      <p>Sign in to your account</p>

      <form @submit.prevent="submit">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input class="form-input" type="email" v-model="form.email" placeholder="you@example.com" required/>
          <div class="field-error" v-if="form.errors.email">{{ form.errors.email }}</div>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <input class="form-input" type="password" v-model="form.password" placeholder="••••••••" required/>
        </div>
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem">
          <label style="display:flex;align-items:center;gap:0.4rem;font-size:0.8rem;color:var(--text-muted);cursor:pointer">
            <input type="checkbox" v-model="form.remember"/> Remember me
          </label>
        </div>
        <button type="submit" class="btn-submit" :disabled="form.processing">
          {{ form.processing ? 'Signing in...' : 'Sign In' }}
        </button>
      </form>

      <p style="text-align:center;margin-top:1.25rem;font-size:0.83rem;color:var(--text-muted)">
        Don't have an account?
        <Link :href="route('register')" style="color:var(--gold);font-weight:600">Register</Link>
      </p>
    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  email:    '',
  password: '',
  remember: false,
});

function submit() {
  form.post(route('login.post'));
}
</script>

<style scoped>
.auth-page{min-height:100vh;background:var(--green-deep);display:flex;align-items:center;justify-content:center;padding:1.5rem}
.auth-box{width:100%;max-width:420px;background:var(--card-bg);border:1px solid var(--border);border-radius:16px;padding:2rem}
.auth-logo{display:block;font-family:var(--font-display);font-size:1.5rem;font-weight:900;color:var(--gold);text-decoration:none;text-align:center;margin-bottom:1.5rem}
h2{font-family:var(--font-display);font-size:1.6rem;font-weight:900;text-align:center;margin-bottom:0.25rem;color:var(--cream)}
p{text-align:center;color:var(--text-muted);font-size:0.85rem;margin-bottom:1.5rem}
.btn-submit{width:100%;background:var(--gold);color:var(--green-deep);border:none;padding:0.75rem;border-radius:8px;font-weight:700;font-size:0.95rem;cursor:pointer;transition:all 0.2s}
.btn-submit:hover{background:var(--gold-light)}
.btn-submit:disabled{opacity:0.6;cursor:not-allowed}
.field-error{color:#EF5350;font-size:0.75rem;margin-top:0.25rem}
</style>
