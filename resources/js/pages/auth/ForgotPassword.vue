<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { inject, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout })

const resetRequestForm = useForm({
    email: '',
})

function validateForm() {
    resetRequestForm.clearErrors()
    let valid = true

    if (!resetRequestForm.email || resetRequestForm.email.trim() === '') {
        resetRequestForm.setError('name', 'Name is required.')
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

    <Head title="Forget password" />

    <div class="dynamic-page auth-forgot-password-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <div class="card shadow-sm shadow-sm p-4 card-forget-password">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <img :src="'/uploads/icons/auth/forgot-password.png'" alt="Forgot Password" width="72"
                            class="img-fluid mb-3">
                        <h2 class="h4 text-primary">Forgot Password</h2>
                        <p class="text-muted small">Enter your email to receive a reset link.</p>
                    </div>

                    <form @submit.prevent="handleForgotPassword">
                        <div class="mb-3">
                            <input id="email" v-model="resetRequestForm.email" type="email"
                                placeholder="example@email.com" required autofocus class="form-control"
                                :class="{ 'is-invalid': resetRequestForm.errors.email }">
                            <div class="invalid-feedback d-block">
                                {{ resetRequestForm.errors.email }}
                            </div>
                        </div>

                        <button type="submit"
                            class="btn btn-primary w-100 d-flex align-items-center justify-content-center"
                            :disabled="resetRequestForm.processing">
                            <span class="spinner-border spinner-border-sm me-2" v-if="resetRequestForm.processing"
                                role="status" aria-hidden="true"></span>
                            {{ resetRequestForm.processing ? 'Sending...' : 'Send Reset Link' }}
                        </button>
                    </form>

                    <div class="mt-3 text-center small">
                        Already have an account?
                        <a :href="route('login')" class="text-primary">
                            Back to login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
