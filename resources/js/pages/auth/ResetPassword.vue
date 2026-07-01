<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { Head, useForm, usePage } from '@inertiajs/vue3'

import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import { library as FontAwesomeIconLibrary } from '@fortawesome/fontawesome-svg-core'
import {
    faEye, faEyeSlash
} from '@fortawesome/free-solid-svg-icons'

import {
    showPassword,
    showConfirmPassword,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
} from '@/composables/usePassword'

FontAwesomeIconLibrary.add(faEye, faEyeSlash)

defineOptions({ layout })

const page = usePage()
const token = page.props?.token
const email = page.props?.email

const resetPasswordForm = useForm({
    email: email || '',
    password: '',
    password_confirmation: '',
    token: token,
})

function validateForm() {
    resetPasswordForm.clearErrors()
    let valid = true

    if (!resetPasswordForm.email || resetPasswordForm.email.trim() === '') {
        resetPasswordForm.setError('email', 'Email is required.')
        valid = false
    } else if (resetPasswordForm.email.length > 200) {
        resetPasswordForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!resetPasswordForm.password || resetPasswordForm.password.trim() === '') {
        resetPasswordForm.setError('password', 'Password is required.')
        valid = false
    }

    if (!resetPasswordForm.password_confirmation || resetPasswordForm.password_confirmation.trim() === '') {
        resetPasswordForm.setError('password_confirmation', 'Password confirmation is required.')
        valid = false
    }

    return valid
}

function handleResetPassword() {
    if (resetPasswordForm.processing) return
    if (!validateForm()) return
    resetPasswordForm.post(route('password.reset.submit', { email, token }), {
        preserveScroll: true,
        onSuccess: () => {
            resetPasswordForm.reset()
            resetPasswordForm.clearErrors()
        },
        onError: (errors) => {
            resetPasswordForm.clearErrors()
            resetPasswordForm.setError(errors)
        },
        onFinish: () => {
            resetPasswordForm.processing = false
        }
    })
}
</script>

<template>
    <Head title="Reset Password" />

    <div class="dynamic-page auth-reset-password-page auth-page-shell">
        <div class="auth-card">
            <div class="border border-1 rounded-2 p-2">
                <div class="auth-heading">
                    <img :src="'/uploads/icons/auth/forgot-password.png'" alt="Reset Password" width="72"
                        class="img-fluid">
                    <p class="auth-kicker">New credentials</p>
                    <h1>Reset password</h1>
                    <p>Create a new password for your account.</p>
                </div>

                <div class="auth-form">
                    <input id="email" v-model="resetPasswordForm.email" type="email" readonly disabled hidden
                        class="form-control" :class="{ 'is-invalid': resetPasswordForm.errors.email }">
                    <div v-if="resetPasswordForm.errors.email" class="invalid-feedback d-block">
                        {{ resetPasswordForm.errors.email }}
                    </div>

                    <div>
                        <label for="password" class="form-label">New password</label>
                        <div class="input-group auth-input-group">
                            <input id="password" :type="showPassword ? 'text' : 'password'"
                                v-model="resetPasswordForm.password" placeholder="Enter new password" required
                                class="form-control" :class="{ 'is-invalid': resetPasswordForm.errors.password }">
                            <button type="button" class="btn btn-outline-primary" @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </div>
                        <div class="invalid-feedback d-block">
                            {{ resetPasswordForm.errors.password }}
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <div class="input-group auth-input-group">
                            <input id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'"
                                v-model="resetPasswordForm.password_confirmation" placeholder="Confirm password"
                                required class="form-control"
                                :class="{ 'is-invalid': resetPasswordForm.errors.password_confirmation }">
                            <button type="button" class="btn btn-outline-primary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </div>
                        <div class="invalid-feedback d-block">
                            {{ resetPasswordForm.errors.password_confirmation }}
                        </div>
                    </div>

                    <input type="hidden" v-model="resetPasswordForm.token">

                    <button type="button" @click="handleResetPassword" class="btn btn-primary auth-submit"
                        :disabled="resetPasswordForm.processing">
                        <span class="spinner-border spinner-border-sm me-2" v-if="resetPasswordForm.processing"
                            role="status" aria-hidden="true"></span>
                        {{ resetPasswordForm.processing ? 'Resetting...' : 'Reset password' }}
                    </button>
                </div>

                <div class="auth-footer-link">
                    Already have an account?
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
