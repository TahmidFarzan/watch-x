<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { onMounted, inject } from 'vue'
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
const token = page.props.value.token
const email = page.props.value.email

const resetPasswordForm = useForm({
    email: email || '',
    password: '',
    password_confirmation: '',
    token: token,
})

function validateForm() {
    registerForm.clearErrors()
    let valid = true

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
        registerForm.setError('password', 'Password confirmation is required.')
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
    <div class="dynamic-page auth-reset-password-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="card shadow-sm shadow-sm p-4 card-reset-password">
                <div class="card-body">

                    <div class="text-center mb-4">
                        <img :src="'/uploads/icons/auth/forgot-password.png'" alt="Reset Password" width="72"
                            class="img-fluid mb-3">
                        <h2 class="h4 text-primary">Reset Password</h2>
                        <p class="text-muted small">Enter a new password to reset your account.</p>
                    </div>

                    <form @submit.prevent="handleResetPassword">

                        <div class="mb-3">
                            <label class="form-label">Email address</label>
                            <input id="email" v-model="resetPasswordForm.email" type="email"
                                placeholder="example@email.com" autofocus readonly disabled hidden class="form-control"
                                :class="{ 'is-invalid': resetPasswordForm.errors.email }">
                            <div class="invalid-feedback d-block">
                                {{ resetPasswordForm.errors.email }}
                            </div>
                        </div>

                        <div class="input-group">

                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>

                            <input id="password" :type="showPassword ? 'text' : 'password'"
                                v-model="resetPasswordForm.password" placeholder="Enter new password" required
                                class="form-control" :class="{ 'is-invalid': resetPasswordForm.errors.password }">
                            <div class="invalid-feedback d-block">
                                {{ resetPasswordForm.errors.password }}
                            </div>
                        </div>

                        <div class="input-group">

                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>

                            <input id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'"
                                v-model="resetPasswordForm.password_confirmation" placeholder="Confirm password"
                                required class="form-control"
                                :class="{ 'is-invalid': resetPasswordForm.errors.password_confirmation }">
                            <div class="invalid-feedback d-block">
                                {{ resetPasswordForm.errors.password_confirmation }}
                            </div>
                        </div>

                        <input type="hidden" v-model="resetPasswordForm.token" />

                        <button type="submit"
                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                            :disabled="resetPasswordForm.processing">
                            <span class="spinner-border spinner-border-sm me-2" v-if="resetPasswordForm.processing"
                                role="status" aria-hidden="true"></span>
                            {{ resetPasswordForm.processing ? 'Resetting...' : 'Reset Password' }}
                        </button>
                    </form>

                    <div class="mt-3 text-center small">
                        Already have an account?
                        <a :href="route('login')" class="text-primary">Back to login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
