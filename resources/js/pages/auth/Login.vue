<template>

    <Head title="Login" />
    <div class="dynamic-page auth-login-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="card shadow-sm shadow-sm p-4 card-sign-in">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img :src="'/uploads/icons/auth/login.png'" alt="Login" width="72" class="img-fluid mb-3">
                        <h2 class="h4 text-primary">Welcome</h2>
                        <p class="text-muted small">Please log in to continue.</p>
                    </div>

                    <form @submit.prevent="handleLogin">
                        <div class="mb-3">
                            <input id="email" v-model="loginForm.email" type="email" placeholder="Enter you email."
                                autofocus class="form-control" :class="{ 'is-invalid': loginForm.errors.email }">
                            <div class="invalid-feedback d-block">
                                {{ loginForm.errors.email }}
                            </div>
                        </div>

                        <div class="input-group">

                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>

                            <input id="password" :type="showPassword ? 'text' : 'password'" v-model="loginForm.password"
                                placeholder="Enter your password" class="form-control"
                                :class="{ 'is-invalid': loginForm.errors.password }">
                            <div class="invalid-feedback d-block">
                                {{ loginForm.errors.password }}
                            </div>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" v-model="loginForm.remember">
                            <label class="form-check-label">Remember me</label>
                        </div>

                        <button type="submit"
                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                            :disabled="loginForm.processing">
                            <span v-if="loginForm.processing" class="spinner-border spinner-border-sm me-2"
                                role="status" aria-hidden="true"></span>
                            {{ loginForm.processing ? 'Logging In...' : 'Log In' }}
                        </button>
                    </form>

                    <div class="d-flex justify-content-between mt-3">
                        <!-- <a :href="route('register')" class="small text-primary" v-if="appEnv =='local'">Create an account</a> -->
                        <a :href="route('forgot-password')" class="small text-primary">Forgot password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { inject, onMounted } from 'vue'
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

const appEnv = import.meta.env.VITE_APP_ENV;

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
})

function validateForm() {
    loginForm.clearErrors()
    let valid = true

    if (!loginForm.email || loginForm.email.trim() === '') {
        loginForm.setError('email', 'email is required.')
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
