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
    showConfirmPassword,
    togglePasswordVisibility,
    toggleConfirmPasswordVisibility,
} from '@/composables/usePassword'

FontAwesomeLibrary.add(faEye, faEyeSlash)

defineOptions({ layout })

const registerForm = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
})

function validateForm() {
    registerForm.clearErrors()
    let valid = true

    if (!registerForm.name || registerForm.name.trim() === '') {
        registerForm.setError('name', 'Name is required.')
        valid = false
    } else if (registerForm.name.length > 200) {
        registerForm.setError('name', 'Name must not exceed 200 characters.')
        valid = false
    }

    if (!registerForm.email || registerForm.email.trim() === '') {
        registerForm.setError('email', 'Email is required.')
        valid = false
    } else if (registerForm.email.length > 200) {
        registerForm.setError('email', 'Email must not exceed 200 characters.')
        valid = false
    }

    if (!registerForm.password || registerForm.password.trim() === '') {
        registerForm.setError('password', 'Password is required.')
        valid = false
    }

    if (!registerForm.password_confirmation || registerForm.password_confirmation.trim() === '') {
        registerForm.setError('password_confirmation', 'Password confirmation is required.')
        valid = false
    }

    return valid
}

function handleRegister() {
    if (registerForm.processing) return
    if (!validateForm()) return
    registerForm.post(route('register.submit'), {
        preserveScroll: true,
        onSuccess: () => {
            registerForm.reset()
            registerForm.clearErrors()
        },
        onError: (errors) => {
            registerForm.clearErrors()
            registerForm.setError(errors)
        },
        onFinish: () => {
            registerForm.processing = false
        }
    })
}
</script>

<template>
    <Head title="Register" />

    <div class="dynamic-page auth-register-page auth-page-shell">
        <div class="auth-card auth-card-wide">
            <div class="border border-1 rounded-2 p-2">
                <div class="auth-heading">
                    <img :src="'/uploads/icons/auth/register.png'" alt="Register" width="72" class="img-fluid">
                    <p class="auth-kicker">Create profile</p>
                    <h1>Join the experience</h1>
                    <p>Set up your account and keep your watchlist close.</p>
                </div>

                <div class="auth-form">
                    <div>
                        <label for="name" class="form-label">Full name</label>
                        <input id="name" v-model="registerForm.name" type="text" placeholder="Your full name"
                            autofocus class="form-control" :class="{ 'is-invalid': registerForm.errors.name }">
                        <div class="invalid-feedback d-block">
                            {{ registerForm.errors.name }}
                        </div>
                    </div>

                    <div>
                        <label for="email" class="form-label">Email address</label>
                        <input id="email" v-model="registerForm.email" type="email" placeholder="you@example.com"
                            class="form-control" :class="{ 'is-invalid': registerForm.errors.email }">
                        <div class="invalid-feedback d-block">
                            {{ registerForm.errors.email }}
                        </div>
                    </div>

                    <div>
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group auth-input-group">
                            <input id="password" :type="showPassword ? 'text' : 'password'"
                                v-model="registerForm.password" placeholder="Enter password" class="form-control"
                                :class="{ 'is-invalid': registerForm.errors.password }">
                            <button type="button" class="btn btn-outline-primary" @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </div>
                        <div class="invalid-feedback d-block">
                            {{ registerForm.errors.password }}
                        </div>
                    </div>

                    <div>
                        <label for="passwordConfirmation" class="form-label">Confirm password</label>
                        <div class="input-group auth-input-group">
                            <input id="passwordConfirmation" :type="showConfirmPassword ? 'text' : 'password'"
                                v-model="registerForm.password_confirmation" placeholder="Confirm password"
                                class="form-control"
                                :class="{ 'is-invalid': registerForm.errors.password_confirmation }">
                            <button type="button" class="btn btn-outline-primary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </div>
                        <div class="invalid-feedback d-block">
                            {{ registerForm.errors.password_confirmation }}
                        </div>
                    </div>

                    <button type="button" @click="handleRegister" class="btn btn-primary auth-submit" :disabled="registerForm.processing">
                        <span class="spinner-border spinner-border-sm me-2" v-if="registerForm.processing"
                            role="status" aria-hidden="true"></span>
                        {{ registerForm.processing ? 'Registering...' : 'Create account' }}
                    </button>
                </div>

                <div class="auth-footer-link">
                    Already have an account?
                    <a :href="route('login')">Log in</a>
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
    width: min(100%, 500px);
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
