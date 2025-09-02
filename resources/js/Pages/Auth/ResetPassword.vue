<template>

    <Head title="Reset Password" />
    <div class="dynamic-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <BCard class="shadow-sm p-4 card-reset-password">

                <div class="text-center mb-4">
                    <BImg src="/uploads/icons/auth/forgot-password.png" alt="Reset Password" width="72" class="mb-3" />
                    <h2 class="h4 text-primary">Reset Password</h2>
                    <p class="text-muted small">Enter a new password to reset your account.</p>
                </div>

                <BForm @submit.prevent="handleResetPassword">

                    <BFormGroup label="Email address" class="mb-3 d-none">
                        <BFormInput id="email" v-model="resetPasswordForm.email" type="email"
                            placeholder="example@email.com" :state="resetPasswordForm.errors.email ? false : null"
                            autofocus readonly disabled hidden />
                        <BFormInvalidFeedback v-if="resetPasswordForm.errors.email">
                            {{ resetPasswordForm.errors.email }}
                        </BFormInvalidFeedback>
                    </BFormGroup>

                    <BInputGroup label="New Password" class="mb-3 position-relative">
                        <template #append>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </template>
                        <BFormInput id="password" :type="showPassword ? 'text' : 'password'"
                            v-model="resetPasswordForm.password" placeholder="Enter new password"
                            :state="resetPasswordForm.errors.password ? false : null" required />
                        <BFormInvalidFeedback v-if="resetPasswordForm.errors.password">
                            {{ resetPasswordForm.errors.password }}
                        </BFormInvalidFeedback>
                    </BInputGroup>

                    <BInputGroup label="Confirm Password" class="mb-3 position-relative">
                        <template #append>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="toggleConfirmPasswordVisibility">
                                <FontAwesomeIcon :icon="showConfirmPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </template>
                        <BFormInput id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'"
                            v-model="resetPasswordForm.password_confirmation" placeholder="Confirm password"
                            :state="resetPasswordForm.errors.password_confirmation ? false : null" required />
                        <BFormInvalidFeedback v-if="resetPasswordForm.errors.password_confirmation">
                            {{ resetPasswordForm.errors.password_confirmation }}
                        </BFormInvalidFeedback>
                    </BInputGroup>

                    <input type="hidden" v-model="resetPasswordForm.token" />

                    <BButton type="submit" variant="primary"
                        class="w-100 d-flex align-items-center justify-content-center"
                        :disabled="resetPasswordForm.processing">
                        <BSpinner small class="me-2" v-if="resetPasswordForm.processing" label="Resetting..." />
                        {{ resetPasswordForm.processing ? 'Resetting...' : 'Reset Password' }}
                    </BButton>
                </BForm>

                <div class="mt-3 text-center small">
                    Already have an account?
                    <BLink :href="route('login')" class="text-primary">Back to login</BLink>
                </div>
            </BCard>
        </div>
    </div>
</template>

<script setup>
import layout from '@/Pages/Layouts/PublicLayout.vue'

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
} from '@/Composables/usePassword'

FontAwesomeIconLibrary.add(faEye, faEyeSlash)

defineOptions({ layout })

const pageReady = inject("pageReady")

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
onMounted(async () => {
    pageReady.value = true
})
</script>
