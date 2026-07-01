<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { Head, useForm } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import {
    showPassword,
    togglePasswordVisibility,
} from '@/composables/usePassword'

FontAwesomeLibrary.add(faEye, faEyeSlash)

defineOptions({ layout })

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
})

function validateForm() {
    loginForm.clearErrors()
    let valid = true

    if (!loginForm.email || loginForm.email.trim() === '') {
        loginForm.setError('email', 'Email is required.')
        valid = false
    } else if (loginForm.email.length > 200) {
        loginForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!loginForm.password || loginForm.password.trim() === '') {
        loginForm.setError('password', 'Password is required.')
        valid = false
    }

    return valid
}

function handleLogin() {
    if (loginForm.processing) return
    if (!validateForm()) return
    loginForm.post(route('login.submit'), {
        preserveScroll: true,
        onSuccess: () => {
            loginForm.reset()
            loginForm.clearErrors()
        },
        onError: (errors) => {
            loginForm.clearErrors()
            loginForm.setError(errors)
        },
        onFinish: () => {
            loginForm.processing = false
        }
    })
}
</script>

<template>

    <Head title="Login" />

    <div class="dynamic-page auth-login-page auth-page-shell">
        <div class="auth-card">
            <div class="border border-1 rounded-2 p-2">
                <div class="auth-heading">
                    <img :src="'/uploads/icons/auth/login.png'" alt="Login" width="72" class="img-fluid">
                    <p class="auth-kicker">Member access</p>
                    <h1>Welcome back</h1>
                    <p>Sign in to continue your cinematic session.</p>
                </div>

                <div class="auth-form">
                    <div>
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" v-model="loginForm.email" type="email" placeholder="you@example.com" autofocus
                            class="form-control" :class="{ 'is-invalid': loginForm.errors.email }">
                        <div class="invalid-feedback d-block">
                            {{ loginForm.errors.email }}
                        </div>
                    </div>

                    <div>
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group auth-input-group">
                            <input id="password" :type="showPassword ? 'text' : 'password'" v-model="loginForm.password"
                                placeholder="Enter your password" class="form-control"
                                :class="{ 'is-invalid': loginForm.errors.password }">
                            <button type="button" class="btn btn-outline-primary" @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </div>
                        <div class="invalid-feedback d-block">
                            {{ loginForm.errors.password }}
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" role="switch" id="remember"
                                v-model="loginForm.remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a :href="route('forgot-password')" class="auth-link">Forgot password?</a>
                    </div>

                    <button type="button" @click="handleLogin" class="btn btn-primary auth-submit"
                        :disabled="loginForm.processing">
                        <span v-if="loginForm.processing" class="spinner-border spinner-border-sm me-2" role="status"
                            aria-hidden="true"></span>
                        {{ loginForm.processing ? 'Logging in...' : 'Log in' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.auth-page-shell {
    min-height: calc(100vh - 180px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: clamp(24px, 5vw, 56px) 0;
}

.auth-card {
    width: min(100%, 460px);
    border: 1px solid var(--cinema-border);
    border-radius: var(--cinema-radius);
    background: var(--cinema-surface);
    box-shadow: 0 24px 70px var(--cinema-hero-shadow);
    backdrop-filter: blur(16px);
}

.auth-heading {
    text-align: center;
    margin-bottom: 1.5rem;
}

.auth-heading img {
    margin-bottom: 1rem;
}

.auth-kicker {
    margin-bottom: 0.35rem;
    color: var(--cinema-gold);
    font-size: 0.75rem;
    font-weight: 800;
    text-transform: uppercase;
}

.auth-heading h1 {
    color: var(--cinema-text-strong);
    font-size: clamp(1.65rem, 4vw, 2.25rem);
    font-weight: 850;
    margin-bottom: 0.4rem;
}

.auth-heading p:not(.auth-kicker) {
    color: var(--cinema-text-muted);
    margin-bottom: 0;
}

.auth-form {
    display: grid;
    gap: 1rem;
}

.form-label {
    color: var(--cinema-text-soft);
    font-weight: 700;
}

.auth-form .form-control {
    color: var(--cinema-text);
    background: var(--cinema-input-bg);
    border-color: var(--cinema-input-border);
}

.auth-form .form-control:focus {
    color: var(--cinema-text-strong);
    background: var(--cinema-input-bg-focus);
    border-color: var(--cinema-focus-ring);
    box-shadow: var(--cinema-shadow-focus);
}

.auth-form .form-control::placeholder {
    color: var(--cinema-input-placeholder);
}

.auth-form .form-check-label {
    color: var(--cinema-text-muted);
}

.auth-input-group .form-control {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
}

.auth-input-group .btn {
    border-top-left-radius: 0;
    border-bottom-left-radius: 0;
}

.auth-submit {
    min-height: 46px;
    border-radius: var(--cinema-radius);
    font-weight: 800;
    background: var(--cinema-accent);
    border-color: var(--cinema-accent);
    box-shadow: 0 10px 24px var(--cinema-accent-glow);
}

.auth-link {
    color: var(--cinema-sky);
    font-size: 0.9rem;
    text-decoration: none;
}

.auth-link:hover {
    color: var(--cinema-text-strong);
}
</style>
