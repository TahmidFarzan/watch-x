<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout })

const resetRequestForm = useForm({
    email: '',
})

function validateForm() {
    resetRequestForm.clearErrors()
    let valid = true

    if (!resetRequestForm.email || resetRequestForm.email.trim() === '') {
        resetRequestForm.setError('email', 'Email is required.')
        valid = false
    } else if (resetRequestForm.email.length > 200) {
        resetRequestForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    return valid
}

function handleForgotPassword() {
    if (resetRequestForm.processing) return
    if (!validateForm()) return
    resetRequestForm.post(route('forgot-password.submit'), {
        preserveScroll: true,
        onSuccess: () => {
            resetRequestForm.reset()
            resetRequestForm.clearErrors()
        },
        onError: (errors) => {
            resetRequestForm.clearErrors()
            resetRequestForm.setError(errors)
        },
        onFinish: () => {
            resetRequestForm.processing = false
        }
    })
}
</script>

<template>
    <Head title="Forgot password" />

    <div class="dynamic-page auth-forgot-password-page auth-page-shell">
        <div class="auth-card">
            <div class="border border-1 rounded-2 p-2">
                <div class="auth-heading">
                    <img :src="'/uploads/icons/auth/forgot-password.png'" alt="Forgot Password" width="72"
                        class="img-fluid">
                    <p class="auth-kicker">Account recovery</p>
                    <h1>Reset access</h1>
                    <p>Enter your email and we will send the recovery link.</p>
                </div>

                <form @submit.prevent="handleForgotPassword" class="auth-form">
                    <div>
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" v-model="resetRequestForm.email" type="email" placeholder="you@example.com"
                            required autofocus class="form-control"
                            :class="{ 'is-invalid': resetRequestForm.errors.email }">
                        <div class="invalid-feedback d-block">
                            {{ resetRequestForm.errors.email }}
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary auth-submit"
                        :disabled="resetRequestForm.processing">
                        <span class="spinner-border spinner-border-sm me-2" v-if="resetRequestForm.processing"
                            role="status" aria-hidden="true"></span>
                        {{ resetRequestForm.processing ? 'Sending...' : 'Send reset link' }}
                    </button>
                </form>

                <div class="auth-footer-link">
                    Remembered it?
                    <a :href="route('login')">Back to login</a>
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

.auth-heading p:not(.auth-kicker),
.auth-footer-link {
    color: var(--cinema-text-muted);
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

.auth-submit {
    min-height: 46px;
    border-radius: var(--cinema-radius);
    font-weight: 800;
    background: var(--cinema-accent);
    border-color: var(--cinema-accent);
    box-shadow: 0 10px 24px var(--cinema-accent-glow);
}

.auth-footer-link {
    margin-top: 1rem;
    text-align: center;
    font-size: 0.92rem;
}

.auth-footer-link a {
    color: var(--cinema-sky);
    text-decoration: none;
}

.auth-footer-link a:hover {
    color: var(--cinema-text-strong);
}
</style>
