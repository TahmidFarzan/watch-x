<template>
    <Head title="Login" />
    <div class="dynamic-page">
        <div class="d-flex align-items-center justify-content-center min-vh-100">
            <BCard class="shadow-sm p-4 card-sign-in">
                <div class="text-center mb-4">
                    <BImg src="/uploads/icons/auth/login.png" alt="Login" width="72" class="mb-3" />
                    <h2 class="h4 text-primary">Welcome</h2>
                    <p class="text-muted small">Please log in to continue.</p>
                </div>

                <BForm @submit.prevent="handleLogin">
                    <BFormGroup class="mb-3">
                        <BFormInput id="email" v-model="loginForm.email" type="email" placeholder="Enter you email."
                            :state="loginForm.errors.email ? false : null" autofocus />
                        <BFormInvalidFeedback v-if="loginForm.errors.email">
                            {{ loginForm.errors.email }}
                        </BFormInvalidFeedback>
                    </BFormGroup>

                    <BInputGroup class="mb-3 position-relative">
                        <template #append>
                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                @click="togglePasswordVisibility">
                                <FontAwesomeIcon :icon="showPassword ? 'eye-slash' : 'eye'" />
                            </button>
                        </template>
                        <BFormInput id="password" :type="showPassword ? 'text' : 'password'"
                            v-model="loginForm.password" placeholder="Enter your password"
                            :state="loginForm.errors.password ? false : null" />
                        <BFormInvalidFeedback v-if="loginForm.errors.password">
                            {{ loginForm.errors.password }}
                        </BFormInvalidFeedback>
                    </BInputGroup>

                    <BFormCheckbox v-model="loginForm.remember" class="mb-3">Remember me</BFormCheckbox>

                    <BButton type="submit" variant="primary"
                        class="w-100 d-flex align-items-center justify-content-center" :disabled="loginForm.processing">
                        <BSpinner v-if="loginForm.processing" small label="Loading..." class="me-2" />
                        {{ loginForm.processing ? 'Logging In...' : 'Log In' }}
                    </BButton>
                </BForm>

                <div class="d-flex justify-content-between mt-3">
                    <BLink :href="route('register')" class="small text-primary" v-if="appEnv =='local'">Create an account</BLink>
                    <BLink :href="route('forgot-password')" class="small text-primary">Forgot password?</BLink>
                </div>
            </BCard>
        </div>
    </div>
</template>

<script setup>
import layout from '@/pages/layouts/PublicLayout.vue'

import { inject, onMounted  } from 'vue'
import { Head , useForm } from '@inertiajs/vue3'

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

const pageReady = inject("pageReady")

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

onMounted(async () => {
    pageReady.value = true
})
</script>
