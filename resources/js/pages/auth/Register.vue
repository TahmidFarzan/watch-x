<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { onMounted, inject } from 'vue'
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
    <div class="dynamic-page auth-register-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="card shadow-sm shadow-sm p-4 card-register">
                <div class="card-body">

                    <div class="text-center mb-4">
                        <img :src="'/uploads/icons/auth/register.png'" alt="Register" width="72" class="img-fluid mb-3">
                        <h2 class="h4 text-success">Create Account</h2>
                        <p class="text-muted small">Fill in your details to get started.</p>
                    </div>

                    <form @submit.prevent="handleRegister">
                        <div class="mb-3">
                            <input id="name" v-model="registerForm.name" type="text" placeholder="Your full name"
                                autofocus class="form-control" :class="{ 'is-invalid': registerForm.errors.name }">
                            <div class="invalid-feedback d-block">
                                {{ registerForm.errors.name }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <input id="email" v-model="registerForm.email" type="email" placeholder="example@email.com"
                                class="form-control" :class="{ 'is-invalid': registerForm.errors.email }">
                            <div class="invalid-feedback d-block">
                                {{ registerForm.errors.email }}
                            </div>
                        </div>

                        <div class="input-group">

                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>

                            <input id="password" :type="showPassword ? 'text' : 'password'"
                                v-model="registerForm.password" placeholder="Enter password" class="form-control"
                                :class="{ 'is-invalid': registerForm.errors.password }">
                            <div class="invalid-feedback d-block">
                                {{ registerForm.errors.password }}
                            </div>
                        </div>

                        <div class="input-group">

                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>

                            <input id="passwordConfirmation" :type="showConfirmPassword ? 'text' : 'password'"
                                v-model="registerForm.password_confirmation" placeholder="Confirm password"
                                class="form-control"
                                :class="{ 'is-invalid': registerForm.errors.password_confirmation }">
                            <div class="invalid-feedback d-block">
                                {{ registerForm.errors.password_confirmation }}
                            </div>
                        </div>

                        <button type="submit"
                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                            :disabled="registerForm.processing">
                            <span class="spinner-border spinner-border-sm me-2" v-if="registerForm.processing"
                                role="status" aria-hidden="true"></span>
                            {{ registerForm.processing ? 'Registering...' : 'Register' }}
                        </button>
                    </form>

                    <div class="mt-3 text-center small">
                        Already have an account?
                        <a :href="route('login')" class="text-dark">Log in here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
