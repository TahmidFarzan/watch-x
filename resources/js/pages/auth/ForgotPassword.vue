<template>

    <Head title="Forget password" />
    <div class="dynamic-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <BCard class="shadow-sm p-4 card-forget-password">
                <div class="text-center mb-4">
                    <BImg src="/uploads/icons/auth/forgot-password.png" alt="Forgot Password" width="72" class="mb-3" />
                    <h2 class="h4 text-primary">Forgot Password</h2>
                    <p class="text-muted small">Enter your email to receive a reset link.</p>
                </div>

                <BForm @submit.prevent="handleForgotPassword">
                    <BFormGroup class="mb-3">
                        <BFormInput id="email" v-model="resetRequestForm.email" type="email"
                            placeholder="example@email.com" :state="resetRequestForm.errors.email ? false : null"
                            required autofocus />
                        <BFormInvalidFeedback v-if="resetRequestForm.errors.email">
                            {{ resetRequestForm.errors.email }}
                        </BFormInvalidFeedback>
                    </BFormGroup>

                    <BButton type="submit" variant="primary"
                        class="w-100 d-flex align-items-center justify-content-center"
                        :disabled="resetRequestForm.processing">
                        <BSpinner small class="me-2" v-if="resetRequestForm.processing" label="Sending..." />
                        {{ resetRequestForm.processing ? 'Sending...' : 'Send Reset Link' }}
                    </BButton>
                </BForm>

                <div class="mt-3 text-center small">
                    Already have an account?
                    <BLink :href="route('login')" class="text-primary">
                        Back to login
                    </BLink>
                </div>
            </BCard>
        </div>
    </div>
</template>

<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { inject, onMounted } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

defineOptions({ layout })

const pageReady = inject("pageReady")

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

onMounted(async () => {
    pageReady.value = true
})
</script>
